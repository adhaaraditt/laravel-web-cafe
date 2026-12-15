<?php

namespace App\Http\Controllers;

use App\Exceptions\BusinessException;
use App\Models\Menu;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Midtrans\Snap;

class ReservationController extends Controller
{
    public function create()
    {
        $menus = Menu::where('status', 'tersedia')
            ->where('stok', '>', 0)
            ->orderBy('kategori')
            ->orderBy('nama_menu')
            ->get();

        $pajak = '10';
        $service = '5';

        return view('frontend.reservation', compact('menus', 'pajak', 'service'));
    }

    public function availableTables(Request $request)
    {
        $date = $request->input('date');
        $time = $request->input('time');

        if (!$date || !$time) {
            return response()->json(['tables' => []]);
        }

        $usedTables = Reservation::where('tanggal_reservasi', $date)
            ->where('jam_reservasi', $time)
            ->whereNotIn('status_reservasi', ['cancelled'])
            ->whereNotNull('nomor_meja')
            ->pluck('nomor_meja')
            ->toArray();

        $tables = [];
        for ($i = 1; $i <= 15; $i++) {
            $tables[] = [
                'number' => $i,
                'available' => !in_array($i, $usedTables),
                'label' => "Meja $i",
            ];
        }

        return response()->json(['tables' => $tables]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'location' => ['nullable', 'string', 'in:depok,cibubur'],
            'guests' => ['required', 'integer', 'min:1', 'max:100'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time' => ['required', 'date_format:H:i', 'in:12:00,13:00,14:00,15:00,16:00,17:00,18:00,19:00,20:00,20:30'],
            'table_number' => ['required', 'integer', 'min:1', 'max:15'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'order_items' => ['nullable', 'array', 'max:50'],
            'order_items.*.id' => ['required', 'integer', 'exists:menu,id_menu'],
            'order_items.*.qty' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $totalAmount = 0;
        $orderItems = [];
        foreach ($data['order_items'] ?? [] as $item) {
            $menu = Menu::findOrFail($item['id']);
            if ($menu->stok < $item['qty']) {
                return redirect()->back()->withInput()->withErrors([
                    'stock' => "Stok {$menu->nama_menu} tidak mencukupi. Sisa: {$menu->stok}."
                ]);
            }

            $subtotal = (int) $menu->harga * (int) $item['qty'];
            $orderItems[] = [
                'id' => (int) $item['id'],
                'name' => $menu->nama_menu,
                'qty' => (int) $item['qty'],
                'price' => (int) $menu->harga,
                'subtotal' => $subtotal,
            ];
            $totalAmount += $subtotal;
        }

        $pajakRate = (float) '10';
        $serviceRate = (float) '5';
        $pajakAmount = round($totalAmount * $pajakRate / 100);
        $serviceAmount = round($totalAmount * $serviceRate / 100);
        $grandTotal = $totalAmount + $pajakAmount + $serviceAmount;

        $dpAmount = (int) round($grandTotal * 50 / 100);
        $remainingAmount = $grandTotal - $dpAmount;

        try {
            $reservation = DB::transaction(function () use ($data, $orderItems, $grandTotal, $dpAmount, $remainingAmount, $user) {
                $isTaken = Reservation::where('tanggal_reservasi', $data['date'])
                    ->where('jam_reservasi', $data['time'])
                    ->whereNotIn('status_reservasi', ['cancelled'])
                    ->where('nomor_meja', $data['table_number'])
                    ->lockForUpdate()
                    ->exists();

                if ($isTaken) {
                    throw new BusinessException('Maaf, meja yang dipilih sudah dipesan. Silakan pilih meja lain.');
                }

                foreach ($orderItems as $item) {
                    $affected = Menu::whereKey($item['id'])
                        ->where('stok', '>=', $item['qty'])
                        ->decrement('stok', $item['qty']);

                    if ($affected === 0) {
                        throw new BusinessException("Stok {$item['name']} tidak mencukupi.");
                    }
                }

                return Reservation::create([
                    'user_id' => $user?->role === 'pelanggan' ? $user->id : null,
                    'kode_reservasi' => $this->makeReservationCode(),
                    'nama_pelanggan' => $data['name'],
                    'email_pelanggan' => $data['email'] ?? $user?->email,
                    'telepon_pelanggan' => $data['phone'] ?? $user?->phone,
                    'jumlah_orang' => $data['guests'],
                    'tanggal_reservasi' => $data['date'],
                    'jam_reservasi' => $data['time'],
                    'catatan' => $data['notes'] ?? null,
                    'nomor_meja' => $data['table_number'],
                    'lokasi' => $data['location'] ?? 'depok',
                    'item_pesanan' => $orderItems,
                    'total_harga' => $grandTotal,
                    'jumlah_dp' => $dpAmount,
                    'status_dp' => 'unpaid',
                    'sisa_pembayaran' => $remainingAmount,
                    'status_reservasi' => 'pending',
                ]);
            });
        } catch (BusinessException $e) {
            return redirect()->back()->withInput()->withErrors(['reservation' => $e->getMessage()]);
        } catch (\Throwable $e) {
            Log::error('Reservation store failed: ' . $e->getMessage());

            return redirect()->back()->withInput()->withErrors([
                'reservation' => 'Reservasi gagal diproses. Silakan coba lagi.',
            ]);
        }

        if ($dpAmount > 0) {
            $this->setupMidtrans();

            $orderId = $reservation->kode_reservasi . '-DP-' . time();

            $transactionDetails = [
                'order_id' => $orderId,
                'gross_amount' => $dpAmount,
            ];

            $customerDetails = [
                'first_name' => $data['name'],
                'email' => $data['email'] ?? $user?->email,
                'phone' => $data['phone'] ?? $user?->phone,
            ];

            $itemDetails = [
                [
                    'id' => 'DP',
                    'price' => $dpAmount,
                    'quantity' => 1,
                    'name' => 'Uang Muka Reservasi (50%)',
                ],
            ];

            $params = [
                'transaction_details' => $transactionDetails,
                'customer_details' => $customerDetails,
                'item_details' => $itemDetails,
                'callbacks' => [
                    'finish' => route('frontend.status'),
                ],
            ];

            try {
                $snapResponse = Snap::createTransaction($params);
                session()->flash('snap_token', $snapResponse->token);
            } catch (\Exception $e) {
                return redirect()
                    ->route('frontend.status')
                    ->with('success', 'Reservasi berhasil dibuat, namun pembayaran DP gagal diproses. Silakan hubungi kami.')
                    ->with('reservation_id', $reservation->id);
            }
        }

        return redirect()
            ->route('frontend.status')
            ->with('success', 'Reservasi berhasil dibuat. Silakan lakukan pembayaran DP.')
            ->with('reservation_id', $reservation->id);
    }

    public function status()
    {
        $user = Auth::user();

        $query = Reservation::query()->latest('tanggal_reservasi')->latest('jam_reservasi');

        if ($user?->role === 'pelanggan') {
            $query->where('user_id', $user->id);
        } elseif (session('reservation_id')) {
            $query->where('id', session('reservation_id'));
        } else {
            $query->whereRaw('1 = 0');
        }

        $reservations = $query->get();

        $selectedId = request('id');
        if ($selectedId) {
            $activeReservation = $reservations->firstWhere('id', $selectedId) ??
                $reservations->first(function (Reservation $reservation) {
                    return ! in_array($reservation->status_reservasi, ['completed', 'cancelled'], true);
                }) ?? $reservations->first();
        } else {
            $activeReservation = $reservations->first(function (Reservation $reservation) {
                return ! in_array($reservation->status_reservasi, ['completed', 'cancelled'], true);
            }) ?? $reservations->first();
        }

        $pastReservations = $reservations
            ->reject(fn (Reservation $reservation) => $activeReservation && $reservation->id === $activeReservation->id)
            ->values();

        $willCharge = $activeReservation && \Carbon\Carbon::parse($activeReservation->tanggal_reservasi)->isBefore(now()->addDays(3)->startOfDay());

        $pelunasanHMin = 1;
        $isHMin1 = $activeReservation && \Carbon\Carbon::parse($activeReservation->tanggal_reservasi)->subDays($pelunasanHMin)->startOfDay()->lte(now());

        $snapToken = session('snap_token');

        return view('frontend.status', compact(
            'reservations', 'activeReservation', 'pastReservations',
            'willCharge', 'isHMin1', 'snapToken'
        ));
    }

    public function payDp(Request $request, int $id)
    {
        $reservation = Reservation::findOrFail($id);

        abort_unless((int) $reservation->user_id === (int) auth()->id(), 403);

        if ($reservation->status_dp !== 'unpaid') {
            return response()->json(['error' => 'DP sudah dibayar atau lunas.'], 400);
        }

        if ($reservation->jumlah_dp <= 0) {
            return response()->json(['error' => 'Tidak ada DP yang perlu dibayar.'], 400);
        }

        $this->setupMidtrans();

        $orderId = $reservation->kode_reservasi . '-DP-' . time();

        $transactionDetails = [
            'order_id' => $orderId,
            'gross_amount' => $reservation->jumlah_dp,
        ];

        $customerDetails = [
            'first_name' => $reservation->nama_pelanggan,
            'email' => $reservation->email_pelanggan,
            'phone' => $reservation->telepon_pelanggan,
        ];

        $itemDetails = [
            [
                'id' => 'DP',
                'price' => $reservation->jumlah_dp,
                'quantity' => 1,
                'name' => 'Uang Muka Reservasi (50%)',
            ],
        ];

        $params = [
            'transaction_details' => $transactionDetails,
            'customer_details' => $customerDetails,
            'item_details' => $itemDetails,
            'callbacks' => [
                'finish' => route('frontend.status'),
            ],
        ];

        try {
            $snapResponse = Snap::createTransaction($params);
            return response()->json(['snap_token' => $snapResponse->token, 'order_id' => $orderId]);
        } catch (\Exception $e) {
            Log::error('Midtrans DP payment error: ' . $e->getMessage(), [
                'reservation_id' => $reservation->id,
                'order_id' => $orderId,
            ]);
            return response()->json(['error' => 'Gagal memproses pembayaran DP. Silakan coba lagi.'], 500);
        }
    }

    /**
     * Confirm payment after Midtrans snap callback (client-side).
     * This is needed because Midtrans webhooks cannot reach localhost.
     */
    public function confirmPayment(Request $request, int $id)
    {
        $reservation = Reservation::findOrFail($id);

        abort_unless((int) $reservation->user_id === (int) auth()->id(), 403);

        $type = $request->input('type');
        $orderId = (string) $request->input('order_id');

        if (!in_array($type, ['dp', 'remaining'], true) || $orderId === '') {
            return response()->json(['error' => 'Permintaan tidak valid.'], 400);
        }

        $expectedPrefix = $reservation->kode_reservasi . ($type === 'dp' ? '-DP' : '-LUNAS');
        if (!str_starts_with($orderId, $expectedPrefix)) {
            return response()->json(['error' => 'Order ID tidak cocok dengan reservasi.'], 400);
        }

        $expectedAmount = $type === 'dp'
            ? (int) $reservation->jumlah_dp
            : (int) $reservation->sisa_pembayaran;

        $this->setupMidtrans();

        try {
            $status = \Midtrans\Transaction::status($orderId);
            $transactionStatus = $status->transaction_status ?? '';
            $fraudStatus = $status->fraud_status ?? 'accept';
            $grossAmount = (int) round((float) ($status->gross_amount ?? 0));

            $isPaid = $transactionStatus === 'settlement'
                || ($transactionStatus === 'capture' && $fraudStatus === 'accept');

            if ($isPaid && $grossAmount !== $expectedAmount) {
                Log::warning('Midtrans amount mismatch', [
                    'reservation_id' => $reservation->id,
                    'order_id' => $orderId,
                    'expected' => $expectedAmount,
                    'actual' => $grossAmount,
                ]);

                return response()->json(['error' => 'Nominal pembayaran tidak sesuai.'], 400);
            }

            if ($isPaid) {
                if ($type === 'dp') {
                    $reservation->update([
                        'status_dp' => 'paid',
                        'status_reservasi' => 'confirmed',
                    ]);
                } else {
                    $reservation->update(['status_dp' => 'lunas']);
                }

                return response()->json(['success' => true, 'status' => $transactionStatus]);
            }

            return response()->json(['success' => false, 'status' => $transactionStatus], 400);
        } catch (\Exception $e) {
            Log::warning('Midtrans status check failed for order_id ' . $orderId . ': ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => 'Gagal memverifikasi pembayaran. Silakan coba lagi.'], 500);
        }
    }

    public function payRemaining(Request $request, int $id)
    {
        $reservation = Reservation::findOrFail($id);

        abort_unless((int) $reservation->user_id === (int) auth()->id(), 403);

        if ($reservation->status_dp !== 'paid') {
            return response()->json(['error' => 'DP belum dibayar.'], 400);
        }

        if ($reservation->status_dp === 'lunas') {
            return response()->json(['error' => 'Pembayaran sudah lunas.'], 400);
        }

        $pelunasanHMin = 1;
        $isHMin1 = \Carbon\Carbon::parse($reservation->tanggal_reservasi)->subDays($pelunasanHMin)->startOfDay()->lte(now());
        if (!$isHMin1) {
            return response()->json(['error' => 'Pembayaran sisa hanya bisa dilakukan H-' . $pelunasanHMin . ' atau hari-H reservasi.'], 400);
        }

        $this->setupMidtrans();

        $orderId = $reservation->kode_reservasi . '-LUNAS';

        $transactionDetails = [
            'order_id' => $orderId,
            'gross_amount' => $reservation->sisa_pembayaran,
        ];

        $customerDetails = [
            'first_name' => $reservation->nama_pelanggan,
            'email' => $reservation->email_pelanggan,
            'phone' => $reservation->telepon_pelanggan,
        ];

        $itemDetails = [
            [
                'id' => 'SISA',
                'price' => $reservation->sisa_pembayaran,
                'quantity' => 1,
                'name' => 'Sisa Pembayaran Reservasi',
            ],
        ];

        $params = [
            'transaction_details' => $transactionDetails,
            'customer_details' => $customerDetails,
            'item_details' => $itemDetails,
            'callbacks' => [
                'finish' => route('frontend.status'),
            ],
        ];

        try {
            $snapResponse = Snap::createTransaction($params);
            return response()->json(['snap_token' => $snapResponse->token, 'order_id' => $orderId]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal memproses pembayaran. Silakan coba lagi.'], 500);
        }
    }

    public function backendIndex()
    {
        $currentStatus = request('status', 'all');
        $currentDate = request('date');

        $reservations = Reservation::query()
            ->when($currentDate, fn ($query) => $query->whereDate('tanggal_reservasi', $currentDate))
            ->when($currentStatus !== 'all', fn ($query) => $query->where('status_reservasi', $currentStatus))
            ->orderBy('tanggal_reservasi')
            ->orderBy('jam_reservasi')
            ->get();

        $todayReservations = Reservation::whereDate('tanggal_reservasi', today())
            ->whereNotIn('status_reservasi', ['cancelled'])
            ->get();

        $stats = [
            'new_today' => Reservation::whereDate('created_at', today())->count(),
            'available_tables' => max(0, 15 - $todayReservations->count()),
            'total_tables' => 15,
            'occupancy' => min(100, (int) round(($todayReservations->sum('jumlah_orang') / 72) * 100)),
        ];

        return view(request()->routeIs('admin.*') ? 'backend.admin.reservations' : 'backend.kasir.reservations', compact(
            'reservations',
            'stats',
            'currentStatus',
            'currentDate'
        ));
    }

    public function updateStatusBackend(Request $request, int $id)
    {
        $data = $request->validate([
            'status' => ['nullable', 'string', 'in:pending,confirmed,completed,cancelled'],
            'dp_status' => ['nullable', 'string', 'in:unpaid,paid,lunas'],
        ]);

        try {
            DB::transaction(function () use ($id, $data) {
                $reservation = Reservation::whereKey($id)->lockForUpdate()->firstOrFail();

                $updateData = [];
                if (isset($data['status'])) {
                    $updateData['status_reservasi'] = $data['status'];
                }
                if (isset($data['dp_status'])) {
                    $updateData['status_dp'] = $data['dp_status'];
                }

                if (isset($updateData['status_reservasi']) && $updateData['status_reservasi'] === 'completed') {
                    $updateData['status_dp'] = 'lunas';
                }

                if (isset($updateData['status_dp']) && $updateData['status_dp'] === 'lunas') {
                    if ($reservation->status_reservasi === 'pending') {
                        $updateData['status_reservasi'] = 'confirmed';
                    }
                }

                $previousStatus = $reservation->status_reservasi;
                $newStatus = $updateData['status_reservasi'] ?? $previousStatus;

                // Reactivating a cancelled reservation takes its stock back, so that
                // cancelled -> confirmed -> cancelled cannot return the same stock twice.
                if ($previousStatus === 'cancelled' && $newStatus !== 'cancelled') {
                    if (! $this->deductReservationStock($reservation)) {
                        throw new BusinessException('Stok menu tidak mencukupi untuk mengaktifkan kembali reservasi ini.');
                    }
                }

                $reservation->update($updateData);

                // Same rule as before: only a held reservation returns its stock.
                if (in_array($previousStatus, ['pending', 'confirmed'], true) && $newStatus === 'cancelled') {
                    $this->restoreReservationStock($reservation);
                }
            });
        } catch (BusinessException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Status reservasi berhasil diperbarui.');
    }

    public function notificationHandler(Request $request)
    {
        if (! $this->verifyMidtransSignature($request)) {
            Log::warning('Midtrans reservation webhook rejected: invalid signature', [
                'order_id' => $request->input('order_id'),
                'ip' => $request->ip(),
            ]);

            return response('Invalid signature', 403);
        }

        $this->setupMidtrans();

        try {
            $notification = new \Midtrans\Notification();
        } catch (\Throwable $e) {
            Log::warning('Midtrans reservation webhook failed to fetch transaction status: ' . $e->getMessage());

            return response('Invalid notification', 400);
        }

        $status = (string) ($notification->transaction_status ?? '');
        $orderId = (string) ($notification->order_id ?? '');

        if ($orderId === '') {
            return response('OK', 200);
        }

        $isDp = (bool) preg_match('/-DP(-\d+)?$/', $orderId);
        $isLunas = (bool) preg_match('/-LUNAS(-\d+)?$/', $orderId);
        $baseOrderId = preg_replace('/-(DP|LUNAS)(-\d+)?$/', '', $orderId);

        $settled = $this->isMidtransPaid($notification);
        $failed = in_array($status, ['deny', 'cancel', 'expire'], true);

        try {
            DB::transaction(function () use ($baseOrderId, $orderId, $isDp, $isLunas, $settled, $failed, $notification) {
                $reservation = Reservation::where('kode_reservasi', $baseOrderId)->lockForUpdate()->first();
                if (! $reservation) {
                    return;
                }

                if ($settled) {
                    $expectedAmount = $isDp
                        ? (int) $reservation->jumlah_dp
                        : ($isLunas ? (int) $reservation->sisa_pembayaran : (int) $reservation->total_harga);

                    if (! $this->midtransAmountMatches($notification, $expectedAmount)) {
                        Log::warning('Midtrans reservation webhook amount mismatch', [
                            'reservation_id' => $reservation->id,
                            'order_id' => $orderId,
                            'expected' => $expectedAmount,
                            'actual' => (int) round((float) ($notification->gross_amount ?? 0)),
                        ]);

                        return;
                    }
                }

                $previousStatus = $reservation->status_reservasi;
                $update = [];

                if ($isDp) {
                    if ($settled) {
                        $update = ['status_dp' => 'paid', 'status_reservasi' => 'confirmed'];
                    } elseif ($failed) {
                        $update = ['status_reservasi' => 'cancelled'];
                    }
                } elseif ($isLunas) {
                    if ($settled) {
                        $update = ['status_dp' => 'lunas'];
                    }
                } elseif ($settled) {
                    $update = ['status_reservasi' => 'confirmed'];
                } elseif ($failed) {
                    $update = ['status_reservasi' => 'cancelled'];
                }

                $targetStatus = $update['status_reservasi'] ?? $previousStatus;

                // Reactivating a cancelled reservation takes its stock back, so a
                // cancelled -> confirmed -> cancelled cycle cannot return it twice.
                if ($previousStatus === 'cancelled' && $targetStatus !== 'cancelled') {
                    if (! $this->deductReservationStock($reservation)) {
                        throw new BusinessException('Stok menu tidak mencukupi untuk mengaktifkan kembali reservasi ini.');
                    }
                }

                if ($update !== []) {
                    $reservation->update($update);
                }

                // Restore stock only on the transition out of a held state into cancelled.
                if (in_array($previousStatus, ['pending', 'confirmed'], true) && $targetStatus === 'cancelled') {
                    $this->restoreReservationStock($reservation);
                }
            });
        } catch (BusinessException $e) {
            Log::warning('Reservasi ' . $baseOrderId . ' gagal memakai stok lagi: ' . $e->getMessage());

            return response('OK', 200);
        }

        return response('OK', 200);
    }

    public function destroy(int $id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->delete();

        return redirect()->back()->with('success', 'Reservasi berhasil dihapus.');
    }

    public function cancel(int $id)
    {
        $result = DB::transaction(function () use ($id) {
            $reservation = Reservation::whereKey($id)->lockForUpdate()->firstOrFail();

            abort_unless((int) $reservation->user_id === (int) auth()->id(), 403);

            if ($reservation->status_reservasi === 'cancelled') {
                return ['type' => 'info', 'message' => 'Reservasi sudah dibatalkan sebelumnya.'];
            }

            if (! in_array($reservation->status_reservasi, ['pending', 'confirmed'], true)) {
                return ['type' => 'error', 'message' => 'Reservasi tidak dapat dibatalkan.'];
            }

            $update = ['status_reservasi' => 'cancelled'];

            $reservationDate = \Carbon\Carbon::parse($reservation->tanggal_reservasi);
            $threshold = now()->addDays(3)->startOfDay();

            if ($reservationDate->isBefore($threshold)) {
                $update['biaya_pembatalan'] = 50000;
            }

            $reservation->update($update);
            $this->restoreReservationStock($reservation);

            $message = ($update['biaya_pembatalan'] ?? false)
                ? 'Reservasi berhasil dibatalkan. Dikenakan charge Rp 50.000 karena pembatalan kurang dari 3 hari sebelum reservasi.'
                : 'Reservasi berhasil dibatalkan.';

            return ['type' => 'success', 'message' => $message];
        });

        return redirect()->back()->with($result['type'], $result['message']);
    }

    private function restoreReservationStock(Reservation $reservation): void
    {
        foreach ($reservation->item_pesanan ?? [] as $item) {
            if (!isset($item['id'], $item['qty'])) {
                continue;
            }

            Menu::whereKey($item['id'])->increment('stok', (int) $item['qty']);
        }
    }

    /**
     * Take stock for a reservation again, used when a cancelled reservation is
     * reactivated. Returns false when any line no longer has enough stock.
     */
    private function deductReservationStock(Reservation $reservation): bool
    {
        foreach ($reservation->item_pesanan ?? [] as $item) {
            if (!isset($item['id'], $item['qty'])) {
                continue;
            }

            $affected = Menu::whereKey($item['id'])
                ->where('stok', '>=', (int) $item['qty'])
                ->decrement('stok', (int) $item['qty']);

            if ($affected === 0) {
                return false;
            }
        }

        return true;
    }

    private function makeReservationCode(): string
    {
        do {
            $code = 'RSV-' . now()->format('Ymd') . '-' . Str::upper(Str::random(4));
        } while (Reservation::where('kode_reservasi', $code)->exists());

        return $code;
    }
}

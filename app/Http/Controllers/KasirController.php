<?php

namespace App\Http\Controllers;

use App\Exceptions\BusinessException;
use App\Models\Menu;
use App\Models\Reservation;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class KasirController extends Controller
{
    public function menu()
    {
        $menus = Menu::orderBy('nama_menu')->get();

        return view('backend.kasir.menu', compact('menus'));
    }

    public function stock()
    {
        $menus = Menu::orderBy('nama_menu')->get();

        return view('backend.kasir.stock', compact('menus'));
    }

    public function stockRestock(Request $request)
    {
        $menu = $this->restockMenu($request);

        return redirect()->route('kasir.stock')
            ->with('success', 'Stok berhasil ditambahkan untuk ' . $menu->nama_menu);
    }

    public function report(Request $request)
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $date = $validated['date'] ?? today()->toDateString();

        $sales = Sale::whereDate('created_at', $date)->get();

        $reservations = Reservation::whereDate('tanggal_reservasi', $date)
            ->whereIn('status_reservasi', ['confirmed', 'completed'])
            ->get();

        $allReservations = Reservation::whereDate('tanggal_reservasi', $date)->get();

        $dailySalesItems = [];

        foreach ($sales as $sale) {
            $items = $sale->daftar_item;
            if (is_array($items)) {
                foreach ($items as $item) {
                    $dailySalesItems[] = [
                        'product' => $item['name'] ?? 'Unknown',
                        'customer' => 'Umum',
                        'qty' => $item['qty'] ?? 1,
                        'price' => $item['price'] ?? 0,
                        'total' => ($item['qty'] ?? 1) * ($item['price'] ?? 0),
                        'payment' => ucfirst($sale->metode_pembayaran ?? 'Cash'),
                    ];
                }
            }
        }

        foreach ($reservations as $res) {
            $items = $res->item_pesanan;
            if (is_array($items) && count($items) > 0) {
                foreach ($items as $item) {
                    $dailySalesItems[] = [
                        'product' => $item['name'] ?? 'Unknown',
                        'customer' => $res->nama_pelanggan,
                        'qty' => $item['qty'] ?? 1,
                        'price' => $item['price'] ?? 0,
                        'total' => ($item['qty'] ?? 1) * ($item['price'] ?? 0),
                        'payment' => 'Reservasi (DP: ' . ucfirst($res->status_dp) . ')',
                    ];
                }
            } else {
                $dailySalesItems[] = [
                    'product' => 'Reservasi Meja',
                    'customer' => $res->nama_pelanggan,
                    'qty' => 1,
                    'price' => $res->total_harga,
                    'total' => $res->total_harga,
                    'payment' => 'Reservasi (DP: ' . ucfirst($res->status_dp) . ')',
                ];
            }
        }

        return view('backend.kasir.report', compact('dailySalesItems', 'allReservations', 'date'));
    }

    public function order()
    {
        $menus = Menu::orderBy('nama_menu')->get();

        return view('backend.kasir.order', compact('menus'));
    }

    public function orderCheckout(Request $request)
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1', 'max:50'],
            'items.*.id' => ['required', 'integer', 'exists:menu,id_menu'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:999'],
            'items.*.notes' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['nullable', 'string'],
            'customer_name' => ['nullable', 'string', 'max:255'],
            'amount_paid' => ['nullable', 'integer', 'min:0'],
        ]);

        try {
            $sale = DB::transaction(function () use ($data) {
                $items = [];
                $total = 0;

                foreach ($data['items'] as $item) {
                    $menu = Menu::findOrFail($item['id']);

                    $affected = Menu::whereKey($menu->getKey())
                        ->where('stok', '>=', $item['qty'])
                        ->decrement('stok', $item['qty']);

                    if ($affected === 0) {
                        throw new BusinessException("Stok {$menu->nama_menu} tidak mencukupi.");
                    }

                    $items[] = [
                        'id' => (int) $item['id'],
                        'name' => $menu->nama_menu,
                        'qty' => (int) $item['qty'],
                        'price' => (int) $menu->harga,
                        'notes' => $item['notes'] ?? null,
                    ];
                    $total += $menu->harga * $item['qty'];
                }

                $amountPaid = (int) ($data['amount_paid'] ?? 0);

                return Sale::create([
                    'user_id' => auth()->id(),
                    'daftar_item' => $items,
                    'total' => $total,
                    'metode_pembayaran' => $data['payment_method'] ?? null,
                    'nama_pelanggan' => $data['customer_name'] ?? null,
                    'jumlah_bayar' => $amountPaid,
                    'kembalian' => max($amountPaid - $total, 0),
                ]);
            });
        } catch (BusinessException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            Log::error('Kasir checkout failed: ' . $e->getMessage());

            return response()->json(['error' => 'Checkout gagal diproses. Silakan coba lagi.'], 500);
        }

        return response()->json(['ok' => true, 'sale_id' => $sale->id, 'total' => $sale->total]);
    }

    public function midtransPay(Request $request)
    {
        $data = $request->validate([
            'sale_id' => ['required', 'integer', 'exists:penjualan,id'],
        ]);

        $sale = Sale::findOrFail($data['sale_id']);

        if (!$sale->kode) {
            $sale->update(['kode' => Sale::generateCode()]);
            $sale->refresh();
        }

        $this->setupMidtrans();

        $itemDetails = [];
        foreach ($sale->daftar_item as $item) {
            $itemDetails[] = [
                'id' => $item['name'],
                'price' => (int) $item['price'],
                'quantity' => (int) $item['qty'],
                'name' => $item['name'],
            ];
        }

        $params = [
            'transaction_details' => [
                'order_id' => $sale->kode,
                'gross_amount' => (int) $sale->total,
            ],
            'item_details' => $itemDetails,
            'callbacks' => [
                'finish' => route('kasir.order'),
            ],
        ];

        try {
            $snapResponse = \Midtrans\Snap::createTransaction($params);
            return response()->json([
                'snap_token' => $snapResponse->token,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal membuat transaksi Midtrans.'], 500);
        }
    }

    public function confirmMidtrans(Request $request)
    {
        $data = $request->validate([
            'sale_id' => ['required', 'integer', 'exists:penjualan,id'],
        ]);

        $sale = Sale::findOrFail($data['sale_id']);

        if ($sale->status_pembayaran === 'settlement') {
            return response()->json(['ok' => true]);
        }

        try {
            $this->setupMidtrans();
            $status = \Midtrans\Transaction::status($sale->kode);
            $txStatus = $status->transaction_status ?? '';
            if ($this->isMidtransPaid($status)) {
                if (! $this->midtransAmountMatches($status, (int) $sale->total)) {
                    Log::warning('Midtrans amount mismatch on kasir confirm', [
                        'sale_id' => $sale->id,
                        'order_id' => $sale->kode,
                        'expected' => (int) $sale->total,
                        'actual' => (int) round((float) ($status->gross_amount ?? 0)),
                    ]);

                    return response()->json(['ok' => false, 'error' => 'Nominal pembayaran tidak sesuai.'], 400);
                }

                $sale->update(['status_pembayaran' => 'settlement']);
                return response()->json(['ok' => true]);
            }
            return response()->json(['ok' => false, 'status' => $txStatus]);
        } catch (\Exception $e) {
            Log::warning('Midtrans status check failed for sale ' . $sale->id . ': ' . $e->getMessage());
            return response()->json(['ok' => false, 'error' => 'Gagal memverifikasi pembayaran.'], 500);
        }
    }

    public function reportExportPdf(Request $request)
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $date = $validated['date'] ?? today()->toDateString();

        $sales = Sale::whereDate('created_at', $date)->get();
        $reservations = Reservation::whereDate('tanggal_reservasi', $date)
            ->whereIn('status_reservasi', ['confirmed', 'completed'])
            ->get();
        $allReservations = Reservation::whereDate('tanggal_reservasi', $date)->get();

        $dailySalesItems = [];

        foreach ($sales as $sale) {
            $items = $sale->daftar_item;
            if (is_array($items)) {
                foreach ($items as $item) {
                    $dailySalesItems[] = [
                        'customer' => $sale->nama_pelanggan ?? 'Umum',
                        'product' => $item['name'] ?? 'Unknown',
                        'qty' => $item['qty'] ?? 1,
                        'price' => $item['price'] ?? 0,
                        'total' => ($item['qty'] ?? 1) * ($item['price'] ?? 0),
                        'payment' => ucfirst($sale->metode_pembayaran ?? 'Cash'),
                    ];
                }
            }
        }

        foreach ($reservations as $res) {
            $items = $res->item_pesanan;
            if (is_array($items) && count($items) > 0) {
                foreach ($items as $item) {
                    $dailySalesItems[] = [
                        'customer' => $res->nama_pelanggan,
                        'product' => $item['name'] ?? 'Unknown',
                        'qty' => $item['qty'] ?? 1,
                        'price' => $item['price'] ?? 0,
                        'total' => ($item['qty'] ?? 1) * ($item['price'] ?? 0),
                        'payment' => 'Reservasi (' . ucfirst($res->status_dp) . ')',
                    ];
                }
            } else {
                $dailySalesItems[] = [
                    'customer' => $res->nama_pelanggan,
                    'product' => 'Reservasi Meja',
                    'qty' => 1,
                    'price' => $res->total_harga,
                    'total' => $res->total_harga,
                    'payment' => 'Reservasi (' . ucfirst($res->status_dp) . ')',
                ];
            }
        }

        $html = view('backend.kasir.pdf_report', compact('dailySalesItems', 'allReservations', 'date'))->render();

        $options = new \Dompdf\Options();
        $options->setIsRemoteEnabled(false);

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        return $dompdf->stream('laporan-kasir-' . $date . '.pdf');
    }

    public function orderStatus(Request $request)
    {
        $query = Sale::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%")
                  ->orWhere('nama_pelanggan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status_pembayaran', $request->input('status'));
        }

        $sales = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        return view('backend.kasir.order_status', compact('sales'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $sale = Sale::findOrFail($id);

        $request->validate([
            'payment_status' => ['required', 'string', 'in:pending,settlement,cancel,expire,deny'],
        ]);

        $sale->update([
            'status_pembayaran' => $request->input('payment_status'),
        ]);

        return back()->with('success', 'Status pesanan ' . ($sale->kode ?? '#' . $sale->id) . ' berhasil diperbarui.');
    }
}

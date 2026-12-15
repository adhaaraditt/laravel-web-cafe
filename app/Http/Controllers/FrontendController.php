<?php

namespace App\Http\Controllers;

use App\Exceptions\BusinessException;
use App\Models\Menu;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FrontendController extends Controller
{
    public function home()
    {
        $menus = Menu::where('status', '!=', 'nonaktif')
            ->orderBy('kategori')
            ->orderBy('nama_menu')
            ->get();

        $categories = Menu::where('status', '!=', 'nonaktif')
            ->whereNotNull('kategori')
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $firstCategory = $categories->first();
        $featured = $menus->where('kategori', $firstCategory)->take(3);
        if ($featured->count() < 3) {
            $featured = $menus->take(3);
        }

        return view('frontend.index', compact('menus', 'categories', 'firstCategory', 'featured'));
    }

    public function menu(Request $request)
    {
        $category = $request->query('category');

        $menus = Menu::query()
            ->where('status', '!=', 'nonaktif')
            ->when($category, fn ($query) => $query->where('kategori', $category))
            ->orderBy('kategori')
            ->orderBy('nama_menu')
            ->get();

        $categories = Menu::query()
            ->where('status', '!=', 'nonaktif')
            ->whereNotNull('kategori')
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('frontend.menu', compact('menus', 'categories', 'category'));
    }

    public function menuDetail(Menu $menu)
    {
        abort_if($menu->status === 'nonaktif', 404);

        $relatedMenus = Menu::where('status', '!=', 'nonaktif')
            ->where('id', '!=', $menu->id)
            ->when($menu->kategori, fn ($query) => $query->where('kategori', $menu->kategori))
            ->orderBy('nama_menu')
            ->take(3)
            ->get();

        if ($relatedMenus->isEmpty()) {
            $relatedMenus = Menu::where('status', '!=', 'nonaktif')
                ->where('id', '!=', $menu->id)
                ->orderBy('nama_menu')
                ->take(3)
                ->get();
        }

        $topMenus = Menu::where('status', '!=', 'nonaktif')
            ->orderByDesc('stok')
            ->orderBy('nama_menu')
            ->take(3)
            ->get();

        $categories = Menu::query()
            ->where('status', '!=', 'nonaktif')
            ->whereNotNull('kategori')
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('frontend.detail', compact('menu', 'relatedMenus', 'topMenus', 'categories'));
    }

    public function cart()
    {
        $pajak = '10';
        $service = '5';

        return view('frontend.cart', compact('pajak', 'service'));
    }

    public function cartCheckout(Request $request)
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1', 'max:50'],
            'items.*.id' => ['required', 'integer', 'exists:menu,id_menu'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:999'],
            'items.*.notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $checkout = DB::transaction(function () use ($data) {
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

                $pajakRate = 10.0;
                $serviceRate = 5.0;
                $pajak = (int) round($total * $pajakRate / 100);
                $serviceFee = (int) round($total * $serviceRate / 100);

                $sale = Sale::create([
                    'user_id' => auth()->id(),
                    'kode' => Sale::generateCode(),
                    'daftar_item' => $items,
                    'total' => $total + $pajak + $serviceFee,
                    'metode_pembayaran' => 'midtrans',
                    'status_pembayaran' => 'pending',
                ]);

                return compact('sale', 'items', 'pajak', 'serviceFee', 'pajakRate', 'serviceRate');
            });
        } catch (BusinessException $e) {
            return back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            Log::error('Cart checkout failed: ' . $e->getMessage());

            return back()->with('error', 'Checkout gagal diproses. Silakan coba lagi.');
        }

        $sale = $checkout['sale'];
        $items = $checkout['items'];
        $pajak = $checkout['pajak'];
        $serviceFee = $checkout['serviceFee'];
        $pajakRate = $checkout['pajakRate'];
        $serviceRate = $checkout['serviceRate'];

        $this->setupMidtrans();

        $itemDetails = [];
        foreach ($items as $item) {
            $itemDetails[] = [
                'id' => (string) $item['id'],
                'price' => $item['price'],
                'quantity' => $item['qty'],
                'name' => $item['name'],
            ];
        }
        if ($pajak > 0) {
            $itemDetails[] = ['id' => 'PAJAK', 'price' => $pajak, 'quantity' => 1, 'name' => 'Pajak (' . $pajakRate . '%)'];
        }
        if ($serviceFee > 0) {
            $itemDetails[] = ['id' => 'SERVICE', 'price' => $serviceFee, 'quantity' => 1, 'name' => 'Biaya Service (' . $serviceRate . '%)'];
        }

        $params = [
            'transaction_details' => [
                'order_id' => $sale->kode,
                'gross_amount' => $sale->total,
            ],
            'item_details' => $itemDetails,
            'callbacks' => [
                'finish' => route('frontend.cart.finish'),
            ],
        ];

        try {
            $snapResponse = \Midtrans\Snap::createTransaction($params);
            return redirect()->away($snapResponse->redirect_url);
        } catch (\Exception $e) {
            $this->restoreSaleStock($sale);
            $sale->update(['status_pembayaran' => 'cancel']);

            return redirect()->route('frontend.cart')
                ->with('error', 'Pembayaran gagal diproses. Silakan coba lagi.');
        }
    }

    public function cartFinish(Request $request)
    {
        $orderId = $request->query('order_id');

        $sale = $orderId
            ? Sale::where('kode', $orderId)->where('user_id', auth()->id())->first()
            : null;

        if (!$sale) {
            return redirect()->route('frontend.cart')
                ->with('error', 'Pesanan tidak ditemukan.');
        }

        if ($sale->status_pembayaran === 'pending') {
            try {
                $this->setupMidtrans();
                $status = \Midtrans\Transaction::status($sale->kode);
                if ($this->isMidtransPaid($status) && $this->midtransAmountMatches($status, (int) $sale->total)) {
                    $sale->update(['status_pembayaran' => 'settlement']);
                }
            } catch (\Exception $e) {
                Log::warning('Midtrans status check failed for sale ' . $sale->id . ': ' . $e->getMessage());
            }
        }

        $pajak = '10';
        $service = '5';

        return view('frontend.cart_finish', compact('sale', 'pajak', 'service'));
    }

    public function cartNotification(Request $request)
    {
        if (! $this->verifyMidtransSignature($request)) {
            Log::warning('Midtrans cart webhook rejected: invalid signature', [
                'order_id' => $request->input('order_id'),
                'ip' => $request->ip(),
            ]);

            return response('Invalid signature', 403);
        }

        $this->setupMidtrans();

        try {
            $notification = new \Midtrans\Notification();
        } catch (\Throwable $e) {
            Log::warning('Midtrans cart webhook failed to fetch transaction status: ' . $e->getMessage());

            return response('Invalid notification', 400);
        }

        $status = (string) ($notification->transaction_status ?? '');
        $orderId = (string) ($notification->order_id ?? '');

        if ($orderId === '') {
            return response('OK', 200);
        }

        $newStatus = match (true) {
            $this->isMidtransPaid($notification) => 'settlement',
            $status === 'pending' => 'pending',
            in_array($status, ['deny', 'cancel', 'expire'], true) => $status,
            default => null,
        };

        if ($newStatus === null) {
            return response('OK', 200);
        }

        DB::transaction(function () use ($orderId, $newStatus, $notification) {
            $sale = Sale::where('kode', $orderId)->lockForUpdate()->first();
            if (! $sale) {
                return;
            }

            if ($sale->status_pembayaran === 'settlement') {
                return;
            }

            if (in_array($sale->status_pembayaran, ['deny', 'cancel', 'expire'], true)) {
                return;
            }

            if ($newStatus === 'settlement' && ! $this->midtransAmountMatches($notification, (int) $sale->total)) {
                Log::warning('Midtrans cart webhook amount mismatch', [
                    'sale_id' => $sale->id,
                    'order_id' => $orderId,
                    'expected' => (int) $sale->total,
                    'actual' => (int) round((float) ($notification->gross_amount ?? 0)),
                ]);

                return;
            }

            if ($sale->status_pembayaran === 'pending'
                && in_array($newStatus, ['deny', 'cancel', 'expire'], true)) {
                $this->restoreSaleStock($sale);
            }

            $sale->update(['status_pembayaran' => $newStatus]);
        });

        return response('OK', 200);
    }

    private function restoreSaleStock(Sale $sale): void
    {
        foreach ($sale->daftar_item ?? [] as $item) {
            if (!isset($item['id'], $item['qty'])) {
                continue;
            }

            Menu::whereKey($item['id'])->increment('stok', (int) $item['qty']);
        }
    }
}

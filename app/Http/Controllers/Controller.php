<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Midtrans\Config as MidtransConfig;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function setupMidtrans(): void
    {
        MidtransConfig::$serverKey = config('midtrans.server_key');
        MidtransConfig::$clientKey = config('midtrans.client_key');
        MidtransConfig::$isProduction = config('midtrans.is_production');
        MidtransConfig::$isSanitized = config('midtrans.is_sanitized');
        MidtransConfig::$is3ds = config('midtrans.is_3ds');
    }

    protected function verifyMidtransSignature(Request $request): bool
    {
        $orderId = $request->input('order_id');
        $statusCode = $request->input('status_code');
        $grossAmount = $request->input('gross_amount');
        $signatureKey = $request->input('signature_key');
        $serverKey = (string) config('midtrans.server_key');

        if (
            $serverKey === ''
            || ! is_scalar($orderId) || ! is_scalar($statusCode)
            || ! is_scalar($grossAmount) || ! is_string($signatureKey)
            || $signatureKey === ''
        ) {
            return false;
        }

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        return hash_equals($expected, $signatureKey);
    }

    protected function isMidtransPaid(object $status): bool
    {
        $transactionStatus = (string) ($status->transaction_status ?? '');
        $fraudStatus = (string) ($status->fraud_status ?? 'accept');

        return $transactionStatus === 'settlement'
            || ($transactionStatus === 'capture' && $fraudStatus === 'accept');
    }

    protected function midtransAmountMatches(object $status, int $expectedAmount): bool
    {
        $actualAmount = (int) round((float) ($status->gross_amount ?? 0));

        return $actualAmount === $expectedAmount;
    }

    /**
     * Validate and apply a manual stock addition from the admin/kasir stock page.
     */
    protected function restockMenu(Request $request): Menu
    {
        $data = $request->validate([
            'menu_id' => ['required', 'exists:menu,id_menu'],
            'amount' => ['required', 'integer', 'min:1', 'max:9999'],
        ]);

        $menu = Menu::findOrFail($data['menu_id']);
        $menu->increment('stok', $data['amount']);

        return $menu;
    }
}

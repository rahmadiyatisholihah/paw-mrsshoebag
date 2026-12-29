<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\XenditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

// Menerima notifikasi pembayaran (webhook) otomatis dari server Xendit.
class XenditWebhookController extends Controller
{
    public function handle(Request $request): JsonResponse
    {
        if (! XenditService::verifyWebhookToken($request->header('x-callback-token'))) {
            Log::warning('audit.xendit_webhook_invalid_token', [
                'ip' => $request->ip(),
            ]);

            return response()->json(['message' => 'Invalid callback token.'], 401);
        }

        $payload = $request->all();
        $invoiceId = is_string($payload['id'] ?? null) ? trim($payload['id']) : '';
        $externalId = is_string($payload['external_id'] ?? null) ? trim($payload['external_id']) : '';
        $status = strtoupper((string) ($payload['status'] ?? ''));

        if ($invoiceId === '' && $externalId === '') {
            return response()->json(['status' => 'ignored', 'reason' => 'missing_identifier']);
        }

        $order = null;
        if ($invoiceId !== '') {
            $order = Order::where('xendit_invoice_id', $invoiceId)->first();
        }
        if (! $order && $externalId !== '') {
            $order = Order::where('xendit_external_id', $externalId)
                ->orWhere('code', $externalId)
                ->first();
        }

        // Untuk payload "Test and Save" di Dashboard Xendit atau order yang tidak ada, balas 200 OK agar tidak retry.
        if (! $order) {
            Log::info('audit.xendit_webhook_order_not_found', [
                'invoice_id' => $invoiceId,
                'external_id' => $externalId,
                'status' => $status,
            ]);

            return response()->json(['status' => 'ignored', 'reason' => 'order_not_found']);
        }

        if (in_array($status, ['PAID', 'SETTLED'], true)) {
            $result = XenditService::markPaidFromPayload($order, $payload);

            if ($result['status'] === 'amount_mismatch') {
                return response()->json(['status' => 'rejected', 'reason' => 'amount_mismatch'], 422);
            }

            if ($result['status'] === 'paid') {
                XenditService::notifyPaidSafely($order);
            }

            return response()->json(['status' => $result['status']]);
        }

        if ($status === 'EXPIRED') {
            if ($order->payment_status === 'belum_bayar' && $order->xendit_invoice_id === $invoiceId) {
                $order->update(['xendit_invoice_url' => null]);
            }

            return response()->json(['status' => 'expired_acknowledged']);
        }

        return response()->json(['status' => 'ignored']);
    }
}

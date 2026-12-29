<?php

use App\Models\Order;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Perbaiki pesanan Xendit yang sudah terlanjur menyimpan paid_at dalam UTC (7 jam lebih mundur dari WIB).
        Order::where('payment_method', 'xendit')
            ->whereNotNull('xendit_invoice_id')
            ->whereNotNull('paid_at')
            ->whereColumn('paid_at', '<', 'created_at')
            ->get()
            ->each(function (Order $order): void {
                $order->update([
                    'paid_at' => $order->paid_at->copy()->addHours(7),
                ]);
            });
    }

    public function down(): void
    {
        // Perbaikan data zona waktu tidak perlu di-rollback.
    }
};

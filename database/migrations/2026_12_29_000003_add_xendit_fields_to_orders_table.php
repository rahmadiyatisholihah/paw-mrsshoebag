<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'xendit_invoice_id')) {
                $table->string('xendit_invoice_id', 100)->nullable()->index()->after('payment_proof');
            }
            if (! Schema::hasColumn('orders', 'xendit_external_id')) {
                $table->string('xendit_external_id', 100)->nullable()->index()->after('xendit_invoice_id');
            }
            if (! Schema::hasColumn('orders', 'xendit_invoice_url')) {
                $table->string('xendit_invoice_url', 500)->nullable()->after('xendit_external_id');
            }
            if (! Schema::hasColumn('orders', 'xendit_invoice_amount')) {
                $table->unsignedBigInteger('xendit_invoice_amount')->nullable()->after('xendit_invoice_url');
            }
            if (! Schema::hasColumn('orders', 'xendit_payment_channel')) {
                $table->string('xendit_payment_channel', 60)->nullable()->after('xendit_invoice_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $cols = array_values(array_filter([
                'xendit_invoice_id',
                'xendit_external_id',
                'xendit_invoice_url',
                'xendit_invoice_amount',
                'xendit_payment_channel',
            ], fn (string $col) => Schema::hasColumn('orders', $col)));

            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};

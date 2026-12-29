<?php

use App\Models\Order;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Perbaiki nama barang & addon pada pesanan contoh bawaan seeder (kode MSB-YYYYMMDD-0001..0030)
        // yang sebelumnya memasangkan nama barang acak (seperti Nike/Vans) ke treatment lain (Stroller/Gordyn).
        $orders = Order::with('items')->get()->filter(
            fn (Order $order) => (bool) preg_match('/^MSB-\d{8}-00(?:0[1-9]|[12]\d|30)$/', (string) $order->code)
        );

        foreach ($orders as $order) {
            $itemsTotal = 0;
            $recalcOrder = false;

            foreach ($order->items as $idx => $item) {
                $options = DatabaseSeeder::sampleItemsForService((string) $item->service_name);
                $newItemName = $options[($order->id + $idx) % count($options)];

                $addons = is_array($item->addons) ? $item->addons : [];
                $filteredAddons = array_values(array_filter(
                    $addons,
                    fn (array $a) => ! str_starts_with((string) ($a['name'] ?? ''), 'Springbed')
                        || str_starts_with((string) $item->service_name, 'Springbed')
                ));

                $updates = [];
                if ($item->item_name !== $newItemName) {
                    $updates['item_name'] = $newItemName;
                }

                if (count($filteredAddons) !== count($addons)) {
                    $addonsTotal = (int) collect($filteredAddons)->sum('price');
                    $subtotal = (int) round(((int) $item->price + $addonsTotal) * (float) $item->qty);
                    $updates['addons'] = $filteredAddons;
                    $updates['addons_total'] = $addonsTotal;
                    $updates['subtotal'] = $subtotal;
                    $recalcOrder = true;
                    $itemsTotal += $subtotal;
                } else {
                    $itemsTotal += (int) $item->subtotal;
                }

                if ($updates !== []) {
                    $item->update($updates);
                }
            }

            $orderUpdates = [];
            if ($recalcOrder) {
                $orderUpdates['total'] = Order::calculateTotal($itemsTotal, (bool) $order->is_express, (bool) $order->on_site);
            }
            if ($order->payment_status === 'menunggu_verifikasi' && empty($order->payment_proof)) {
                $orderUpdates['payment_status'] = 'belum_bayar';
            }
            if ($order->payment_status === 'lunas' && $order->payment_method === 'qris' && empty($order->xendit_payment_channel)) {
                $orderUpdates['payment_method'] = 'xendit';
                $orderUpdates['xendit_payment_channel'] = 'QRIS';
            }

            if ($orderUpdates !== []) {
                $order->update($orderUpdates);
            }
        }
    }

    public function down(): void
    {
        // Perbaikan data seeder tidak perlu di-rollback.
    }
};

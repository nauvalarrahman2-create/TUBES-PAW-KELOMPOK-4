<?php

namespace Database\Seeders;

use App\Models\IncomingTransaction;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\Store;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $products = collect([
            ['code' => 'KS-001', 'name' => 'Kaos Black Angel Hitam', 'category' => 'Kaos', 'min_stock' => 10],
            ['code' => 'KS-002', 'name' => 'Kaos Black Angel Putih', 'category' => 'Kaos', 'min_stock' => 10],
            ['code' => 'HD-001', 'name' => 'Hoodie Skull', 'category' => 'Hoodie', 'min_stock' => 5],
            ['code' => 'JK-001', 'name' => 'Jaket Bomber', 'category' => 'Jaket', 'min_stock' => 5],
        ])->mapWithKeys(function (array $data) {
            $product = Product::updateOrCreate(['code' => $data['code']], $data);
            return [$data['code'] => $product];
        });

        $stores = collect([
            ['name' => 'Toko Bandung', 'channel' => 'offline', 'address' => 'Jl. Dago No. 1'],
            ['name' => 'Toko Jakarta', 'channel' => 'offline', 'address' => 'Jl. Sudirman No. 5'],
            ['name' => 'Shopee Official', 'channel' => 'online', 'address' => null],
        ])->mapWithKeys(function (array $data) {
            $store = Store::updateOrCreate(['name' => $data['name']], $data);
            return [$data['name'] => $store];
        });

        $vendors = collect([
            ['name' => 'CV Konveksi Jaya', 'phone' => '081234567890', 'address' => 'Bandung'],
            ['name' => 'PT Garmen Makmur', 'phone' => '082345678901', 'address' => 'Cimahi'],
        ])->mapWithKeys(function (array $data) {
            $vendor = Vendor::updateOrCreate(['name' => $data['name']], $data);
            return [$data['name'] => $vendor];
        });

        foreach ($products as $productIndex => $product) {
            foreach ($stores as $storeIndex => $store) {
                ProductStock::firstOrCreate(
                    ['product_id' => $product->id, 'store_id' => $store->id],
                    ['stock' => 20 + ($product->id * 3) + $store->id]
                );
            }
        }

        $user = User::where('email', 'storage@blackangel.com')->firstOrFail();
        $productValues = $products->values();
        $storeValues = $stores->values();
        $vendorValues = $vendors->values();
        $statuses = ['Diajukan', 'Diterima', 'Selesai', 'Dibatalkan'];

        for ($i = 1; $i <= 25; $i++) {
            IncomingTransaction::firstOrCreate(
                ['transaction_code' => 'TRX-DUMMY-' . str_pad((string) $i, 3, '0', STR_PAD_LEFT)],
                [
                    'product_id' => $productValues[($i - 1) % $productValues->count()]->id,
                    'store_id' => $storeValues[($i - 1) % $storeValues->count()]->id,
                    'vendor_id' => $vendorValues[($i - 1) % $vendorValues->count()]->id,
                    'user_id' => $user->id,
                    'quantity' => 5 + (($i * 3) % 40),
                    'transaction_date' => now()->subDays(30 - $i)->toDateString(),
                    'status' => $statuses[($i - 1) % count($statuses)],
                    'notes' => null,
                ]
            );
        }
    }
}

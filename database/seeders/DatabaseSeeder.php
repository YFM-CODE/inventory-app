<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Item;
use App\Models\StockMovement;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        $admin = User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@inventory.com',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);
        User::create([
            'name'     => 'Staff Gudang',
            'email'    => 'staff@inventory.com',
            'password' => Hash::make('staff123'),
            'role'     => 'staff',
        ]);

        // Categories (Ditambahkan 'Material' di akhir agar indeks 5 tersedia)
        $cats = collect(['Elektronik', 'Alat Tulis', 'Perabot', 'Spare Part', 'Bahan Baku', 'Material'])
            ->map(fn($name) => Category::create(['name' => $name]));

        // Items
        $items = [
            ['Laptop Asus VivoBook', 'SKU-00001', 0, 15, 0, 8500000, 10000000, 'R-A1'],
            ['Mouse Wireless',       'SKU-00002', 1, 25, 2, 85000,    120000,   'R-A2'],
            ['Keyboard Mechanical',  'SKU-00003', 1, 18, 3, 350000,   500000,   'R-A2'],
            ['Kertas HVS A4 Rim',    'SKU-00004', 2, 50, 5, 45000,    65000,    'R-B1'],
            ['Pulpen Pilot G2',      'SKU-00005', 2, 200, 20, 8000,   12000,    'R-B2'],
            ['Kursi Kerja',          'SKU-00006', 3, 10, 2, 850000,   1200000,  'R-C1'],
            ['Meja Kantor',          'SKU-00007', 3, 5, 1, 1500000,   2200000,  'R-C2'],
            ['Bearing 6205',         'SKU-00008', 4, 30, 5, 25000,    45000,    'R-D1'],
            ['V-Belt A40',           'SKU-00009', 4, 20, 3, 35000,    55000,    'R-D2'],
            ['Pasir Silika 50kg',    'SKU-00010', 5, 40, 10, 120000,  180000,   'R-E1'], // Sekarang aman merujuk ke Material (indeks 5)
        ];

        foreach ($items as [$name, $sku, $catIdx, $qty, $minStock, $buy, $sell, $rack]) {
            Item::create([
                'name'          => $name,
                'sku'           => $sku,
                'category_id'   => $cats[$catIdx]->id,
                'stock_qty'     => $qty,
                'min_stock'     => $minStock,
                'buying_price'  => $buy,
                'selling_price' => $sell,
                'rack_location' => $rack,
                'unit'          => 'pcs',
            ]);
        }

        // Sample movements
        $itemModels = Item::all();
        foreach ($itemModels->take(5) as $item) {
            for ($i = 0; $i < 3; $i++) {
                $qty = rand(5, 20);
                $stockBefore = $item->stock_qty;
                
                StockMovement::create([
                    'reference_no'     => StockMovement::generateReference(),
                    'item_id'          => $item->id,
                    'user_id'          => $admin->id,
                    'type'             => 'in',
                    'qty'              => $qty,
                    'stock_before'     => $stockBefore,
                    'stock_after'      => $stockBefore + $qty,
                    'price'            => $item->buying_price,
                    'supplier'         => 'PT Supplier ' . rand(1, 5),
                    'status'           => 'approved',
                    'approved_by'      => $admin->id,
                    'approved_at'      => now()->subDays(rand(1, 60)),
                    'transaction_date' => now()->subDays(rand(1, 60))->toDateString(),
                ]);
                $item->increment('stock_qty', $qty);
            }
        }
    }
}
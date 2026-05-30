<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Service;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat User Admin
        User::firstOrCreate(
            ['email' => 'admin@laundry.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin'
            ]
        );

        // 2. Buat User Kasir
        User::firstOrCreate(
            ['email' => 'kasir@laundry.com'],
            [
                'name' => 'Kasir Utama',
                'password' => Hash::make('password'),
                'role' => 'kasir'
            ]
        );

        // 3. Data Dummy Layanan (jika belum ada)
        $services = [
            ['name' => 'Cuci Kering Setrika', 'type' => 'kiloan', 'price' => 7000, 'estimated_days' => 2],
            ['name' => 'Cuci Kering Saja', 'type' => 'kiloan', 'price' => 5000, 'estimated_days' => 1],
            ['name' => 'Setrika Saja', 'type' => 'kiloan', 'price' => 4000, 'estimated_days' => 1],
            ['name' => 'Cuci Bedcover (Besar)', 'type' => 'satuan', 'price' => 35000, 'estimated_days' => 3],
            ['name' => 'Cuci Sepatu Sneaker', 'type' => 'satuan', 'price' => 25000, 'estimated_days' => 2],
        ];

        foreach ($services as $svc) {
            Service::firstOrCreate(['name' => $svc['name']], $svc);
        }

        // 4. Generate Puluhan Pelanggan Dummy
        // Hanya buat jika jumlah customer < 30 agar tidak duplicate terus menerus
        if (Customer::count() < 30) {
            Customer::factory(30)->create();
        }

        // 5. Generate Puluhan Transaksi Dummy beserta Detailnya
        if (Transaction::count() < 50) {
            $customers = Customer::all();
            
            // Buat 50 Transaksi
            Transaction::factory(50)->make()->each(function ($transaction) use ($customers) {
                // Assign customer acak yang sudah ada
                $transaction->customer_id = $customers->random()->id;
                $transaction->save();
                
                // Buat 1 sampai 3 detail layanan per transaksi
                $detailsCount = rand(1, 3);
                $totalAmount = 0;
                
                for ($i = 0; $i < $detailsCount; $i++) {
                    $detail = TransactionDetail::factory()->make([
                        'transaction_id' => $transaction->id
                    ]);
                    $detail->save();
                    
                    $totalAmount += $detail->subtotal;
                }
                
                // Update total_amount transaksi
                $transaction->update(['total_amount' => $totalAmount]);
            });
        }
    }
}

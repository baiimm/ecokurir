<?php
namespace Database\Seeders;

use App\Models\{Expense, Order, User};
use App\Support\Pricing;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin', 'email' => 'admin@ecokurir.test', 'password' => 'password', 'role' => 'admin']);
        $cust = User::create(['name' => 'Rina Customer', 'email' => 'customer@ecokurir.test', 'password' => 'password', 'role' => 'customer']);

        foreach ([['Budi', 7, 'bensin'], ['Sari', 4, 'listrik'], ['Andi', 2, 'bensin']] as [$n, $count, $veh]) {
            $k = User::create(['name' => "Kurir $n", 'email' => strtolower($n) . '@ecokurir.test', 'password' => 'password',
                'role' => 'courier', 'vehicle_type' => $veh]);
            for ($i = 0; $i < $count; $i++) {
                $opt = $i % 2 ? 'hemat' : 'instan';
                Order::create([
                    'customer_id' => $cust->id, 'courier_id' => $k->id, 'item' => 'Paket contoh',
                    'pickup' => 'Gubeng, Surabaya', 'destination' => 'Rungkut, Surabaya', 'option' => $opt,
                    'fee' => Pricing::fee($opt), 'pickup_slot' => $opt === 'hemat' ? now()->subHours($i * 3)->setTime(14, 0) : null,
                    'priority' => 1, 'status' => 'delivered', 'rating' => 4 + ($i % 2), 'delivered_at' => now()->subHours($i * 3),
                ]);
            }
            Expense::create(['courier_id' => $k->id, 'spent_on' => today(), 'category' => $veh === 'listrik' ? 'Charging' : 'BBM',
                'amount' => 20000, 'via' => 'cepat']);
        }

        $slot = Pricing::nextSlot();
        foreach (['Keputih', 'Wonokromo', 'Sukolilo'] as $area) {
            Order::create(['customer_id' => $cust->id, 'item' => 'Paket hemat', 'pickup' => 'Gubeng, Surabaya',
                'destination' => "$area, Surabaya", 'option' => 'hemat', 'fee' => Pricing::fee('hemat'),
                'pickup_slot' => $slot, 'priority' => 2]);
        }
        Order::create(['customer_id' => $cust->id, 'item' => 'Dokumen', 'pickup' => 'Gubeng, Surabaya',
            'destination' => 'Darmo, Surabaya', 'option' => 'instan', 'fee' => Pricing::fee('instan'), 'priority' => 2]);
    }
}

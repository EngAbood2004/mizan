<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Demo login: demo@mizan.test / password */
    public function run(): void
    {
        mt_srand(4312); // same demo data on every seed

        $user = User::updateOrCreate(
            ['email' => 'demo@mizan.test'],
            ['name' => 'Demo User', 'password' => 'password', 'monthly_limit' => 3200],
        );

        // Start clean (no foreign keys in MongoDB, so each collection is cleared).
        $user->transactions()->delete();
        $user->accounts()->delete();
        $user->categories()->delete();

        Category::seedDefaultsFor($user, translate: false);
        $cat = $user->categories()->get()->pluck('id', 'name');

        $main = $user->accounts()->create(['name' => 'Main account', 'type' => 'checking', 'opening_balance' => 2500]);
        $savings = $user->accounts()->create(['name' => 'Savings', 'type' => 'savings', 'opening_balance' => 8000]);
        $wallet = $user->accounts()->create(['name' => 'Wallet', 'type' => 'cash', 'opening_balance' => 150]);

        // [merchant, category, min, max, channel]
        $spending = [
            ['Green Basket Market', 'Groceries', 18, 140, 'card'],
            ['Corner Bakery', 'Groceries', 4, 22, 'cash'],
            ['Olive Tree Restaurant', 'Dining', 14, 75, 'card'],
            ['Daily Grind Cafe', 'Dining', 3, 12, 'cash'],
            ['City Taxi', 'Transport', 5, 28, 'cash'],
            ['Fuel Station 24', 'Transport', 25, 70, 'card'],
            ['PowerGrid Electric', 'Utilities', 45, 110, 'online'],
            ['FiberNet Internet', 'Utilities', 35, 35, 'online'],
            ['Care Pharmacy', 'Health', 8, 60, 'card'],
            ['Cinema Plaza', 'Entertainment', 9, 30, 'online'],
            ['StreamBox', 'Entertainment', 12, 12, 'online'],
            ['Urban Outfit', 'Shopping', 20, 180, 'card'],
            ['Tech Corner', 'Shopping', 15, 320, 'online'],
        ];

        $today = now()->startOfDay();
        $add = function (array $data) use ($user, $today) {
            if ($data['occurred_on']->gt($today)) {
                return; // never seed the future
            }
            $user->transactions()->create($data + ['status' => 'completed']);
        };

        for ($back = 11; $back >= 0; $back--) {
            $month = $today->copy()->startOfMonth()->subMonths($back);

            $add([
                'type' => 'income', 'amount' => 4200, 'merchant' => 'Acme Studio Payroll',
                'account_id' => $main->id, 'category_id' => $cat['Salary'],
                'channel' => 'bank_transfer', 'occurred_on' => $month->copy(),
            ]);

            if (mt_rand(1, 10) <= 6) {
                $add([
                    'type' => 'income', 'amount' => mt_rand(250, 1100), 'merchant' => 'Freelance client',
                    'account_id' => $main->id, 'category_id' => $cat['Freelance'],
                    'channel' => 'bank_transfer', 'occurred_on' => $month->copy()->addDays(mt_rand(8, 24)),
                ]);
            }

            $add([
                'type' => 'expense', 'amount' => 1100, 'merchant' => 'Harbor Apartments',
                'account_id' => $main->id, 'category_id' => $cat['Housing'],
                'channel' => 'bank_transfer', 'occurred_on' => $month->copy()->addDays(2),
            ]);

            $add([
                'type' => 'transfer', 'amount' => 400, 'merchant' => 'Monthly saving',
                'account_id' => $main->id, 'to_account_id' => $savings->id,
                'channel' => 'bank_transfer', 'occurred_on' => $month->copy()->addDays(4),
            ]);

            for ($i = 0, $n = mt_rand(14, 22); $i < $n; $i++) {
                [$merchant, $category, $min, $max, $channel] = $spending[mt_rand(0, count($spending) - 1)];
                $date = $month->copy()->addDays(mt_rand(0, $month->daysInMonth - 1));
                $roll = mt_rand(1, 100);

                $add([
                    'type' => 'expense',
                    'amount' => mt_rand($min * 100, $max * 100) / 100,
                    'merchant' => $merchant,
                    'account_id' => $channel === 'cash' ? $wallet->id : $main->id,
                    'category_id' => $cat[$category],
                    'channel' => $channel,
                    'occurred_on' => $date,
                    'status' => match (true) {
                        $roll <= 3 => 'failed',
                        $date->diffInDays($today) <= 2 && $roll <= 60 => 'pending',
                        default => 'completed',
                    },
                ]);
            }
        }
    }
}

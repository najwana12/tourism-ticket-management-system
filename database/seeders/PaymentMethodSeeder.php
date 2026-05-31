<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentMethod;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            ['name' => 'BCA Virtual Account', 'code' => 'BCA_VA', 'account_number' => '880508888888'],
            ['name' => 'Mandiri Virtual Account', 'code' => 'MANDIRI_VA', 'account_number' => '880508999999'],
            ['name' => 'BRI Virtual Account', 'code' => 'BRI_VA', 'account_number' => '880508777777'],
            ['name' => 'Gopay', 'code' => 'GOPAY', 'account_number' => '08123456789'],
            ['name' => 'OVO', 'code' => 'OVO', 'account_number' => '08123456789'],
            ['name' => 'DANA', 'code' => 'DANA', 'account_number' => '08123456789'],
        ];

        foreach ($methods as $method) {
            PaymentMethod::create($method);
        }
    }
}
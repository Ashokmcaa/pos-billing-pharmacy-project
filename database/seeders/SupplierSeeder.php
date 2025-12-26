<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run()
    {
        Supplier::create([
            'name' => 'ABC Pharma Distributors',
            'phone' => '9876543210',
            'email' => 'abc@pharma.com',
            'address' => 'No.12, Market Road, Chennai',
            'gstin' => '33AAAAA0000A1Z5',
            'opening_balance' => 0,
            'notes' => 'Preferred supplier for tablets',
        ]);

        Supplier::factory()->count(5)->create(); // if you have a factory
    }
}

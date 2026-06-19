<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@PU.test',
            'password' => Hash::make('password'),
            'phone' => '9000000001',
            'is_active' => true,
        ]);
        $admin->assignRole('admin');

        $distributor = User::create([
            'name' => 'West Zone Distributor',
            'email' => 'distributor@PU.test',
            'password' => Hash::make('password'),
            'phone' => '9000000002',
            'company_name' => 'WestZone Distribution Pvt Ltd',
            'gstin' => '27ABCDE1234F1Z5',
            'price_tier' => 'platinum',
            'territory' => 'West India',
            'credit_limit' => 1000000,
            'is_active' => true,
        ]);
        $distributor->assignRole('distributor');

        $dealer = User::create([
            'name' => 'Mumbai Hardware Dealer',
            'email' => 'dealer@PU.test',
            'password' => Hash::make('password'),
            'phone' => '9000000003',
            'company_name' => 'Mumbai Hardware & Tools',
            'gstin' => '27FGHIJ5678K1Z9',
            'price_tier' => 'gold',
            'credit_limit' => 250000,
            'credit_used' => 42000,
            'distributor_id' => $distributor->id,
            'is_active' => true,
        ]);
        $dealer->assignRole('dealer');

        $customer = User::create([
            'name' => 'Retail Customer',
            'email' => 'customer@PU.test',
            'password' => Hash::make('password'),
            'phone' => '9000000004',
            'is_active' => true,
        ]);
        $customer->assignRole('customer');

        $customer->addresses()->create([
            'label' => 'Home', 'name' => 'Retail Customer', 'phone' => '9000000004',
            'line1' => '12 MG Road', 'city' => 'Pune', 'state' => 'Maharashtra',
            'pincode' => '411001', 'country' => 'India', 'is_default' => true,
        ]);
        $dealer->addresses()->create([
            'label' => 'Warehouse', 'name' => 'Mumbai Hardware & Tools', 'phone' => '9000000003',
            'line1' => 'Unit 7, Andheri Industrial Estate', 'city' => 'Mumbai', 'state' => 'Maharashtra',
            'pincode' => '400053', 'country' => 'India', 'is_default' => true,
        ]);
    }
}

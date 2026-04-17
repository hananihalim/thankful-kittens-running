<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Announcement;
use App\Models\Customer;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create 5 announcements
        Announcement::factory()->count(5)->create();

        // Create customers
        $customer1 = Customer::create([
            'name' => 'Customer 1',
            'email' => 'c1@test.com'
        ]);

        $customer2 = Customer::create([
            'name' => 'Customer 2',
            'email' => 'c2@test.com'
        ]);

        // Mark 1st announcement as read by 1st customer
        $customer1->announcements()->attach(1, [
            'read_at' => now()
        ]);
    }
}
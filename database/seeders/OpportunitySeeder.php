<?php

namespace Database\Seeders;

use App\Models\Opportunity;
use Illuminate\Database\Seeder;

class OpportunitySeeder extends Seeder
{
    public function run(): void
    {
        // Creates a sample pneumatic actuator tracking card
        Opportunity::create([
            'title' => 'High-Pressure PLDS Valve Procurement',
            'status' => 'feed_design',
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Donation;

class DonationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Donation::factory()->count(10)->create();
        Donation::factory()
            ->count(10)
            ->create()
            ->each(function ($donation) {
                $donation->categories()->attach(
                    \App\Models\Category::inRandomOrder()->take(rand(1, 3))->pluck('id')->toArray()
                );
            });
    }
}

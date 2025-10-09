<?php

namespace Database\Seeders;

use App\Enums\QuoteStatus;
use App\Enums\ServiceType;
use App\Models\Quote;
use Illuminate\Database\Seeder;

class QuoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pending quotes
        Quote::factory()->count(5)->create([
            'status' => QuoteStatus::PENDING,
        ]);

        // Approved quotes
        Quote::factory()->count(3)->create([
            'status' => QuoteStatus::APPROVED,
            'final_price_cents' => fn() => fake()->numberBetween(5000, 50000),
        ]);

        // Rejected quotes
        Quote::factory()->count(2)->create([
            'status' => QuoteStatus::REJECTED,
            'rejection_reason' => fn() => fake()->randomElement([
                'Service area not covered at this time.',
                'Unable to accommodate the requested date.',
                'Project scope outside our expertise.',
            ]),
        ]);

        // Scheduled quotes (upcoming bookings)
        Quote::factory()->count(4)->create([
            'status' => QuoteStatus::SCHEDULED,
            'booking_date' => fn() => fake()->dateTimeBetween('now', '+1 month'),
            'final_price_cents' => fn() => fake()->numberBetween(5000, 50000),
        ]);

        // Invoiced quotes (completed)
        Quote::factory()->count(3)->create([
            'status' => QuoteStatus::INVOICED,
            'booking_date' => fn() => fake()->dateTimeBetween('-1 month', 'now'),
            'final_price_cents' => fn() => fake()->numberBetween(5000, 50000),
        ]);

        // Create some specific examples for testing
        Quote::create([
            'name' => 'John Smith',
            'email' => 'john.smith@example.com',
            'phone' => '+61 400 123 456',
            'address' => '123 Main Street, Brisbane QLD 4000',
            'service' => ServiceType::CLEANING,
            'booking_date' => now()->addDays(7)->setTime(9, 0),
            'duration' => 3.0,
            'notes' => 'Office cleaning required, includes windows and carpet.',
            'status' => QuoteStatus::SCHEDULED,
            'estimated_price_cents' => 12000,
            'final_price_cents' => 12000,
        ]);

        Quote::create([
            'name' => 'Sarah Johnson',
            'email' => 'sarah.j@example.com',
            'phone' => '+61 411 222 333',
            'address' => '456 Park Avenue, Sydney NSW 2000',
            'service' => ServiceType::MAINTENANCE,
            'booking_date' => now()->addDays(3)->setTime(14, 0),
            'duration' => 2.5,
            'notes' => 'Regular maintenance check required.',
            'status' => QuoteStatus::PENDING,
            'estimated_price_cents' => 12500,
        ]);

        Quote::create([
            'name' => 'Michael Brown',
            'email' => 'mbrown@example.com',
            'phone' => '+61 422 444 555',
            'address' => '789 Industrial Drive, Melbourne VIC 3000',
            'service' => ServiceType::INSPECTIONS,
            'booking_date' => now()->addDays(10)->setTime(10, 30),
            'duration' => 4.0,
            'notes' => 'Full property inspection needed for insurance purposes.',
            'status' => QuoteStatus::APPROVED,
            'estimated_price_cents' => 28000,
            'final_price_cents' => 30000,
        ]);
    }
}
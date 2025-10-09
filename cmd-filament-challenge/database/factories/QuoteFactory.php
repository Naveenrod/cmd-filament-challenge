<?php

namespace Database\Factories;

use App\Enums\QuoteStatus;
use App\Enums\ServiceType;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuoteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'service' => fake()->randomElement(ServiceType::cases()),
            'booking_date' => fake()->dateTimeBetween('now', '+2 months'),
            'duration' => fake()->randomFloat(1, 1, 8),
            'notes' => fake()->optional()->sentence(),
            'status' => QuoteStatus::PENDING,
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => QuoteStatus::PENDING,
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => QuoteStatus::APPROVED,
            'final_price_cents' => fake()->numberBetween(5000, 50000),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => QuoteStatus::REJECTED,
            'rejection_reason' => fake()->sentence(),
        ]);
    }

    public function scheduled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => QuoteStatus::SCHEDULED,
            'final_price_cents' => fake()->numberBetween(5000, 50000),
        ]);
    }

    public function invoiced(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => QuoteStatus::INVOICED,
            'final_price_cents' => fake()->numberBetween(5000, 50000),
        ]);
    }
}
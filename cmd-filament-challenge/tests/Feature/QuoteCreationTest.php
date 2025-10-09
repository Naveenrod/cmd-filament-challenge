<?php

use App\Enums\QuoteStatus;
use App\Enums\ServiceType;
use App\Models\Quote;

test('quote can be created with all required fields', function () {
    $quote = Quote::create([
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'phone' => '+61 400 000 000',
        'address' => '123 Test St',
        'service' => ServiceType::CLEANING,
        'booking_date' => now()->addDays(7),
        'duration' => 2.0,
    ]);
    
    expect($quote)->toBeInstanceOf(Quote::class)
        ->and($quote->status)->toBe(QuoteStatus::PENDING)
        ->and($quote->estimated_price_cents)->not->toBeNull();
});

test('quote automatically calculates estimated price on creation', function () {
    $quote = Quote::create([
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'phone' => '+61 411 000 000',
        'address' => '456 Test Ave',
        'service' => ServiceType::MAINTENANCE,
        'booking_date' => now()->addDays(5),
        'duration' => 3.0,
    ]);
    
    expect($quote->estimated_price_cents)->toBe(15000);
});

test('quote can be created with optional notes', function () {
    $quote = Quote::factory()->create([
        'notes' => 'Please call before arrival',
    ]);
    
    expect($quote->notes)->toBe('Please call before arrival');
});

test('quote can be created without notes', function () {
    $quote = Quote::factory()->create([
        'notes' => null,
    ]);
    
    expect($quote->notes)->toBeNull();
});
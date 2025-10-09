<?php

use App\Enums\ServiceType;
use App\Models\Quote;

test('cleaning service calculates correct price', function () {
    $quote = Quote::factory()->create([
        'service' => ServiceType::CLEANING,
        'duration' => 2.5,
    ]);
    
    expect($quote->estimated_price)->toBe(10000);
    expect($quote->formatted_estimated_price)->toBe('$100.00');
});

test('maintenance service calculates correct price', function () {
    $quote = Quote::factory()->create([
        'service' => ServiceType::MAINTENANCE,
        'duration' => 3.0,
    ]);
    
    expect($quote->estimated_price)->toBe(15000);
});

test('inspections service calculates correct price', function () {
    $quote = Quote::factory()->create([
        'service' => ServiceType::INSPECTIONS,
        'duration' => 4.5,
    ]);
    
    expect($quote->estimated_price)->toBe(31500);
});

test('final price can override estimated price', function () {
    $quote = Quote::factory()->create([
        'service' => ServiceType::CLEANING,
        'duration' => 2.0,
        'estimated_price_cents' => 8000,
        'final_price_cents' => 10000,
    ]);
    
    expect($quote->estimated_price)->toBe(8000)
        ->and($quote->final_price)->toBe(10000);
});

test('final price defaults to estimated when not set', function () {
    $quote = Quote::factory()->create([
        'service' => ServiceType::MAINTENANCE,
        'duration' => 2.0,
        'final_price_cents' => null,
    ]);
    
    expect($quote->final_price)->toBe($quote->estimated_price);
});
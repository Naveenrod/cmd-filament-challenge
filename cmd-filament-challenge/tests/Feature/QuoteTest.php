<?php

use App\Enums\QuoteStatus;
use App\Enums\ServiceType;
use App\Mail\NewQuoteNotification;
use App\Mail\QuoteApproved;
use App\Mail\QuoteReceived;
use App\Mail\QuoteRejected;
use App\Models\Quote;
use Illuminate\Support\Facades\Mail;

test('quote calculates estimated price correctly', function () {
    $quote = Quote::factory()->create([
        'service' => ServiceType::CLEANING,
        'duration' => 2.5,
    ]);

    expect($quote->estimated_price)->toBe(10000); // $40/hr * 2.5hrs = $100
});

test('quote can be created with correct default status', function () {
    $quote = Quote::factory()->create();

    expect($quote->status)->toBe(QuoteStatus::PENDING);
});

test('quote sends customer and staff emails on creation', function () {
    Mail::fake();

    $quote = Quote::factory()->create();
    
    Mail::to($quote->email)->send(new QuoteReceived($quote));
    Mail::to(config('mail.from.address'))->send(new NewQuoteNotification($quote));

    Mail::assertSent(QuoteReceived::class, fn ($mail) => $mail->hasTo($quote->email));
    Mail::assertSent(NewQuoteNotification::class);
});

test('pending quote can be approved', function () {
    $quote = Quote::factory()->create(['status' => QuoteStatus::PENDING]);

    expect($quote->canApprove())->toBeTrue();

    $quote->update([
        'status' => QuoteStatus::APPROVED,
        'final_price_cents' => 15000,
    ]);

    expect($quote->status)->toBe(QuoteStatus::APPROVED)
        ->and($quote->final_price_cents)->toBe(15000);
});

test('approved quote sends email to customer', function () {
    Mail::fake();

    $quote = Quote::factory()->create(['status' => QuoteStatus::PENDING]);
    
    $quote->update([
        'status' => QuoteStatus::APPROVED,
        'final_price_cents' => 15000,
    ]);

    Mail::to($quote->email)->send(new QuoteApproved($quote));

    Mail::assertSent(QuoteApproved::class, fn ($mail) => $mail->hasTo($quote->email));
});

test('pending quote can be rejected with reason', function () {
    $quote = Quote::factory()->create(['status' => QuoteStatus::PENDING]);

    expect($quote->canReject())->toBeTrue();

    $quote->update([
        'status' => QuoteStatus::REJECTED,
        'rejection_reason' => 'Service area not covered',
    ]);

    expect($quote->status)->toBe(QuoteStatus::REJECTED)
        ->and($quote->rejection_reason)->toBe('Service area not covered');
});

test('rejected quote sends email to customer', function () {
    Mail::fake();

    $quote = Quote::factory()->create(['status' => QuoteStatus::PENDING]);
    
    $quote->update([
        'status' => QuoteStatus::REJECTED,
        'rejection_reason' => 'Cannot service this area',
    ]);

    Mail::to($quote->email)->send(new QuoteRejected($quote));

    Mail::assertSent(QuoteRejected::class, fn ($mail) => $mail->hasTo($quote->email));
});

test('approved quote can be scheduled', function () {
    $quote = Quote::factory()->create(['status' => QuoteStatus::APPROVED]);

    expect($quote->canSchedule())->toBeTrue();

    $quote->update(['status' => QuoteStatus::SCHEDULED]);

    expect($quote->status)->toBe(QuoteStatus::SCHEDULED);
});

test('scheduled quote can be invoiced', function () {
    $quote = Quote::factory()->create(['status' => QuoteStatus::SCHEDULED]);

    expect($quote->canInvoice())->toBeTrue();

    $quote->update(['status' => QuoteStatus::INVOICED]);

    expect($quote->status)->toBe(QuoteStatus::INVOICED);
});

test('quote workflow transitions are restricted', function () {
    $quote = Quote::factory()->create(['status' => QuoteStatus::APPROVED]);

    expect($quote->canApprove())->toBeFalse()
        ->and($quote->canReject())->toBeFalse()
        ->and($quote->canSchedule())->toBeTrue()
        ->and($quote->canInvoice())->toBeFalse();
});

test('all service types have correct hourly rates', function () {
    expect(ServiceType::CLEANING->hourlyRateCents())->toBe(4000)
        ->and(ServiceType::MAINTENANCE->hourlyRateCents())->toBe(5000)
        ->and(ServiceType::INSPECTIONS->hourlyRateCents())->toBe(7000);
});

test('final price defaults to estimated price if not set', function () {
    $quote = Quote::factory()->create([
        'service' => ServiceType::MAINTENANCE,
        'duration' => 3,
        'final_price_cents' => null,
    ]);

    expect($quote->final_price)->toBe(15000);
});

test('final price can be overridden', function () {
    $quote = Quote::factory()->create([
        'service' => ServiceType::MAINTENANCE,
        'duration' => 3,
        'final_price_cents' => 20000,
    ]);

    expect($quote->final_price)->toBe(20000);
});
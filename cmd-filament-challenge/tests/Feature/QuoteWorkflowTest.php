<?php

use App\Enums\QuoteStatus;
use App\Models\Quote;

test('quote workflow follows correct progression', function () {
    $quote = Quote::factory()->create(['status' => QuoteStatus::PENDING]);
    
    expect($quote->canApprove())->toBeTrue()
        ->and($quote->canReject())->toBeTrue()
        ->and($quote->canSchedule())->toBeFalse()
        ->and($quote->canInvoice())->toBeFalse();
    
    $quote->update(['status' => QuoteStatus::APPROVED, 'final_price_cents' => 15000]);
    
    expect($quote->canApprove())->toBeFalse()
        ->and($quote->canReject())->toBeFalse()
        ->and($quote->canSchedule())->toBeTrue()
        ->and($quote->canInvoice())->toBeFalse();
    
    $quote->update(['status' => QuoteStatus::SCHEDULED]);
    
    expect($quote->canSchedule())->toBeFalse()
        ->and($quote->canInvoice())->toBeTrue();
    
    $quote->update(['status' => QuoteStatus::INVOICED]);
    
    expect($quote->canInvoice())->toBeFalse();
});

test('rejected quotes cannot be scheduled or invoiced', function () {
    $quote = Quote::factory()->create([
        'status' => QuoteStatus::REJECTED,
        'rejection_reason' => 'Not available',
    ]);
    
    expect($quote->canSchedule())->toBeFalse()
        ->and($quote->canInvoice())->toBeFalse()
        ->and($quote->canApprove())->toBeFalse();
});
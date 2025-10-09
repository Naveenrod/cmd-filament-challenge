<?php

use App\Enums\QuoteStatus;

test('all quote statuses have correct labels', function () {
    expect(QuoteStatus::PENDING->label())->toBe('Pending')
        ->and(QuoteStatus::APPROVED->label())->toBe('Approved')
        ->and(QuoteStatus::REJECTED->label())->toBe('Rejected')
        ->and(QuoteStatus::SCHEDULED->label())->toBe('Scheduled')
        ->and(QuoteStatus::INVOICED->label())->toBe('Invoiced');
});

test('all quote statuses have correct colors', function () {
    expect(QuoteStatus::PENDING->color())->toBe('gray')
        ->and(QuoteStatus::APPROVED->color())->toBe('success')
        ->and(QuoteStatus::REJECTED->color())->toBe('danger')
        ->and(QuoteStatus::SCHEDULED->color())->toBe('info')
        ->and(QuoteStatus::INVOICED->color())->toBe('primary');
});

test('quote status enum values match expected strings', function () {
    expect(QuoteStatus::PENDING->value)->toBe('pending')
        ->and(QuoteStatus::APPROVED->value)->toBe('approved')
        ->and(QuoteStatus::REJECTED->value)->toBe('rejected')
        ->and(QuoteStatus::SCHEDULED->value)->toBe('scheduled')
        ->and(QuoteStatus::INVOICED->value)->toBe('invoiced');
});
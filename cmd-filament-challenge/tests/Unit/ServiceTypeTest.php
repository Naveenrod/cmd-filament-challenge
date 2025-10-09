<?php

use App\Enums\ServiceType;

test('all service types have correct labels', function () {
    expect(ServiceType::CLEANING->label())->toBe('Cleaning')
        ->and(ServiceType::MAINTENANCE->label())->toBe('Maintenance')
        ->and(ServiceType::INSPECTIONS->label())->toBe('Inspections');
});

test('all service types have correct hourly rates', function () {
    expect(ServiceType::CLEANING->hourlyRateCents())->toBe(4000)
        ->and(ServiceType::MAINTENANCE->hourlyRateCents())->toBe(5000)
        ->and(ServiceType::INSPECTIONS->hourlyRateCents())->toBe(7000);
});

test('service type enum values match expected strings', function () {
    expect(ServiceType::CLEANING->value)->toBe('cleaning')
        ->and(ServiceType::MAINTENANCE->value)->toBe('maintenance')
        ->and(ServiceType::INSPECTIONS->value)->toBe('inspections');
});
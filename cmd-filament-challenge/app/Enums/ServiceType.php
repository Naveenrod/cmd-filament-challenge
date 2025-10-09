<?php 
namespace App\Enums;

enum ServiceType: string
{
    case CLEANING = 'cleaning';
    case MAINTENANCE = 'maintenance';
    case INSPECTIONS = 'inspections';
    
    public function label(): string
    {
        return match($this) {
            self::CLEANING => 'Cleaning',
            self::MAINTENANCE => 'Maintenance',
            self::INSPECTIONS => 'Inspections',
        };
    }
    
    public function hourlyRateCents(): int
    {
        return match($this) {
            self::CLEANING => 4000,
            self::MAINTENANCE => 5000,
            self::INSPECTIONS => 7000,
        };
    }
}

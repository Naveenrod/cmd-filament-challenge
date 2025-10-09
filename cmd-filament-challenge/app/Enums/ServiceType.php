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
            self::CLEANING => 40,
            self::MAINTENANCE => 50,
            self::INSPECTIONS => 70,
        };
    }
}

<?php

namespace App\Enums;

enum QuoteStatus: string
{
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
    case SCHEDULED = 'scheduled';
    case INVOICED = 'invoiced';
    
    public function label(): string
    {
        return match($this) {
            self::PENDING => 'Pending',
            self::APPROVED => 'Approved',
            self::REJECTED => 'Rejected',
            self::SCHEDULED => 'Scheduled',
            self::INVOICED => 'Invoiced',
        };
    }
    
    public function color(): string
    {
        return match($this) {
            self::PENDING => 'gray',
            self::APPROVED => 'success',
            self::REJECTED => 'danger',
            self::SCHEDULED => 'info',
            self::INVOICED => 'primary',
        };
    }
}
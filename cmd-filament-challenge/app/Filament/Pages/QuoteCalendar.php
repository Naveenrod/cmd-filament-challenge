<?php

namespace App\Filament\Pages;

use App\Enums\QuoteStatus;
use App\Models\Quote;
use Filament\Pages\Page;
use Illuminate\Support\Collection;

class QuoteCalendar extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-calendar';
    protected static string $view = 'filament.pages.quote-calendar';
    protected static ?string $navigationGroup = 'Management';
    protected static ?int $navigationSort = 2;
    protected static ?string $title = 'Quote Calendar';

    public function getScheduledQuotes(): Collection
    {
        return Quote::where('status', QuoteStatus::SCHEDULED)
            ->orderBy('booking_date')
            ->get()
            ->groupBy(fn ($quote) => $quote->booking_date->format('Y-m-d'));
    }
}
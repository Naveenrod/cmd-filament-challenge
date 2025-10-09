<?php

namespace App\Livewire;

use App\Enums\ServiceType;
use App\Enums\QuoteStatus;
use App\Mail\NewQuoteNotification;
use App\Mail\QuoteReceived;
use App\Models\Quote;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class QuoteRequestForm extends Component implements HasForms
{
    use InteractsWithForms;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Request a Quote')
                    ->description('Fill out the form below and we\'ll get back to you shortly.')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Full Name')
                            ->required()
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('email')
                            ->label('Email Address')
                            ->email()
                            ->required()
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('phone')
                            ->label('Phone Number')
                            ->tel()
                            ->required()
                            ->maxLength(255),
                        
                        Forms\Components\Textarea::make('address')
                            ->label('Service Address')
                            ->required()
                            ->rows(2)
                            ->columnSpanFull(),
                        
                        Forms\Components\Select::make('service')
                            ->label('Service Type')
                            ->options(collect(ServiceType::cases())->mapWithKeys(
                                fn ($case) => [$case->value => $case->label()]
                            ))
                            ->required()
                            ->native(false),
                        
                        Forms\Components\DateTimePicker::make('booking_date')
                            ->label('Preferred Date & Time')
                            ->required()
                            ->seconds(false)
                            ->timezone('UTC')
                            ->displayFormat('Y-m-d H:i')
                            ->minDate(now()),
                        
                        Forms\Components\TextInput::make('duration')
                            ->label('Estimated Duration')
                            ->numeric()
                            ->required()
                            ->suffix('hours')
                            ->minValue(0.5)
                            ->step(0.5)
                            ->default(2),
                        
                        Forms\Components\Textarea::make('notes')
                            ->label('Additional Notes (Optional)')
                            ->rows(4)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $validated = $this->form->getState();
        $validated['status'] = QuoteStatus::PENDING;

        $quote = Quote::create($validated);

        try {
            Mail::to($quote->email)->send(new QuoteReceived($quote));
            Mail::to(config('mail.from.address'))->send(new NewQuoteNotification($quote));
        } catch (\Exception $e) {
            logger()->error('Failed to send quote emails: ' . $e->getMessage());
        }

        Notification::make()
            ->title('Quote request submitted!')
            ->success()
            ->body('We\'ve received your request and will get back to you shortly.')
            ->duration(5000)
            ->send();

        $this->form->fill();
    }

    public function render(): View
    {
        return view('livewire.quote-request-form')
            ->layout('components.layouts.app');
    }
}
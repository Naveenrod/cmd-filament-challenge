<?php

namespace App\Filament\Resources;

use App\Enums\QuoteStatus;
use App\Enums\ServiceType;
use App\Filament\Resources\QuoteResource\Pages;
use App\Mail\QuoteApproved;
use App\Mail\QuoteRejected;
use App\Models\Quote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Mail;

class QuoteResource extends Resource
{
    protected static ?string $model = Quote::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Customer Information')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('phone')
                            ->tel()
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('address')
                            ->required()
                            ->rows(2),
                    ])->columns(2),
                
                Forms\Components\Section::make('Service Details')
                    ->schema([
                        Forms\Components\Select::make('service')
                            ->options(ServiceType::class)
                            ->required()
                            ->live(),
                        Forms\Components\DateTimePicker::make('booking_date')
                            ->required()
                            ->seconds(false)
                            ->timezone('UTC')
                            ->displayFormat('Y-m-d H:i'),
                        Forms\Components\TextInput::make('duration')
                            ->numeric()
                            ->required()
                            ->suffix('hours')
                            ->minValue(0.5)
                            ->step(0.5),
                        Forms\Components\Textarea::make('notes')
                            ->rows(3),
                    ])->columns(2),
                
                Forms\Components\Section::make('Status & Pricing')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->options(QuoteStatus::class)
                            ->required()
                            ->disabled(),
                        Forms\Components\TextInput::make('estimated_price_cents')
                            ->numeric()
                            ->prefix('$')
                            ->formatStateUsing(fn ($state) => $state ? $state / 100 : null)
                            ->dehydrateStateUsing(fn ($state) => $state ? $state * 100 : null)
                            ->disabled()
                            ->helperText('Automatically calculated'),
                        Forms\Components\TextInput::make('final_price_cents')
                            ->numeric()
                            ->prefix('$')
                            ->formatStateUsing(fn ($state) => $state ? $state / 100 : null)
                            ->dehydrateStateUsing(fn ($state) => $state ? $state * 100 : null)
                            ->helperText('Override if needed'),
                        Forms\Components\Textarea::make('rejection_reason')
                            ->rows(3)
                            ->visible(fn ($record) => $record?->status === QuoteStatus::REJECTED),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('service')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('booking_date')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->timezone('UTC'),
                Tables\Columns\TextColumn::make('duration')
                    ->suffix(' hrs')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('formatted_estimated_price')
                    ->label('Est. Price'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(QuoteStatus::class)
                    ->multiple(),
                Tables\Filters\SelectFilter::make('service')
                    ->options(ServiceType::class)
                    ->multiple(),
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('created_from'),
                        Forms\Components\DatePicker::make('created_until'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['created_from'], fn ($q, $date) => $q->whereDate('created_at', '>=', $date))
                            ->when($data['created_until'], fn ($q, $date) => $q->whereDate('created_at', '<=', $date));
                    }),
                Tables\Filters\Filter::make('booking_date')
                    ->form([
                        Forms\Components\DatePicker::make('booking_from'),
                        Forms\Components\DatePicker::make('booking_until'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['booking_from'], fn ($q, $date) => $q->whereDate('booking_date', '>=', $date))
                            ->when($data['booking_until'], fn ($q, $date) => $q->whereDate('booking_date', '<=', $date));
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Quote $record) => $record->canApprove())
                    ->form([
                        Forms\Components\TextInput::make('final_price')
                            ->label('Final Price')
                            ->numeric()
                            ->prefix('$')
                            ->helperText(fn (Quote $record) => "Estimated: {$record->formatted_estimated_price}")
                            ->default(fn (Quote $record) => $record->estimated_price / 100),
                    ])
                    ->action(function (Quote $record, array $data) {
                        $record->update([
                            'status' => QuoteStatus::APPROVED,
                            'final_price_cents' => $data['final_price'] * 100,
                        ]);
                        Mail::to($record->email)->send(new QuoteApproved($record));
                    }),
                Tables\Actions\Action::make('reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Quote $record) => $record->canReject())
                    ->form([
                        Forms\Components\Textarea::make('rejection_reason')
                            ->required()
                            ->rows(3),
                    ])
                    ->action(function (Quote $record, array $data) {
                        $record->update([
                            'status' => QuoteStatus::REJECTED,
                            'rejection_reason' => $data['rejection_reason'],
                        ]);
                        Mail::to($record->email)->send(new QuoteRejected($record));
                    }),
                Tables\Actions\Action::make('schedule')
                    ->icon('heroicon-o-calendar')
                    ->color('info')
                    ->visible(fn (Quote $record) => $record->canSchedule())
                    ->requiresConfirmation()
                    ->action(fn (Quote $record) => $record->update(['status' => QuoteStatus::SCHEDULED])),
                Tables\Actions\Action::make('invoice')
                    ->icon('heroicon-o-document-check')
                    ->color('primary')
                    ->visible(fn (Quote $record) => $record->canInvoice())
                    ->requiresConfirmation()
                    ->action(fn (Quote $record) => $record->update(['status' => QuoteStatus::INVOICED])),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuotes::route('/'),
            'create' => Pages\CreateQuote::route('/create'),
            'view' => Pages\ViewQuote::route('/{record}'),
            'edit' => Pages\EditQuote::route('/{record}/edit'),
        ];
    }
}
<?php

namespace App\Filament\Resources\Discounts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class DiscountForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->required()
                    ->maxLength(50)
                    ->unique(ignoreRecord: true),
                Select::make('type')
                    ->options([
                        'percentage' => 'Percentage (%)',
                        'fixed' => 'Fixed Amount (₹)',
                    ])
                    ->required()
                    ->default('percentage')
                    ->live(),
                TextInput::make('value')
                    ->label(fn (Get $get): string => $get('type') === 'fixed' ? 'Discount Amount' : 'Discount Percentage')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(fn (Get $get): ?int => $get('type') === 'percentage' ? 100 : null)
                    ->prefix(fn (Get $get): ?string => $get('type') === 'fixed' ? '₹' : null)
                    ->suffix(fn (Get $get): ?string => $get('type') === 'percentage' ? '%' : null)
                    ->helperText(fn (Get $get): string => $get('type') === 'fixed'
                        ? 'Flat amount deducted from the order subtotal.'
                        : 'Percentage (0–100%) deducted from the order subtotal.'),
                TextInput::make('min_order_amount')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->prefix('₹')
                    ->default(0.0),
                TextInput::make('usage_limit')
                    ->numeric()
                    ->minValue(1),
                TextInput::make('times_used')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->default(0),
                DateTimePicker::make('starts_at'),
                DateTimePicker::make('expires_at'),
                Toggle::make('is_active')
                    ->required()
                    ->default(true),
            ]);
    }
}

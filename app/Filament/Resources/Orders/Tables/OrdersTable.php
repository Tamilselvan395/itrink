<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Models\Order;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')
                    ->label('Order')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold'),
                TextColumn::make('placed_at')
                    ->label('Date')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
                TextColumn::make('customer_name')
                    ->label('Customer')
                    ->description(fn (Order $record): string => $record->customer_phone ?? '')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('payment_status')
                    ->label('Payment')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->description(fn (Order $record): string => strtoupper((string) $record->payment_method))
                    ->color(fn (string $state): string => match ($state) {
                        'paid'     => 'success',
                        'pending'  => 'warning',
                        'failed'   => 'danger',
                        'refunded' => 'info',
                        default    => 'gray',
                    }),
                TextColumn::make('status')
                    ->label('Fulfillment')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        'pending'                 => 'warning',
                        'confirmed', 'processing' => 'info',
                        'shipped'                 => 'primary',
                        'delivered'               => 'success',
                        'cancelled', 'refunded'   => 'danger',
                        default                   => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('items_count')
                    ->label('Items')
                    ->counts('items')
                    ->formatStateUsing(fn (int $state): string => $state . ' ' . str('item')->plural($state)),
                TextColumn::make('total_amount')
                    ->label('Total')
                    ->formatStateUsing(fn ($state): string => '₹' . number_format((float) $state, 2))
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('tracking_number')
                    ->label('Tracking')
                    ->searchable()
                    ->copyable()
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('traffic_source')
                    ->label('Source')
                    ->badge()
                    ->default('Direct')
                    ->color(fn (?string $state): string => match ($state) {
                        'Google Ads' => 'info',
                        'Meta Ads' => 'primary',
                        'YouTube' => 'danger',
                        'ChatGPT' => 'success',
                        'Google Organic', 'Bing Organic' => 'success',
                        'Referral' => 'warning',
                        default => 'gray',
                    })
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Fulfillment Status')
                    ->options([
                        'pending'    => 'Pending',
                        'confirmed'  => 'Confirmed',
                        'processing' => 'Processing',
                        'shipped'    => 'Shipped',
                        'delivered'  => 'Delivered',
                        'cancelled'  => 'Cancelled',
                        'refunded'   => 'Refunded',
                    ]),
                SelectFilter::make('payment_status')
                    ->label('Payment Status')
                    ->options([
                        'pending'  => 'Pending',
                        'paid'     => 'Paid',
                        'failed'   => 'Failed',
                        'refunded' => 'Refunded',
                    ]),
                SelectFilter::make('payment_method')
                    ->label('Payment Method')
                    ->options([
                        'razorpay' => 'Razorpay (Online)',
                        'cod'      => 'Cash on Delivery',
                    ]),
                SelectFilter::make('traffic_source')
                    ->label('Traffic Source')
                    ->options([
                        'Direct' => 'Direct',
                        'Google Ads' => 'Google Ads',
                        'Meta Ads' => 'Meta Ads',
                        'YouTube' => 'YouTube',
                        'ChatGPT' => 'ChatGPT',
                        'Google Organic' => 'Google Organic',
                        'Bing Organic' => 'Bing Organic',
                        'Referral' => 'Referral',
                    ]),
            ])
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->orderByDesc('placed_at')->orderByDesc('id'))
            ->defaultSort('placed_at', 'desc')
            ->recordActions([
                Action::make('invoice')
                    ->label('Invoice')
                    ->icon(Heroicon::OutlinedDocumentArrowDown)
                    ->url(fn (Order $record): string => route('admin.orders.invoice', $record))
                    ->openUrlInNewTab(),
                EditAction::make()->label('Manage'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

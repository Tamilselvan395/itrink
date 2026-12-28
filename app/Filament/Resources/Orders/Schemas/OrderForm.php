<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Discount;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ViewField;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                // Left 2 columns: POS Line Items (on create) OR Order Summary (on edit), Fulfillment, Address, Timeline
                Group::make()
                    ->columnSpan(['lg' => 2])
                    ->schema([
                        Section::make('Order Summary')
                            ->visible(fn ($record): bool => $record !== null)
                            ->schema([
                                ViewField::make('order_items_summary')
                                    ->hiddenLabel()
                                    ->view('filament.components.order-items-summary')
                                    ->dehydrated(false),
                            ]),

                        // POS Product & Variant Builder (Create / Phone Order mode)
                        Section::make('POS Order Items')
                            ->description('Select products and pack sizes (250g, 500g, 1kg) for this phone / POS order.')
                            ->visible(fn ($record): bool => $record === null)
                            ->schema([
                                Repeater::make('pos_items')
                                    ->hiddenLabel()
                                    ->defaultItems(1)
                                    ->minItems(1)
                                    ->addActionLabel('+ Add Product / Variant')
                                    ->columns(12)
                                    ->live()
                                    ->schema([
                                        Select::make('product_id')
                                            ->label('Product')
                                            ->options(fn (): array => Product::active()->orderBy('name')->pluck('name', 'id')->all())
                                            ->searchable()
                                            ->preload()
                                            ->required()
                                            ->live()
                                            ->afterStateUpdated(function ($state, Set $set): void {
                                                $set('product_variant_id', null);
                                                if (! $state) {
                                                    $set('unit_price', 0);

                                                    return;
                                                }
                                                $product = Product::with('variants')->find($state);
                                                if (! $product) {
                                                    return;
                                                }
                                                $defaultVariant = $product->variants->where('is_active', true)->firstWhere('is_default', true)
                                                    ?? $product->variants->where('is_active', true)->first();

                                                if ($defaultVariant) {
                                                    $set('product_variant_id', $defaultVariant->id);
                                                    $set('unit_price', (float) $defaultVariant->price);
                                                } else {
                                                    $set('unit_price', (float) $product->price);
                                                }
                                            })
                                            ->columnSpan(['default' => 12, 'md' => 7]),

                                        Select::make('product_variant_id')
                                            ->label('Pack Size / Variant')
                                            ->native(false)
                                            ->options(function (Get $get): array {
                                                $productId = $get('product_id');
                                                if (! $productId) {
                                                    return [];
                                                }

                                                return ProductVariant::where('product_id', $productId)
                                                    ->where('is_active', true)
                                                    ->orderBy('sort_order')
                                                    ->get()
                                                    ->mapWithKeys(fn (ProductVariant $v): array => [
                                                        $v->id => $v->name . ' — ₹' . number_format((float) $v->price, 0),
                                                    ])
                                                    ->all();
                                            })
                                            ->placeholder('Standard / Default')
                                            ->live()
                                            ->afterStateUpdated(function ($state, Get $get, Set $set): void {
                                                if ($state) {
                                                    $variant = ProductVariant::find($state);
                                                    if ($variant) {
                                                        $set('unit_price', (float) $variant->price);
                                                    }

                                                    return;
                                                }

                                                $product = Product::find($get('product_id'));
                                                if ($product) {
                                                    $set('unit_price', (float) $product->price);
                                                }
                                            })
                                            ->columnSpan(['default' => 12, 'md' => 5]),

                                        TextInput::make('quantity')
                                            ->label('Quantity')
                                            ->numeric()
                                            ->default(1)
                                            ->minValue(1)
                                            ->maxValue(500)
                                            ->required()
                                            ->live(onBlur: true)
                                            ->columnSpan(['default' => 4, 'md' => 4]),

                                        TextInput::make('unit_price')
                                            ->label('Unit Price')
                                            ->numeric()
                                            ->prefix('₹')
                                            ->minValue(0)
                                            ->required()
                                            ->live(onBlur: true)
                                            ->columnSpan(['default' => 4, 'md' => 4]),

                                        Placeholder::make('line_total')
                                            ->label('Line Total')
                                            ->content(function (Get $get): HtmlString {
                                                $qty = max(0, (int) ($get('quantity') ?? 0));
                                                $price = max(0, (float) ($get('unit_price') ?? 0));

                                                return new HtmlString(
                                                    '<div style="padding: 8px 12px; border-radius: 8px; border: 1px solid rgba(161,161,170,0.2); background: rgba(255,255,255,0.03); font-weight: 700; font-size: 14px; white-space: nowrap; color: #a3e635;">'
                                                    . '₹' . number_format($qty * $price, 2)
                                                    . '</div>'
                                                );
                                            })
                                            ->columnSpan(['default' => 4, 'md' => 4]),
                                    ]),
                            ]),

                        // POS Totals, Discount & Shipping (Create mode)
                        Section::make('Discount, Shipping & Totals')
                            ->visible(fn ($record): bool => $record === null)
                            ->columns(3)
                            ->schema([
                                Select::make('discount_code')
                                    ->label('Discount Coupon')
                                    ->native(false)
                                    ->searchable()
                                    ->placeholder('None / Manual Discount')
                                    ->options(fn (): array => Discount::active()
                                        ->orderBy('code')
                                        ->get()
                                        ->mapWithKeys(fn (Discount $d): array => [
                                            $d->code => $d->code . ' (' . ($d->type === 'percentage' ? rtrim(rtrim((string) $d->value, '0'), '.') . '% OFF' : '₹' . number_format((float) $d->value, 0) . ' OFF') . ')',
                                        ])
                                        ->all())
                                    ->live()
                                    ->afterStateUpdated(function ($state, Get $get, Set $set): void {
                                        if (! $state) {
                                            $set('discount_amount', 0);

                                            return;
                                        }

                                        $subtotal = 0.0;
                                        foreach ($get('pos_items') ?? [] as $row) {
                                            $subtotal += max(0, (int) ($row['quantity'] ?? 0)) * max(0, (float) ($row['unit_price'] ?? 0));
                                        }

                                        $discount = Discount::where('code', $state)->first();
                                        if ($discount && $discount->isValidForAmount($subtotal)) {
                                            $set('discount_amount', $discount->calculateDiscount($subtotal));
                                        } else {
                                            $set('discount_amount', 0);
                                        }
                                    }),
                                TextInput::make('discount_amount')
                                    ->label('Discount Amount')
                                    ->numeric()
                                    ->prefix('₹')
                                    ->default(0)
                                    ->minValue(0)
                                    ->live(onBlur: true),
                                TextInput::make('shipping_fee')
                                    ->label('Shipping Fee')
                                    ->numeric()
                                    ->prefix('₹')
                                    ->default(0)
                                    ->minValue(0)
                                    ->live(onBlur: true),
                                Placeholder::make('pos_live_summary')
                                    ->hiddenLabel()
                                    ->columnSpanFull()
                                    ->content(function (Get $get): HtmlString {
                                        $items = $get('pos_items') ?? [];
                                        $subtotal = 0.0;
                                        $totalQty = 0;
                                        foreach ($items as $row) {
                                            $q = max(0, (int) ($row['quantity'] ?? 0));
                                            $p = max(0, (float) ($row['unit_price'] ?? 0));
                                            $subtotal += $q * $p;
                                            $totalQty += $q;
                                        }
                                        $discount = max(0.0, (float) ($get('discount_amount') ?? 0));
                                        $shipping = max(0.0, (float) ($get('shipping_fee') ?? 0));
                                        $grandTotal = max(0.0, $subtotal - $discount + $shipping);

                                        return new HtmlString(
                                            '<div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;padding:12px 16px;border-radius:10px;border:1px solid rgba(161,161,170,0.2);background:rgba(83,131,17,0.08);font-size:13px;">'
                                            . '<div>Items: <strong>' . $totalQty . '</strong> &bull; Subtotal: <strong>₹' . number_format($subtotal, 2) . '</strong> &bull; Discount: <strong>-₹' . number_format($discount, 2) . '</strong> &bull; Shipping: <strong>₹' . number_format($shipping, 2) . '</strong></div>'
                                            . '<div style="font-size:16px;font-weight:800;color:#84cc16;">Grand Total: ₹' . number_format($grandTotal, 2) . '</div>'
                                            . '</div>'
                                        );
                                    }),
                            ]),

                        // Delivery Address (Create mode)
                        Section::make('Delivery Address')
                            ->visible(fn ($record): bool => $record === null)
                            ->columns(3)
                            ->schema([
                                TextInput::make('shipping_street')
                                    ->label('Street Address')
                                    ->placeholder('House/Flat No., Building, Street')
                                    ->required()
                                    ->columnSpan(2),
                                TextInput::make('shipping_apartment')
                                    ->label('Landmark / Suite')
                                    ->placeholder('Optional')
                                    ->columnSpan(1),
                                TextInput::make('shipping_city')
                                    ->label('City')
                                    ->required(),
                                TextInput::make('shipping_state')
                                    ->label('State')
                                    ->default('Tamil Nadu')
                                    ->required(),
                                TextInput::make('shipping_postal_code')
                                    ->label('PIN Code')
                                    ->required(),
                            ]),

                        Section::make('Fulfillment & Tracking')
                            ->columns(3)
                            ->schema([
                                Select::make('status')
                                    ->label('Fulfillment Status')
                                    ->required()
                                    ->options([
                                        'pending'    => 'Pending',
                                        'confirmed'  => 'Confirmed',
                                        'processing' => 'Processing',
                                        'shipped'    => 'Shipped',
                                        'delivered'  => 'Delivered',
                                        'cancelled'  => 'Cancelled',
                                        'refunded'   => 'Refunded',
                                    ])
                                    ->default(fn ($record): string => $record === null ? 'confirmed' : 'pending'),
                                TextInput::make('shipping_courier')
                                    ->label('Courier Partner')
                                    ->placeholder('e.g., DTDC, Delhivery, BlueDart'),
                                TextInput::make('tracking_number')
                                    ->label('Tracking Number')
                                    ->placeholder('Enter AWB / tracking ID'),
                            ]),

                        Section::make('Timeline')
                            ->schema([
                                ViewField::make('order_timeline')
                                    ->hiddenLabel()
                                    ->view('filament.components.order-timeline')
                                    ->visible(fn ($record): bool => $record !== null)
                                    ->dehydrated(false),
                                Group::make()
                                    ->columns(2)
                                    ->schema([
                                        Textarea::make('customer_notes')
                                            ->disabled(fn ($record): bool => $record !== null)
                                            ->rows(2)
                                            ->label('Customer Delivery Notes'),
                                        Textarea::make('admin_notes')
                                            ->rows(2)
                                            ->label('Internal Staff Notes'),
                                    ]),
                            ]),
                    ]),

                // Right 1 column: Payment, Order Info, Customer, Shipping Address, Conversion
                Group::make()
                    ->columnSpan(['lg' => 1])
                    ->schema([
                        Section::make('Order & Payment')
                            ->collapsed(fn ($record): bool => $record?->payment_status === 'paid')
                            ->schema([
                                TextInput::make('order_number')
                                    ->label('Order Number')
                                    ->default(fn (): string => \App\Models\Order::generateOrderNumber())
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->disabled(fn ($record): bool => $record !== null),
                                Select::make('traffic_source')
                                    ->label('Order Channel')
                                    ->visible(fn ($record): bool => $record === null)
                                    ->options([
                                        'Phone / Call Order' => 'Phone / Call Order',
                                        'WhatsApp Order' => 'WhatsApp Order',
                                        'Walk-in / POS' => 'Walk-in / POS',
                                        'Direct' => 'Direct',
                                    ])
                                    ->default('Phone / Call Order')
                                    ->required(),
                                DateTimePicker::make('placed_at')
                                    ->label('Order Date')
                                    ->required()
                                    ->default(now())
                                    ->native(false)
                                    ->disabled(fn ($record): bool => $record?->payment_status === 'paid'),
                                Select::make('payment_method')
                                    ->label('Payment Method')
                                    ->options([
                                        'cod'      => 'Cash on Delivery (COD)',
                                        'upi'      => 'Direct UPI / GPay / PhonePe',
                                        'cash'     => 'Cash (POS)',
                                        'razorpay' => 'Razorpay (Online)',
                                    ])
                                    ->default('cod')
                                    ->required()
                                    ->disabled(fn ($record): bool => $record?->payment_status === 'paid'),
                                Select::make('payment_status')
                                    ->label('Payment Status')
                                    ->required()
                                    ->options([
                                        'pending'  => 'Pending',
                                        'paid'     => 'Paid',
                                        'failed'   => 'Failed',
                                        'refunded' => 'Refunded',
                                    ])
                                    ->default('pending')
                                    ->disabled(fn ($record): bool => $record?->payment_status === 'paid'),
                                TextInput::make('payment_transaction_id')
                                    ->label('Transaction / UPI Ref ID')
                                    ->placeholder('Optional for UPI / Cash')
                                    ->disabled(fn ($record): bool => $record !== null),
                            ]),

                        Section::make('Customer')
                            ->schema([
                                Select::make('user_id')
                                    ->relationship('user', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->nullable()
                                    ->live()
                                    ->afterStateUpdated(function ($state, Set $set, $record): void {
                                        if ($record !== null || ! $state) {
                                            return;
                                        }
                                        $user = User::with('customerAddresses')->find($state);
                                        if (! $user) {
                                            return;
                                        }
                                        $set('customer_name', $user->name);
                                        $set('customer_email', $user->email);
                                        if ($user->phone) {
                                            $set('customer_phone', $user->phone);
                                        }
                                        $addr = $user->customerAddresses->firstWhere('is_default', true)
                                            ?? $user->customerAddresses->first();
                                        if ($addr) {
                                            $set('shipping_street', $addr->street_address);
                                            $set('shipping_apartment', $addr->apartment_suite);
                                            $set('shipping_city', $addr->city);
                                            $set('shipping_state', $addr->state);
                                            $set('shipping_postal_code', $addr->postal_code);
                                            if ($addr->phone) {
                                                $set('customer_phone', $addr->phone);
                                            }
                                        }
                                    })
                                    ->label('Existing Customer (Optional)'),
                                TextInput::make('customer_name')
                                    ->required(),
                                TextInput::make('customer_email')
                                    ->email()
                                    ->default('callorder@healthmix.local')
                                    ->required(),
                                TextInput::make('customer_phone')
                                    ->tel()
                                    ->required(),
                            ]),

                        Section::make('Shipping Address')
                            ->visible(fn ($record): bool => $record !== null)
                            ->schema([
                                ViewField::make('shipping_address_card')
                                    ->hiddenLabel()
                                    ->view('filament.components.order-shipping-address')
                                    ->dehydrated(false),
                            ]),

                        Section::make('Conversion')
                            ->visible(fn ($record): bool => $record !== null)
                            ->schema([
                                ViewField::make('conversion_summary_card')
                                    ->hiddenLabel()
                                    ->view('filament.components.order-conversion-summary')
                                    ->dehydrated(false),
                            ]),
                    ]),
            ]);
    }
}

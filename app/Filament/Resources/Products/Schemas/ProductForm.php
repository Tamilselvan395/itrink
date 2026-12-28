<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ViewField;
use Filament\Forms\Set;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                // Left 2 columns: Media, Title & Description, Variants, Specifications, Search Engine Listing
                Group::make()
                    ->columnSpan(['lg' => 2])
                    ->schema([
                        Section::make('Media')
                            ->schema([
                                FileUpload::make('bulk_images')
                                    ->label('Upload Multiple Images')
                                    ->helperText('Select or drag & drop multiple images at once. They will be saved when you create the product.')
                                    ->multiple()
                                    ->reorderable()
                                    ->appendFiles()
                                    ->image()
                                    ->disk('public')
                                    ->visibility('public')
                                    ->directory('products')
                                    ->imagePreviewHeight('150')
                                    ->visible(fn ($record): bool => $record === null)
                                    ->columnSpanFull(),
                                ViewField::make('gallery_manager')
                                    ->hiddenLabel()
                                    ->view('filament.components.product-gallery-manager')
                                    ->visible(fn ($record): bool => $record !== null)
                                    ->dehydrated(false)
                                    ->columnSpanFull(),
                            ]),

                        Section::make('Title & Description')
                            ->schema([
                                TextInput::make('name')
                                    ->label('Title')
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn ($state, Set $set) => $set('slug', Str::slug($state))),
                                Textarea::make('short_description')
                                    ->label('Short Summary')
                                    ->rows(2),
                                RichEditor::make('description')
                                    ->label('Description')
                                    ->toolbarButtons([
                                        ['bold', 'italic', 'link'],
                                        ['h2', 'h3', 'blockquote'],
                                        ['bulletList', 'orderedList'],
                                    ]),
                            ]),

                        Section::make('Variants')
                            ->description('Manage pack sizes (250g, 500g, 1kg) and upload separate images per variant.')
                            ->schema([
                                ViewField::make('shopify_variants_editor')
                                    ->hiddenLabel()
                                    ->view('filament.components.product-variants-editor')
                                    ->visible(fn ($record): bool => $record !== null)
                                    ->dehydrated(false)
                                    ->columnSpanFull(),

                                Repeater::make('variants')
                                    ->relationship('variants')
                                    ->visible(fn ($record): bool => $record === null)
                                    ->orderColumn('sort_order')
                                    ->reorderable()
                                    ->collapsible()
                                    ->defaultItems(0)
                                    ->addActionLabel('Add Variant (e.g. 250g, 500g, 1kg)')
                                    ->itemLabel(fn (array $state): ?string => $state['name'] ?? 'New Variant')
                                    ->columns(3)
                                    ->schema([
                                        TextInput::make('name')
                                            ->label('Variant Name')
                                            ->placeholder('e.g., 250g, 500g, 1kg')
                                            ->required(),
                                        TextInput::make('sku')
                                            ->label('SKU'),
                                        TextInput::make('stock_quantity')
                                            ->label('Stock')
                                            ->numeric()
                                            ->default(50)
                                            ->minValue(0)
                                            ->required(),
                                        TextInput::make('price')
                                            ->label('Price')
                                            ->numeric()
                                            ->prefix('₹')
                                            ->minValue(0)
                                            ->required(),
                                        TextInput::make('compare_at_price')
                                            ->label('Compare at Price')
                                            ->numeric()
                                            ->prefix('₹')
                                            ->minValue(0),
                                        Toggle::make('is_default')
                                            ->label('Default')
                                            ->default(false)
                                            ->inline(false),
                                        FileUpload::make('variant_images')
                                            ->label('Variant Images (Upload Multiple)')
                                            ->multiple()
                                            ->reorderable()
                                            ->appendFiles()
                                            ->image()
                                            ->disk('public')
                                            ->visibility('public')
                                            ->directory('products')
                                            ->imagePreviewHeight('90')
                                            ->panelLayout('grid')
                                            ->dehydrated(false)
                                            ->columnSpanFull(),
                                    ])
                                    ->columnSpanFull(),
                            ]),

                        Section::make('Ingredients, Benefits & Nutrition')
                            ->collapsed()
                            ->schema([
                                Repeater::make('benefits')
                                    ->simple(
                                        TextInput::make('benefit')
                                            ->required()
                                    )
                                    ->defaultItems(0)
                                    ->addActionLabel('Add Benefit')
                                    ->reorderable(),
                                Textarea::make('ingredients')
                                    ->rows(3)
                                    ->placeholder('e.g., Sprouted Ragi, Oats, Wheat...'),
                                Textarea::make('how_to_use')
                                    ->rows(3)
                                    ->label('How to Use'),
                                Textarea::make('nutritional_info')
                                    ->rows(3)
                                    ->label('Nutritional Information'),
                            ]),

                        Section::make('Search Engine Listing')
                            ->schema([
                                ViewField::make('seo_preview')
                                    ->hiddenLabel()
                                    ->view('filament.components.product-seo-preview')
                                    ->dehydrated(false),
                                TextInput::make('seo_title')
                                    ->label('Page Title'),
                                TextInput::make('slug')
                                    ->label('URL Handle')
                                    ->required()
                                    ->unique(ignoreRecord: true),
                                Textarea::make('seo_description')
                                    ->rows(3)
                                    ->label('Meta Description'),
                            ]),
                    ]),

                // Right 1 column: Status, Base Pricing & Inventory
                Group::make()
                    ->columnSpan(['lg' => 1])
                    ->schema([
                        Section::make('Status')
                            ->schema([
                                Toggle::make('is_active')
                                    ->label('Active')
                                    ->required()
                                    ->default(true)
                                    ->inline(false),
                                Toggle::make('is_featured')
                                    ->label('Featured on Home Page')
                                    ->required()
                                    ->default(false)
                                    ->inline(false),
                            ]),

                        Section::make('Pricing & Inventory')
                            ->description('Base price & stock used when no variant is selected.')
                            ->schema([
                                TextInput::make('price')
                                    ->required()
                                    ->numeric()
                                    ->prefix('₹')
                                    ->minValue(0),
                                TextInput::make('compare_at_price')
                                    ->numeric()
                                    ->prefix('₹')
                                    ->minValue(0)
                                    ->label('Compare at Price'),
                                TextInput::make('sku')
                                    ->label('SKU'),
                                TextInput::make('stock_quantity')
                                    ->required()
                                    ->numeric()
                                    ->default(0)
                                    ->minValue(0),
                                Toggle::make('track_stock')
                                    ->required()
                                    ->default(true)
                                    ->inline(false),
                            ]),
                    ]),
            ]);
    }
}

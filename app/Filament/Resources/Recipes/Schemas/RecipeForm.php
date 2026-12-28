<?php

namespace App\Filament\Resources\Recipes\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Set;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class RecipeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Recipe Details')
                    ->columns(2)
                    ->schema([
                        Select::make('recipe_category_id')
                            ->label('Category')
                            ->relationship('recipeCategory', 'name')
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('name')->required(),
                                TextInput::make('slug')->required(),
                            ]),
                        Select::make('product_id')
                            ->label('Related Product')
                            ->relationship('product', 'name')
                            ->searchable()
                            ->nullable(),
                        TextInput::make('title')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, Set $set) => $set('slug', Str::slug($state)))
                            ->columnSpan(2),
                        TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->columnSpan(2),
                        Textarea::make('short_description')
                            ->rows(3)
                            ->columnSpanFull(),
                        FileUpload::make('image')
                            ->image()
                            ->required()
                            ->imagePreviewHeight('150')
                            ->directory('recipes')
                            ->columnSpanFull(),
                    ]),
                Section::make('Timing & Servings')
                    ->columns(3)
                    ->schema([
                        TextInput::make('prep_time_minutes')
                            ->required()
                            ->numeric()
                            ->default(5)
                            ->label('Prep Time (min)'),
                        TextInput::make('cook_time_minutes')
                            ->required()
                            ->numeric()
                            ->default(10)
                            ->label('Cook Time (min)'),
                        TextInput::make('servings')
                            ->required()
                            ->default('2 servings')
                            ->label('Servings'),
                    ]),
                Section::make('Ingredients & Instructions')
                    ->schema([
                        Repeater::make('ingredients')
                            ->schema([
                                TextInput::make('item')
                                    ->label('Ingredient')
                                    ->required(),
                            ])
                            ->columnSpanFull()
                            ->addActionLabel('Add Ingredient')
                            ->reorderable(),
                        Repeater::make('instructions')
                            ->schema([
                                Textarea::make('step')
                                    ->label('Step')
                                    ->required()
                                    ->rows(2),
                            ])
                            ->columnSpanFull()
                            ->addActionLabel('Add Step')
                            ->reorderable(),
                        Textarea::make('nutritional_highlights')
                            ->label('Nutritional Highlights')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
                Section::make('Publishing & SEO')
                    ->columns(2)
                    ->schema([
                        Toggle::make('is_featured')
                            ->required()
                            ->default(false)
                            ->inline(false),
                        Toggle::make('is_published')
                            ->required()
                            ->default(false)
                            ->inline(false),
                        TextInput::make('seo_title')
                            ->label('SEO Title')
                            ->columnSpan(2),
                        Textarea::make('seo_description')
                            ->label('Meta Description')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}

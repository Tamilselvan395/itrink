<?php

namespace App\Filament\Resources\Banners\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class BannerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Tabs::make('Banner Tabs')
                    ->tabs([
                        Tab::make('Banner Images')
                            ->icon(Heroicon::OutlinedPhoto)
                            ->schema([
                                FileUpload::make('desktop_image')
                                    ->image()
                                    ->required()
                                    ->disk('public')
                                    ->visibility('public')
                                    ->imagePreviewHeight('240')
                                    ->label('Desktop Banner Image')
                                    ->helperText('Recommended aspect ratio: 1920 × 600 px (shown on laptops & desktop monitors)')
                                    ->directory('banners/desktop')
                                    ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                                        $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                                        $extension = strtolower($file->getClientOriginalExtension() ?: pathinfo($file->getClientOriginalName(), PATHINFO_EXTENSION));
                                        $slug = Str::slug($filename);

                                        return $extension ? "{$slug}.{$extension}" : $slug;
                                    }),

                                FileUpload::make('mobile_image')
                                    ->image()
                                    ->required()
                                    ->disk('public')
                                    ->visibility('public')
                                    ->imagePreviewHeight('240')
                                    ->label('Mobile Banner Image')
                                    ->helperText('Recommended aspect ratio: 768 × 600 px (shown on smartphones & tablets)')
                                    ->directory('banners/mobile')
                                    ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                                        $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                                        $extension = strtolower($file->getClientOriginalExtension() ?: pathinfo($file->getClientOriginalName(), PATHINFO_EXTENSION));
                                        $slug = Str::slug($filename);

                                        return $extension ? "{$slug}.{$extension}" : $slug;
                                    }),
                            ]),

                        Tab::make('Link & Display')
                            ->icon(Heroicon::OutlinedLink)
                            ->schema([
                                TextInput::make('cta_url')
                                    ->label('Banner Click Link / Destination URL')
                                    ->placeholder('e.g., /products or https://...')
                                    ->helperText('When visitors click on the banner image, they will be taken to this page.'),

                                Toggle::make('is_active')
                                    ->required()
                                    ->default(true)
                                    ->inline(false)
                                    ->label('Banner Active'),

                                TextInput::make('sort_order')
                                    ->required()
                                    ->numeric()
                                    ->default(0)
                                    ->label('Display Order')
                                    ->helperText('Lower numbers appear first (0, 1, 2...)'),
                            ]),

                        Tab::make('Schedule')
                            ->icon(Heroicon::OutlinedCalendarDays)
                            ->columns(2)
                            ->schema([
                                DateTimePicker::make('starts_at')
                                    ->label('Start Showing From (Optional)')
                                    ->native(false),

                                DateTimePicker::make('expires_at')
                                    ->label('Stop Showing After (Optional)')
                                    ->native(false),
                            ]),
                    ]),
            ]);
    }
}

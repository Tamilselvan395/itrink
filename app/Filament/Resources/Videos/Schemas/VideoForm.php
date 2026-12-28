<?php

namespace App\Filament\Resources\Videos\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Get;
use Filament\Schemas\Schema;

class VideoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->columnSpanFull()
                    ->rows(3),
                FileUpload::make('thumbnail_image')
                    ->image()
                    ->required()
                    ->imagePreviewHeight('150')
                    ->label('Thumbnail Image')
                    ->directory('videos/thumbnails'),
                Select::make('video_source')
                    ->required()
                    ->options([
                        'youtube' => 'YouTube',
                        'vimeo' => 'Vimeo',
                        'upload' => 'Uploaded File',
                    ])
                    ->default('youtube')
                    ->live(),
                TextInput::make('video_url')
                    ->url()
                    ->required()
                    ->label('Video URL')
                    ->visible(fn (Get $get) => in_array($get('video_source'), ['youtube', 'vimeo']))
                    ->columnSpanFull(),
                FileUpload::make('video_file')
                    ->label('Video File')
                    ->directory('videos/files')
                    ->acceptedFileTypes(['video/mp4', 'video/webm'])
                    ->visible(fn (Get $get) => $get('video_source') === 'upload')
                    ->columnSpanFull(),
                TextInput::make('duration')
                    ->placeholder('e.g., 5:30'),
                Toggle::make('is_active')
                    ->required()
                    ->default(true)
                    ->inline(false),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->label('Display Order'),
            ]);
    }
}

<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    /** @var array<int, string> */
    protected array $uploadedBulkImages = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->uploadedBulkImages = is_array($data['bulk_images'] ?? null) ? $data['bulk_images'] : [];
        unset($data['bulk_images']);

        return $data;
    }

    protected function afterCreate(): void
    {
        $this->record->appendUploadedImages($this->uploadedBulkImages);
        $this->record->syncVariantImagesFromRepeater(
            is_array($this->data['variants'] ?? null) ? $this->data['variants'] : []
        );
        $this->uploadedBulkImages = [];
        $this->data['bulk_images'] = [];
    }
}

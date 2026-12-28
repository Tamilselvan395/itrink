<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Validate;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    /** @var array<int, string> */
    protected array $uploadedBulkImages = [];

    #[Validate(['newGalleryImages.*' => 'image|max:5120'])]
    public array $newGalleryImages = [];

    public ?int $newGalleryVariantId = null;

    public ?int $selectedVariantId = null;

    #[Validate(['newVariantImages.*' => 'image|max:5120'])]
    public array $newVariantImages = [];

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->uploadedBulkImages = is_array($data['bulk_images'] ?? null) ? $data['bulk_images'] : [];
        unset($data['bulk_images']);

        return $data;
    }

    protected function afterSave(): void
    {
        $this->record->appendUploadedImages($this->uploadedBulkImages);
        $this->record->syncVariantImagesFromRepeater(
            is_array($this->data['variants'] ?? null) ? $this->data['variants'] : []
        );
        $this->uploadedBulkImages = [];
        $this->data['bulk_images'] = [];
        $this->record->load(['images', 'variants.images']);
    }

    public function updatedNewGalleryImages(): void
    {
        $this->validateOnly('newGalleryImages.*');

        $storedPaths = [];
        foreach ($this->newGalleryImages as $file) {
            if (is_object($file) && method_exists($file, 'store')) {
                $storedPaths[] = $file->store('products', 'public');
            }
        }

        $this->record->appendUploadedImages($storedPaths);
        if ($this->newGalleryVariantId !== null && $storedPaths !== []) {
            $this->record->images()
                ->whereIn('image_path', $storedPaths)
                ->update(['product_variant_id' => $this->newGalleryVariantId]);
        }
        $this->newGalleryImages = [];
        $this->record->load('images');

        Notification::make()
            ->title(count($storedPaths) . ' image(s) uploaded')
            ->success()
            ->send();
    }

    public function setPrimaryImage(int $imageId): void
    {
        $this->record->images()->update(['is_primary' => false]);
        $this->record->images()->where('id', $imageId)->update(['is_primary' => true]);
        $this->record->load('images');

        Notification::make()
            ->title('Primary image updated')
            ->success()
            ->send();
    }

    public function updateImageAltText(int $imageId, string $altText): void
    {
        $this->record->images()->where('id', $imageId)->update([
            'alt_text' => trim($altText),
        ]);
        $this->record->load('images');

        Notification::make()
            ->title('Image details saved')
            ->success()
            ->send();
    }

    public function updateImageVariant(int $imageId, ?int $variantId): void
    {
        $validVariantId = null;
        if ($variantId !== null) {
            $exists = $this->record->variants()->where('id', $variantId)->exists();
            $validVariantId = $exists ? $variantId : null;
        }

        $this->record->images()->where('id', $imageId)->update([
            'product_variant_id' => $validVariantId,
        ]);
        $this->record->load('images');

        Notification::make()
            ->title('Variant image group updated')
            ->success()
            ->send();
    }

    public function deleteGalleryImage(int $imageId): void
    {
        $image = $this->record->images()->find($imageId);
        if (! $image) {
            return;
        }

        $wasPrimary = $image->is_primary;
        if (
            ! empty($image->image_path)
            && ! str_starts_with($image->image_path, 'http')
            && Storage::disk('public')->exists($image->image_path)
        ) {
            Storage::disk('public')->delete($image->image_path);
        }

        $image->delete();

        if ($wasPrimary) {
            $firstRemaining = $this->record->images()->first();
            if ($firstRemaining) {
                $firstRemaining->update(['is_primary' => true]);
            }
        }

        $this->record->load('images');

        Notification::make()
            ->title('Image deleted')
            ->success()
            ->send();
    }

    /**
     * Persist drag-and-drop sort order for product images.
     *
     * @param  array<int, int|string>  $orderedIds
     */
    public function reorderGalleryImages(array $orderedIds): void
    {
        foreach (array_values($orderedIds) as $index => $id) {
            $this->record->images()
                ->where('id', (int) $id)
                ->update(['sort_order' => $index]);
        }

        $this->record->load('images');

        Notification::make()
            ->title('Image order updated')
            ->success()
            ->send();
    }

    public function updatedNewVariantImages(): void
    {
        $this->validateOnly('newVariantImages.*');

        $variant = $this->selectedVariantId
            ? $this->record->variants()->find($this->selectedVariantId)
            : null;

        if (! $variant) {
            $this->newVariantImages = [];

            return;
        }

        $storedPaths = [];
        foreach ($this->newVariantImages as $file) {
            if (is_object($file) && method_exists($file, 'store')) {
                $storedPaths[] = $file->store('products', 'public');
            }
        }

        $this->record->appendUploadedImages($storedPaths);
        if ($storedPaths !== []) {
            $this->record->images()
                ->whereIn('image_path', $storedPaths)
                ->update([
                    'product_variant_id' => $variant->id,
                    'alt_text' => $this->record->name . ' - ' . $variant->name,
                ]);
        }

        $this->newVariantImages = [];
        $this->record->load(['images', 'variants.images']);

        Notification::make()
            ->title(count($storedPaths) . ' image(s) added to ' . $variant->name)
            ->success()
            ->send();
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function saveVariantDetails(int $variantId, array $payload): void
    {
        $variant = $this->record->variants()->find($variantId);
        if (! $variant) {
            return;
        }

        $isDefault = (bool) ($payload['is_default'] ?? false);
        if ($isDefault) {
            $this->record->variants()->where('id', '!=', $variantId)->update(['is_default' => false]);
        }

        $variant->update([
            'name' => trim((string) ($payload['name'] ?? $variant->name)),
            'sku' => trim((string) ($payload['sku'] ?? '')) ?: null,
            'price' => max(0, (float) ($payload['price'] ?? $variant->price)),
            'compare_at_price' => ($payload['compare_at_price'] ?? '') !== '' ? max(0, (float) $payload['compare_at_price']) : null,
            'stock_quantity' => max(0, (int) ($payload['stock_quantity'] ?? 0)),
            'is_default' => $isDefault,
            'is_active' => (bool) ($payload['is_active'] ?? true),
        ]);

        $this->record->load(['images', 'variants.images']);

        Notification::make()
            ->title('Variant "' . $variant->name . '" saved')
            ->success()
            ->send();
    }

    public function createNewVariant(string $name, float $price, int $stockQuantity = 50): ?int
    {
        $cleanName = trim($name);
        if ($cleanName === '') {
            return null;
        }

        $nextSort = ((int) $this->record->variants()->max('sort_order')) + 1;
        $variant = $this->record->variants()->create([
            'name' => $cleanName,
            'price' => max(0, $price),
            'stock_quantity' => max(0, $stockQuantity),
            'is_default' => $this->record->variants()->count() === 0,
            'is_active' => true,
            'sort_order' => $nextSort,
        ]);

        $this->selectedVariantId = $variant->id;
        $this->record->load(['images', 'variants.images']);

        Notification::make()
            ->title('Variant "' . $variant->name . '" created')
            ->success()
            ->send();

        return $variant->id;
    }

    public function deleteVariantRecord(int $variantId): void
    {
        $variant = $this->record->variants()->find($variantId);
        if (! $variant) {
            return;
        }

        $variant->delete();
        $this->record->load(['images', 'variants.images']);

        Notification::make()
            ->title('Variant deleted')
            ->success()
            ->send();
    }
}

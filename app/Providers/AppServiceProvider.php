<?php

namespace App\Providers;

use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Automatically save all uploaded images to the public disk with clean lowercase hyphenated filenames
        FileUpload::configureUsing(function (FileUpload $fileUpload): void {
            $fileUpload
                ->disk('public')
                ->visibility('public')
                ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                    $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                    $extension = strtolower($file->getClientOriginalExtension() ?: pathinfo($file->getClientOriginalName(), PATHINFO_EXTENSION));
                    $slug = Str::slug($filename);

                    return $extension ? "{$slug}.{$extension}" : $slug;
                });
        });

        // Ensure cart state is always available across storefront views
        View::composer('layouts.storefront', function ($view): void {
            $cartService = app(\App\Services\CartService::class);
            if (! array_key_exists('cartTotals', $view->getData())) {
                $view->with('cartTotals', $cartService->getTotals());
            }
            if (! array_key_exists('cartCount', $view->getData())) {
                $view->with('cartCount', $cartService->getItemCount());
            }
        });
    }
}

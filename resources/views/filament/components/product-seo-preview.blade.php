@php
    $record = $getRecord();
    $thumb = $record?->images()?->orderByDesc('is_primary')->orderBy('sort_order')->first()?->image_url;
    $baseUrl = rtrim(config('app.url', 'http://127.0.0.1:8000'), '/');
@endphp

<div
    x-data="{
        get seoTitle() {
            return $wire.get('data.seo_title') || $wire.get('data.name') || 'Product Title';
        },
        get slug() {
            return $wire.get('data.slug') || 'product-slug';
        },
        get seoDesc() {
            return $wire.get('data.seo_description') || $wire.get('data.short_description') || 'Add a meta description to preview how this product appears on search engines.';
        }
    }"
    style="border: 1px solid rgba(161,161,170,0.2); border-radius: 12px; padding: 14px 16px; background: rgba(255,255,255,0.03); display: flex; align-items: flex-start; justify-content: space-between; gap: 16px;"
>
    <div style="min-width: 0; flex: 1;">
        <div style="font-size: 16px; font-weight: 600; color: #60a5fa; line-height: 1.35; margin-bottom: 3px;" x-text="seoTitle + ' | {{ config('app.name', 'Health Mix') }}'"></div>
        <div style="font-size: 12px; color: #4ade80; margin-bottom: 6px; word-break: break-all;">
            {{ $baseUrl }}/products/<span x-text="slug"></span>
        </div>
        <div style="font-size: 12.5px; color: #a1a1aa; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;" x-text="seoDesc"></div>
    </div>

    @if ($thumb)
        <div style="width: 68px; height: 68px; border-radius: 10px; overflow: hidden; border: 1px solid rgba(161,161,170,0.2); flex-shrink: 0; background: #fff;">
            <img src="{{ $thumb }}" alt="SEO preview" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
    @endif
</div>

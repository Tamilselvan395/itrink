@php
    $record = $getRecord();
    $images = $record ? $record->images()->orderBy('sort_order')->orderBy('id')->get() : collect();
    $variants = $record ? $record->variants()->orderBy('sort_order')->orderBy('id')->get(['id', 'name']) : collect();
    $variantMap = $variants->pluck('name', 'id');

    $galleryItems = $images->map(function ($img) use ($variantMap) {
        $details = $img->getFileDetails();

        return [
            'id' => $img->id,
            'product_variant_id' => $img->product_variant_id,
            'variant_name' => $img->product_variant_id ? ($variantMap[$img->product_variant_id] ?? 'Variant') : 'All Variants',
            'url' => $img->image_url,
            'alt_text' => $img->alt_text ?? '',
            'is_primary' => (bool) $img->is_primary,
            'filename' => $details['filename'],
            'format' => $details['format'],
            'dimensions' => $details['dimensions'],
            'size' => $details['size'],
            'added_at' => $details['added_at'],
        ];
    })->values();

    $variantOptions = $variants->map(fn ($v) => ['id' => $v->id, 'name' => $v->name])->values();
@endphp

<div
    wire:key="gallery-{{ $images->pluck('id')->join('-') }}-{{ $images->where('is_primary', true)->pluck('id')->join('-') }}-{{ $images->pluck('product_variant_id')->join('-') }}"
    x-data="{
        items: @js($galleryItems),
        variants: @js($variantOptions),
        activeIndex: null,
        editAlt: '',
        editVariantId: '',
        saving: false,
        dragIndex: null,
        dragOverIndex: null,
        openModal(itemId) {
            const index = this.items.findIndex(i => i.id === itemId);
            if (index === -1) return;
            this.activeIndex = index;
            this.editAlt = this.items[index]?.alt_text || '';
            this.editVariantId = this.items[index]?.product_variant_id ? String(this.items[index].product_variant_id) : '';
        },
        closeModal() {
            this.activeIndex = null;
        },
        onDragStart(index, event) {
            this.dragIndex = index;
            if (event?.dataTransfer) {
                event.dataTransfer.effectAllowed = 'move';
                event.dataTransfer.setData('text/plain', String(index));
            }
        },
        onDragOver(index) {
            if (this.dragIndex !== null && this.dragIndex !== index) {
                this.dragOverIndex = index;
            }
        },
        onDrop(targetIndex) {
            if (this.dragIndex === null || this.dragIndex === targetIndex) {
                this.dragIndex = null;
                this.dragOverIndex = null;
                return;
            }
            const updated = [...this.items];
            const [moved] = updated.splice(this.dragIndex, 1);
            updated.splice(targetIndex, 0, moved);
            this.items = updated;
            this.dragIndex = null;
            this.dragOverIndex = null;
            $wire.reorderGalleryImages(this.items.map(i => i.id));
        },
        onDragEnd() {
            this.dragIndex = null;
            this.dragOverIndex = null;
        },
        prev() {
            if (this.activeIndex === null || this.items.length === 0) return;
            this.activeIndex = (this.activeIndex - 1 + this.items.length) % this.items.length;
            this.editAlt = this.items[this.activeIndex]?.alt_text || '';
            this.editVariantId = this.items[this.activeIndex]?.product_variant_id ? String(this.items[this.activeIndex].product_variant_id) : '';
        },
        next() {
            if (this.activeIndex === null || this.items.length === 0) return;
            this.activeIndex = (this.activeIndex + 1) % this.items.length;
            this.editAlt = this.items[this.activeIndex]?.alt_text || '';
            this.editVariantId = this.items[this.activeIndex]?.product_variant_id ? String(this.items[this.activeIndex].product_variant_id) : '';
        },
        get current() {
            return this.activeIndex !== null ? this.items[this.activeIndex] : null;
        }
    }"
    x-init="$watch('items', () => {
        if (activeIndex !== null && activeIndex >= items.length) {
            activeIndex = items.length ? items.length - 1 : null;
        }
        if (activeIndex !== null && items[activeIndex]) {
            editAlt = items[activeIndex].alt_text || '';
        }
    })"
    @keydown.escape.window="closeModal()"
    @keydown.arrow-left.window="if (activeIndex !== null) prev()"
    @keydown.arrow-right.window="if (activeIndex !== null) next()"
    class="hm-gallery-wrap"
>
    <style>
        .hm-gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }
        @media (min-width: 640px) {
            .hm-gallery-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        }
        @media (min-width: 1024px) {
            .hm-gallery-grid { grid-template-columns: repeat(6, minmax(0, 1fr)); }
        }
        .hm-tile {
            position: relative;
            aspect-ratio: 1 / 1;
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid rgba(255, 255, 255, 0.12);
            background: #18181b;
            cursor: grab;
            transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease, opacity 0.18s ease;
        }
        .hm-tile:active {
            cursor: grabbing;
        }
        .hm-tile.is-dragging {
            opacity: 0.4;
            transform: scale(0.96);
        }
        .hm-tile.is-drag-over {
            border-color: #a3e635;
            border-style: dashed;
            transform: scale(1.03);
            box-shadow: 0 0 0 3px rgba(163, 230, 53, 0.25);
        }
        .hm-tile:hover {
            transform: translateY(-2px);
            border-color: #65a30d;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35);
        }
        .hm-tile img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .hm-primary-star {
            position: absolute;
            top: 8px;
            right: 8px;
            z-index: 3;
            width: 28px;
            height: 28px;
            border-radius: 9999px;
            background: rgba(24, 24, 27, 0.8);
            color: #facc15;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0,0,0,0.4);
            transition: opacity 0.15s ease, transform 0.15s ease, background 0.15s ease;
        }
        .hm-primary-star.is-outline {
            color: #ffffff;
            opacity: 0;
        }
        .hm-tile:hover .hm-primary-star.is-outline {
            opacity: 1;
        }
        .hm-primary-star:hover {
            transform: scale(1.1);
            background: rgba(24, 24, 27, 0.95);
        }
        .hm-hover-delete {
            position: absolute;
            bottom: 8px;
            left: 8px;
            z-index: 3;
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: rgba(24, 24, 27, 0.85);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            transition: opacity 0.15s ease, background 0.15s ease, color 0.15s ease, transform 0.15s ease;
        }
        .hm-tile:hover .hm-hover-delete {
            opacity: 1;
        }
        .hm-hover-delete:hover {
            background: #e11d48;
            border-color: #e11d48;
            color: #ffffff;
            transform: scale(1.08);
        }
        .hm-tile-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.38);
            opacity: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            transition: opacity 0.18s ease;
        }
        .hm-tile:hover .hm-tile-overlay {
            opacity: 1;
        }
        .hm-add-tile {
            position: relative;
            aspect-ratio: 1 / 1;
            border-radius: 12px;
            border: 2px dashed rgba(161, 161, 170, 0.35);
            background: rgba(255, 255, 255, 0.03);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            color: #a1a1aa;
            cursor: pointer;
            transition: border-color 0.18s ease, color 0.18s ease, background 0.18s ease;
        }
        .hm-add-tile:hover {
            border-color: #65a30d;
            color: #a3e635;
            background: rgba(101, 163, 13, 0.08);
        }
        /* Lightbox Modal */
        .hm-lightbox {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: #09090b;
            color: #f4f4f5;
            display: flex;
            flex-direction: column;
        }
        .hm-lightbox-header {
            height: 56px;
            padding: 0 20px;
            border-bottom: 1px solid #27272a;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #111113;
        }
        .hm-lightbox-body {
            flex: 1;
            display: flex;
            min-height: 0;
            flex-direction: column;
        }
        @media (min-width: 768px) {
            .hm-lightbox-body { flex-direction: row; }
        }
        .hm-lightbox-stage {
            flex: 1;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: radial-gradient(circle at center, #18181b 0%, #09090b 100%);
            overflow: hidden;
        }
        .hm-lightbox-stage img {
            max-width: 100%;
            max-height: 75vh;
            border-radius: 10px;
            object-fit: contain;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6);
        }
        .hm-nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(39, 39, 42, 0.85);
            border: 1px solid #3f3f46;
            color: #f4f4f5;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.15s ease;
        }
        .hm-nav-btn:hover { background: #3f3f46; }
        .hm-lightbox-sidebar {
            width: 100%;
            border-top: 1px solid #27272a;
            background: #141417;
            padding: 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        @media (min-width: 768px) {
            .hm-lightbox-sidebar {
                width: 340px;
                border-top: none;
                border-left: 1px solid #27272a;
            }
        }
        .hm-info-card {
            background: #1c1c21;
            border: 1px solid #27272a;
            border-radius: 12px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .hm-input {
            width: 100%;
            background: #09090b;
            border: 1px solid #3f3f46;
            border-radius: 8px;
            padding: 8px 10px;
            font-size: 13px;
            color: #f4f4f5;
            outline: none;
        }
        .hm-input:focus { border-color: #65a30d; }
        .hm-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            border-radius: 8px;
            padding: 9px 14px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: opacity 0.15s ease, background 0.15s ease;
        }
        .hm-btn-primary { background: #538311; color: #fff; }
        .hm-btn-primary:hover { background: #65a30d; }
        .hm-btn-secondary { background: #27272a; color: #f4f4f5; border: 1px solid #3f3f46; }
        .hm-btn-secondary:hover { background: #3f3f46; }
        .hm-btn-danger { background: rgba(225, 29, 72, 0.15); color: #fb7185; border: 1px solid rgba(225, 29, 72, 0.35); }
        .hm-btn-danger:hover { background: rgba(225, 29, 72, 0.28); }
    </style>

    <!-- Grid Header -->
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
        <div>
            <div style="font-size:14px; font-weight:600;">Product Media (<span x-text="items.length"></span>)</div>
            <div style="font-size:12px; color:#a1a1aa;">Drag and drop thumbnails to reorder. Click any image to view details, edit alt text, set primary, or delete.</div>
        </div>
    </div>

    <!-- Thumbnail Grid + Add Tile -->
    <div class="hm-gallery-grid">
        <template x-for="(item, idx) in items" :key="item.id">
            <div
                class="hm-tile"
                :class="{ 'is-dragging': dragIndex === idx, 'is-drag-over': dragOverIndex === idx }"
                draggable="true"
                @dragstart="onDragStart(idx, $event)"
                @dragover.prevent="onDragOver(idx)"
                @dragleave="if (dragOverIndex === idx) dragOverIndex = null"
                @drop.prevent="onDrop(idx)"
                @dragend="onDragEnd()"
                @click="openModal(item.id)"
                :title="item.filename"
            >
                <img :src="item.url" :alt="item.alt_text || item.filename" draggable="false">

                <!-- Primary Star (always visible if primary, outline on hover otherwise) -->
                <button
                    type="button"
                    @click.stop="$wire.setPrimaryImage(item.id).then(() => { items.forEach(i => i.is_primary = (i.id === item.id)); })"
                    class="hm-primary-star"
                    :class="item.is_primary ? '' : 'is-outline'"
                    :title="item.is_primary ? 'Primary Image' : 'Set as Primary Image'"
                >
                    <svg x-show="item.is_primary" width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <svg x-show="!item.is_primary" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/>
                    </svg>
                </button>

                <!-- Hover Delete Button (bottom-left) -->
                <button
                    type="button"
                    @click.stop="if (confirm('Delete this image?')) { const id = item.id; $wire.deleteGalleryImage(id).then(() => { items = items.filter(i => i.id !== id); }); }"
                    class="hm-hover-delete"
                    title="Delete Image"
                    aria-label="Delete Image"
                >
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                    </svg>
                </button>

                <div class="hm-tile-overlay">
                    <span>Drag or Click</span>
                </div>
            </div>
        </template>

        <!-- + Add Multiple Images Tile -->
        <label class="hm-add-tile" title="Upload multiple images">
            <input
                type="file"
                multiple
                accept="image/*"
                wire:model="newGalleryImages"
                style="display:none;"
            >
            <div wire:loading.remove wire:target="newGalleryImages" style="display:flex; flex-direction:column; align-items:center; gap:4px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                <span style="font-size:11px; font-weight:600;">Add Images</span>
            </div>
            <div wire:loading wire:target="newGalleryImages" style="font-size:11px; font-weight:600; color:#a3e635;">
                Uploading...
            </div>
        </label>
    </div>

    <!-- Fullscreen Image Details Modal (Lightbox) -->
    <template x-teleport="body">
        <div x-show="activeIndex !== null" x-cloak class="hm-lightbox" role="dialog" aria-modal="true">
            <!-- Header -->
            <div class="hm-lightbox-header">
                <div style="display:flex; align-items:center; gap:12px; min-width:0;">
                    <button type="button" @click="closeModal()" class="hm-btn hm-btn-secondary" style="padding:6px 10px;">
                        &larr; Back
                    </button>
                    <div style="min-width:0;">
                        <div style="font-size:14px; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" x-text="current?.filename"></div>
                        <div style="font-size:11px; color:#a1a1aa;" x-text="(activeIndex + 1) + ' of ' + items.length"></div>
                    </div>
                </div>
                <button type="button" @click="closeModal()" class="hm-btn hm-btn-secondary" style="padding:6px 10px;" aria-label="Close">
                    &times;
                </button>
            </div>

            <!-- Body -->
            <div class="hm-lightbox-body">
                <!-- Center Image Stage -->
                <div class="hm-lightbox-stage">
                    <button type="button" x-show="items.length > 1" @click="prev()" class="hm-nav-btn" style="left:16px;" aria-label="Previous image">
                        &lsaquo;
                    </button>

                    <template x-if="current">
                        <img :src="current.url" :alt="current.alt_text || current.filename">
                    </template>

                    <button type="button" x-show="items.length > 1" @click="next()" class="hm-nav-btn" style="right:16px;" aria-label="Next image">
                        &rsaquo;
                    </button>
                </div>

                <!-- Right Information Sidebar -->
                <div class="hm-lightbox-sidebar">
                    <div class="hm-info-card">
                        <div style="display:flex; align-items:center; gap:8px; font-size:14px; font-weight:700;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/>
                            </svg>
                            <span>Information</span>
                        </div>

                        <div>
                            <div style="font-size:12px; color:#a1a1aa; margin-bottom:4px;">Name</div>
                            <div class="hm-input" style="background:#111114; color:#d4d4d8; word-break:break-all;" x-text="current?.filename"></div>
                        </div>

                        <div>
                            <label style="display:block; font-size:12px; color:#a1a1aa; margin-bottom:4px;">Alt text</label>
                            <input type="text" class="hm-input" x-model="editAlt" placeholder="Describe this image for SEO">
                            <button
                                type="button"
                                class="hm-btn hm-btn-primary"
                                style="width:100%; margin-top:8px;"
                                @click="saving = true; $wire.updateImageAltText(current.id, editAlt).then(() => { current.alt_text = editAlt; saving = false; })"
                                :disabled="saving"
                            >
                                <span x-text="saving ? 'Saving...' : 'Save Alt Text'"></span>
                            </button>
                        </div>

                        <template x-if="variants.length > 0">
                            <div style="border-top:1px solid #27272a; padding-top:12px;">
                                <label style="display:block; font-size:12px; color:#a1a1aa; margin-bottom:4px;">Variant Image Group</label>
                                <select
                                    class="hm-input"
                                    x-model="editVariantId"
                                    @change="const vid = editVariantId === '' ? null : Number(editVariantId); $wire.updateImageVariant(current.id, vid).then(() => { current.product_variant_id = vid; const match = variants.find(v => v.id === vid); current.variant_name = match ? match.name : 'All Variants'; })"
                                >
                                    <option value="">All Variants (Shared)</option>
                                    <template x-for="v in variants" :key="v.id">
                                        <option :value="String(v.id)" x-text="v.name"></option>
                                    </template>
                                </select>
                            </div>
                        </template>

                        <div style="border-top:1px solid #27272a; padding-top:12px;">
                            <div style="font-size:12px; color:#a1a1aa; margin-bottom:4px;">Details</div>
                            <div style="font-size:13px; color:#e4e4e7;">
                                <span x-text="current?.format"></span>
                                <span x-show="current?.dimensions && current?.dimensions !== '—'">
                                    &bull; <span x-text="current?.dimensions"></span>
                                </span>
                                <span x-show="current?.size && current?.size !== '—'">
                                    &bull; <span x-text="current?.size"></span>
                                </span>
                            </div>
                            <div style="font-size:12px; color:#a1a1aa; margin-top:4px;">
                                Added <span x-text="current?.added_at"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Primary & Delete Actions -->
                    <button
                        type="button"
                        class="hm-btn"
                        :class="current?.is_primary ? 'hm-btn-primary' : 'hm-btn-secondary'"
                        @click="$wire.setPrimaryImage(current.id).then(() => { items.forEach(i => i.is_primary = (i.id === current.id)); })"
                    >
                        <span x-text="current?.is_primary ? '★ Primary Image' : '☆ Set as Primary Image'"></span>
                    </button>

                    <button
                        type="button"
                        class="hm-btn hm-btn-danger"
                        @click="if (confirm('Delete this image?')) { const id = current.id; $wire.deleteGalleryImage(id).then(() => { items = items.filter(i => i.id !== id); if (!items.length) closeModal(); else if (activeIndex >= items.length) activeIndex = items.length - 1; }); }"
                    >
                        Delete Image
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>

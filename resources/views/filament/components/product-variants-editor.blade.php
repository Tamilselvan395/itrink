@php
    $record = $getRecord();
    $variants = $record
        ? $record->variants()->with(['images' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')])->orderBy('sort_order')->orderBy('id')->get()
        : collect();

    $variantPayload = $variants->map(function ($v) {
        return [
            'id' => $v->id,
            'name' => $v->name,
            'sku' => $v->sku ?? '',
            'price' => (float) $v->price,
            'compare_at_price' => $v->compare_at_price !== null ? (float) $v->compare_at_price : '',
            'stock_quantity' => (int) $v->stock_quantity,
            'is_default' => (bool) $v->is_default,
            'is_active' => (bool) $v->is_active,
            'images' => $v->images->map(fn ($img) => [
                'id' => $img->id,
                'url' => $img->image_url,
            ])->values(),
        ];
    })->values();
@endphp

@if ($record)
    <div
        wire:key="variants-split-{{ $variants->pluck('id')->join('-') }}-{{ $variants->map(fn ($v) => $v->images->pluck('id')->join(','))->join('|') }}"
        x-data="{
            variants: @js($variantPayload),
            search: '',
            selectedId: @js($variants->first()?->id),
            addingNew: false,
            newName: '',
            newPrice: '',
            newStock: 50,
            savingVariant: false,
            get filteredVariants() {
                const q = this.search.trim().toLowerCase();
                if (!q) return this.variants;
                return this.variants.filter(v => (v.name || '').toLowerCase().includes(q) || (v.sku || '').toLowerCase().includes(q));
            },
            get activeVariant() {
                return this.variants.find(v => v.id === this.selectedId) || this.variants[0] || null;
            },
            selectVariant(id) {
                this.selectedId = id;
                $wire.set('selectedVariantId', id);
            },
            init() {
                if (this.selectedId) {
                    $wire.set('selectedVariantId', this.selectedId);
                }
            }
        }"
        style="border: 1px solid rgba(161,161,170,0.22); border-radius: 12px; overflow: hidden; background: rgba(255,255,255,0.02);"
    >
        {{-- Top Option Chips Bar (Shopify style) --}}
        <div style="padding: 10px 14px; border-bottom: 1px solid rgba(161,161,170,0.16); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px; background: rgba(161,161,170,0.05);">
            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 6px;">
                <span style="font-size: 12px; font-weight: 600; color: #a1a1aa; margin-right: 4px;">Pack Size</span>
                <template x-for="v in variants" :key="'chip-' + v.id">
                    <button
                        type="button"
                        @click="selectVariant(v.id)"
                        :style="activeVariant && activeVariant.id === v.id
                            ? 'padding: 3px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; background: #538311; color: #fff; border: 1px solid #538311; cursor: pointer;'
                            : 'padding: 3px 10px; border-radius: 6px; font-size: 12px; font-weight: 500; background: rgba(161,161,170,0.12); color: inherit; border: 1px solid rgba(161,161,170,0.22); cursor: pointer;'"
                        x-text="v.name"
                    ></button>
                </template>
            </div>

            <button
                type="button"
                @click="addingNew = !addingNew"
                style="padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; background: rgba(161,161,170,0.14); border: 1px solid rgba(161,161,170,0.25); cursor: pointer;"
            >
                + Add variant
            </button>
        </div>

        {{-- Inline Add New Variant Form --}}
        <div x-show="addingNew" x-cloak style="padding: 12px 14px; border-bottom: 1px solid rgba(161,161,170,0.16); background: rgba(83,131,17,0.06); display: flex; flex-wrap: wrap; align-items: flex-end; gap: 10px;">
            <div style="flex: 2; min-width: 140px;">
                <label style="display: block; font-size: 11px; color: #a1a1aa; margin-bottom: 4px;">Variant Name</label>
                <input type="text" x-model="newName" placeholder="e.g. 250g, 500g, 1kg" style="width: 100%; border-radius: 8px; border: 1px solid rgba(161,161,170,0.3); background: rgba(0,0,0,0.25); padding: 6px 10px; font-size: 13px;">
            </div>
            <div style="flex: 1; min-width: 100px;">
                <label style="display: block; font-size: 11px; color: #a1a1aa; margin-bottom: 4px;">Price (₹)</label>
                <input type="number" step="0.01" x-model="newPrice" placeholder="349" style="width: 100%; border-radius: 8px; border: 1px solid rgba(161,161,170,0.3); background: rgba(0,0,0,0.25); padding: 6px 10px; font-size: 13px;">
            </div>
            <div style="flex: 1; min-width: 90px;">
                <label style="display: block; font-size: 11px; color: #a1a1aa; margin-bottom: 4px;">Stock</label>
                <input type="number" x-model="newStock" style="width: 100%; border-radius: 8px; border: 1px solid rgba(161,161,170,0.3); background: rgba(0,0,0,0.25); padding: 6px 10px; font-size: 13px;">
            </div>
            <button
                type="button"
                @click="if (!newName.trim() || newPrice === '') return; $wire.createNewVariant(newName.trim(), Number(newPrice), Number(newStock || 0)).then((id) => { addingNew = false; newName = ''; newPrice = ''; if (id) selectVariant(id); })"
                style="padding: 7px 14px; border-radius: 8px; font-size: 12px; font-weight: 600; background: #538311; color: #fff; border: none; cursor: pointer;"
            >
                Create
            </button>
        </div>

        {{-- Split-Pane Body --}}
        <div style="display: grid; grid-template-columns: minmax(220px, 260px) 1fr; min-height: 360px;">
            {{-- Left List Pane --}}
            <div style="border-right: 1px solid rgba(161,161,170,0.16); padding: 12px; display: flex; flex-direction: column; gap: 10px; background: rgba(0,0,0,0.12);">
                <input
                    type="text"
                    x-model="search"
                    placeholder="Search variants..."
                    style="width: 100%; border-radius: 8px; border: 1px solid rgba(161,161,170,0.24); background: rgba(255,255,255,0.04); padding: 6px 10px; font-size: 12.5px;"
                >

                <div style="font-size: 11px; color: #a1a1aa; font-weight: 600; padding: 0 4px;">
                    <span x-text="filteredVariants.length"></span> <span x-text="filteredVariants.length === 1 ? 'variant' : 'variants'"></span>
                </div>

                <div style="display: flex; flex-direction: column; gap: 4px; max-height: 360px; overflow-y: auto;">
                    <template x-for="v in filteredVariants" :key="'row-' + v.id">
                        <button
                            type="button"
                            @click="selectVariant(v.id)"
                            :style="activeVariant && activeVariant.id === v.id
                                ? 'width: 100%; text-align: left; padding: 8px 10px; border-radius: 10px; background: rgba(83,131,17,0.16); border: 1px solid rgba(83,131,17,0.45); display: flex; align-items: center; gap: 10px; cursor: pointer;'
                                : 'width: 100%; text-align: left; padding: 8px 10px; border-radius: 10px; background: transparent; border: 1px solid transparent; display: flex; align-items: center; gap: 10px; cursor: pointer;'"
                        >
                            <div style="width: 36px; height: 36px; border-radius: 8px; overflow: hidden; background: rgba(161,161,170,0.14); flex-shrink: 0; display: flex; align-items: center; justify-content: center;">
                                <template x-if="v.images.length > 0">
                                    <img :src="v.images[0].url" :alt="v.name" style="width: 100%; height: 100%; object-fit: cover;">
                                </template>
                                <template x-if="v.images.length === 0">
                                    <span style="font-size: 10px; color: #a1a1aa;">IMG</span>
                                </template>
                            </div>
                            <div style="min-width: 0; flex: 1;">
                                <div style="font-size: 13px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" x-text="v.name"></div>
                                <div style="font-size: 11px; color: #a1a1aa; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    ₹<span x-text="Number(v.price).toFixed(0)"></span> &middot; <span x-text="v.stock_quantity"></span> available
                                </div>
                            </div>
                        </button>
                    </template>
                </div>
            </div>

            {{-- Right Selected Variant Detail Pane --}}
            <div style="padding: 16px 18px;">
                <template x-if="activeVariant">
                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        {{-- Selected Variant Header --}}
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; padding-bottom: 12px; border-bottom: 1px solid rgba(161,161,170,0.14);">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <div style="width: 44px; height: 44px; border-radius: 10px; overflow: hidden; background: rgba(161,161,170,0.14); flex-shrink: 0; display: flex; align-items: center; justify-content: center;">
                                    <template x-if="activeVariant.images.length > 0">
                                        <img :src="activeVariant.images[0].url" :alt="activeVariant.name" style="width: 100%; height: 100%; object-fit: cover;">
                                    </template>
                                    <template x-if="activeVariant.images.length === 0">
                                        <span style="font-size: 11px; color: #a1a1aa;">IMG</span>
                                    </template>
                                </div>
                                <div>
                                    <div style="font-size: 15px; font-weight: 700;" x-text="activeVariant.name"></div>
                                    <div style="font-size: 12px; color: #a1a1aa;" x-text="activeVariant.images.length + ' variant image(s)'"></div>
                                </div>
                            </div>

                            <div style="display: flex; align-items: center; gap: 8px;">
                                <button
                                    type="button"
                                    @click="savingVariant = true; $wire.saveVariantDetails(activeVariant.id, activeVariant).then(() => { savingVariant = false; })"
                                    :disabled="savingVariant"
                                    style="padding: 6px 14px; border-radius: 8px; font-size: 12px; font-weight: 600; background: #538311; color: #fff; border: none; cursor: pointer;"
                                    x-text="savingVariant ? 'Saving...' : 'Save Variant'"
                                ></button>
                                <button
                                    type="button"
                                    @click="if (confirm('Delete variant ' + activeVariant.name + '?')) { const id = activeVariant.id; $wire.deleteVariantRecord(id).then(() => { variants = variants.filter(x => x.id !== id); selectedId = variants[0]?.id || null; }); }"
                                    style="padding: 6px 10px; border-radius: 8px; font-size: 12px; font-weight: 600; background: rgba(239,68,68,0.14); color: #f87171; border: 1px solid rgba(239,68,68,0.3); cursor: pointer;"
                                >
                                    Delete
                                </button>
                            </div>
                        </div>

                        {{-- Variant Images Group (Upload Multiple for THIS variant) --}}
                        <div>
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                                <span style="font-size: 12px; font-weight: 600; color: #a1a1aa;">Variant Images (Upload Multiple)</span>
                            </div>
                            <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                                <template x-for="img in activeVariant.images" :key="'vimg-' + img.id">
                                    <div style="position: relative; width: 68px; height: 68px; border-radius: 10px; overflow: hidden; border: 1px solid rgba(161,161,170,0.25);">
                                        <img :src="img.url" style="width: 100%; height: 100%; object-fit: cover;">
                                        <button
                                            type="button"
                                            @click="if (confirm('Remove image from this variant?')) { $wire.deleteGalleryImage(img.id).then(() => { activeVariant.images = activeVariant.images.filter(i => i.id !== img.id); }); }"
                                            style="position: absolute; top: 3px; right: 3px; width: 18px; height: 18px; border-radius: 9999px; background: rgba(0,0,0,0.75); color: #fff; border: none; font-size: 11px; line-height: 1; cursor: pointer;"
                                            title="Delete image"
                                        >&times;</button>
                                    </div>
                                </template>

                                <label style="width: 68px; height: 68px; border-radius: 10px; border: 2px dashed rgba(161,161,170,0.35); display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 2px; cursor: pointer; color: #a1a1aa; font-size: 11px;">
                                    <input
                                        type="file"
                                        multiple
                                        accept="image/*"
                                        wire:model="newVariantImages"
                                        @change="$wire.set('selectedVariantId', activeVariant.id)"
                                        style="display: none;"
                                    >
                                    <span wire:loading.remove wire:target="newVariantImages" style="font-size: 18px; line-height: 1;">+</span>
                                    <span wire:loading.remove wire:target="newVariantImages" style="font-size: 10px;">Upload</span>
                                    <span wire:loading wire:target="newVariantImages" style="font-size: 10px; color: #a3e635;">...</span>
                                </label>
                            </div>
                        </div>

                        {{-- Price & Compare-at Price --}}
                        <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px;">
                            <div>
                                <label style="display: block; font-size: 12px; color: #a1a1aa; margin-bottom: 4px;">Variant Name</label>
                                <input type="text" x-model="activeVariant.name" style="width: 100%; border-radius: 8px; border: 1px solid rgba(161,161,170,0.25); background: rgba(255,255,255,0.04); padding: 7px 10px; font-size: 13px;">
                            </div>
                            <div>
                                <label style="display: block; font-size: 12px; color: #a1a1aa; margin-bottom: 4px;">SKU</label>
                                <input type="text" x-model="activeVariant.sku" style="width: 100%; border-radius: 8px; border: 1px solid rgba(161,161,170,0.25); background: rgba(255,255,255,0.04); padding: 7px 10px; font-size: 13px;">
                            </div>
                            <div>
                                <label style="display: block; font-size: 12px; color: #a1a1aa; margin-bottom: 4px;">Price (₹)</label>
                                <input type="number" step="0.01" x-model="activeVariant.price" style="width: 100%; border-radius: 8px; border: 1px solid rgba(161,161,170,0.25); background: rgba(255,255,255,0.04); padding: 7px 10px; font-size: 13px;">
                            </div>
                            <div>
                                <label style="display: block; font-size: 12px; color: #a1a1aa; margin-bottom: 4px;">Compare-at Price (₹)</label>
                                <input type="number" step="0.01" x-model="activeVariant.compare_at_price" style="width: 100%; border-radius: 8px; border: 1px solid rgba(161,161,170,0.25); background: rgba(255,255,255,0.04); padding: 7px 10px; font-size: 13px;">
                            </div>
                            <div>
                                <label style="display: block; font-size: 12px; color: #a1a1aa; margin-bottom: 4px;">Available Stock</label>
                                <input type="number" x-model="activeVariant.stock_quantity" style="width: 100%; border-radius: 8px; border: 1px solid rgba(161,161,170,0.25); background: rgba(255,255,255,0.04); padding: 7px 10px; font-size: 13px;">
                            </div>
                            <div style="display: flex; align-items: center; gap: 16px; padding-top: 20px;">
                                <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 12.5px; cursor: pointer;">
                                    <input type="checkbox" x-model="activeVariant.is_default">
                                    <span>Default</span>
                                </label>
                                <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 12.5px; cursor: pointer;">
                                    <input type="checkbox" x-model="activeVariant.is_active">
                                    <span>Active</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </template>

                <template x-if="!activeVariant">
                    <div style="padding: 36px 12px; text-align: center; font-size: 13px; color: #a1a1aa;">
                        No variants yet. Click <strong>+ Add variant</strong> above to create 250g, 500g, or 1kg packs.
                    </div>
                </template>
            </div>
        </div>
    </div>
@endif

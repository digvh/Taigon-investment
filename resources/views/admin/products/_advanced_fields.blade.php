@php
    $editingProduct = $product ?? null;
    $existingSpecs = $editingProduct ? $editingProduct->specifications->keyBy('spec_key') : collect();
    $initialCategory = old('category', $editingProduct ? $editingProduct->getRawOriginal('category') : '');
    $initialTemplate = \App\Models\ProductSpecification::templatesForCategory($initialCategory);
    $customExistingSpecs = $editingProduct
        ? $editingProduct->specifications->filter(fn ($s) => !array_key_exists($s->spec_key, $initialTemplate))->values()
        : collect();
    $existingVariants = old('variants', $editingProduct ? $editingProduct->variants->toArray() : []);
@endphp

<div class="advanced-catalog-fields">
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:1rem; margin-top:1rem;">
        <div class="form-group">
            <label>Discount / Sale Price (TShs)</label>
            <input type="number" name="discount_price" step="100" min="0"
                   value="{{ old('discount_price', $editingProduct?->discount_price) }}"
                   placeholder="Optional lower sale price">
            @error('discount_price') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>SKU / Product Code</label>
            <input type="text" name="sku"
                   value="{{ old('sku', $editingProduct?->sku) }}"
                   placeholder="Auto-generated if blank">
            @error('sku') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Barcode (EAN / UPC / Code128)</label>
            <input type="text" name="barcode"
                   value="{{ old('barcode', $editingProduct?->barcode) }}"
                   placeholder="Optional barcode">
            @error('barcode') <span class="error">{{ $message }}</span> @enderror
        </div>
    </div>

    <div style="display:flex; gap:1.5rem; flex-wrap:wrap; margin:1rem 0 1.5rem;">
        <label style="display:inline-flex; align-items:center; gap:0.5rem; cursor:pointer; font-weight:600;">
            <input type="checkbox" name="is_featured" value="1"
                   {{ old('is_featured', $editingProduct?->is_featured) ? 'checked' : '' }}
                   style="width:auto;">
            Featured Product
        </label>
        <label style="display:inline-flex; align-items:center; gap:0.5rem; cursor:pointer; font-weight:600;">
            <input type="checkbox" name="is_new_arrival" value="1"
                   {{ old('is_new_arrival', $editingProduct?->is_new_arrival) ? 'checked' : '' }}
                   style="width:auto;">
            New Arrival Badge
        </label>
    </div>

    <!-- Gallery Images -->
    <div class="sub-panel">
        <h3><i class="fas fa-images"></i> Additional Gallery Images</h3>
        <div class="form-group">
            <label>Upload Multiple Gallery Images (up to 8)</label>
            <input type="file" name="gallery_images[]" accept="image/*" multiple>
            <small>Additional images shown in the product detail gallery with zoom.</small>
        </div>

        @if($editingProduct && $editingProduct->images->count() > 0)
            <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(110px, 1fr)); gap:0.75rem; margin-top:0.75rem;">
                @foreach($editingProduct->images as $img)
                    <div style="border:1px solid var(--border); border-radius:10px; padding:0.4rem; text-align:center;">
                        <img src="{{ $img->url }}" alt="{{ $img->alt_text }}" style="width:100%; height:72px; object-fit:cover; border-radius:6px; margin-bottom:0.35rem;">
                        <label style="display:inline-flex; align-items:center; gap:0.3rem; font-size:0.75rem; color:var(--danger); cursor:pointer;">
                            <input type="checkbox" name="remove_image_ids[]" value="{{ $img->id }}" style="width:auto;">
                            Remove
                        </label>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Category-Specific Technical Specifications -->
    <div class="sub-panel">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.5rem; margin-bottom:0.75rem;">
            <h3 style="margin:0;"><i class="fas fa-microchip"></i> Technical Specifications</h3>
            <button type="button" id="addCustomSpecBtn" class="btn-secondary" style="padding:0.4rem 0.85rem; font-size:0.78rem;">
                + Add Custom Spec
            </button>
        </div>
        <div id="categorySpecsGrid" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:0.85rem;">
            @foreach($initialTemplate as $specKey => $specLabel)
                @php
                    $val = old("specs.{$specKey}.value", $existingSpecs->get($specKey)?->spec_value ?? '');
                @endphp
                <div class="form-group">
                    <label>{{ $specLabel }}</label>
                    <input type="hidden" name="specs[{{ $specKey }}][label]" value="{{ $specLabel }}">
                    <input type="text" name="specs[{{ $specKey }}][value]" value="{{ $val }}" placeholder="Enter {{ strtolower($specLabel) }}">
                </div>
            @endforeach
        </div>

        <div id="customSpecsList" style="display:grid; gap:0.65rem; margin-top:0.85rem;">
            @foreach($customExistingSpecs as $idx => $cs)
                <div class="custom-spec-row" style="display:grid; grid-template-columns:1fr 1fr auto; gap:0.5rem; align-items:center;">
                    <input type="text" name="custom_specs[{{ $idx }}][label]" value="{{ $cs->spec_label }}" placeholder="Specification Name">
                    <input type="text" name="custom_specs[{{ $idx }}][value]" value="{{ $cs->spec_value }}" placeholder="Value">
                    <button type="button" class="btn-danger remove-row-btn" style="padding:0.5rem 0.75rem;">&times;</button>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Product Variants / Configurations -->
    <div class="sub-panel">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.5rem; margin-bottom:0.75rem;">
            <h3 style="margin:0;"><i class="fas fa-layer-group"></i> Configurations / Variants (Optional)</h3>
            <button type="button" id="addVariantBtn" class="btn-secondary" style="padding:0.4rem 0.85rem; font-size:0.78rem;">
                + Add Variant
            </button>
        </div>
        <input type="hidden" name="variants_submitted" value="1">
        <p style="font-size:0.82rem; color:var(--text-light); margin-bottom:0.75rem;">
            Add RAM/SSD, storage, or model configurations if this product has multiple selectable options.
        </p>
        <div id="variantsList" style="display:grid; gap:0.65rem;">
            @foreach($existingVariants as $idx => $variant)
                <div class="variant-row" style="display:grid; grid-template-columns:2fr 1.2fr 1.2fr 1fr auto; gap:0.5rem; align-items:center;">
                    <input type="hidden" name="variants[{{ $idx }}][id]" value="{{ $variant['id'] ?? '' }}">
                    <input type="text" name="variants[{{ $idx }}][name]" value="{{ $variant['name'] ?? '' }}" placeholder="e.g. 16GB RAM / 512GB SSD">
                    <input type="text" name="variants[{{ $idx }}][sku]" value="{{ $variant['sku'] ?? '' }}" placeholder="Variant SKU">
                    <input type="number" step="100" min="0" name="variants[{{ $idx }}][price]" value="{{ $variant['price'] ?? '' }}" placeholder="Price (TShs)">
                    <input type="number" min="0" name="variants[{{ $idx }}][stock_quantity]" value="{{ $variant['stock_quantity'] ?? 0 }}" placeholder="Stock">
                    <button type="button" class="btn-danger remove-row-btn" style="padding:0.5rem 0.75rem;">&times;</button>
                </div>
            @endforeach
        </div>
    </div>
</div>

<style>
    .sub-panel {
        margin-top: 1.25rem;
        padding: 1.25rem;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(16, 185, 129, 0.2);
    }
    .sub-panel h3 {
        font-size: 1rem;
        font-weight: 700;
        color: var(--emerald-bright);
        margin-bottom: 0.75rem;
    }
    @media (max-width: 768px) {
        .variant-row, .custom-spec-row {
            grid-template-columns: 1fr !important;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const specTemplates = @json($specTemplates ?? []);
    const categorySelect = document.querySelector('select[name="category"]');
    const specsGrid = document.getElementById('categorySpecsGrid');

    function resolveTemplateKey(categoryName) {
        const c = (categoryName || '').toLowerCase();
        if (c.includes('laptop') || c.includes('desktop') || c.includes('server')) return 'laptops';
        if (c.includes('network')) return 'networking';
        if (c.includes('cctv') || c.includes('camera')) return 'cctv';
        if (c.includes('printer') || c.includes('scanner')) return 'printers';
        return 'default';
    }

    if (categorySelect && specsGrid) {
        categorySelect.addEventListener('change', function() {
            const currentValues = {};
            specsGrid.querySelectorAll('input[type="text"]').forEach(inp => {
                currentValues[inp.name] = inp.value;
            });

            const template = specTemplates[resolveTemplateKey(this.value)] || specTemplates.default || {};
            specsGrid.innerHTML = '';

            Object.entries(template).forEach(([key, label]) => {
                const group = document.createElement('div');
                group.className = 'form-group';

                const lbl = document.createElement('label');
                lbl.textContent = label;

                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = `specs[${key}][label]`;
                hidden.value = label;

                const input = document.createElement('input');
                input.type = 'text';
                input.name = `specs[${key}][value]`;
                input.placeholder = 'Enter ' + label.toLowerCase();
                input.value = currentValues[input.name] || '';

                group.appendChild(lbl);
                group.appendChild(hidden);
                group.appendChild(input);
                specsGrid.appendChild(group);
            });
        });
    }

    let customSpecIdx = document.querySelectorAll('.custom-spec-row').length;
    document.getElementById('addCustomSpecBtn')?.addEventListener('click', function() {
        const list = document.getElementById('customSpecsList');
        const row = document.createElement('div');
        row.className = 'custom-spec-row';
        row.style.cssText = 'display:grid; grid-template-columns:1fr 1fr auto; gap:0.5rem; align-items:center;';
        row.innerHTML = `
            <input type="text" name="custom_specs[${customSpecIdx}][label]" placeholder="Specification Name">
            <input type="text" name="custom_specs[${customSpecIdx}][value]" placeholder="Value">
            <button type="button" class="btn-danger remove-row-btn" style="padding:0.5rem 0.75rem;">&times;</button>
        `;
        list.appendChild(row);
        customSpecIdx++;
    });

    let variantIdx = document.querySelectorAll('.variant-row').length;
    document.getElementById('addVariantBtn')?.addEventListener('click', function() {
        const list = document.getElementById('variantsList');
        const row = document.createElement('div');
        row.className = 'variant-row';
        row.style.cssText = 'display:grid; grid-template-columns:2fr 1.2fr 1.2fr 1fr auto; gap:0.5rem; align-items:center;';
        row.innerHTML = `
            <input type="text" name="variants[${variantIdx}][name]" placeholder="e.g. 16GB RAM / 512GB SSD">
            <input type="text" name="variants[${variantIdx}][sku]" placeholder="Variant SKU">
            <input type="number" step="100" min="0" name="variants[${variantIdx}][price]" placeholder="Price (TShs)">
            <input type="number" min="0" name="variants[${variantIdx}][stock_quantity]" value="0" placeholder="Stock">
            <button type="button" class="btn-danger remove-row-btn" style="padding:0.5rem 0.75rem;">&times;</button>
        `;
        list.appendChild(row);
        variantIdx++;
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-row-btn')) {
            e.target.closest('.custom-spec-row, .variant-row')?.remove();
        }
    });
});
</script>

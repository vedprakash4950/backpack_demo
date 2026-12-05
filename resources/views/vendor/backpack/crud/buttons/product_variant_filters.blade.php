<form method="GET" action="{{ backpack_url('product-variant') }}" class="d-flex flex-wrap align-items-end gap-2 mb-2" aria-label="Filter product variants">
    <div>
        <label for="variant-filter-product" class="form-label mb-1">Product</label>
        <select id="variant-filter-product" name="product_id" class="form-select form-select-sm">
            <option value="">All products</option>
            @foreach ($button->meta['products'] as $product)
                <option value="{{ $product->id }}" @selected((string) request('product_id') === (string) $product->id)>
                    {{ $product->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="variant-filter-status" class="form-label mb-1">Status</label>
        <select id="variant-filter-status" name="status" class="form-select form-select-sm">
            <option value="">All statuses</option>
            <option value="1" @selected(request('status') === '1')>Active</option>
            <option value="0" @selected(request('status') === '0')>Inactive</option>
        </select>
    </div>
    <button type="submit" class="btn btn-sm btn-primary">Filter</button>
    <a href="{{ backpack_url('product-variant') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
</form>

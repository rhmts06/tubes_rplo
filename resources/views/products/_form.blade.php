@php($editing = $product->exists)
<form class="panel form-card" method="POST" enctype="multipart/form-data" novalidate
      action="{{ $editing ? route('products.update', $product) : route('products.store') }}" id="product-form">
    @csrf
    @if ($editing) @method('PUT') @endif

    <x-field name="name" label="Nama produk" :value="$product->name" maxlength="120" autofocus required />

    <div class="form-row two">
        <div class="field">
            <label for="category_id">Kategori</label>
            <select id="category_id" name="category_id" class="input @error('category_id') is-invalid @enderror">
                <option value="">Pilih kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id')<p class="error">{{ $message }}</p>@enderror
        </div>
        <x-field name="new_category" label="Atau kategori baru" maxlength="60" hint="Isi jika kategori belum ada di daftar." />
    </div>

    <div class="form-row two">
        <x-field name="stock" label="Jumlah stok" type="number" min="0" inputmode="numeric" :value="$product->stock" required />
        <x-field name="min_stock" label="Batas stok menipis" type="number" min="0" inputmode="numeric" :value="$product->min_stock" hint="Pemberitahuan muncul di dashboard bila stok sama dengan atau di bawah angka ini." required />
    </div>

    <div class="form-row two">
        <x-field name="cost_price" label="Harga modal (Rp)" type="number" min="0" inputmode="numeric" :value="$product->cost_price" required />
        <x-field name="sell_price" label="Harga jual (Rp)" type="number" min="0" inputmode="numeric" :value="$product->sell_price" required />
    </div>

    <div class="preview" aria-live="polite">
        <div class="line"><span>Keuntungan per unit</span><b id="pv-unit">Rp 0</b></div>
        <div class="line strong"><span>Potensi keuntungan (dari stok)</span><b id="pv-total">Rp 0</b></div>
    </div>

    <div class="field">
        <label for="photo">Foto produk (opsional)</label>
        <div class="photo-field">
            <div class="thumb" id="photo-preview">
                @if ($product->photo_url)<img src="{{ $product->photo_url }}" alt="">@else{{ $editing ? mb_strtoupper(mb_substr($product->name, 0, 1)) : '+' }}@endif
            </div>
            <div style="flex:1">
                <input id="photo" name="photo" type="file" accept="image/png,image/jpeg,image/webp" class="input @error('photo') is-invalid @enderror" style="padding-top:10px">
                <p class="hint" style="margin-top:6px">JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
            </div>
        </div>
        @error('photo')<p class="error">{{ $message }}</p>@enderror
    </div>

    <div class="form-actions">
        <button class="btn btn-primary" type="submit">{{ $editing ? 'Simpan perubahan' : 'Simpan produk' }}</button>
        <a class="btn btn-ghost" href="{{ route('products.index') }}">Batal</a>
    </div>
</form>

@push('scripts')
    <script src="{{ asset('js/product-form.js') }}" defer></script>
@endpush

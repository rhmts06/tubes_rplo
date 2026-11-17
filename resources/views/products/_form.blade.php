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
        <x-field name="cost_price" label="Harga modal satuan (Rp)" type="number" min="0" inputmode="numeric" :value="$product->cost_price" required />
        <x-field name="sell_price" label="Harga jual satuan (Rp)" type="number" min="0" inputmode="numeric" :value="$product->sell_price" required />
    </div>

    <div class="form-row two">
        <x-field name="wholesale_cost_price" label="Harga modal grosir (Rp) (opsional)" type="number" min="0" inputmode="numeric" :value="$product->wholesale_cost_price" hint="Kosongkan jika tidak dijual grosir." />
        <x-field name="wholesale_price" label="Harga jual grosir (Rp) (opsional)" type="number" min="0" inputmode="numeric" :value="$product->wholesale_price" hint="Kosongkan jika tidak dijual grosir." />
    </div>

    <div class="preview" aria-live="polite">
        <div class="line"><span>Keuntungan per unit (Satuan)</span><b id="pv-unit">Rp 0</b></div>
        <div class="line" id="pv-wholesale-row" @if(is_null(old('wholesale_price', $product->wholesale_price)) && is_null(old('wholesale_cost_price', $product->wholesale_cost_price))) hidden @endif>
            <span>Keuntungan per grosir</span><b id="pv-wholesale">Rp 0</b>
        </div>
        <div class="line strong"><span>Potensi keuntungan satuan (dari stok)</span><b id="pv-total">Rp 0</b></div>
    </div>

    @php($cropMeta = $product->photo_crop_meta)
    <div class="field">
        <label for="photo">Foto produk (opsional)</label>
        <input type="hidden" name="cropped_photo" id="cropped-photo" value="">
        <input type="hidden" name="crop_zoom" id="crop-zoom" value="{{ $cropMeta['zoom'] }}">
        <input type="hidden" name="crop_x" id="crop-x" value="{{ $cropMeta['x'] }}">
        <input type="hidden" name="crop_y" id="crop-y" value="{{ $cropMeta['y'] }}">
        <div class="photo-field">
            <div class="photo-frame-col">
                <div class="thumb pos-frame-preview {{ $product->photo ? 'is-interactive' : '' }}" id="photo-preview"
                     data-initial-photo="{{ $product->editor_photo_src ?? '' }}"
                     data-crop-zoom="{{ $cropMeta['zoom'] }}"
                     data-crop-x="{{ $cropMeta['x'] }}"
                     data-crop-y="{{ $cropMeta['y'] }}"
                     data-initial-letter="{{ $editing ? mb_strtoupper(mb_substr($product->name, 0, 1)) : '+' }}"
                     title="Geser untuk mengatur posisi gambar di dalam frame kasir">
                    @if ($product->photo_url)<img src="{{ $product->photo_url }}" alt="">@else{{ $editing ? mb_strtoupper(mb_substr($product->name, 0, 1)) : '+' }}@endif
                </div>
                <span class="photo-frame-caption">Frame Tampilan Kasir (4:3)</span>
            </div>
            <div class="photo-controls-col">
                <input id="photo" name="photo" type="file" accept="image/png,image/jpeg,image/webp" class="input @error('photo') is-invalid @enderror" style="padding-top:10px">
                <p class="hint" style="margin-top:6px">
                    @if ($product->photo)
                        Foto saat ini sudah tersimpan. Anda dapat langsung mengatur ulang ukuran & posisinya di bawah tanpa perlu memilih foto ulang.
                    @else
                        JPG, PNG, atau WEBP. Maksimal 2 MB.
                    @endif
                </p>

                <div class="photo-adjuster" id="photo-adjuster" @if (! $product->photo) hidden @endif>
                    <div class="photo-adjuster-head">
                        <span class="photo-adjuster-title">Sesuaikan Ukuran & Posisi Gambar</span>
                        <span class="photo-zoom-badge" id="photo-zoom-val">{{ $cropMeta['zoom'] }}%</span>
                    </div>
                    <div class="photo-zoom-row">
                        <button type="button" class="photo-zoom-btn" id="photo-zoom-out" aria-label="Perkecil gambar" title="Perkecil">−</button>
                        <input type="range" id="photo-zoom" class="photo-zoom-slider" min="25" max="300" step="1" value="{{ $cropMeta['zoom'] }}" aria-label="Ukuran gambar">
                        <button type="button" class="photo-zoom-btn" id="photo-zoom-in" aria-label="Perbesar gambar" title="Perbesar">+</button>
                    </div>
                    <div class="photo-fit-actions">
                        <button type="button" class="photo-fit-btn is-active" id="photo-fit-contain">Pas Frame (Utuh)</button>
                        <button type="button" class="photo-fit-btn" id="photo-fit-cover">Penuhi Frame</button>
                        <button type="button" class="photo-fit-btn" id="photo-reset-pos">Tengah</button>
                    </div>
                    <p class="photo-adjuster-hint">Tips: Geser langsung gambar pada kotak frame di samping dan atur slider ukuran sesuai keinginan.</p>
                </div>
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
    <script src="{{ asset('js/product-form.js') }}?v={{ filemtime(public_path('js/product-form.js')) }}" defer></script>
@endpush

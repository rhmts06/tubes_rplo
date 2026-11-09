<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'category_id' => ['required_without:new_category', 'nullable', 'exists:categories,id'],
            'new_category' => ['nullable', 'string', 'max:60'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'min_stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'cost_price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'sell_price' => ['required', 'integer', 'min:0', 'max:100000000', 'gte:cost_price'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama produk',
            'category_id' => 'kategori',
            'new_category' => 'kategori baru',
            'stock' => 'stok',
            'min_stock' => 'batas stok menipis',
            'cost_price' => 'harga modal',
            'sell_price' => 'harga jual',
            'photo' => 'foto',
        ];
    }

    public function messages(): array
    {
        return [
            'sell_price.gte' => 'Harga jual tidak boleh lebih rendah dari harga modal.',
            'category_id.required_without' => 'Pilih kategori atau isi kategori baru.',
        ];
    }
}

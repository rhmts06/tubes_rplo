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
        $wholesalePriceRules = ['nullable', 'integer', 'min:0', 'max:100000000'];
        if ($this->filled('wholesale_cost_price')) {
            $wholesalePriceRules[] = 'gte:wholesale_cost_price';
        }

        return [
            'name' => ['required', 'string', 'max:120'],
            'category_id' => ['required_without:new_category', 'nullable', 'exists:categories,id'],
            'new_category' => ['nullable', 'string', 'max:60'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'min_stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'cost_price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'sell_price' => ['required', 'integer', 'min:0', 'max:100000000', 'gte:cost_price'],
            'wholesale_cost_price' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'wholesale_price' => $wholesalePriceRules,
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'cropped_photo' => [
                'nullable',
                'bail',
                'string',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! preg_match('/^data:image\/(png|jpeg|jpg|webp);base64,(.+)$/i', $value, $matches)
                        || base64_decode($matches[2], true) === false) {
                        $fail('Foto hasil pemotongan tidak valid. Unggah ulang foto atau pilih ulang area pemotongan.');
                    }
                },
            ],
            'crop_zoom' => ['nullable', 'numeric'],
            'crop_x' => ['nullable', 'numeric'],
            'crop_y' => ['nullable', 'numeric'],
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
            'cost_price' => 'harga modal satuan',
            'sell_price' => 'harga jual satuan',
            'wholesale_cost_price' => 'harga modal grosir',
            'wholesale_price' => 'harga jual grosir',
            'photo' => 'foto',
            'cropped_photo' => 'foto hasil pemotongan',
        ];
    }

    public function messages(): array
    {
        return [
            'sell_price.gte' => 'Harga jual satuan tidak boleh lebih rendah dari harga modal satuan.',
            'wholesale_price.gte' => 'Harga jual grosir tidak boleh lebih rendah dari harga modal grosir.',
            'category_id.required_without' => 'Pilih kategori atau isi kategori baru.',
        ];
    }
}

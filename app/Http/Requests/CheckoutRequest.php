<?php

namespace App\Http\Requests;

use App\Models\Transaction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:100000'],
            'items.*.price_type' => ['nullable', Rule::in(['satuan', 'grosir'])],
            'payment_method' => ['required', Rule::in(array_keys(Transaction::METHODS))],
            'customer_name' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Keranjang masih kosong.',
            'items.min' => 'Keranjang masih kosong.',
            'payment_method.required' => 'Pilih metode pembayaran Tunai, Utang, atau QRIS.',
            'payment_method.in' => 'Metode pembayaran harus Tunai, Utang, atau QRIS.',
        ];
    }
}

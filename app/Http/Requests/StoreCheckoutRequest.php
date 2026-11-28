<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCheckoutRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'min:9', 'max:25'],
            'delivery_address' => ['required', 'string', 'max:1000'],
            'delivery_date' => ['required', 'date', 'after_or_equal:today'],
            'greeting_card' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', Rule::in(array_keys(Order::paymentMethods()))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customer_name.required' => 'Nama penerima atau pemesan wajib diisi.',
            'customer_phone.required' => 'Nomor WhatsApp/telepon wajib diisi.',
            'delivery_address.required' => 'Alamat pengiriman lengkap wajib diisi.',
            'delivery_date.required' => 'Tanggal pengiriman wajib dipilih.',
            'delivery_date.after_or_equal' => 'Tanggal pengiriman minimal hari ini.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
        ];
    }
}

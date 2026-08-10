<?php

namespace App\Http\Requests;

use App\Models\Service;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreTransactionRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'exists:customers,id'],
            'entry_date' => ['required', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.service_id' => [
                'required',
                'integer',
                function (string $attribute, mixed $value, Closure $fail): void {
                    $service = Service::find($value);
                    if (! $service) {
                        $fail('Layanan tidak ditemukan.');
                    } elseif (! $service->is_active) {
                        $fail('Layanan dipilih sedang tidak aktif.');
                    }
                },
            ],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customer_id.required' => 'Pelanggan wajib dipilih.',
            'customer_id.exists' => 'Pelanggan tidak ditemukan.',
            'entry_date.required' => 'Tanggal masuk wajib diisi.',
            'items.required' => 'Minimal satu layanan wajib ditambahkan.',
            'items.min' => 'Minimal satu layanan wajib ditambahkan.',
            'items.*.service_id.required' => 'Layanan wajib dipilih.',
            'items.*.quantity.required' => 'Quantity/berat wajib diisi.',
            'items.*.quantity.numeric' => 'Quantity/berat harus berupa angka.',
            'items.*.quantity.min' => 'Quantity/berat minimal 0.01.',
        ];
    }
}

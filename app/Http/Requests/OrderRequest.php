<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'event_id' => ['required', 'exists:events,id'],
            'tickets' => ['required', 'array'],
            'tickets.*' => ['integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'event_id.required' => 'Event wajib dipilih.',
            'tickets.required' => 'Silakan pilih jenis tiket yang ingin didaftar.',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'poster' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'location_type' => ['required', 'in:offline,online,hybrid'],
            'location_name' => ['required', 'string', 'max:255'],
            'location_address' => ['nullable', 'string', 'max:500'],
            'maps_url' => ['nullable', 'url', 'max:500'],
            'meeting_link' => ['nullable', 'url', 'max:500'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'registration_start' => ['nullable', 'date'],
            'registration_end' => ['nullable', 'date', 'before_or_equal:end_date'],
            'organizer_name' => ['required', 'string', 'max:255'],
            'organizer_contact' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:draft,published,cancelled,completed'],
            'is_featured' => ['nullable', 'boolean'],
            'ticket_types' => ['nullable', 'array'],
            'ticket_types.*.name' => ['required_with:ticket_types', 'string', 'max:255'],
            'ticket_types.*.price' => ['required_with:ticket_types', 'integer', 'min:0'],
            'ticket_types.*.quota' => ['required_with:ticket_types', 'integer', 'min:1'],
            'ticket_types.*.max_tickets_per_order' => ['nullable', 'integer', 'min:1', 'max:10'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori event wajib dipilih.',
            'title.required' => 'Judul event wajib diisi.',
            'description.required' => 'Deskripsi lengkap event wajib diisi.',
            'location_name.required' => 'Nama lokasi / venue wajib diisi.',
            'start_date.required' => 'Waktu mulai event wajib ditentukan.',
            'end_date.required' => 'Waktu selesai event wajib ditentukan.',
            'end_date.after_or_equal' => 'Waktu selesai harus sama atau setelah waktu mulai.',
            'organizer_name.required' => 'Nama penyelenggara wajib diisi.',
            'poster.max' => 'Ukuran poster maksimal 4MB.',
        ];
    }
}

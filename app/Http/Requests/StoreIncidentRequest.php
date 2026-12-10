<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreIncidentRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->hasAnyRole(['admin', 'driver']) ?? false; }
    public function rules(): array
    {
        return [
            'trip_id' => ['nullable', 'integer', 'exists:trips,id'],
            'trolley_id' => ['nullable', 'integer', 'exists:trolleys,id'],
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:3000'],
            'severity' => ['required', 'in:low,medium,high,critical'],
            'evidence' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}

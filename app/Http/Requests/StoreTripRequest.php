<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTripRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->hasAnyRole(['admin']) ?? false; }
    public function rules(): array
    {
        return [
            'route_id' => ['required', 'integer', 'exists:routes,id'],
            'trolley_id' => ['required', 'integer', 'exists:trolleys,id'],
            'driver_id' => ['required', 'integer', 'exists:driver_profiles,id'],
            'departs_at' => ['required', 'date', 'after:now'],
            'arrives_at' => ['required', 'date', 'after:departs_at'],
        ];
    }
}

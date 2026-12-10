<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->hasAnyRole(['admin', 'passenger']) ?? false; }
    public function rules(): array
    {
        return [
            'trip_id' => ['required', 'integer', 'exists:trips,id'],
            'origin_station_id' => ['required', 'integer', 'exists:stations,id'],
            'destination_station_id' => ['required', 'integer', 'different:origin_station_id', 'exists:stations,id'],
            'riders' => ['required', 'array', 'min:1', 'max:20'],
            'riders.*.name' => ['required', 'string', 'max:120', 'regex:/^[\p{L}\p{M}][\p{L}\p{M}\s\'-]*$/u'],
        ];
    }
}

<?php

namespace App\Http\Requests;

use App\Enums\RoomStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'room_type_id' => ['required', 'exists:room_types,id'],
            'number' => ['required', 'string', 'max:10', 'unique:rooms,number'],
            'floor' => ['required', 'integer', 'min:1', 'max:50'],
            'status' => ['required', Rule::enum(RoomStatus::class)],
            'image' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
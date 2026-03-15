<?php

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePermissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'slug' => 'sometimes|required|string|max:255|unique:permissions,slug,' . $this->permission->id,
            'description' => 'sometimes|nullable|string|max:255',
        ];
    }
}
<?php

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // 'sometimes' valida solo se il campo è presente, perfetto per PATCH [cite: 82]
            'name' => 'sometimes|required|string|max:255|unique:roles,name,' . $this->role->id,
        ];
    }
}
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClassRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        $id = $this->route('class')->id;
        return [
            'name' => 'required|string|max:50|unique:class_rooms,name,' . $id,
            'level' => 'required|integer|min:10|max:12',
            'is_active' => 'sometimes|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama kelas wajib diisi.',
            'name.unique' => 'Nama kelas sudah digunakan.',
            'level.required' => 'Tingkat kelas wajib diisi.',
            'level.min' => 'Tingkat minimal 10.',
            'level.max' => 'Tingkat maksimal 12.',
        ];
    }
}
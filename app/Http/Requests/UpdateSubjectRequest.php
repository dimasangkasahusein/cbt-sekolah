<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        $id = $this->route('subject')->id;
        return [
            'code' => 'required|string|max:20|unique:subjects,code,' . $id,
            'name' => 'required|string|max:100',
            'is_active' => 'sometimes|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Kode mapel wajib diisi.',
            'code.unique' => 'Kode mapel sudah digunakan.',
            'name.required' => 'Nama mapel wajib diisi.',
        ];
    }
}
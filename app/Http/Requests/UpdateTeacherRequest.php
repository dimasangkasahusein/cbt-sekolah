<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTeacherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        $teacher = $this->route('teacher');
        return [
            'nip' => 'required|string|max:30|unique:teachers,nip,' . $teacher->id,
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email,' . $teacher->user_id,
            'password' => 'nullable|string|min:6',
            'is_active' => 'sometimes|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'nip.required' => 'NIP wajib diisi.',
            'nip.unique' => 'NIP sudah digunakan.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 6 karakter.',
        ];
    }
}
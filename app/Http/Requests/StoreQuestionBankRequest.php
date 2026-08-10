<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class StoreQuestionBankRequest extends FormRequest
{
    public function authorize(): bool {
        return in_array($this->user()->role, ['admin', 'guru']);
    }
    public function rules(): array {
        return [
            'name' => 'required|string|max:150',
            'subject_id' => 'required|exists:subjects,id',
            'class_room_id' => 'nullable|exists:class_rooms,id',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ];
    }
    public function messages(): array {
        return [
            'name.required' => 'Nama bank soal wajib diisi.',
            'subject_id.required' => 'Mata pelajaran wajib dipilih.',
            'subject_id.exists' => 'Mata pelajaran tidak valid.',
            'class_room_id.exists' => 'Kelas tidak valid.',
        ];
    }
}
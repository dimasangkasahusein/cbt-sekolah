<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class StoreQuestionRequest extends FormRequest
{
    public function authorize(): bool {
        return in_array($this->user()->role, ['admin', 'guru']);
    }
    public function rules(): array {
        $rules = [
            'type' => 'required|in:multiple_choice,essay',
            'question_text' => 'required|string',
            'material' => 'nullable|string|max:100',
            'difficulty' => 'required|in:easy,medium,hard',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
        if ($this->type === 'multiple_choice') {
            $rules['options'] = 'required|array|min:2|max:5';
            $rules['options.*.label'] = 'required|in:A,B,C,D,E';
            $rules['options.*.text'] = 'required|string';
            $rules['options.*.is_correct'] = 'boolean';
            $rules['correct_index'] = 'required|integer|min:0';
        }
        return $rules;
    }
    public function messages(): array {
        return [
            'type.required' => 'Tipe soal wajib dipilih.',
            'question_text.required' => 'Pertanyaan wajib diisi.',
            'difficulty.required' => 'Tingkat kesulitan wajib dipilih.',
            'options.required' => 'Opsi jawaban wajib diisi untuk PG.',
            'options.min' => 'Minimal 2 opsi jawaban.',
            'correct_index.required' => 'Pilih salah satu opsi sebagai jawaban benar.',
            'image.image' => 'File harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2MB.',
        ];
    }
}
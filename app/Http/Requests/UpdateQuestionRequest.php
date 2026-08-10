<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class UpdateQuestionRequest extends FormRequest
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
            $rules['options'] = 'required|array|min:2';
            $rules['options.*.id'] = 'nullable|exists:question_options,id';
            $rules['options.*.label'] = 'required|in:A,B,C,D,E';
            $rules['options.*.text'] = 'required|string';
            $rules['options.*.is_correct'] = 'boolean';
            $rules['correct_index'] = 'required|integer|min:0';
        }
        return $rules;
    }
    public function messages(): array {
        return [
            'question_text.required' => 'Pertanyaan wajib diisi.',
            'options.min' => 'Minimal 2 opsi jawaban.',
            'correct_index.required' => 'Pilih jawaban benar.',
        ];
    }
}
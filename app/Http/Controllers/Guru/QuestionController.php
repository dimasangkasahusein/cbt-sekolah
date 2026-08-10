<?php
namespace App\Http\Controllers\Guru;
use App\Http\Controllers\Controller;
use App\Models\QuestionBank;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Http\Requests\StoreQuestionRequest;
use App\Http\Requests\UpdateQuestionRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class QuestionController extends Controller
{
    public function index(QuestionBank $bank)
    {
        $questions = $bank->questions()->with('options')->orderBy('created_at')->paginate(10);
        return view('guru.questions.index', compact('bank', 'questions'));
    }

    public function create(QuestionBank $bank)
    {
        return view('guru.questions.create', compact('bank'));
    }

    public function store(StoreQuestionRequest $request, QuestionBank $bank)
    {
        $data = $request->validated();
        // Upload gambar
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('questions', 'public');
            $data['image'] = $path;
        }

        // Buat soal
        $question = $bank->questions()->create([
            'type' => $data['type'],
            'question_text' => $data['question_text'],
            'material' => $data['material'] ?? null,
            'difficulty' => $data['difficulty'],
            'image' => $data['image'] ?? null,
        ]);

        // Jika PG, buat opsi
        if ($data['type'] === 'multiple_choice') {
            foreach ($data['options'] as $index => $optionData) {
                QuestionOption::create([
                    'question_id' => $question->id,
                    'option_label' => $optionData['label'],
                    'option_text' => $optionData['text'],
                    'is_correct' => ($index == $data['correct_index']),
                ]);
            }
        }

        return redirect()->route('guru.questions.index', $bank->id)
            ->with('success', 'Soal berhasil ditambahkan.');
    }

    public function edit(QuestionBank $bank, Question $question)
    {
        $question->load('options');
        // Map options to same structure as form submission
        $options = $question->options->map(function($opt) {
            return [
                'id' => $opt->id,
                'label' => $opt->option_label,
                'text' => $opt->option_text,
                'is_correct' => $opt->is_correct,
            ];
        })->toArray();

        return view('guru.questions.edit', compact('bank', 'question', 'options'));
    }

    public function update(UpdateQuestionRequest $request, QuestionBank $bank, Question $question)
    {
        $data = $request->validated();

        // Upload gambar baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($question->image) {
                Storage::disk('public')->delete($question->image);
            }
            $path = $request->file('image')->store('questions', 'public');
            $data['image'] = $path;
        }

        // Update soal
        $question->update([
            'type' => $data['type'],
            'question_text' => $data['question_text'],
            'material' => $data['material'] ?? null,
            'difficulty' => $data['difficulty'],
            'image' => $data['image'] ?? $question->image,
        ]);

        // Jika PG, hapus opsi lama dan buat ulang
        if ($data['type'] === 'multiple_choice') {
            $question->options()->delete();
            foreach ($data['options'] as $index => $optionData) {
                QuestionOption::create([
                    'question_id' => $question->id,
                    'option_label' => $optionData['label'],
                    'option_text' => $optionData['text'],
                    'is_correct' => ($index == $data['correct_index']),
                ]);
            }
        } else {
            // Jika diubah ke essay, hapus opsi
            $question->options()->delete();
        }

        return redirect()->route('guru.questions.index', $bank->id)
            ->with('success', 'Soal berhasil diperbarui.');
    }

    public function destroy(QuestionBank $bank, Question $question)
    {
        if ($question->image) {
            Storage::disk('public')->delete($question->image);
        }
        $question->delete();
        return redirect()->route('guru.questions.index', $bank->id)
            ->with('success', 'Soal berhasil dihapus.');
    }
}
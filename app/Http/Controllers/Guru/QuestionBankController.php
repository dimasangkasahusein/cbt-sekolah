<?php
namespace App\Http\Controllers\Guru;
use App\Http\Controllers\Controller;
use App\Models\QuestionBank;
use App\Models\Subject;
use App\Models\ClassRoom;
use App\Http\Requests\StoreQuestionBankRequest;
use App\Http\Requests\UpdateQuestionBankRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionBankController extends Controller
{
    public function index()
    {
        $banks = QuestionBank::with(['subject', 'classRoom', 'creator'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('guru.banks.index', compact('banks'));
    }

    public function create()
    {
        $subjects = Subject::where('is_active', true)->orderBy('name')->get();
        $classes = ClassRoom::where('is_active', true)->orderBy('level')->orderBy('name')->get();
        return view('guru.banks.create', compact('subjects', 'classes'));
    }

    public function store(StoreQuestionBankRequest $request)
    {
        QuestionBank::create([
            'name' => $request->name,
            'subject_id' => $request->subject_id,
            'class_room_id' => $request->class_room_id,
            'description' => $request->description,
            'is_active' => $request->is_active ?? true,
            'created_by' => Auth::id(),
        ]);
        return redirect()->route('guru.banks.index')->with('success', 'Bank soal berhasil dibuat.');
    }

    public function edit(QuestionBank $bank)
    {
        $subjects = Subject::where('is_active', true)->orderBy('name')->get();
        $classes = ClassRoom::where('is_active', true)->orderBy('level')->orderBy('name')->get();
        return view('guru.banks.edit', compact('bank', 'subjects', 'classes'));
    }

    public function update(UpdateQuestionBankRequest $request, QuestionBank $bank)
    {
        $bank->update([
            'name' => $request->name,
            'subject_id' => $request->subject_id,
            'class_room_id' => $request->class_room_id,
            'description' => $request->description,
            'is_active' => $request->is_active ?? true,
        ]);
        return redirect()->route('guru.banks.index')->with('success', 'Bank soal berhasil diperbarui.');
    }

    public function destroy(QuestionBank $bank)
    {
        $bank->update(['is_active' => false]);
        return redirect()->route('guru.banks.index')->with('success', 'Bank soal dinonaktifkan.');
    }

    public function activate(QuestionBank $bank)
    {
        $bank->update(['is_active' => true]);
        return redirect()->route('guru.banks.index')->with('success', 'Bank soal diaktifkan kembali.');
    }
}
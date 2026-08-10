<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use App\Models\ClassRoom;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with(['user', 'classRoom'])->orderBy('nis')->paginate(10);
        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        $classes = ClassRoom::where('is_active', true)->orderBy('level')->orderBy('name')->get();
        return view('admin.students.create', compact('classes'));
    }

    public function store(StoreStudentRequest $request)
    {
        // Buat user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'siswa',
        ]);

        // Buat student
        Student::create([
            'user_id' => $user->id,
            'nis' => $request->nis,
            'nisn' => $request->nisn,
            'name' => $request->name,
            'class_room_id' => $request->class_room_id,
            'is_active' => $request->is_active ?? true,
        ]);

        return redirect()->route('admin.students.index')
            ->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function edit(Student $student)
    {
        $classes = ClassRoom::where('is_active', true)->orderBy('level')->orderBy('name')->get();
        return view('admin.students.edit', compact('student', 'classes'));
    }

    public function update(UpdateStudentRequest $request, Student $student)
    {
        // Update user
        $user = $student->user;
        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        // Update student
        $student->update([
            'nis' => $request->nis,
            'nisn' => $request->nisn,
            'name' => $request->name,
            'class_room_id' => $request->class_room_id,
            'is_active' => $request->is_active ?? true,
        ]);

        return redirect()->route('admin.students.index')
            ->with('success', 'Siswa berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        $student->update(['is_active' => false]);
        return redirect()->route('admin.students.index')
            ->with('success', 'Siswa dinonaktifkan.');
    }

    public function activate(Student $student)
    {
        $student->update(['is_active' => true]);
        return redirect()->route('admin.students.index')
            ->with('success', 'Siswa diaktifkan kembali.');
    }
}
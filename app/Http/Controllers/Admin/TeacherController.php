<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\User;
use App\Http\Requests\StoreTeacherRequest;
use App\Http\Requests\UpdateTeacherRequest;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::with('user')->orderBy('nip')->paginate(10);
        return view('admin.teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('admin.teachers.create');
    }

    public function store(StoreTeacherRequest $request)
    {
        // Buat user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'guru',
        ]);

        // Buat teacher
        Teacher::create([
            'user_id' => $user->id,
            'nip' => $request->nip,
            'name' => $request->name,
            'is_active' => $request->is_active ?? true,
        ]);

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Guru berhasil ditambahkan.');
    }

    public function edit(Teacher $teacher)
    {
        return view('admin.teachers.edit', compact('teacher'));
    }

    public function update(UpdateTeacherRequest $request, Teacher $teacher)
    {
        // Update user
        $user = $teacher->user;
        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        // Update teacher
        $teacher->update([
            'nip' => $request->nip,
            'name' => $request->name,
            'is_active' => $request->is_active ?? true,
        ]);

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Guru berhasil diperbarui.');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->update(['is_active' => false]);
        return redirect()->route('admin.teachers.index')
            ->with('success', 'Guru dinonaktifkan.');
    }

    public function activate(Teacher $teacher)
    {
        $teacher->update(['is_active' => true]);
        return redirect()->route('admin.teachers.index')
            ->with('success', 'Guru diaktifkan kembali.');
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassRoom;
use App\Http\Requests\StoreClassRequest;
use App\Http\Requests\UpdateClassRequest;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index()
    {
        $classes = ClassRoom::orderBy('level')->orderBy('name')->paginate(10);
        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        return view('admin.classes.create');
    }

    public function store(StoreClassRequest $request)
    {
        ClassRoom::create($request->validated());
        return redirect()->route('admin.classes.index')
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(ClassRoom $class)
    {
        return view('admin.classes.edit', compact('class'));
    }

    public function update(UpdateClassRequest $request, ClassRoom $class)
    {
        $class->update($request->validated());
        return redirect()->route('admin.classes.index')
            ->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(ClassRoom $class)
    {
        $class->update(['is_active' => false]);
        return redirect()->route('admin.classes.index')
            ->with('success', 'Kelas dinonaktifkan.');
    }

    public function activate(ClassRoom $class)
    {
        $class->update(['is_active' => true]);
        return redirect()->route('admin.classes.index')
            ->with('success', 'Kelas diaktifkan kembali.');
    }
}
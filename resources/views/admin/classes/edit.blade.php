@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-2xl font-bold mb-4">Edit Kelas</h1>
                <form action="{{ route('admin.classes.update', $class) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700">Nama Kelas</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $class->name) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label for="level" class="block text-sm font-medium text-gray-700">Tingkat</label>
                        <select name="level" id="level" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="10" {{ old('level', $class->level) == 10 ? 'selected' : '' }}>10</option>
                            <option value="11" {{ old('level', $class->level) == 11 ? 'selected' : '' }}>11</option>
                            <option value="12" {{ old('level', $class->level) == 12 ? 'selected' : '' }}>12</option>
                        </select>
                        @error('level') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $class->is_active) ? 'checked' : '' }} class="rounded border-gray-300">
                            <span class="ml-2 text-sm text-gray-600">Aktif</span>
                        </label>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update</button>
                        <a href="{{ route('admin.classes.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
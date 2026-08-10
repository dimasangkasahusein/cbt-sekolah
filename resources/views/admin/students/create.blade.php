@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-2xl font-bold mb-4">Tambah Siswa</h1>
                <form action="{{ route('admin.students.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-2 gap-4">
                        <div><label class="block text-sm font-medium text-gray-700">NIS</label><input type="text" name="nis" value="{{ old('nis') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">@error('nis')<p class="text-red-500 text-xs">{{ $message }}</p>@enderror</div>
                        <div><label class="block text-sm font-medium text-gray-700">NISN</label><input type="text" name="nisn" value="{{ old('nisn') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">@error('nisn')<p class="text-red-500 text-xs">{{ $message }}</p>@enderror</div>
                        <div class="col-span-2"><label class="block text-sm font-medium text-gray-700">Nama Lengkap</label><input type="text" name="name" value="{{ old('name') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">@error('name')<p class="text-red-500 text-xs">{{ $message }}</p>@enderror</div>
                        <div><label class="block text-sm font-medium text-gray-700">Email</label><input type="email" name="email" value="{{ old('email') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">@error('email')<p class="text-red-500 text-xs">{{ $message }}</p>@enderror</div>
                        <div><label class="block text-sm font-medium text-gray-700">Password</label><input type="password" name="password" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">@error('password')<p class="text-red-500 text-xs">{{ $message }}</p>@enderror</div>
                        <div class="col-span-2"><label class="block text-sm font-medium text-gray-700">Kelas</label>
                            <select name="class_room_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">Pilih Kelas</option>
                                @foreach($classes as $class)<option value="{{ $class->id }}" {{ old('class_room_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>@endforeach
                            </select>@error('class_room_id')<p class="text-red-500 text-xs">{{ $message }}</p>@enderror
                        </div>
                        <div class="col-span-2"><label class="inline-flex items-center"><input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded border-gray-300"><span class="ml-2 text-sm text-gray-600">Aktif</span></label></div>
                    </div>
                    <div class="flex gap-2 mt-4">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Simpan</button>
                        <a href="{{ route('admin.students.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')
@section('content')
<div class="py-12"><div class="max-w-7xl mx-auto"><div class="bg-white shadow-sm rounded-lg p-6">
<h1 class="text-2xl font-bold mb-4">Tambah Bank Soal</h1>
<form action="{{ route('guru.banks.store') }}" method="POST">@csrf
<div class="mb-4"><label class="block text-sm font-medium">Nama Bank Soal</label><input type="text" name="name" value="{{ old('name') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">@error('name')<p class="text-red-500 text-xs">{{ $message }}</p>@enderror</div>
<div class="mb-4"><label class="block text-sm font-medium">Mata Pelajaran</label><select name="subject_id" class="mt-1 block w-full border-gray-300 rounded-md"><option value="">Pilih</option>@foreach($subjects as $s)<option value="{{ $s->id }}" {{ old('subject_id')==$s->id?'selected':'' }}>{{ $s->name }}</option>@endforeach</select>@error('subject_id')<p class="text-red-500 text-xs">{{ $message }}</p>@enderror</div>
<div class="mb-4"><label class="block text-sm font-medium">Kelas (Opsional)</label><select name="class_room_id" class="mt-1 block w-full border-gray-300 rounded-md"><option value="">Umum (Semua Kelas)</option>@foreach($classes as $c)<option value="{{ $c->id }}" {{ old('class_room_id')==$c->id?'selected':'' }}>{{ $c->name }}</option>@endforeach</select>@error('class_room_id')<p class="text-red-500 text-xs">{{ $message }}</p>@enderror</div>
<div class="mb-4"><label class="block text-sm font-medium">Deskripsi</label><textarea name="description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md">{{ old('description') }}</textarea></div>
<div class="mb-4"><label><input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}> Aktif</label></div>
<div class="flex gap-2"><button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button><a href="{{ route('guru.banks.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a></div>
</form></div></div></div>
@endsection
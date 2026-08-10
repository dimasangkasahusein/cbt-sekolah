@extends('layouts.app')
@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto">
        <div class="bg-white shadow-sm rounded-lg p-6">
            <div class="flex justify-between items-center mb-4">
                <div><h1 class="text-2xl font-bold">Soal dalam Bank: {{ $bank->name }}</h1><p class="text-sm text-gray-600">{{ $bank->subject->name }} {{ $bank->classRoom ? '- '.$bank->classRoom->name : '(Umum)' }}</p></div>
                <a href="{{ route('guru.questions.create', $bank->id) }}" class="bg-blue-500 text-white px-4 py-2 rounded">Tambah Soal</a>
            </div>
            <div class="mb-4"><a href="{{ route('guru.banks.index') }}" class="text-indigo-600 hover:underline">&larr; Kembali ke Bank Soal</a></div>
            @if(session('success'))<div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>@endif
            <table class="min-w-full divide-y divide-gray-200">
                <thead><tr><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipe</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pertanyaan</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kesulitan</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th></tr></thead>
                <tbody>
                    @foreach($questions as $q)
                    <tr><td class="px-6 py-4">{{ $loop->iteration }}</td><td class="px-6 py-4">{{ $q->type == 'multiple_choice' ? 'PG' : 'Essay' }}</td><td class="px-6 py-4">{{ Str::limit($q->question_text, 50) }}</td><td class="px-6 py-4">{{ $q->difficulty }}</td><td class="px-6 py-4"><a href="{{ route('guru.questions.edit', [$bank->id, $q->id]) }}" class="text-indigo-600">Edit</a><form action="{{ route('guru.questions.destroy', [$bank->id, $q->id]) }}" method="POST" class="inline" onsubmit="return confirm('Hapus soal ini?')">@csrf @method('DELETE')<button type="submit" class="text-red-600 ml-2">Hapus</button></form></td></tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">{{ $questions->links() }}</div>
        </div>
    </div>
</div>
@endsection
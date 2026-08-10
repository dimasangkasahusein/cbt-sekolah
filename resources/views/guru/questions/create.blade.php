@extends('layouts.app')
@section('content')
<div class="py-12"><div class="max-w-7xl mx-auto"><div class="bg-white shadow-sm rounded-lg p-6">
<h1 class="text-2xl font-bold mb-4">Tambah Soal di Bank: {{ $bank->name }}</h1>
<div class="mb-4"><a href="{{ route('guru.questions.index', $bank->id) }}" class="text-indigo-600 hover:underline">&larr; Kembali</a></div>

<form action="{{ route('guru.questions.store', $bank->id) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-4">
        <label class="block text-sm font-medium">Tipe Soal</label>
        <select name="type" id="questionType" class="mt-1 block w-full border-gray-300 rounded-md">
            <option value="multiple_choice" {{ old('type')=='multiple_choice'?'selected':'' }}>Pilihan Ganda</option>
            <option value="essay" {{ old('type')=='essay'?'selected':'' }}>Essay</option>
        </select>
        @error('type')<p class="text-red-500 text-xs">{{ $message }}</p>@enderror
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium">Pertanyaan</label>
        <textarea name="question_text" rows="4" class="mt-1 block w-full border-gray-300 rounded-md">{{ old('question_text') }}</textarea>
        @error('question_text')<p class="text-red-500 text-xs">{{ $message }}</p>@enderror
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div class="mb-4">
            <label class="block text-sm font-medium">Materi (Opsional)</label>
            <input type="text" name="material" value="{{ old('material') }}" class="mt-1 block w-full border-gray-300 rounded-md">
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium">Tingkat Kesulitan</label>
            <select name="difficulty" class="mt-1 block w-full border-gray-300 rounded-md">
                <option value="easy" {{ old('difficulty')=='easy'?'selected':'' }}>Mudah</option>
                <option value="medium" {{ old('difficulty')=='medium'?'selected':'' }}>Sedang</option>
                <option value="hard" {{ old('difficulty')=='hard'?'selected':'' }}>Sulit</option>
            </select>
            @error('difficulty')<p class="text-red-500 text-xs">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium">Gambar (Opsional)</label>
        <input type="file" name="image" accept="image/*" class="mt-1 block w-full">
        @error('image')<p class="text-red-500 text-xs">{{ $message }}</p>@enderror
    </div>

    <!-- Opsi Jawaban -->
    <div id="optionsContainer" class="{{ old('type', 'multiple_choice') == 'essay' ? 'hidden' : '' }}">
        <h3 class="text-lg font-medium mt-4 mb-2">Opsi Jawaban (A s/d E, maksimal 5)</h3>
        <div id="optionsList">
            @if(old('options'))
                @foreach(old('options') as $index => $opt)
                    <div class="flex items-center gap-2 mb-2 option-row">
                        <select name="options[{{ $index }}][label]" class="border-gray-300 rounded w-16">
                            @foreach(['A','B','C','D','E'] as $label)
                                <option value="{{ $label }}" {{ old("options.$index.label") == $label ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="options[{{ $index }}][text]" value="{{ $opt['text'] }}" class="flex-1 border-gray-300 rounded" placeholder="Teks opsi">
                        <input type="radio" name="correct_index" value="{{ $index }}" {{ old('correct_index')==$index?'checked':'' }} class="ml-2"> Benar
                        <button type="button" class="text-red-600 remove-option">Hapus</button>
                    </div>
                @endforeach
            @else
                <div class="flex items-center gap-2 mb-2 option-row">
                    <select name="options[0][label]" class="border-gray-300 rounded w-16">
                        <option value="A">A</option><option value="B">B</option><option value="C">C</option><option value="D">D</option><option value="E">E</option>
                    </select>
                    <input type="text" name="options[0][text]" class="flex-1 border-gray-300 rounded" placeholder="Teks opsi A">
                    <input type="radio" name="correct_index" value="0" class="ml-2"> Benar
                    <button type="button" class="text-red-600 remove-option">Hapus</button>
                </div>
                <div class="flex items-center gap-2 mb-2 option-row">
                    <select name="options[1][label]" class="border-gray-300 rounded w-16">
                        <option value="A">A</option><option value="B" selected>B</option><option value="C">C</option><option value="D">D</option><option value="E">E</option>
                    </select>
                    <input type="text" name="options[1][text]" class="flex-1 border-gray-300 rounded" placeholder="Teks opsi B">
                    <input type="radio" name="correct_index" value="1" class="ml-2"> Benar
                    <button type="button" class="text-red-600 remove-option">Hapus</button>
                </div>
            @endif
        </div>
        <button type="button" id="addOption" class="bg-green-500 text-white px-3 py-1 rounded text-sm mt-2">Tambah Opsi</button>
        @error('options')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        @error('correct_index')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>

    <div class="mt-6 flex gap-2">
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan Soal</button>
        <a href="{{ route('guru.questions.index', $bank->id) }}" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
    </div>
</form>
</div></div></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('questionType');
    const optionsContainer = document.getElementById('optionsContainer');
    const optionsList = document.getElementById('optionsList');
    const addBtn = document.getElementById('addOption');
    let optionCount = {{ count(old('options', [0,1])) }};

    typeSelect.addEventListener('change', function() {
        if (this.value === 'essay') {
            optionsContainer.classList.add('hidden');
        } else {
            optionsContainer.classList.remove('hidden');
        }
    });

    addBtn.addEventListener('click', function() {
        if (optionCount >= 5) {
            alert('Maksimal 5 opsi jawaban (A, B, C, D, E).');
            return;
        }
        const labelOptions = ['A','B','C','D','E'];
        const row = document.createElement('div');
        row.className = 'flex items-center gap-2 mb-2 option-row';
        row.innerHTML = `
            <select name="options[${optionCount}][label]" class="border-gray-300 rounded w-16">
                ${labelOptions.map(l => `<option value="${l}">${l}</option>`).join('')}
            </select>
            <input type="text" name="options[${optionCount}][text]" class="flex-1 border-gray-300 rounded" placeholder="Teks opsi">
            <input type="radio" name="correct_index" value="${optionCount}" class="ml-2"> Benar
            <button type="button" class="text-red-600 remove-option">Hapus</button>
        `;
        optionsList.appendChild(row);
        optionCount++;
        reindexOptions();
    });

    optionsList.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-option')) {
            const row = e.target.closest('.option-row');
            if (optionsList.children.length <= 2) {
                alert('Minimal 2 opsi jawaban.');
                return;
            }
            row.remove();
            reindexOptions();
        }
    });

    function reindexOptions() {
        const rows = optionsList.querySelectorAll('.option-row');
        rows.forEach((row, idx) => {
            const select = row.querySelector('select');
            const textInput = row.querySelector('input[type="text"]');
            const radio = row.querySelector('input[type="radio"]');
            if (select) select.name = `options[${idx}][label]`;
            if (textInput) textInput.name = `options[${idx}][text]`;
            if (radio) radio.value = idx;
        });
        optionCount = rows.length;
    }
});
</script>
@endsection
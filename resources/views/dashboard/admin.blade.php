@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-2xl font-bold">Dashboard Admin</h1>
                <p>Selamat datang, {{ Auth::user()->name }}!</p>
                <p>Anda memiliki akses penuh ke semua fitur.</p>
            </div>
        </div>
    </div>
</div>
@endsection
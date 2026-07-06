@extends('layouts.auth')

@section('content')
<div class="w-full">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Buat Akun Baru</h2>
        <p class="text-sm text-gray-400 mt-1">Mulai rancang target belajarmu bersama AI</p>
    </div>

    <form action="/register" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1">Nama Lengkap</label>
            <input type="text" name="name" placeholder="Contoh: Haris Fadillah" class="w-full bg-gray-50 border border-gray-300 rounded-xl p-3 text-sm focus:outline-none focus:border-blue-500" required>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1">Alamat Email</label>
            <input type="email" name="email" placeholder="name@example.com" class="w-full bg-gray-50 border border-gray-300 rounded-xl p-3 text-sm focus:outline-none focus:border-blue-500" required>
        </div>
        
        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1">Password Baru</label>
            <input type="password" name="password" placeholder="Minimal 8 karakter" class="w-full bg-gray-50 border border-gray-300 rounded-xl p-3 text-sm focus:outline-none focus:border-blue-500" required minlength="8">
        </div>

        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl text-sm shadow-md transition mt-2">
            Mendaftar
        </button>
    </form>

    <p class="text-sm text-center text-gray-500 mt-8">
        Sudah punya akun? <a href="/login" class="text-blue-600 font-semibold hover:underline">Masuk</a>
    </p>
</div>
@endsection
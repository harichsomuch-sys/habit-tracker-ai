@extends('layouts.auth')

@section('content')
<div class="w-full">
    <div class="text-center mb-8">
        <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center text-white text-2xl font-bold mx-auto shadow-md mb-3">
            <i class="fa-solid fa-graduation-cap"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-800">Selamat Datang</h2>
        <p class="text-sm text-gray-400 mt-1">Masuk untuk melanjutkan projek produktifmu</p>
    </div>

    @if ($errors->any())
        <div class="mb-4 bg-red-50 border border-red-200 text-red-600 text-xs p-3 rounded-xl font-medium">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="/login" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1">Email Terdaftar</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="name@example.com" class="w-full bg-gray-50 border border-gray-300 rounded-xl p-3 text-sm focus:outline-none focus:border-blue-500" required>
        </div>
        
        <div>
            <div class="flex justify-between items-center mb-1">
                <label class="block text-xs font-semibold text-gray-500">Password</label>
                <a href="/forgot-password" class="text-xs font-semibold text-blue-600 hover:underline">Lupa Password?</a>
            </div>
            <input type="password" name="password" placeholder="••••••••" class="w-full bg-gray-50 border border-gray-300 rounded-xl p-3 text-sm focus:outline-none focus:border-blue-500" required>
        </div>

        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl text-sm shadow-md transition mt-2">
            Masuk Aplikasi
        </button>
    </form>

    <p class="text-sm text-center text-gray-500 mt-8">
        Belum punya akun? <a href="/register" class="text-blue-600 font-semibold hover:underline">Daftar Sekarang</a>
    </p>
</div>
@endsection
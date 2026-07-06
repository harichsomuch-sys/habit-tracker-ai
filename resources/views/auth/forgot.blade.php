@extends('layouts.auth')

@section('content')
<div class="w-full">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Lupa Password</h2>
        <p class="text-sm text-gray-400 mt-1">Masukkan email terdaftar untuk menyetel ulang password lo</p>
    </div>

    <form action="/forgot-password" method="POST" onsubmit="alert('Simulasi: Link reset password dikirim ke email!'); window.location.href='/login'; return false;" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1">Alamat Email</label>
            <input type="email" placeholder="name@example.com" class="w-full bg-gray-50 border border-gray-300 rounded-xl p-3 text-sm focus:outline-none focus:border-blue-500" required>
        </div>

        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl text-sm shadow-md transition mt-2">
            Kirim Link Reset Password
        </button>
    </form>

    <p class="text-sm text-center text-gray-500 mt-6">
        <a href="/login" class="text-gray-600 font-semibold hover:underline"><i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Login</a>
    </p>
</div>
@endsection
@extends('layouts.app')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<h1 class="text-xl font-bold text-gray-800 mb-2 w-full">Pengaturan Akun</h1>
<p class="text-xs text-gray-400 mb-5 w-full">Kelola informasi profil, keamanan akun, dan integrasi kunci AI lo di sini.</p>

<div class="space-y-5 w-full pb-6">

    <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm w-full">
        <div class="flex items-center gap-2 mb-3 border-b border-gray-50 pb-2">
            <i class="fa-solid fa-user text-blue-500 text-sm"></i>
            <h3 class="font-bold text-gray-700 text-sm">Ubah Profil</h3>
        </div>
        
        <form id="form-profile" action="/setting/profile" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ auth()->user()->name }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-2.5 text-xs focus:outline-none focus:border-blue-500 font-medium text-gray-700" required>
            </div>
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Alamat Email</label>
                <input type="email" name="email" value="{{ auth()->user()->email }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-2.5 text-xs focus:outline-none focus:border-blue-500 font-medium text-gray-700" required>
            </div>
            
            <div class="flex justify-end pt-1">
                <button type="button" onclick="confirmAction('form-profile', 'Simpan Profil?', 'Data profil lo akan diperbarui.')" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-xl text-xs shadow-sm transition">
                    <i class="fa-solid fa-floppy-disk mr-1"></i> Simpan Profil
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm w-full">
        <div class="flex items-center gap-2 mb-3 border-b border-gray-50 pb-2">
            <i class="fa-solid fa-lock text-red-500 text-sm"></i>
            <h3 class="font-bold text-gray-700 text-sm">Keamanan & Password</h3>
        </div>
        
        <form id="form-password" action="/setting/password" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Password Saat Ini</label>
                <input type="password" name="current_password" placeholder="••••••••" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-2.5 text-xs focus:outline-none focus:border-red-500 font-medium" required>
            </div>
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Password Baru</label>
                <input type="password" name="new_password" placeholder="Minimal 8 karakter" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-2.5 text-xs focus:outline-none focus:border-red-500 font-medium" required minlength="8">
            </div>
            
            <div class="flex justify-end pt-1">
                <button type="button" onclick="confirmAction('form-password', 'Ganti Password?', 'Pastikan lo ingat password barunya!')" class="bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded-xl text-xs shadow-sm transition">
                    <i class="fa-solid fa-key mr-1"></i> Perbarui Password
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm w-full">
        <div class="flex items-center gap-2 mb-1">
            <i class="fa-solid fa-wand-magic-sparkles text-indigo-500 text-sm"></i>
            <h3 class="font-bold text-gray-700 text-sm">Integrasi Gemini AI</h3>
        </div>
        <form id="form-gemini" action="/setting/gemini-api" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Gemini API Key</label>
                <div class="relative w-full flex items-center">
                    <input type="password" name="gemini_api_key" id="gemini-api" value="{{ auth()->user()->gemini_api_key }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-2.5 pr-10 text-xs focus:outline-none focus:border-indigo-500 font-mono text-gray-600" required>
                    <button type="button" onclick="toggleApiKeyVisibility()" class="absolute right-3 text-gray-400 hover:text-gray-600">
                        <i id="eye-icon" class="fa-solid fa-eye text-xs"></i>
                    </button>
                </div>
            </div>
            
            <div class="flex justify-end pt-1">
                <button type="button" onclick="confirmAction('form-gemini', 'Simpan API Key?', 'Gemini AI akan menggunakan key baru ini.')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded-xl text-xs shadow-sm transition">
                    <i class="fa-solid fa-circle-check mr-1"></i> Hubungkan API
                </button>
            </div>
        </form>
    </div>

    <div class="pt-2 w-full">
        <form id="form-logout" action="{{ route('logout') }}" method="POST" class="w-full">
            @csrf
            <button type="button" onclick="confirmLogout()" class="w-full bg-gray-100 hover:bg-gray-200 text-center text-gray-600 font-bold py-3 px-4 rounded-xl text-xs transition flex items-center justify-center gap-2 border border-gray-200">
                <i class="fa-solid fa-right-from-bracket"></i> Keluar dari Akun
            </button>
        </form>
    </div>
</div>

<script>
    // Fungsi konfirmasi umum
    function confirmAction(formId, title, text) {
        Swal.fire({
            title: title,
            text: text,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2563eb',
            cancelButtonColor: '#d1d5db',
            confirmButtonText: 'Ya, Lanjutkan'
        }).then((result) => {
            if (result.isConfirmed) { document.getElementById(formId).submit(); }
        });
    }

    // Fungsi khusus logout
    function confirmLogout() {
        Swal.fire({
            title: 'Keluar Akun?',
            text: "Lo akan keluar dari sesi saat ini.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            confirmButtonText: 'Ya, Keluar'
        }).then((result) => {
            if (result.isConfirmed) { document.getElementById('form-logout').submit(); }
        });
    }

    // Notifikasi sukses (Flash Session)
    @if(session('success_profile') || session('success_password') || session('success_gemini'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success_profile') ?? session('success_password') ?? session('success_gemini') }}",
            timer: 2000,
            showConfirmButton: false
        });
    @endif

    // Toggle API Key
    function toggleApiKeyVisibility() {
        const apiInput = document.getElementById('gemini-api');
        const eyeIcon = document.getElementById('eye-icon');
        apiInput.type = (apiInput.type === 'password') ? 'text' : 'password';
        eyeIcon.className = (apiInput.type === 'password') ? "fa-solid fa-eye text-xs" : "fa-solid fa-eye-slash text-xs";
    }
</script>
@endsection
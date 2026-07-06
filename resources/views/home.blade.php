@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <p class="text-gray-500 text-sm">Selamat Datang,</p>
        <h1 class="text-xl font-bold text-gray-800">{{ auth()->user()->name }}</h1>
    </div>
    <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold shrink-0">
        {{ substr(auth()->user()->name, 0, 2) }}
    </div>
</div>

{{-- Alert Notifikasi Sistem --}}
@if(session('success'))
    <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-4 text-sm font-medium">
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="bg-red-100 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4 text-sm font-medium">
        {{ session('error') }}
    </div>
@endif

{{-- Ringkasan Progres --}}
@if($projects->count() > 0)
<div class="bg-gradient-to-r from-blue-500 to-indigo-600 p-4 rounded-2xl text-white shadow-md mb-6 w-full">
    <h3 class="font-semibold text-sm opacity-80">Rata-rata Progres Mingguan</h3>
    <p class="text-3xl font-bold mt-1">
        {{ round($projects->avg('progress')) }}%
    </p>
    <p class="text-xs mt-2 opacity-90">
        <i class="fa-solid fa-fire mr-1"></i> {{ $projects->count() }} Aktivitas sedang berjalan
    </p>
</div>
@endif

{{-- Tombol Trigger Modal --}}
<button onclick="toggleModal(true)" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-xl shadow-lg transition mb-6">
    + Buat Projek Baru via AI
</button>

{{-- List Projek --}}
<div class="space-y-4">
    @forelse($projects as $project)
        <a href="{{ url('/activity-detail/' . $project->id) }}" class="block p-4 bg-white border border-gray-100 rounded-xl shadow-sm hover:border-blue-400 transition">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="font-bold text-gray-800">{{ $project->title }}</h3>
                    <p class="text-xs text-gray-400 mt-1">Klik untuk lihat detail</p>
                </div>
                <span class="bg-blue-100 text-blue-700 text-xs px-2.5 py-1 rounded-full font-semibold shrink-0">
                    {{ $project->progress }}%
                </span>
            </div>
        </a>
    @empty
        <div class="text-center py-10 border-2 border-dashed border-gray-200 rounded-2xl">
            <p class="text-sm text-gray-400 font-medium">Belum ada projek aktif nih.</p>
        </div>
    @endforelse
</div>

{{-- Modal AI --}}
<div id="aiModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
    <div class="bg-white w-full max-w-sm rounded-2xl p-5 shadow-2xl">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800"><i class="fa-solid fa-robot text-blue-500 mr-2"></i>Buat Projek AI</h3>
            <button onclick="toggleModal(false)" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-xmark text-xl"></i></button>
        </div>
        
        <form action="{{ route('ai-assistant.create') }}" method="POST">
            @csrf
            <div class="space-y-3 mb-4">
                <input type="text" name="title" required class="w-full border border-gray-300 rounded-xl p-2 text-sm outline-none focus:border-blue-500 transition" placeholder="Nama Projek (Contoh: Belajar Laravel)">
                <textarea name="description" required class="w-full border border-gray-300 rounded-xl p-2 text-sm outline-none focus:border-blue-500 transition" placeholder="Deskripsi/Target"></textarea>
                
                {{-- Input Task Patokan --}}
                <div class="space-y-2">
                    <p class="text-xs font-bold text-gray-500 uppercase">Patokan Tugas:</p>
                    <input type="text" name="tasks[]" required class="w-full border border-gray-300 rounded-xl p-2 text-sm outline-none focus:border-blue-500 transition" placeholder="Patokan 1">
                    <input type="text" name="tasks[]" required class="w-full border border-gray-300 rounded-xl p-2 text-sm outline-none focus:border-blue-500 transition" placeholder="Patokan 2">
                    <input type="text" name="tasks[]" required class="w-full border border-gray-300 rounded-xl p-2 text-sm outline-none focus:border-blue-500 transition" placeholder="Patokan 3">
                    <input type="text" name="tasks[]" required class="w-full border border-gray-300 rounded-xl p-2 text-sm outline-none focus:border-blue-500 transition" placeholder="Patokan 4">
                    <input type="text" name="tasks[]" required class="w-full border border-gray-300 rounded-xl p-2 text-sm outline-none focus:border-blue-500 transition" placeholder="Patokan 5">
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl shadow-md transition text-sm">
                Simpan & Buat Projek
            </button>
        </form>
    </div>
</div>

<script>
    function toggleModal(show) {
        const modal = document.getElementById('aiModal');
        if (show) modal.classList.remove('hidden');
        else modal.classList.add('hidden');
    }
</script>
@endsection
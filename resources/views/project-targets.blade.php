@extends('layouts.app')

@section('content')
<h1 class="text-xl font-bold text-gray-800 mb-2 w-full">Manajemen Urutan Target</h1>
<p class="text-xs text-gray-400 mb-4 w-full">Pilih projek untuk mengedit susunan urutan target poin harian secara manual.</p>

<div class="bg-gray-50 border border-gray-200 rounded-xl p-3 mb-5 w-full">
    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Pilih Projek Aktifitas:</label>
    <select onchange="alert('Simulasi: Menampilkan urutan target harian untuk ' + this.value);" class="w-full bg-white border border-gray-300 text-gray-700 rounded-xl p-2.5 text-xs font-semibold focus:outline-none focus:border-blue-500">
        <option value="jepang">Belajar Bahasa Jepang Dasar</option>
        <option value="laravel">Mastering Laravel & AI</option>
    </select>
</div>

<h3 class="font-bold text-gray-700 text-sm mb-3 w-full flex justify-between items-center">
    <span>Daftar Urutan Target Hari</span>
    <span class="text-xs font-normal text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full">Total 30 Hari</span>
</h3>

<div class="space-y-3 w-full">
    
    <div class="bg-white border border-gray-100 rounded-xl p-3 shadow-sm flex justify-between items-center w-full gap-2">
        <div class="text-xs">
            <span class="font-bold text-indigo-600 block mb-0.5">Hari Ke-1</span>
            <p class="text-gray-700 font-medium">Hafal huruf kata-kana 1-5</p>
            <span class="text-[10px] text-gray-400 font-semibold"><i class="fa-solid fa-star text-amber-400 mr-0.5"></i> Value: 35 Poin</span>
        </div>
        <button onclick="alert('Memicu modal/form edit manual target Hari Ke-1');" class="bg-gray-100 hover:bg-gray-200 text-gray-600 w-8 h-8 rounded-lg flex items-center justify-center shrink-0">
            <i class="fa-solid fa-pen-to-square text-xs"></i>
        </button>
    </div>

    <div class="bg-white border border-gray-100 rounded-xl p-3 shadow-sm flex justify-between items-center w-full gap-2">
        <div class="text-xs">
            <span class="font-bold text-indigo-600 block mb-0.5">Hari Ke-2</span>
            <p class="text-gray-700 font-medium">Tulis ulang huruf kata-kana ke buku</p>
            <span class="text-[10px] text-gray-400 font-semibold"><i class="fa-solid fa-star text-amber-400 mr-0.5"></i> Value: 20 Poin</span>
        </div>
        <button onclick="alert('Memicu modal/form edit manual target Hari Ke-2');" class="bg-gray-100 hover:bg-gray-200 text-gray-600 w-8 h-8 rounded-lg flex items-center justify-center shrink-0">
            <i class="fa-solid fa-pen-to-square text-xs"></i>
        </button>
    </div>

    <div class="bg-white border border-gray-100 rounded-xl p-3 shadow-sm flex justify-between items-center w-full gap-2 border-l-4 border-l-amber-400">
        <div class="text-xs">
            <span class="font-bold text-indigo-600 block mb-0.5">Hari Ke-3</span>
            <p class="text-gray-700 font-medium">Cari 3 kosakata benda (Mau diubah lebih realistis)</p>
            <span class="text-[10px] text-gray-400 font-semibold"><i class="fa-solid fa-star text-amber-400 mr-0.5"></i> Value: 15 Poin</span>
        </div>
        <button onclick="alert('Memicu modal/form edit manual target Hari Ke-3');" class="bg-amber-50 hover:bg-amber-100 text-amber-700 w-8 h-8 rounded-lg flex items-center justify-center shrink-0">
            <i class="fa-solid fa-pen-to-square text-xs"></i>
        </button>
    </div>

</div>
@endsection
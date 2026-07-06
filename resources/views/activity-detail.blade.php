@extends('layouts.app')

@section('content')
<div class="mb-4 w-full">
    <span class="inline-block text-xs bg-indigo-100 text-indigo-700 font-bold px-2.5 py-1 rounded-full">Detail Progres</span>
    <h1 class="text-xl font-bold text-gray-800 mt-2 w-full">{{ $project->title }}</h1>
</div>

<div class="bg-indigo-50 border border-indigo-100 p-3 rounded-xl mb-5 text-sm w-full">
    <p class="font-semibold text-indigo-800 w-full"><i class="fa-solid fa-link mr-1"></i> Referensi Belajar:</p>
    <a href="{{ $project->description }}" target="_blank" class="text-blue-600 underline block mt-1 break-all text-xs w-full">
        {{ $project->description }}
    </a>
</div>

<h2 class="font-bold text-gray-700 mb-3 w-full">
    <i class="fa-solid fa-calendar-day text-blue-500 mr-1"></i> Target Patokan (Progres: {{ $project->progress }}%)
</h2>

<div class="space-y-3">
    {{-- Loop ke task milik projek yang sedang dibuka --}}
    @foreach($project->tasks as $task)
        <form action="{{ route('tasks.update-status') }}" method="POST" class="bg-white p-3 rounded-xl border border-gray-100 shadow-sm flex items-center">
            @csrf
            <input type="hidden" name="id" value="{{ $task->id }}">
            
            <input type="checkbox" onchange="this.form.submit()" {{ $task->is_completed ? 'checked' : '' }} class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500 cursor-pointer mr-3">
            
            <span class="flex-grow {{ $task->is_completed ? 'line-through text-gray-400' : 'text-gray-700' }}">
                {{ $task->title }}
            </span>
            
            <span class="text-xs font-bold text-gray-400">+{{ $task->points }}</span>
        </form>
    @endforeach
</div>

<div class="mt-6 space-y-3">
    <a href="/home" class="flex items-center justify-center w-full bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold py-3 rounded-xl transition shadow-sm">
        <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Home
    </a>
    
    {{-- TOMBOL HAPUS --}}
    <form action="{{ route('projects.destroy', $project->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus projek ini bro? Datanya gak bisa balik loh.');">
        @csrf
        @method('DELETE')
        <button type="submit" class="flex items-center justify-center w-full bg-red-50 hover:bg-red-100 text-red-600 font-bold py-3 rounded-xl transition border border-red-200 shadow-sm">
            <i class="fa-solid fa-trash-can mr-2"></i> Hapus Projek
        </button>
    </form>
</div>
@endsection
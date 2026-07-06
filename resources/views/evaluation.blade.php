@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Evaluasi AI</h1>
    <p class="text-gray-500 text-sm">Analisis progres belajar lo minggu ini.</p>
</div>

{{-- Statistik Singkat --}}
<div class="grid grid-cols-2 gap-4 mb-6">
    <div class="bg-blue-600 p-4 rounded-xl text-white shadow-md">
        <p class="text-xs opacity-80">Total Poin</p>
        <h2 class="text-2xl font-bold">{{ $totalPoin }}</h2>
    </div>
    <div class="bg-indigo-600 p-4 rounded-xl text-white shadow-md">
        <p class="text-xs opacity-80">Avg. Progress</p>
        <h2 class="text-2xl font-bold">{{ round($avgProgress) }}%</h2>
    </div>
</div>

{{-- Grafik Poin --}}
<div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm mb-6">
    <h3 class="font-bold text-gray-700 mb-3 text-sm"><i class="fa-solid fa-chart-simple text-blue-500 mr-1"></i> Grafik Poin Projek</h3>
    <canvas id="evaluationChart" height="200"></canvas>
</div>

{{-- List Evaluasi Per Projek --}}
<div class="space-y-6">
    @forelse($projects as $project)
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
            <h3 class="font-bold text-gray-800 text-lg mb-2">{{ $project->title }}</h3>
            
            {{-- Teks ringkasan standar --}}
            <p class="text-gray-700 text-sm mb-4">
                Projek <span class="font-bold">{{ $project->title }}</span> anda sebanyak <span class="font-bold text-blue-600">{{ $project->progress }}%</span>.
            </p>

            {{-- Tombol Generate AI --}}
            <button onclick="generateAI({{ $project->id }})" id="btn-ai-{{ $project->id }}" class="bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-semibold py-2 px-4 rounded-lg text-sm transition border border-indigo-200">
                <i class="fa-solid fa-wand-magic-sparkles mr-1"></i> Generate AI (Evaluasi & Referensi)
            </button>

            {{-- Status Loading --}}
            <div id="loading-ai-{{ $project->id }}" class="hidden mt-4 text-sm text-indigo-600 font-semibold animate-pulse">
                <i class="fa-solid fa-spinner fa-spin mr-2"></i> AI sedang menganalisis dan mencari referensi...
            </div>

            {{-- Hasil Respon AI (Disembunyikan default) --}}
            <div id="result-ai-{{ $project->id }}" class="hidden bg-indigo-50 border border-indigo-100 p-4 rounded-xl mt-4 transition-all">
                <div class="flex items-center gap-2 mb-2">
                    <i class="fa-solid fa-robot text-indigo-600"></i>
                    <h4 class="font-bold text-indigo-900 text-sm">Evaluasi & Referensi AI</h4>
                </div>
                <p id="text-ai-{{ $project->id }}" class="text-gray-700 text-sm leading-relaxed whitespace-pre-line"></p>
            </div>
        </div>
    @empty
        <div class="text-center py-10">
            <p class="text-gray-400">Belum ada projek untuk dievaluasi.</p>
        </div>
    @endforelse
</div>

{{-- Script Chart.js & Script AJAX --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Inisialisasi Chart
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('evaluationChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($labels) !!},
                datasets: [{
                    label: 'Poin Selesai',
                    data: {!! json_encode($data) !!},
                    backgroundColor: '#4F46E5',
                    borderRadius: 4
                }]
            },
            options: { responsive: true, scales: { y: { beginAtZero: true } } }
        });
    });

    // Fungsi fetch Generate AI
    async function generateAI(projectId) {
        // Tampilkan loading, sembunyikan tombol
        document.getElementById(`btn-ai-${projectId}`).classList.add('hidden');
        document.getElementById(`loading-ai-${projectId}`).classList.remove('hidden');
        document.getElementById(`result-ai-${projectId}`).classList.add('hidden');

        try {
            const response = await fetch("{{ route('evaluation.generate-ai') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ project_id: projectId })
            });

            const data = await response.json();
            
            // Sembunyikan loading, tampilkan hasil
            document.getElementById(`loading-ai-${projectId}`).classList.add('hidden');
            document.getElementById(`result-ai-${projectId}`).classList.remove('hidden');
            
            // Masukkan teks AI
            document.getElementById(`text-ai-${projectId}`).innerText = data.reply;
        } catch (error) {
            document.getElementById(`loading-ai-${projectId}`).classList.add('hidden');
            document.getElementById(`btn-ai-${projectId}`).classList.remove('hidden');
            alert('Gagal mengambil data dari server.');
        }
    }
</script>
@endsection
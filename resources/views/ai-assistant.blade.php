@extends('layouts.app')

@section('content')

<style>
    /* CSS: Sembunyikan tombol floating robot dari layout utama */
    #floating-robot-btn {
        display: none !important;
    }
</style>

<div class="flex flex-col h-[calc(100vh-140px)] w-full">
    <div class="flex items-center justify-between border-b border-gray-100 pb-3 mb-3 w-full">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center text-indigo-600 shrink-0">
                <i class="fa-solid fa-robot text-lg"></i>
            </div>
            <div>
                <h1 class="text-base font-bold text-gray-800">AI Assistant</h1>
                <p class="text-[11px] text-green-500 font-medium">Online</p>
            </div>
        </div>
        <button onclick="clearChat()" class="text-gray-400 hover:text-red-500 p-2">
            <i class="fa-solid fa-trash"></i>
        </button>
    </div>

    <div class="flex-1 overflow-y-auto space-y-4 pr-1 text-xs w-full" id="chatArea">
        <div class="flex gap-2 items-start max-w-[85%]">
            <div class="bg-gray-100 text-gray-800 p-3 rounded-2xl rounded-tl-none leading-relaxed">
                Halo! Ada yang bisa aku bantu soal progres projek kamu hari ini?
            </div>
        </div>
    </div>

    <form id="chatForm" class="mt-3 flex gap-2 w-full items-center bg-gray-50 border border-gray-200 p-2 rounded-xl shrink-0">
        <input type="text" id="chatInput" placeholder="Tanya progres..." class="flex-1 bg-transparent p-1 text-xs focus:outline-none" required>
        <button type="submit" id="submitBtn" class="bg-indigo-600 text-white w-8 h-8 rounded-lg flex items-center justify-center">
            <i class="fa-solid fa-paper-plane text-[11px]"></i>
        </button>
    </form>
</div>

<script>
    // FUNGSI HAPUS RIWAYAT
    function clearChat() {
        document.getElementById('chatArea').innerHTML = `
            <div class="flex gap-2 items-start max-w-[85%]">
                <div class="bg-gray-100 text-gray-800 p-3 rounded-2xl rounded-tl-none leading-relaxed">
                    Riwayat dibersihkan. Apa lagi yang bisa gue bantu?
                </div>
            </div>
        `;
    }

    // LOGIKA CHAT
    document.getElementById('chatForm').addEventListener('submit', async function(e) {
        e.preventDefault(); 
        const input = document.getElementById('chatInput');
        const area = document.getElementById('chatArea');
        const btn = document.getElementById('submitBtn');
        const msg = input.value.trim();

        if (!msg) return;

        area.insertAdjacentHTML('beforeend', `<div class="flex gap-2 items-start max-w-[85%] ml-auto justify-end"><div class="bg-indigo-600 text-white p-3 rounded-2xl rounded-tr-none">${msg}</div></div>`);
        input.value = '';
        area.scrollTop = area.scrollHeight;

        const loadingId = 'loading-' + Date.now();
        area.insertAdjacentHTML('beforeend', `<div id="${loadingId}" class="p-3 text-gray-400 text-[10px]">AI sedang berpikir...</div>`);

        try {
            const res = await fetch('/ai/chat', { 
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ message: msg })
            });
            const data = await res.json();
            document.getElementById(loadingId).remove();
            area.insertAdjacentHTML('beforeend', `<div class="flex gap-2 items-start max-w-[85%]"><div class="bg-gray-100 p-3 rounded-2xl rounded-tl-none">${data.reply.replace(/\n/g, '<br>')}</div></div>`);
        } catch (e) {
            document.getElementById(loadingId).remove();
            area.insertAdjacentHTML('beforeend', `<div class="text-red-500 text-xs">Gagal.</div>`);
        }
        area.scrollTop = area.scrollHeight;
    });
</script>
@endsection
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productive AI App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 flex justify-center min-h-screen antialiased">

    <div class="w-full max-w-md bg-white min-h-screen flex flex-col shadow-xl relative pb-24">
        
        <main class="flex-1 p-4 overflow-y-auto">
            @yield('content')
        </main>

        <a href="/ai-assistant" class="absolute bottom-20 right-5 bg-gradient-to-r from-indigo-500 to-blue-600 text-white w-12 h-12 rounded-full flex items-center justify-center shadow-lg hover:scale-105 transition-all z-50 group">
            <i class="fa-solid fa-robot text-lg group-hover:animate-bounce"></i>
        </a>

        <nav class="absolute bottom-0 left-0 right-0 bg-white border-t border-gray-200 flex justify-around py-3 shadow-lg z-40">
            <a href="/home" class="flex flex-col items-center text-blue-600">
                <i class="fa-solid fa-house text-xl"></i>
                <span class="text-xs mt-1">Home</span>
            </a>
            <a href="/evaluation" class="flex flex-col items-center text-gray-400 hover:text-blue-600">
                <i class="fa-solid fa-chart-line text-xl"></i>
                <span class="text-xs mt-1">Evaluation</span>
            </a>
            <a href="/setting" class="flex flex-col items-center text-gray-400 hover:text-blue-600">
                <i class="fa-solid fa-gear text-xl"></i>
                <span class="text-xs mt-1">Setting</span>
            </a>
        </nav>

    </div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Access Denied</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        @keyframes eye-move {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        .animate-eyes {
            animation: eye-move 4s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-slate-900 h-screen w-full flex items-center justify-center overflow-hidden font-sans">
    <div class="relative z-10 text-center px-4">
        <!-- Ghost Container -->
        <div class="relative w-48 h-48 mx-auto mb-8 animate-float">
            <!-- Ghost Body -->
            <div class="absolute inset-0 bg-white rounded-t-full rounded-b-lg shadow-[0_0_50px_rgba(255,255,255,0.3)]">
                <!-- Eyes -->
                <div class="absolute top-16 left-0 right-0 flex justify-center space-x-6 animate-eyes">
                    <div class="w-4 h-4 bg-slate-800 rounded-full"></div>
                    <div class="w-4 h-4 bg-slate-800 rounded-full"></div>
                </div>
                <!-- Mouth -->
                <div class="absolute top-24 left-0 right-0 flex justify-center">
                    <div class="w-6 h-3 bg-slate-800 rounded-b-full opacity-80"></div>
                </div>
                <!-- Blush -->
                <div class="absolute top-20 left-8 w-3 h-2 bg-pink-300 rounded-full opacity-40 blur-sm"></div>
                <div class="absolute top-20 right-8 w-3 h-2 bg-pink-300 rounded-full opacity-40 blur-sm"></div>
                
                <!-- Bottom Wiggles -->
                <div class="absolute -bottom-4 left-0 right-0 flex justify-between px-2">
                    <div class="w-6 h-6 bg-white rounded-full"></div>
                    <div class="w-6 h-6 bg-white rounded-full"></div>
                    <div class="w-6 h-6 bg-white rounded-full"></div>
                    <div class="w-6 h-6 bg-white rounded-full"></div>
                    <div class="w-6 h-6 bg-white rounded-full"></div>
                </div>
            </div>
            
            <!-- Shadow -->
            <div class="absolute -bottom-12 left-1/2 transform -translate-x-1/2 w-32 h-4 bg-black/20 rounded-[100%] blur-md animate-pulse"></div>
        </div>

        <!-- Text Content -->
        <h1 class="text-9xl font-black text-white/10 select-none absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 -z-10 scale-150">
            403
        </h1>
        
        <h2 class="text-4xl md:text-5xl font-bold text-white mb-4 tracking-tight">
            Oops! Dilarang Masuk
        </h2>
        
        <p class="text-slate-400 text-lg md:text-xl max-w-lg mx-auto mb-10 leading-relaxed">
            Sepertinya Anda tersesat ke area terlarang.<br>
            Hantu penjaga bilang Anda tidak punya izin di sini.
        </p>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ url()->previous() }}" 
               class="group relative px-8 py-3 bg-slate-800 text-white rounded-full font-semibold transition-all hover:bg-slate-700 hover:shadow-lg hover:-translate-y-1 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 focus:ring-offset-slate-900">
                <span class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </span>
            </a>
            
            <a href="{{ route('dashboard') }}" 
               class="group relative px-8 py-3 bg-indigo-600 text-white rounded-full font-semibold transition-all hover:bg-indigo-500 hover:shadow-[0_0_20px_rgba(99,102,241,0.5)] hover:-translate-y-1 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-slate-900">
                <span class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Ke Dashboard
                </span>
            </a>
        </div>
    </div>

    <!-- Background Decoration -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none -z-10">
        <div class="absolute top-10 left-10 w-20 h-20 bg-indigo-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
        <div class="absolute top-10 right-10 w-20 h-20 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-8 left-20 w-20 h-20 bg-pink-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000"></div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 - Halaman Tidak Ditemukan</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @keyframes stamp-in {
            0% {
                opacity: 0;
                transform: scale(3.5) rotate(-14deg);
                filter: blur(4px);
            }
            65% {
                opacity: 1;
                transform: scale(0.92) rotate(3deg);
                filter: blur(0px);
            }
            82% {
                transform: scale(1.04) rotate(-1.5deg);
            }
            100% {
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }
        }

        @keyframes wobble-2s {
            0%, 70%, 100% {
                transform: scale(1) rotate(0deg) translateX(0);
            }
            75% {
                transform: scale(1.06) rotate(-4deg) translateX(-4px);
            }
            80% {
                transform: scale(1.06) rotate(4deg) translateX(4px);
            }
            85% {
                transform: scale(1.04) rotate(-3deg) translateX(-3px);
            }
            90% {
                transform: scale(1.02) rotate(2deg) translateX(2px);
            }
            95% {
                transform: scale(1.01) rotate(-1deg) translateX(-1px);
            }
        }

        @keyframes bg-to-red-900 {
            0% {
                background-color: #f8fafc;
            }
            100% {
                background-color: #7f1d1d;
            }
        }

        @keyframes pulse-subtle {
            0%, 100% { opacity: 0.25; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.08); }
        }

        .animate-stamp-wobble {
            animation: 
                stamp-in 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards,
                wobble-2s 2s ease-in-out 0.75s infinite;
        }

        .animate-bg-red-900 {
            animation: bg-to-red-900 2s ease-in-out forwards;
        }

        .animate-pulse-subtle {
            animation: pulse-subtle 4s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-slate-50 animate-bg-red-900 font-mono antialiased text-slate-800 h-screen w-full flex items-center justify-center p-4 overflow-hidden relative selection:bg-rose-500 selection:text-white">

    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-rose-500/20 rounded-full blur-3xl animate-pulse-subtle"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-red-950/30 rounded-full blur-3xl animate-pulse-subtle" style="animation-delay: 2s;"></div>
    </div>

    <div class="relative z-10 max-w-md w-full bg-white/95 backdrop-blur-xl rounded-3xl border border-slate-200/80 shadow-2xl p-8 sm:p-10 text-center space-y-6">
        
        <h1 class="text-7xl sm:text-8xl font-black text-rose-600 tracking-[0.25em] leading-none select-none pl-4 inline-block animate-stamp-wobble">
            404
        </h1>

        <div class="space-y-2">
            <h2 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">
                Halaman Tidak Ditemukan
            </h2>
            <p class="text-xs text-slate-500 leading-relaxed max-w-xs mx-auto">
                Maaf, halaman yang Anda tuju tidak ada. Silakan periksa kembali tautan atau alamat URL yang Anda masukkan.
            </p>
        </div>

        <div class="pt-2">
            <a href="{{ url('/') }}" 
               class="inline-flex items-center justify-center gap-2.5 w-full py-3.5 px-6 bg-rose-600 hover:bg-rose-700 active:bg-rose-800 text-white font-bold text-xs rounded-xl shadow-md shadow-rose-600/20 transition-all duration-150 hover:shadow-lg hover:shadow-rose-600/30">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                </svg>
                <span>Kembali ke Halaman Utama</span>
            </a>
        </div>

        <div class="pt-2 border-t border-slate-100">
            <p class="text-[11px] text-slate-400">
                SIMPRA &bull; Learning Management System
            </p>
        </div>

    </div>

</body>
</html>
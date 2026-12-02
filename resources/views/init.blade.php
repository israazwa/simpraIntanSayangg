<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMPRA — Memuat Platform...</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-['Plus_Jakarta_Sans',sans-serif] bg-[#F8F5FF] text-[#1E1B4B] antialiased overflow-hidden min-h-screen flex flex-col justify-between">

    <header class="w-full h-20 bg-white/90 border-b-2 border-[#D9CEEE] fixed top-0 inset-x-0 z-50 backdrop-blur-md px-6 sm:px-12 lg:px-16 flex justify-between items-center animate-pulse">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-[#E9DDFE]"></div>
            <div class="h-6 w-28 bg-[#E9DDFE] rounded-md"></div>
        </div>

        <div class="hidden md:flex items-center bg-[#EDE4FF] border border-[#C4B5FD] p-1.5 rounded-full gap-2">
            <div class="h-8 w-24 bg-white/70 rounded-full"></div>
            <div class="h-8 w-24 bg-white/40 rounded-full"></div>
            <div class="h-8 w-24 bg-white/40 rounded-full"></div>
        </div>

        <div class="h-9 w-28 bg-[#DDD6FE] rounded-xl"></div>
    </header>

    <main class="pt-20 flex-1 flex items-center">
        <section class="w-full py-12 lg:py-20 max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            
            <div class="lg:col-span-6 space-y-6 animate-pulse">
                <div class="space-y-3">
                    <div class="h-10 sm:h-14 bg-[#E9DDFE] rounded-2xl w-full max-w-xl"></div>
                    <div class="h-10 sm:h-14 bg-[#DDD6FE] rounded-2xl w-4/5"></div>
                </div>

                <div class="space-y-2 max-w-lg pt-2">
                    <div class="h-4 bg-[#E9DDFE] rounded-md w-full"></div>
                    <div class="h-4 bg-[#E9DDFE] rounded-md w-11/12"></div>
                    <div class="h-4 bg-[#E9DDFE] rounded-md w-3/4"></div>
                </div>

                <div class="flex flex-col sm:flex-row gap-4 pt-4">
                    <div class="h-14 w-full sm:w-44 bg-[#8B5CF6]/30 rounded-xl"></div>
                    <div class="h-14 w-full sm:w-44 bg-white border border-[#DDD6FE] rounded-xl"></div>
                </div>
            </div>

            <div class="lg:col-span-6 flex justify-center items-center relative animate-pulse">
                <div class="w-64 h-64 sm:w-80 sm:h-80 bg-[#DDD6FE]/40 rounded-full blur-2xl"></div>
                <div class="w-48 h-48 sm:w-64 sm:h-64 bg-[#E9DDFE] rounded-3xl absolute shadow-inner"></div>
            </div>

        </section>
    </main>

    <a href="{{ route('welcomeUsers') }}" id="preload-trigger" wire:navigate class="hidden"></a>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const trigger = document.getElementById('preload-trigger');
            
            setTimeout(() => {
                if (window.Livewire) {
                    Livewire.navigate("{{ route('welcomeUsers') }}");
                } else if (trigger) {
                    trigger.click();
                } else {
                    window.location.href = "{{ route('welcomeUsers') }}";
                }
            }, 150);
        });
    </script>
</body>
</html>
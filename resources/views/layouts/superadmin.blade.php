<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'SIMPRA') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-['Inter',sans-serif] antialiased h-full bg-[#F8F5FF] text-[#1E1B4B] selection:bg-[#8B5CF6] selection:text-white">

    <!-- Container Utama (Leluasa & Flex) -->
    <main class="h-screen w-full flex flex-col pb-28 lg:pb-8 lg:flex-row overflow-hidden relative">
        <livewire:superadmin.components.aside />
        <!-- Ambient Decorative Background Glow (Konsisten dengan SIMPRA Theme) -->
        <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
            <div class="absolute -top-32 -left-32 w-96 h-96 bg-[#8B5CF6]/15 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-[#7C3AED]/15 rounded-full blur-3xl"></div>
        </div>

        <!-- Dynamic Content Slot (Menampung komponen Login/Register Volt) -->
        <main class="flex-1 w-full min-w-0 h-full overflow-y-auto">
            {{ $slot }}
            <div class="px-4 sm:px-6 lg:px-8">
                @include('livewire.layout.footer')
            </div>
        </main>

    </main>
    
    @livewireScripts
</body>
</html>
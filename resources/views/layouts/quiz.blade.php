<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-900 selection:bg-indigo-500 selection:text-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Ujian CBT' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans antialiased text-slate-800 bg-slate-100 select-none overflow-x-hidden" oncontextmenu="return false;">
    <main class="min-h-screen flex flex-col">
        {{ $slot }}
        <div class="px-4 sm:px-6 lg:px-8">
            @include('livewire.layout.footer')
        </div>
    </main>
    
    @livewireScripts
</body>
</html>
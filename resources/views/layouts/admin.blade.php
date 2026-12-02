<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        
        <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
        
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-simpra-bg">
        <div class="h-screen pb-28 lg:pb-8 w-full flex flex-col lg:flex-row overflow-hidden">
            <livewire:admin.components.aside />
            <main class="flex-1 h-full overflow-y-auto min-w-0">
                {{ $slot }}
                <div class="px-4 sm:px-6 lg:px-8">
                    @include('livewire.layout.footer')
                </div>
            </main>

        </div>
       
    </body>
</html>
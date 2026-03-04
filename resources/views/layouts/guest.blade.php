<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Login - Portal Admin Dindik Banyumas</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-blue-900 via-blue-800 to-blue-600 relative overflow-hidden">
            
            <div class="absolute top-0 left-0 w-full h-full opacity-10 pointer-events-none">
                <svg class="absolute w-96 h-96 -top-20 -left-20 text-white" fill="currentColor" viewBox="0 0 100 100"><circle cx="50" cy="50" r="50"/></svg>
                <svg class="absolute w-64 h-64 top-1/2 right-10 text-white" fill="currentColor" viewBox="0 0 100 100"><circle cx="50" cy="50" r="40"/></svg>
            </div>

            <div class="relative z-10 w-full sm:max-w-md mt-6 px-8 py-10 bg-white shadow-2xl overflow-hidden sm:rounded-2xl border-t-4 border-yellow-400">
                
                <div class="flex flex-col items-center mb-8">
                    <div class="w-16 h-16 bg-yellow-400 rounded-full flex items-center justify-center text-blue-900 font-bold text-2xl mb-4 shadow-md">
                        BMS
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800 text-center">Portal Admin</h2>
                    <p class="text-sm text-gray-500 text-center mt-1">Dinas Pendidikan Kab. Banyumas</p>
                </div>

                {{ $slot }}
            </div>
            
            <div class="relative z-10 mt-8 text-blue-100 text-sm text-center">
                &copy; {{ date('Y') }} Dinas Pendidikan Kabupaten Banyumas.<br>Sistem Informasi & Manajemen Konten.
            </div>
        </div>
    </body>
</html>
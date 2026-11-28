<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#032F35">

        <title>{{ $title ?? config('app.name', 'Laravel') }}</title>


        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('head')
    </head>
    <body class="min-h-screen bg-brand-50 font-sans text-brand-900 antialiased">
        @include('layouts.navigation')

        @isset($header)
            <header class="bg-deep-gradient text-white shadow-lg shadow-brand-900/20">
                <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            {{ $slot }}
        </main>

        <footer class="border-t border-brand-200 bg-white/70 py-8 text-center text-sm text-brand-600">
            <p>{{ config('app.name', 'Laravel') }} — polls, stories, and bold choices.</p>
        </footer>

        @stack('scripts')
    </body>
</html>

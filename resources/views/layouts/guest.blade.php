<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#032F35">

        <title>{{ config('app.name', 'Laravel') }}</title>


        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-deep-gradient font-sans text-brand-900 antialiased">
        <div class="flex min-h-screen flex-col items-center justify-center gap-6 px-4 py-10">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-white">
                <x-application-logo class="h-10 w-auto fill-current" />
                <span class="text-xl font-bold">{{ config('app.name', 'Survey') }}</span>
            </a>

            <div class="w-full max-w-md rounded-2xl bg-white/95 p-6 shadow-glow ring-1 ring-white/40 backdrop-blur sm:p-8">
                {{ $slot }}
            </div>

            <p class="text-center text-sm text-brand-100">Built for conversations that branch.</p>
        </div>
    </body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#032F35">
        <title>{{ config('app.name', 'Survey') }} — Ask. Vote. Discover.</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-brand-50 font-sans text-brand-900 antialiased">
        <header class="parallax relative flex min-h-[85vh] items-center overflow-hidden" style="background-image: linear-gradient(90deg, rgba(3,47,53,.92), rgba(4,156,176,.72)), url('{{ asset('images/hero-city.jpg') }}');">
            <nav class="absolute inset-x-0 top-0 z-10 mx-auto flex max-w-7xl items-center justify-between px-6 py-6 text-white sm:px-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-bold">
                    <x-application-logo class="h-9 w-auto fill-current" />
                    {{ config('app.name', 'Survey') }}
                </a>

                <div class="flex items-center gap-3 text-sm font-semibold">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-full bg-white/15 px-4 py-2 ring-1 ring-white/40 transition hover:bg-white/25">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-full px-4 py-2 transition hover:bg-white/10">Log in</a>
                        <a href="{{ route('register') }}" class="rounded-full bg-brand-400 px-4 py-2 text-brand-900 transition hover:bg-brand-300">Get started</a>
                    @endauth
                </div>
            </nav>

            <div class="relative mx-auto w-full max-w-7xl px-6 pt-24 sm:px-8">
                <x-badge class="bg-white/15 text-white ring-white/30">Polls + interactive stories</x-badge>
                <h1 class="mt-6 max-w-3xl text-balance text-4xl font-bold leading-tight text-white sm:text-6xl">
                    Ask better questions.<br>
                    <span class="bg-brand-gradient bg-clip-text text-transparent">Choose what happens next.</span>
                </h1>
                <p class="mt-6 max-w-xl text-lg text-brand-50/90">
                    Vote on the questions that matter, then unlock the results. Follow branching stories where every choice changes the page you read next.
                </p>

                <div class="mt-8 flex flex-wrap gap-4">
                    @auth
                        <a href="{{ route('polls.index') }}" class="rounded-xl bg-brand-400 px-6 py-3 font-semibold text-brand-900 shadow-glow transition hover:bg-brand-300">Browse polls</a>
                        <a href="{{ route('stories.index') }}" class="rounded-xl border border-white/40 px-6 py-3 font-semibold text-white transition hover:bg-white/10">Read stories</a>
                    @else
                        <a href="{{ route('register') }}" class="rounded-xl bg-brand-400 px-6 py-3 font-semibold text-brand-900 shadow-glow transition hover:bg-brand-300">Create your account</a>
                        <a href="#features" class="rounded-xl border border-white/40 px-6 py-3 font-semibold text-white transition hover:bg-white/10">See how it works</a>
                    @endauth
                </div>
            </div>
        </header>

        <section id="features" class="mx-auto max-w-7xl px-6 py-20 sm:px-8">
            <div class="grid gap-8 md:grid-cols-3">
                <x-card class="p-8">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-100 text-2xl">🗳️</div>
                    <h2 class="mt-5 text-xl font-bold">Fair polls</h2>
                    <p class="mt-2 text-brand-600">One vote per person, and the numbers stay hidden until you vote. No duplicate ballots, no leaked results.</p>
                </x-card>

                <x-card class="p-8">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-100 text-2xl">🧭</div>
                    <h2 class="mt-5 text-xl font-bold">Branching stories</h2>
                    <p class="mt-2 text-brand-600">Authors build a graph of pages and choices. The server decides the next page, so every path is consistent.</p>
                </x-card>

                <x-card class="p-8">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-100 text-2xl">⚡</div>
                    <h2 class="mt-5 text-xl font-bold">Built for the front end</h2>
                    <p class="mt-2 text-brand-600">A versioned read-only API and legacy-compatible endpoints let a separate frontend consume stories cleanly.</p>
                </x-card>
            </div>
        </section>

        <section class="bg-deep-gradient py-20 text-white">
            <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-8 px-6 sm:flex-row sm:items-center sm:px-8">
                <div>
                    <h2 class="text-3xl font-bold">Ready to join the conversation?</h2>
                    <p class="mt-2 text-brand-100">Create a reader or author account in seconds.</p>
                </div>
                <a href="{{ route('register') }}" class="rounded-xl bg-brand-400 px-6 py-3 font-semibold text-brand-900 transition hover:bg-brand-300">Sign up now</a>
            </div>
        </section>
    </body>
</html>

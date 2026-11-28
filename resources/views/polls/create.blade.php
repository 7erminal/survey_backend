<x-app-layout>
    <x-slot name="header">
        <p class="text-sm font-semibold uppercase tracking-widest text-brand-200">New poll</p>
        <h2 class="mt-1 text-2xl font-bold">Ask the community</h2>
    </x-slot>

    <x-card class="max-w-3xl p-6 sm:p-8">
        @include('polls.partials.form')
    </x-card>
</x-app-layout>

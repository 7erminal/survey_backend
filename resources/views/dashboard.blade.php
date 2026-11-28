<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-brand-200">Welcome back</p>
                <h2 class="mt-1 text-2xl font-bold">{{ Auth::user()->name }}</h2>
            </div>
            @if (Auth::user()->role->canAuthorStories())
                <div class="flex gap-3 text-sm font-semibold">
                    <a href="{{ route('polls.create') }}" class="rounded-lg bg-white/15 px-4 py-2 ring-1 ring-white/30 hover:bg-white/25">New poll</a>
                    <a href="{{ route('stories.create') }}" class="rounded-lg bg-brand-400 px-4 py-2 text-brand-900 hover:bg-brand-300">New story</a>
                </div>
            @endif
        </div>
    </x-slot>

    @if (session('status'))
        <div class="mb-8 rounded-xl border border-brand-200 bg-white px-4 py-3 text-sm text-brand-700">{{ session('status') }}</div>
    @endif

    <div class="grid gap-10 lg:grid-cols-3">
        <section class="lg:col-span-2">
            <div class="mb-5 flex items-center justify-between gap-4">
                <h3 class="text-xl font-bold">Polls waiting for you</h3>
                <a href="{{ route('polls.index') }}" class="text-sm font-semibold text-brand-500 hover:text-brand-700">View all →</a>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                @forelse ($polls as $poll)
                    <x-card class="flex h-full flex-col p-5">
                        <x-badge>{{ $poll->category->name }}</x-badge>
                        <p class="mt-3 flex-1 font-semibold leading-snug">{{ $poll->question }}</p>
                        <div class="mt-4 flex items-center justify-between text-sm text-brand-500">
                            <span>{{ $poll->options_count }} choices</span>
                            <a href="{{ route('polls.show', $poll) }}" class="font-semibold text-brand-600 hover:text-brand-800">Vote →</a>
                        </div>
                    </x-card>
                @empty
                    <x-card class="p-6 text-brand-600 sm:col-span-2">No polls right now. Check back soon or create one.</x-card>
                @endforelse
            </div>
        </section>

        <section>
            <div class="mb-5 flex items-center justify-between gap-4">
                <h3 class="text-xl font-bold">Fresh stories</h3>
                <a href="{{ route('stories.index') }}" class="text-sm font-semibold text-brand-500 hover:text-brand-700">View all →</a>
            </div>

            <div class="space-y-4">
                @forelse ($stories as $story)
                    <x-card class="overflow-hidden">
                        <img src="{{ $story->coverUrl }}" alt="" class="h-32 w-full object-cover">
                        <div class="p-4">
                            <p class="font-bold">{{ $story->title }}</p>
                            <p class="mt-1 text-sm text-brand-500">by {{ $story->author->username }} · ★ {{ $story->rating }}</p>
                            <a href="{{ route('stories.show', $story) }}" class="mt-3 inline-block text-sm font-semibold text-brand-600">Read story →</a>
                        </div>
                    </x-card>
                @empty
                    <x-card class="p-6 text-brand-600">No published stories yet.</x-card>
                @endforelse
            </div>
        </section>
    </div>
</x-app-layout>

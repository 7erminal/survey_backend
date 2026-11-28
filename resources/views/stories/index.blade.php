<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-brand-200">Library</p>
                <h2 class="mt-1 text-2xl font-bold">Stories worth choosing</h2>
            </div>
            @can('create', App\Models\Story::class)
                <a href="{{ route('stories.create') }}" class="rounded-xl bg-brand-400 px-5 py-2.5 text-sm font-bold text-brand-900 hover:bg-brand-300">Create a story</a>
            @endcan
        </div>
    </x-slot>

    @if (session('status'))
        <div class="mb-6 rounded-xl border border-brand-200 bg-white px-4 py-3 text-sm text-brand-700">{{ session('status') }}</div>
    @endif

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($stories as $story)
            <x-card class="group flex h-full flex-col overflow-hidden transition hover:-translate-y-1 hover:shadow-glow">
                <a href="{{ route('stories.show', $story) }}">
                    <img src="{{ $story->coverUrl }}" alt="" class="h-48 w-full object-cover transition duration-500 group-hover:scale-105">
                </a>
                <div class="flex flex-1 flex-col p-5">
                    <div class="flex items-center justify-between gap-3 text-xs text-brand-500">
                        <x-badge>★ {{ $story->rating }} ({{ $story->rating_votes_count }})</x-badge>
                        <span>{{ $story->published_at?->diffForHumans() }}</span>
                    </div>
                    <h3 class="mt-4 text-lg font-bold">{{ $story->title }}</h3>
                    <p class="mt-2 line-clamp-3 flex-1 text-sm text-brand-600">{{ $story->summary }}</p>
                    <div class="mt-5 flex items-center justify-between border-t border-brand-100 pt-4 text-sm">
                        <a href="{{ route('users.show', $story->author) }}" class="text-brand-500 hover:text-brand-700">{{ '@'.$story->author->username }}</a>
                        <a href="{{ route('stories.show', $story) }}" class="font-bold text-brand-600">Details →</a>
                    </div>
                </div>
            </x-card>
        @empty
            <x-card class="p-10 text-center text-brand-600 sm:col-span-2 lg:col-span-3">
                No published stories yet. Authors can create the first one.
            </x-card>
        @endforelse
    </div>

    <div class="mt-8">{{ $stories->links() }}</div>
</x-app-layout>

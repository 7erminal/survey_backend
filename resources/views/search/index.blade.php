<x-app-layout>
    <x-slot name="header">
        <p class="text-sm font-semibold uppercase tracking-widest text-brand-200">Search</p>
        <h2 class="mt-1 text-2xl font-bold">{{ $term === '' ? 'Find something interesting' : 'Results for “'.$term.'”' }}</h2>
    </x-slot>

    <form method="GET" action="{{ route('search.index') }}" class="mb-8 flex max-w-2xl gap-3">
        <x-text-input name="q" type="search" :value="$term" placeholder="Search polls and stories" class="block w-full" autofocus />
        <x-primary-button>Search</x-primary-button>
    </form>

    @if ($term !== '')
        <div class="grid gap-8 lg:grid-cols-2">
            <section>
                <h3 class="mb-4 text-xl font-bold">Polls</h3>
                <div class="space-y-3">
                    @forelse ($polls as $poll)
                        <x-card class="p-4">
                            <x-badge>{{ $poll->category->name }}</x-badge>
                            <a href="{{ route('polls.show', $poll) }}" class="mt-2 block font-semibold hover:text-brand-500">{{ $poll->question }}</a>
                        </x-card>
                    @empty
                        <p class="text-sm text-brand-500">No polls matched.</p>
                    @endforelse
                </div>
            </section>

            <section>
                <h3 class="mb-4 text-xl font-bold">Stories</h3>
                <div class="space-y-3">
                    @forelse ($stories as $story)
                        <x-card class="p-4">
                            <a href="{{ route('stories.show', $story) }}" class="block font-semibold hover:text-brand-500">{{ $story->title }}</a>
                            <p class="mt-1 text-sm text-brand-500">by {{ $story->author->username }}</p>
                        </x-card>
                    @empty
                        <p class="text-sm text-brand-500">No stories matched.</p>
                    @endforelse
                </div>
            </section>
        </div>
    @endif
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-brand-200">Story</p>
                <h2 class="mt-1 text-2xl font-bold">{{ $story->title }}</h2>
                <p class="mt-1 text-sm text-brand-100">by <a href="{{ route('users.show', $story->author) }}" class="underline">{{ $story->author->username }}</a></p>
            </div>
            <div class="flex flex-wrap gap-3 text-sm font-semibold">
                @can('update', $story)
                    <a href="{{ route('stories.edit', $story) }}" class="rounded-lg bg-white/15 px-4 py-2 ring-1 ring-white/30">Edit graph</a>
                @endcan
                @can('publish', $story)
                    @if (! $story->isPublished())
                        <form method="POST" action="{{ route('stories.publish', $story) }}">
                            @csrf
                            <button type="submit" class="rounded-lg bg-brand-400 px-4 py-2 text-brand-900">Publish</button>
                        </form>
                    @endif
                @endcan
            </div>
        </div>
    </x-slot>

    @if (session('status'))
        <div class="mb-6 rounded-xl border border-brand-200 bg-white px-4 py-3 text-sm text-brand-700">{{ session('status') }}</div>
    @endif

    <div class="grid gap-8 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <x-card class="overflow-hidden">
                <img src="{{ $story->coverUrl }}" alt="" class="h-72 w-full object-cover">
                <div class="p-6 sm:p-8">
                    <div class="flex flex-wrap items-center gap-3">
                        <x-badge>★ {{ $story->rating }} · {{ $story->rating_votes_count }} ratings</x-badge>
                        <x-badge>{{ $story->pages->count() }} pages</x-badge>
                        <x-badge>{{ $story->status->label() }}</x-badge>
                    </div>

                    <p class="mt-5 text-lg leading-relaxed text-brand-700">{{ $story->summary }}</p>

                    @if ($story->pages->isNotEmpty())
                        <a href="{{ route('stories.play.start', $story) }}" class="mt-6 inline-flex rounded-xl bg-brand-500 px-6 py-3 font-bold text-white hover:bg-brand-600">
                            Start reading →
                        </a>
                    @else
                        <p class="mt-6 rounded-xl bg-brand-50 p-4 text-sm text-brand-600">This story has no pages yet. Add pages in the editor to make it readable.</p>
                    @endif
                </div>
            </x-card>

            @if ($story->pages->isNotEmpty())
                <section class="mt-8">
                    <h3 class="mb-4 text-xl font-bold">Story map</h3>
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach ($story->pages as $page)
                            <x-card class="p-4">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="font-bold">Page {{ $page->page_number }}</span>
                                    @if ($page->is_start) <x-badge>Start</x-badge> @endif
                                </div>
                                <p class="mt-2 line-clamp-2 text-sm text-brand-600">{{ $page->body }}</p>
                            </x-card>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        <aside class="space-y-4">
            @can('rate', $story)
                <x-card class="p-6">
                    <h3 class="font-bold">Rate this story</h3>
                    <p class="mt-1 text-sm text-brand-500">Your rating is private and mutable.</p>

                    <form method="POST" action="{{ route('stories.rating.store', $story) }}" class="mt-4">
                        @csrf
                        <div class="flex gap-2">
                            @for ($rating = 1; $rating <= 5; $rating++)
                                <label class="flex cursor-pointer items-center gap-1 rounded-lg border border-brand-200 px-3 py-2 text-sm font-semibold hover:bg-brand-50">
                                    <input type="radio" name="rating" value="{{ $rating }}" @checked($userRating == $rating) required class="border-brand-300 text-brand-500 focus:ring-brand-300">
                                    {{ $rating }}
                                </label>
                            @endfor
                        </div>
                        <x-primary-button class="mt-4">Save rating</x-primary-button>
                    </form>
                </x-card>
            @endcan

            <x-card class="p-6">
                <h3 class="font-bold">Reading tips</h3>
                <ul class="mt-3 space-y-2 text-sm text-brand-600">
                    <li>• Each page ends with choices you can take.</li>
                    <li>• Your path is saved so you can revisit it.</li>
                    <li>• Pages ending without choices are outcomes.</li>
                </ul>
            </x-card>
        </aside>
    </div>
</x-app-layout>

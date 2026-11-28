<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-brand-200">{{ $story->title }}</p>
                <h2 class="mt-1 text-2xl font-bold">Page {{ $page->page_number }}</h2>
            </div>
            <a href="{{ route('stories.show', $story) }}" class="text-sm font-semibold text-brand-100 underline">Back to story details</a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-3xl">
        <x-card class="overflow-hidden">
            @if ($story->cover_path)
                <img src="{{ $story->coverUrl }}" alt="" class="h-56 w-full object-cover">
            @endif

            <div class="p-6 sm:p-10">
                <article class="whitespace-pre-line text-lg leading-relaxed text-brand-800">{{ $page->body }}</article>

                <div class="mt-10 border-t border-brand-100 pt-6">
                    @if ($page->choices->isNotEmpty())
                        <h3 class="font-bold">What do you do?</h3>
                        <div class="mt-4 grid gap-3">
                            @foreach ($page->choices as $choice)
                                <form method="POST" action="{{ route('stories.play.advance', ['story' => $story, 'page' => $page]) }}">
                                    @csrf
                                    <input type="hidden" name="choice_id" value="{{ $choice->id }}">
                                    <button type="submit" class="flex w-full items-center justify-between gap-4 rounded-xl border border-brand-200 px-5 py-4 text-left font-semibold text-brand-700 transition hover:border-brand-400 hover:bg-brand-50">
                                        <span>{{ $choice->label }}</span>
                                        <span aria-hidden="true">→</span>
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-xl bg-brand-50 p-5 text-center">
                            <p class="font-bold text-brand-700">The end of this path.</p>
                            <p class="mt-1 text-sm text-brand-600">Try a different choice from the beginning.</p>
                            <a href="{{ route('stories.play.start', $story) }}" class="mt-4 inline-block rounded-lg bg-brand-500 px-5 py-2 text-sm font-bold text-white hover:bg-brand-600">Start over</a>
                        </div>
                    @endif
                </div>
            </div>
        </x-card>
    </div>
</x-app-layout>

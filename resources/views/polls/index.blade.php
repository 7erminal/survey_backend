<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-brand-200">Your feed</p>
                <h2 class="mt-1 text-2xl font-bold">Polls to answer</h2>
            </div>
            @can('create', App\Models\Question::class)
                <a href="{{ route('polls.create') }}" class="rounded-xl bg-brand-400 px-5 py-2.5 text-sm font-bold text-brand-900 hover:bg-brand-300">Create a poll</a>
            @endcan
        </div>
    </x-slot>

    @if (session('status'))
        <div class="mb-6 rounded-xl border border-brand-200 bg-white px-4 py-3 text-sm text-brand-700">{{ session('status') }}</div>
    @endif

    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($polls as $poll)
            <x-card class="flex h-full flex-col p-6">
                <div class="flex items-center justify-between gap-3">
                    <x-badge>{{ $poll->category->name }}</x-badge>
                    <span class="text-xs text-brand-400">{{ $poll->created_at->diffForHumans() }}</span>
                </div>

                <p class="mt-4 flex-1 text-lg font-semibold leading-snug">{{ $poll->question }}</p>

                <div class="mt-5 flex items-center justify-between border-t border-brand-100 pt-4 text-sm">
                    <a href="{{ route('users.show', $poll->asker) }}" class="text-brand-500 hover:text-brand-700">{{ '@'.$poll->asker->username }}</a>
                    <span class="text-brand-500">{{ $poll->options_count }} choices</span>
                </div>

                <div class="mt-5 flex gap-3">
                    <a href="{{ route('polls.show', $poll) }}" class="flex-1 rounded-lg bg-brand-500 px-4 py-2 text-center text-sm font-bold text-white hover:bg-brand-600">Vote now</a>
                    <form method="POST" action="{{ route('polls.dismiss', $poll) }}">
                        @csrf
                        <button type="submit" class="rounded-lg border border-brand-200 px-3 py-2 text-sm font-semibold text-brand-600 hover:bg-brand-50">Dismiss</button>
                    </form>
                </div>
            </x-card>
        @empty
            <x-card class="p-10 text-center text-brand-600 md:col-span-2 xl:col-span-3">
                You are all caught up. No unanswered polls found.
            </x-card>
        @endforelse
    </div>

    <div class="mt-8">{{ $polls->links() }}</div>
</x-app-layout>

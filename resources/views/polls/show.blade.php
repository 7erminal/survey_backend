<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <x-badge>{{ $question->category->name }}</x-badge>
                <h2 class="mt-3 max-w-3xl text-2xl font-bold leading-snug">{{ $question->question }}</h2>
                <p class="mt-2 text-sm text-brand-100">
                    Asked by <a href="{{ route('users.show', $question->asker) }}" class="underline">{{ $question->asker->username }}</a>
                    · {{ $question->created_at->diffForHumans() }}
                </p>
            </div>
            @can('update', $question)
                <div class="flex gap-3 text-sm font-semibold">
                    <a href="{{ route('polls.edit', $question) }}" class="rounded-lg bg-white/15 px-4 py-2 ring-1 ring-white/30">Edit</a>
                    <form method="POST" action="{{ route('polls.destroy', $question) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg bg-red-500/80 px-4 py-2">Delete</button>
                    </form>
                </div>
            @endcan
        </div>
    </x-slot>

    @if (session('status'))
        <div class="mb-6 rounded-xl border border-brand-200 bg-white px-4 py-3 text-sm text-brand-700">
            {{ ucfirst(str_replace('-', ' ', session('status'))) }}
        </div>
    @endif

    <div class="grid gap-8 lg:grid-cols-3">
        <section class="lg:col-span-2">
            <x-card class="p-6 sm:p-8">
                @if (! $hasVoted)
                    <h3 class="text-lg font-bold">Cast your vote</h3>
                    <p class="mt-1 text-sm text-brand-500">Results appear only after you choose an answer.</p>

                    <form method="POST" action="{{ route('polls.vote', $question) }}" class="mt-6 space-y-3">
                        @csrf
                        @foreach ($options as $option)
                            <label class="flex cursor-pointer items-center gap-4 rounded-xl border border-brand-100 px-4 py-3 transition hover:border-brand-300 hover:bg-brand-50">
                                <input type="radio" name="option_id" value="{{ $option->id }}" required class="border-brand-300 text-brand-500 focus:ring-brand-300">
                                <span class="font-medium">{{ $option->label }}</span>
                            </label>
                        @endforeach
                        @error('option_id') <p class="text-sm text-red-600">{{ $message }}</p> @enderror

                        <x-primary-button class="mt-4">Submit vote</x-primary-button>
                    </form>
                @else
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-bold">Results</h3>
                            <p class="text-sm text-brand-500">{{ $results['total'] }} {{ $results['total'] === 1 ? 'vote' : 'votes' }}</p>
                        </div>
                        <x-badge>Thanks for voting</x-badge>
                    </div>

                    <div class="mt-6 space-y-5">
                        @foreach ($results['results'] as $option)
                            @php $percentage = $option->percentage($results['total']); @endphp
                            <div>
                                <div class="flex items-center justify-between gap-4 text-sm font-semibold">
                                    <span>{{ $option->label }}</span>
                                    <span class="text-brand-500">{{ $percentage }}% · {{ $option->votes_count }}</span>
                                </div>
                                <div class="mt-2 h-3 overflow-hidden rounded-full bg-brand-50">
                                    <div class="h-full rounded-full bg-brand-gradient transition-all duration-700" style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-card>

            <section class="mt-8">
                <h3 class="mb-4 text-xl font-bold">Discussion</h3>

                <x-card class="p-6">
                    <form method="POST" action="{{ route('comments.store', $question) }}">
                        @csrf
                        <x-input-label for="body" value="Add a comment" />
                        <textarea id="body" name="body" rows="3" required
                                  class="mt-2 block w-full rounded-lg border-brand-200 focus:border-brand-400 focus:ring-brand-300">{{ old('body') }}</textarea>
                        @error('body') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        <x-primary-button class="mt-3">Post comment</x-primary-button>
                    </form>
                </x-card>

                <div class="mt-5 space-y-4">
                    @forelse ($comments as $comment)
                        <x-card class="p-5">
                            <div class="flex items-center justify-between gap-3 text-sm">
                                <a href="{{ route('users.show', $comment->user) }}" class="font-semibold text-brand-700">{{ $comment->user->username }}</a>
                                <span class="text-brand-400">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="mt-2 whitespace-pre-line text-brand-800">{{ $comment->body }}</p>

                            @can('delete', $comment)
                                <form method="POST" action="{{ route('comments.destroy', $comment) }}" class="mt-3">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-500 hover:text-red-700">Delete</button>
                                </form>
                            @endcan
                        </x-card>
                    @empty
                        <p class="text-sm text-brand-500">No comments yet.</p>
                    @endforelse
                </div>
            </section>
        </section>

        <aside class="space-y-4">
            <x-card class="p-6">
                <h3 class="font-bold">About this poll</h3>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-brand-500">Choices</dt>
                        <dd class="font-semibold">{{ $options->count() }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-brand-500">Your vote</dt>
                        <dd class="font-semibold">{{ $hasVoted ? 'Recorded' : 'Hidden' }}</dd>
                    </div>
                </dl>
            </x-card>

            <x-card class="p-6">
                <h3 class="font-bold">Not interested?</h3>
                <p class="mt-2 text-sm text-brand-500">Dismiss this poll to remove it from your feed.</p>
                <form method="POST" action="{{ route('polls.dismiss', $question) }}" class="mt-4">
                    @csrf
                    <button type="submit" class="text-sm font-semibold text-brand-600 hover:text-brand-800">Dismiss from feed</button>
                </form>
            </x-card>
        </aside>
    </div>
</x-app-layout>

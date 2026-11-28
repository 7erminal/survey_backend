@php
    $graph = $story->pages->map(fn ($page, $index) => [
        'key' => 'p'.($index + 1),
        'id' => $page->id,
        'page_number' => $page->page_number,
        'body' => $page->body,
        'is_start' => (bool) $page->is_start,
        'choices' => $page->choices->map(fn ($choice, $choiceIndex) => [
            'key' => 'c'.($index + 1).'_'.($choiceIndex + 1),
            'id' => $choice->id,
            'label' => $choice->label,
            'position' => $choiceIndex + 1,
            'target_page_number' => $choice->link?->toPage?->page_number,
        ])->values()->all(),
    ])->values()->all();

    $startKey = null;
    foreach ($graph as $candidate) {
        if ($candidate['is_start']) {
            $startKey = $candidate['key'];
            break;
        }
    }
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-brand-200">Story editor</p>
                <h2 class="mt-1 text-2xl font-bold">{{ $story->title }}</h2>
            </div>
            <x-badge class="bg-white/15 text-white ring-white/30">{{ $story->status->label() }}</x-badge>
        </div>
    </x-slot>

    @if (session('status'))
        <div class="mb-6 rounded-xl border border-brand-200 bg-white px-4 py-3 text-sm text-brand-700">{{ session('status') }}</div>
    @endif

    <div class="grid gap-8 lg:grid-cols-4">
        <div class="lg:col-span-1">
            <x-card class="p-6">
                <h3 class="font-bold">Story details</h3>

                <form method="POST" action="{{ route('stories.update', $story) }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="title" value="Title" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $story->title)" required />
                    </div>

                    <div>
                        <x-input-label for="summary" value="Summary" />
                        <textarea id="summary" name="summary" rows="4" class="mt-1 block w-full rounded-lg border-brand-200 focus:border-brand-400 focus:ring-brand-300">{{ old('summary', $story->summary) }}</textarea>
                    </div>

                    <div>
                        <x-input-label for="cover_image" value="Cover image" />
                        <input id="cover_image" type="file" name="cover_image" accept="image/*" class="mt-1 block w-full text-sm text-brand-600">
                    </div>

                    <x-primary-button>Save details</x-primary-button>
                </form>

                <div class="mt-6 border-t border-brand-100 pt-5">
                    <a href="{{ route('stories.show', $story) }}" class="text-sm font-semibold text-brand-600">View story →</a>

                    @can('publish', $story)
                        @if (! $story->isPublished())
                            <form method="POST" action="{{ route('stories.publish', $story) }}" class="mt-3">
                                @csrf
                                <button type="submit" class="text-sm font-semibold text-brand-600">Publish story</button>
                            </form>
                        @endif
                    @endcan

                    @can('delete', $story)
                        <form method="POST" action="{{ route('stories.destroy', $story) }}" class="mt-3">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm font-semibold text-red-500">Delete story</button>
                        </form>
                    @endcan
                </div>
            </x-card>
        </div>

        <div class="lg:col-span-3">
            <x-card class="p-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-bold">Page graph</h3>
                        <p class="text-sm text-brand-500">Each choice leads to one page number. Leave the target blank for an ending.</p>
                    </div>
                    <x-badge>{{ count($graph) }} {{ count($graph) === 1 ? 'page' : 'pages' }}</x-badge>
                </div>

                <form method="POST" action="{{ route('stories.graph.update', $story) }}"
                      x-data='{
                          pages: {{ json_encode($graph) }},
                          startKey: {{ json_encode($startKey) }},
                          addPage() {
                              const max = this.pages.reduce((carry, page) => Math.max(carry, Number(page.page_number) || 0), 0);
                              this.pages.push({ key: "p" + Date.now(), id: null, page_number: max + 1, body: "", is_start: this.pages.length === 0, choices: [] });
                          },
                          removePage(index) { this.pages.splice(index, 1); },
                          addChoice(page) {
                              page.choices.push({ key: "c" + Date.now() + Math.random(), id: null, label: "", position: page.choices.length + 1, target_page_number: null });
                          },
                          removeChoice(page, index) { page.choices.splice(index, 1); },
                          payload() {
                              return this.pages.map((page) => ({
                                  key: page.key,
                                  id: page.id,
                                  page_number: Number(page.page_number),
                                  body: page.body,
                                  is_start: page.key === this.startKey,
                                  choices: page.choices.map((choice, index) => {
                                      const target = this.pages.find((candidate) => Number(candidate.page_number) === Number(choice.target_page_number));
                                      return {
                                          key: choice.key,
                                          id: choice.id,
                                          label: choice.label,
                                          position: index + 1,
                                          target_key: target ? target.key : null,
                                      };
                                  }),
                              }));
                          }
                      }'
                      class="mt-6 space-y-5">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="pages" :value="JSON.stringify(payload())">

                    <template x-for="(page, pageIndex) in pages" :key="page.key">
                        <div class="rounded-xl border border-brand-100 bg-brand-50/50 p-4">
                            <div class="flex flex-wrap items-center gap-4">
                                <label class="flex items-center gap-2 text-sm font-semibold">
                                    Page #
                                    <input type="number" min="1" max="9999" x-model.number="page.page_number"
                                           class="w-24 rounded-lg border-brand-200 focus:border-brand-400 focus:ring-brand-300">
                                </label>

                                <label class="flex items-center gap-2 text-sm font-semibold">
                                    <input type="radio" name="start_page" :value="page.key" x-model="startKey" class="border-brand-300 text-brand-500 focus:ring-brand-300">
                                    Starting page
                                </label>

                                <button type="button" @click="removePage(pageIndex)" class="ms-auto text-xs font-semibold text-red-500">Remove page</button>
                            </div>

                            <textarea x-model="page.body" rows="4" placeholder="What happens on this page?"
                                      class="mt-3 block w-full rounded-lg border-brand-200 focus:border-brand-400 focus:ring-brand-300"></textarea>

                            <div class="mt-4 space-y-3">
                                <template x-for="(choice, choiceIndex) in page.choices" :key="choice.key">
                                    <div class="grid gap-3 rounded-lg bg-white p-3 sm:grid-cols-[1fr_140px_auto]">
                                        <input type="text" x-model="choice.label" placeholder="Choice label"
                                               class="rounded-lg border-brand-200 focus:border-brand-400 focus:ring-brand-300">
                                        <input type="number" min="1" max="9999" x-model.number="choice.target_page_number"
                                               placeholder="Target page #" class="rounded-lg border-brand-200 focus:border-brand-400 focus:ring-brand-300">
                                        <button type="button" @click="removeChoice(page, choiceIndex)" class="text-xs font-semibold text-red-500">Remove</button>
                                    </div>
                                </template>

                                <button type="button" @click="addChoice(page)" class="text-sm font-semibold text-brand-600">+ Add choice</button>
                            </div>
                        </div>
                    </template>

                    <div class="flex flex-wrap items-center gap-4">
                        <button type="button" @click="addPage()" class="rounded-lg border border-brand-200 px-4 py-2 text-sm font-semibold text-brand-600 hover:bg-brand-50">+ Add page</button>
                        <x-primary-button>Save graph</x-primary-button>
                    </div>

                    @error('pages') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                </form>
            </x-card>
        </div>
    </div>
</x-app-layout>

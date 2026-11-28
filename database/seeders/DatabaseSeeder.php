<?php

namespace Database\Seeders;

use App\Enums\StoryStatus;
use App\Models\Category;
use App\Models\Question;
use App\Models\Story;
use App\Models\StoryChoice;
use App\Models\StoryLink;
use App\Models\StoryPage;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CategorySeeder::class);

        $reader = User::factory()->create([
            'name' => 'Demo Reader',
            'username' => 'reader',
            'email' => 'reader@survey.test',
        ]);

        $author = User::factory()->author()->create([
            'name' => 'Demo Author',
            'username' => 'author',
            'email' => 'author@survey.test',
        ]);

        User::factory()->admin()->create([
            'name' => 'Demo Admin',
            'username' => 'admin',
            'email' => 'admin@survey.test',
        ]);

        $this->seedDemoPoll($author);
        $this->seedDemoStory($author);
    }

    private function seedDemoPoll(User $asker): void
    {
        $poll = Question::create([
            'category_id' => Category::where('slug', 'general')->value('id'),
            'asker_id' => $asker->id,
            'question' => 'Which feature should we build next?',
            'is_active' => true,
        ]);

        foreach (['A branching story builder', 'Private poll results', 'A mobile-friendly reader'] as $position => $label) {
            $poll->options()->create(['label' => $label, 'position' => $position + 1]);
        }
    }

    private function seedDemoStory(User $author): void
    {
        $story = Story::create([
            'author_id' => $author->id,
            'title' => 'The Crossroads',
            'slug' => 'the-crossroads',
            'summary' => 'Two paths, one decision, and a quiet lesson at the end of each.',
            'cover_path' => 'images/stories/city.jpg',
            'status' => StoryStatus::Published,
            'published_at' => now(),
        ]);

        $start = StoryPage::create([
            'story_id' => $story->id,
            'page_number' => 1,
            'body' => 'You reach a crossroads at dusk. One path glows with city lights; the other disappears into a quiet forest.',
            'is_start' => true,
        ]);

        $city = StoryPage::create([
            'story_id' => $story->id,
            'page_number' => 2,
            'body' => 'The city path leads you to a rooftop where old friends are waiting. The night feels full of possibility.',
        ]);

        $forest = StoryPage::create([
            'story_id' => $story->id,
            'page_number' => 3,
            'body' => 'The forest path brings you to a still lake. For the first time all week, you hear yourself think.',
        ]);

        $cityChoice = StoryChoice::create(['page_id' => $start->id, 'label' => 'Follow the city lights', 'position' => 1]);
        $forestChoice = StoryChoice::create(['page_id' => $start->id, 'label' => 'Walk into the forest', 'position' => 2]);

        StoryLink::create([
            'choice_id' => $cityChoice->id,
            'from_page_id' => $start->id,
            'to_page_id' => $city->id,
        ]);

        StoryLink::create([
            'choice_id' => $forestChoice->id,
            'from_page_id' => $start->id,
            'to_page_id' => $forest->id,
        ]);
    }
}

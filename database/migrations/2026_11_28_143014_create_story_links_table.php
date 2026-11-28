<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('story_links', function (Blueprint $table): void {
            $table->id();
            // A choice leads to exactly one outcome page.
            $table->foreignId('choice_id')->constrained('story_choices')->cascadeOnDelete()->unique();
            $table->foreignId('from_page_id')->constrained('story_pages')->cascadeOnDelete();
            $table->foreignId('to_page_id')->constrained('story_pages')->cascadeOnDelete();
            $table->timestamps();

            $table->index('from_page_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('story_links');
    }
};

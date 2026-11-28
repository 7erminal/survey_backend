<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('story_pages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('story_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('page_number');
            $table->text('body');
            $table->boolean('is_start')->default(false);
            $table->timestamps();

            // page_number is the human-facing node number used by the authoring UI.
            $table->unique(['story_id', 'page_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('story_pages');
    }
};

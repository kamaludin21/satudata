<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Master table
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name', length: 50);
            $table->string('slug', length: 55)->unique();
            $table->timestamps();
        });

        // pivot article_tag
        Schema::create('dataset_tag', function (Blueprint $table) {
            $table->foreignId('dataset_id')->constrained()->onDelete('cascade');
            $table->foreignId('tag_id')->constrained()->onDelete('cascade');
            $table->primary(['dataset_id', 'tag_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tags');
        Schema::dropIfExists('dataset_tag');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contensio_glossary_terms', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 200)->unique();
            $table->enum('status', ['published', 'draft'])->default('published');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('status');
        });

        Schema::create('contensio_glossary_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('term_id')
                  ->constrained('contensio_glossary_terms')
                  ->cascadeOnDelete();
            $table->char('language_code', 10);
            $table->string('title', 300);
            $table->text('definition')->nullable();
            $table->timestamps();

            $table->unique(['term_id', 'language_code'], 'glossary_translation_unique');
            $table->index(['language_code', 'term_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contensio_glossary_translations');
        Schema::dropIfExists('contensio_glossary_terms');
    }
};

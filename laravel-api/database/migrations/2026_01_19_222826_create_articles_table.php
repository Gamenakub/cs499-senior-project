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
        Schema::create('articles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('journal_api_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('journal_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('volume_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('title')->nullable();
            $table->text('abstract')->nullable();

            $table->json('authors')->nullable();
            $table->json('keywords')->nullable();

            $table->string('language', 10)->nullable();

            $table->string('article_url')->nullable();
            $table->string('full_paper_url')->nullable();

            $table->date('published_at')->nullable();
            $table->string('sync_status')->default('pending');
            $table->string('status')->default('include');

            $table->timestamps();

        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};

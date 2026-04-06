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
        Schema::create('article_classifications', function (Blueprint $table) {
            $table->id();

            $table->string('article_id')->unique();
            $table->foreignId('journal_id')
                ->constrained('journal_apis')
                ->cascadeOnDelete();

            $table->string('status');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('article_classifications');
    }
};

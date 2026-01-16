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
        Schema::create('llm_apis', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('model');
            $table->string('version')->nullable();
            $table->text('api_key');
            $table->text('description')->nullable();
            $table->longText('prompt');
            $table->string('status')->default('inactive');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */

};

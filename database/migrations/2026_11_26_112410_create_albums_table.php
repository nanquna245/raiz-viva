<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('albums', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->json('title');                  // {"pt","fr","en"}
            $table->json('description')->nullable();
            $table->foreignId('area_id')->nullable()->constrained()->nullOnDelete();
            $table->date('event_date')->nullable();
            $table->json('images')->nullable();     // lista de caminhos no disco "public"
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['is_published', 'event_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('albums');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->json('name'); // {"pt","fr","en"}
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->json('title');                 // {"pt","fr","en"}
            $table->json('description')->nullable();
            $table->foreignId('document_category_id')->constrained()->restrictOnDelete();
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('file');                // caminho do PDF no disco "public"
            $table->string('file_name')->nullable(); // nome original do ficheiro
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['document_category_id', 'is_published']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
        Schema::dropIfExists('document_categories');
    }
};
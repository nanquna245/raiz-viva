<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->json('title');             // {"pt","fr","en"}
            $table->json('summary')->nullable();
            $table->json('body')->nullable();
            $table->foreignId('area_id')->constrained()->restrictOnDelete();
            $table->string('status', 20)->default('ongoing'); // planned | ongoing | completed
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('image')->nullable();
            $table->string('beneficiaries')->nullable()->default('[0 000]'); // marcador, preencher no painel
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['status', 'is_published']);
        });

        Schema::create('project_region', function (Blueprint $table) {
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('region_id')->constrained()->cascadeOnDelete();
            $table->primary(['project_id', 'region_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_region');
        Schema::dropIfExists('projects');
    }
};

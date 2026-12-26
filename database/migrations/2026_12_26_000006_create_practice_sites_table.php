<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('practice_sites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_program_id')->nullable()->constrained()->nullOnDelete();
            $table->string('code')->nullable()->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type');
            $table->text('address');
            $table->string('city');
            $table->string('supervisor');
            $table->unsignedInteger('capacity')->default(0);
            $table->text('description');
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('practice_site_study_program', function (Blueprint $table) {
            $table->id();
            $table->foreignId('practice_site_id')->constrained()->cascadeOnDelete();
            $table->foreignId('study_program_id')->constrained()->cascadeOnDelete();
            $table->unique(['practice_site_id', 'study_program_id'], 'practice_site_program_unique');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_site_study_program');
        Schema::dropIfExists('practice_sites');
    }
};

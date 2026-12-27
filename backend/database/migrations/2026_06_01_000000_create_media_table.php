<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->unsignedSmallInteger('release_year');
            $table->string('genre');
            $table->unsignedSmallInteger('episodes')->nullable();
            $table->string('aura');
            $table->string('type')->default('anime');
            $table->text('synopsis')->nullable();
            $table->string('cover_path')->nullable();
            $table->string('cover_url')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['aura', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};

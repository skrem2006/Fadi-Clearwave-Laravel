<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_contents', function (Blueprint $table) {
            $table->id();
            $table->string('content_key')->unique();
            $table->timestamps();
        });

        Schema::create('page_content_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_content_id')->constrained()->cascadeOnDelete();
            $table->string('locale')->index();
            $table->text('value');

            $table->unique(['page_content_id', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_content_translations');
        Schema::dropIfExists('page_contents');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            // Foreign key: comments.post_id -> posts.id
            // cascadeOnDelete: deleting a post also deletes its comments
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->string('name', 60);
            $table->string('email', 100);
            $table->text('body');
            $table->boolean('approved')->default(true);
            $table->timestamps();
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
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
  Schema::create('resumes', function (Blueprint $table) {
    $table->uuid('id')->primary(); // UUID for resume ID
    $table->unsignedBigInteger('user_id'); // Match users.id type
    $table->string('title');
    $table->string('full_name');
    $table->string('email');
    $table->string('phone')->nullable();
    $table->string('linkedin')->nullable();
    $table->text('summary')->nullable();
    $table->json('experience')->nullable();
    $table->json('education')->nullable();
    $table->json('skills')->nullable();
    $table->json('projects')->nullable();
    $table->json('certifications')->nullable();
    $table->boolean('ai_enhanced')->default(false);
    $table->timestamps();

    // Foreign key
    $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resumes');
    }
};

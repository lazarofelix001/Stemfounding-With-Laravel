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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->string('title');
            $table->text('description');
            $table->string('image_url');
            $table->string('video_url')->nullable();

            $table->decimal('min_funding', 10, 2);
            $table->decimal('max_funding', 10, 2);
            $table->decimal('current_funding', 10, 2)->default(0);

            $table->date('deadline');

            $table->enum('status', ['pending', 'active', 'inactive', 'rejected'])->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};

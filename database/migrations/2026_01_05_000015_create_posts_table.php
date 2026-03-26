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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->string('slug', 255)->unique()->nullable();
            $table->text('content');
            $table->text('excerpt')->nullable();
            $table->string('thumbnail', 255)->nullable();
            $table->foreignId('post_type_id')
                ->nullable()
                ->constrained('post_types')
                ->nullOnDelete();
            $table->string('loai_bai_viet')->nullable();
            $table->enum('status', ['draft', 'published'])->default('published');

            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->index('post_type_id');
            $table->index('status');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};

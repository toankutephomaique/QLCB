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
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('file_name', 255);
            $table->string('file_path', 255);
            $table->enum('file_type', ['image', 'video', 'document']);
            $table->integer('file_size')->nullable()->comment('Size in bytes');
            $table->string('mime_type', 100)->nullable();
            
            $table->string('related_type', 50)->nullable()->comment('officers, posts, activities...');
            $table->integer('related_id')->nullable()->comment('ID của bản ghi liên quan');
            
            $table->string('title', 255)->nullable();
            $table->text('description')->nullable();
            
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            
            $table->index(['related_type', 'related_id']);
            $table->index('file_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};

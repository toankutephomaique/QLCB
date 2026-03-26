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
        Schema::create('activities', function (Blueprint $table) {
            $table->foreignId('post_id')->primary()->constrained('posts')->onDelete('cascade');
            $table->date('ngay_to_chuc');
            $table->string('dia_diem', 255)->nullable();

            $table->enum('loai_hoat_dong', ['hoi_nghi', 'thi_dua', 'tu_thien', 'xuat_quan', 'huan_luyen', 'khac']);
            $table->integer('so_nguoi_tham_gia')->nullable();

            $table->string('thumbnail', 255)->nullable();
            $table->integer('album_id')->nullable()->comment('Link đến media gallery');

            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->index('ngay_to_chuc');
            $table->index('loai_hoat_dong');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};

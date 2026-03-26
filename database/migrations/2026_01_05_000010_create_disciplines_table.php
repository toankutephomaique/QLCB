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
        Schema::create('disciplines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('officer_id')->constrained('officers')->onDelete('cascade');
            
            $table->integer('nam');
            $table->enum('loai_ky_luat', ['khien_trach', 'canh_cao', 'ha_bac_luong', 'giang_chuc', 'cach_chuc', 'buoc_thoi_viec']);
            $table->string('so_quyet_dinh', 50)->nullable();
            $table->date('ngay_quyet_dinh')->nullable();
            $table->text('ly_do');
            $table->string('hinh_anh', 255)->nullable();
            
            $table->timestamps();
            
            $table->index('officer_id');
            $table->index('nam');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disciplines');
    }
};

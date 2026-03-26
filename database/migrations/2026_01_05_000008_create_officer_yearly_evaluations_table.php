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
        Schema::create('officer_yearly_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('officer_id')->constrained('officers')->onDelete('cascade');
            
            $table->integer('nam');
            $table->enum('phan_loai_chuyen_mon', ['xuat_sac', 'gioi', 'kha', 'trung_binh', 'yeu'])->nullable();
            $table->enum('phan_loai_thi_dua', ['chien_si_thi_dua', 'lao_dong_tien_tien', 'hoan_thanh_tot', 'hoan_thanh'])->nullable();
            $table->text('ghi_chu')->nullable();
            
            $table->timestamps();
            
            $table->unique(['officer_id', 'nam']);
            $table->index('nam');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('officer_yearly_evaluations');
    }
};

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
        Schema::create('annual_team_results', function (Blueprint $table) {
            $table->id();
            $table->integer('nam')->unique();
            
            $table->enum('phan_loai_thi_dua_tap_the', ['xuat_sac', 'tot', 'kha', 'trung_binh'])->nullable();
            $table->text('thanh_tich_noi_bat')->nullable();
            $table->json('so_lieu_nghiep_vu')->nullable()->comment('JSON: {"so_thi_sinh": 5000, "ty_le_dat": 85, ...}');
            
            $table->timestamps();
            
            $table->index('nam');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('annual_team_results');
    }
};

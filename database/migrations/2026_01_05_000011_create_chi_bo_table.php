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
        Schema::create('chi_bo', function (Blueprint $table) {
            $table->id();
            $table->string('ten_chi_bo', 255);
            $table->date('ngay_thanh_lap')->nullable();
            $table->integer('so_dang_vien')->default(0);
            $table->foreignId('bi_thu_id')->nullable()->constrained('officers')->onDelete('set null')->comment('Bí thư chi bộ');
            $table->foreignId('pho_bi_thu_id')->nullable()->constrained('officers')->onDelete('set null')->comment('Phó Bí thư');
            $table->text('mo_ta')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chi_bo');
    }
};

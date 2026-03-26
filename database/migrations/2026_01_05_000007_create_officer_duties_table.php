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
        Schema::create('officer_duties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('officer_id')->constrained('officers')->onDelete('cascade');
            
            $table->date('tu_ngay');
            $table->date('den_ngay')->nullable();
            $table->text('nhiem_vu')->comment('Mô tả chi tiết nhiệm vụ được giao');
            $table->enum('trang_thai', ['dang_thuc_hien', 'hoan_thanh', 'tam_dung'])->default('dang_thuc_hien');
            
            $table->timestamps();
            
            $table->index('officer_id');
            $table->index('trang_thai');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('officer_duties');
    }
};

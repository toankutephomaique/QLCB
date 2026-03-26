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
        Schema::create('officer_training', function (Blueprint $table) {
            $table->id();
            $table->foreignId('officer_id')->unique()->constrained('officers')->onDelete('cascade');
            
            $table->text('boi_duong_nghiep_vu')->nullable()->comment('Các khóa bồi dưỡng nghiệp vụ');
            $table->string('chung_nhan_anqp', 50)->nullable()->comment('Số chứng nhận ANQP');
            $table->boolean('co_chung_nhan_anqp')->default(false);
            $table->string('quy_hoach', 100)->nullable()->comment('Quy hoạch cấp nào');
            $table->boolean('co_quy_hoach')->default(false);
            $table->string('sat_hach_vien_hang', 50)->nullable()->comment('A1, A2, B1, B2, C, D, E, F');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('officer_training');
    }
};

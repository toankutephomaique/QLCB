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
        Schema::create('officer_education', function (Blueprint $table) {
            $table->id();
            $table->foreignId('officer_id')->unique()->constrained('officers')->onDelete('cascade');
            
            $table->string('trinh_do_nghiep_vu', 100)->nullable()->comment('Cao cấp, Trung cấp, Sơ cấp');
            $table->string('chuyen_nganh', 100)->nullable()->comment('Điều tra, CSHS, CSGT...');
            $table->text('trinh_do_khac')->nullable()->comment('Ngoại ngữ, Tin học, Quản lý nhà nước...');
            $table->string('ly_luan_chinh_tri', 50)->nullable()->comment('Sơ cấp, Trung cấp, Cao cấp, Cử nhân');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('officer_education');
    }
};

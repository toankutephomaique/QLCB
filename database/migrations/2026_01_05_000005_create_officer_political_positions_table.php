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
        Schema::create('officer_political_positions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('officer_id')->constrained('officers')->onDelete('cascade');
            
            $table->enum('loai', ['dang', 'doan', 'hoi']);
            $table->string('ten_chuc_vu', 100)->comment('Bí thư, Phó bí thư, Ủy viên...');
            $table->date('tu_ngay')->nullable();
            $table->date('den_ngay')->nullable()->comment('NULL nếu đang giữ');
            $table->text('ghi_chu')->nullable();
            
            $table->timestamps();
            
            $table->index('officer_id');
            $table->index(['loai', 'tu_ngay']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('officer_political_positions');
    }
};

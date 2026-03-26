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
        Schema::create('officer_work_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('officer_id')->constrained('officers')->onDelete('cascade');
            
            $table->date('tu_ngay');
            $table->date('den_ngay')->nullable()->comment('NULL nếu đang làm');
            $table->string('don_vi', 255);
            $table->string('chuc_vu', 100);
            $table->text('mo_ta')->nullable();
            
            $table->timestamps();
            
            $table->index('officer_id');
            $table->index(['tu_ngay', 'den_ngay']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('officer_work_history');
    }
};

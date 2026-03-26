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
        Schema::create('rewards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('officer_id')->nullable()->constrained('officers')->onDelete('cascade')->comment('NULL nếu khen thưởng tập thể');
            
            $table->integer('nam');
            $table->enum('loai', ['bang_khen', 'giay_khen', 'huan_chuong', 'huy_chuong', 'danh_hieu']);
            $table->string('ten_thuong', 255)->comment('Tên cụ thể: Bằng khen Thủ tướng CP...');
            $table->string('so_quyet_dinh', 50)->nullable();
            $table->date('ngay_quyet_dinh')->nullable();
            $table->string('cap_quyet_dinh', 100)->nullable()->comment('Bộ trưởng, Chủ tịch UBND, Giám đốc CA...');
            $table->text('ly_do')->nullable();
            $table->string('hinh_anh', 255)->nullable()->comment('Path ảnh bằng/giấy khen');
            
            $table->timestamps();
            
            $table->index('officer_id');
            $table->index('nam');
            $table->index('loai');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rewards');
    }
};

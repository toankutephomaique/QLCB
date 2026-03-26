<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::table('officers', function (Blueprint $table) {
            $table->string('anh_nhan_cong_tac', 255)->nullable()->after('phan_loai_thi_dua_hang_nam')->comment('Ảnh nhận công tác');
            $table->string('so_quyet_dinh_nhan_cong_tac', 255)->nullable()->after('anh_nhan_cong_tac')->comment('Số quyết định nhận công tác');
        });
    }

    public function down(): void
    {
        Schema::table('officers', function (Blueprint $table) {
            $table->dropColumn(['anh_nhan_cong_tac', 'so_quyet_dinh_nhan_cong_tac']);
        });
    }
};

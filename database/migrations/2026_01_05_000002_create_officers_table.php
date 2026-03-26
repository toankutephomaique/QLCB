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
        Schema::create('officers', function (Blueprint $table) {
            $table->id();
            $table->string('ho_ten', 100);
            $table->date('ngay_sinh')->nullable();
            $table->string('cap_bac', 50)->nullable()->comment('Đại tá, Thượng tá, Trung tá...');
            $table->string('so_hieu', 50)->unique()->nullable();
            $table->string('dien_thoai', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('cccd', 20)->unique()->nullable();
            $table->string('que_quan', 255)->nullable();
            $table->string('noi_o', 255)->nullable();
            $table->date('dob')->nullable()->comment('ngày tháng năm sinh');

            // Chức vụ & trạng thái
            $table->foreignId('chuc_danh_id')->constrained('positions')->onDelete('restrict');
            $table->string('chuc_vu_chuyen_mon', 100)->nullable()->comment('Sát hạch viên, Điều tra viên...');
            $table->string('chuc_vu_dang', 100)->nullable()->comment('Bí thư chi bộ, Đảng viên...');
            $table->string('chuc_vu_doan', 100)->nullable()->comment('Bí thư đoàn, Đoàn viên...');
            $table->string('chuc_vu_hoi', 100)->nullable()->comment('Hội Cựu chiến binh...');

            $table->enum('trang_thai', ['dang_cong_tac', 'da_chuyen', 'nghi_huu'])->default('dang_cong_tac');

            // Công tác
            $table->date('ngay_nhan_cong_tac')->nullable();
            $table->string('so_quyet_dinh_nhan_nhiem', 50)->nullable();
            $table->date('ngay_chuyen_cong_tac')->nullable();
            $table->string('so_quyet_dinh_chuyen_di', 50)->nullable();
            $table->string('don_vi_moi', 255)->nullable();
            $table->string('chuc_vu_moi', 100)->nullable();
            $table->date('ngay_nghi_huu')->nullable();

            // Thông tin khác
            $table->string('anh_dai_dien', 255)->nullable();
            $table->text('qua_trinh_cong_tac')->nullable()->comment('Mô tả chi tiết quá trình công tác');
            $table->text('ghi_chu')->nullable();
            $table->date('ngay_bat_dau_lam_viec')->nullable()->comment('Ngày bắt đầu làm việc');
            $table->decimal('luong_hien_tai', 15, 2)->nullable()->comment('Lương hiện tại');
            $table->string('trinh_do_hoc_van', 255)->nullable()->comment('Trình độ học vấn. Ví dụ: Đại học Kinh Tế...');
            $table->text('nhiem_vu_cong_viec')->nullable()->comment('Nhiệm vụ và công việc được giao');
            $table->boolean('is_create_user')->default(false)->comment('Có tạo tài khoản người dùng không');

            //Trình độ
            $table->string('trinh_do_nghiep_vu', 255)->nullable()
                ->comment('Ví dụ: Cao cấp CSGT, Điều tra viên chính');

            $table->string('chuyen_nganh', 255)->nullable()
                ->comment('Ví dụ: Luật giao thông, Điều tra hình sự');

            $table->string('trinh_do_khac', 255)->nullable()
                ->comment('Tin học, ngoại ngữ, nghiệp vụ khác');

            $table->string('ly_luan_chinh_tri', 255)->nullable()
                ->comment('Sơ cấp / Trung cấp / Cao cấp');

            //thông tin cho đội trưởng
            $table->string('boi_duong_nghiep_vu', 255)->nullable()->comment('bồi dưỡng nghiệp vụ');
            $table->string('chung_nhan_anqp',255)->nullable()->comment('chứng nhận an ninh quốc phòng');
            $table->string('quy_hoach',255)->nullable()->comment('quy hoạch');
            $table->string('sat_hach_vien_hang',255)->nullable()->comment('quy hoạch');
            $table->string('phan_loai_chuyen_mon_hang_nam',255)->nullable()->comment('Phân loại chuyên môn hằng năm');
            $table->string('phan_loai_thi_dua_hang_nam',255)->nullable()->comment('Phân loại thi đua hằng năm');
            

            //cấp dưới
            $table->foreignId('parent_id')->nullable()->constrained('officers')->onDelete('set null');
            $table->timestamps();

            $table->index(['ho_ten', 'cap_bac']);
            $table->index('chuc_danh_id');
            $table->index('trang_thai');
            $table->index('so_hieu');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('officers');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update tất cả các posts có post_type với loai_posttypes = 'hoat_dong'
        // để set loai_bai_viet = 'hoat_dong' (bất kể giá trị hiện tại)
        DB::statement("
            UPDATE posts 
            INNER JOIN post_types ON posts.post_type_id = post_types.id 
            SET posts.loai_bai_viet = 'hoat_dong'
            WHERE post_types.loai_posttypes = 'hoat_dong'
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Không cần rollback vì đây là data migration
    }
};

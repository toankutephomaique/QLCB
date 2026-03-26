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
        // Update loai_bai_viet = slug của post_type cho tất cả posts có post_type với loai_posttypes = 'hoat_dong'
        DB::statement("
            UPDATE posts 
            INNER JOIN post_types ON posts.post_type_id = post_types.id 
            SET posts.loai_bai_viet = post_types.slug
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

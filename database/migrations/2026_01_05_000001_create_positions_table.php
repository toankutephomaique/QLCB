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
        Schema::create('positions', function (Blueprint $table) {
            $table->id();
            $table->string('ten_chuc_danh', 100);
            $table->enum('cap', allowed: ['truong_phong', 'pho_phong', 'doi_truong', 'pho_doi_truong', 'can_bo']);
            $table->boolean('la_lanh_dao_phong')->default(false);
            $table->boolean('la_chi_huy_doi')->default(false);
            $table->foreignId('bao_cao_cho')->nullable()->constrained('positions')->onDelete('set null');
            $table->integer('thu_tu_hien_thi')->default(0);
            $table->text('mo_ta')->nullable();
            $table->timestamps();
            
            $table->index('cap');
            $table->index('thu_tu_hien_thi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('positions');
    }
};

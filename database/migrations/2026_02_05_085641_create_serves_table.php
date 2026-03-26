<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('serves', function (Blueprint $table) {
            $table->id();
            $table->string('so_quyet_dinh', 255)->nullable();
            $table->foreignId('officer_id')->constrained('officers')->onDelete('cascade');
            $table->string('trang_thai', 255)->nullable();
            $table->string('file_tham_chieu', 255)->nullable();
            $table->string('time', 255)->nullable();

            //optional
            $table->string('chuc_vu_moi', 255)->nullable();
            $table->string('don_vi_moi', 255)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('serves');
    }
};

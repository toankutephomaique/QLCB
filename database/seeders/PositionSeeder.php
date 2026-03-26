<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $positions = [
            ['ten_chuc_danh' => 'Trưởng phòng', 'cap' => 'truong_phong', 'la_lanh_dao_phong' => true, 'la_chi_huy_doi' => false],
            ['ten_chuc_danh' => 'Phó phòng', 'cap' => 'pho_phong', 'la_lanh_dao_phong' => false, 'la_chi_huy_doi' => false, 'bao_cao_cho' => 1],
            ['ten_chuc_danh' => 'Đội trưởng', 'cap' => 'doi_truong', 'la_lanh_dao_phong' => false, 'la_chi_huy_doi' => true, 'bao_cao_cho' => 2],
            ['ten_chuc_danh' => 'Phó đội trưởng', 'cap' => 'pho_doi_truong', 'la_lanh_dao_phong' => false, 'la_chi_huy_doi' => true, 'bao_cao_cho' => 3],
            ['ten_chuc_danh' => 'Cán bộ', 'cap' => 'can_bo', 'la_lanh_dao_phong' => false, 'la_chi_huy_doi' => false, 'bao_cao_cho' => 4],
        ];

        foreach ($positions as $position) {
            \App\Models\Position::create($position);
        }
    }
}

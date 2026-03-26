<?php

namespace Database\Seeders;

use App\Models\Officer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OfficerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $officers = [
            [
                'id' => 1,
                'ho_ten' => 'Le Duc An',
                'cap_bac' => 'Đại tướng',
                'dien_thoai' => '0924600804',
                'email' => 'an.duc.0104@gmail.com',
                'chuc_danh_id' => 3, // Đội trưởng
                'ngay_bat_dau_lam_viec' => '2026-01-15',
            ],
            [
                'id' => 2,
                'ho_ten' => 'Trần Văn B',
                'cap_bac' => 'Đại úy',
                'dien_thoai' => '0811231231',
                'email' => 'tranvanb@gmail.com',
                'chuc_danh_id' => 4, // Phó đội trưởng
                'ngay_bat_dau_lam_viec' => '2026-01-15',
                'parent_id' => 1,
            ],
            [
                'id' => 3,
                'ho_ten' => 'Lê Văn C',
                'cap_bac' => 'Thượng úy',
                'dien_thoai' => '0911231231',
                'email' => 'levanc@gmail.com',
                'chuc_danh_id' => 4, // Phó đội trưởng
                'ngay_bat_dau_lam_viec' => '2026-01-15',
                'parent_id' => 1,
            ],
            [
                'id' => 4,
                'ho_ten' => 'Phạm Văn D',
                'cap_bac' => 'Thượng úy',
                'dien_thoai' => '0828818334',
                'email' => 'phamvand@gmail.com',
                'chuc_danh_id' => 4, // Phó đội trưởng
                'ngay_bat_dau_lam_viec' => '2026-01-15',
                'parent_id' => 1,
            ],
            [
                'id' => 5,
                'ho_ten' => 'Phạm Văn E',
                'cap_bac' => 'Hạ sĩ',
                'dien_thoai' => '0111231231',
                'email' => 'phamvane@gmail.com',
                'chuc_danh_id' => 5, // Cán bộ
                'ngay_bat_dau_lam_viec' => '2026-01-15',
                'parent_id' => 2,
            ],
            [
                'id' => 6,
                'ho_ten' => 'Lý Văn G',
                'cap_bac' => 'Hạ sĩ',
                'dien_thoai' => '0111231231',
                'email' => 'lyvang@gmail.com',
                'chuc_danh_id' => 5, // Cán bộ
                'ngay_bat_dau_lam_viec' => '2026-01-15',
                'parent_id' => 2,
            ],
            [
                'id' => 8,
                'ho_ten' => 'Hoàng Thị F',
                'cap_bac' => 'Hạ sĩ',
                'dien_thoai' => '0111231231',
                'email' => 'hoangthif@gmail.com',
                'chuc_danh_id' => 5, // Cán bộ
                'ngay_bat_dau_lam_viec' => '2026-01-15',
                'parent_id' => 2,
            ],
            [
                'id' => 9,
                'ho_ten' => 'Vũ Thị H',
                'cap_bac' => 'Hạ sĩ',
                'dien_thoai' => '0111231231',
                'email' => 'vuthih@gmail.com',
                'chuc_danh_id' => 5, // Cán bộ
                'ngay_bat_dau_lam_viec' => '2026-01-15',
                'parent_id' => 3,
            ],
            [
                'id' => 10,
                'ho_ten' => 'Đỗ Văn I',
                'cap_bac' => 'Hạ sĩ',
                'dien_thoai' => '0111231231',
                'email' => 'dothih@gmail.com',
                'chuc_danh_id' => 5, // Cán bộ
                'ngay_bat_dau_lam_viec' => '2026-01-15',
                'parent_id' => 3,
            ],
            [
                'id' => 11,
                'ho_ten' => 'Bùi Văn K',
                'cap_bac' => 'Hạ sĩ',
                'dien_thoai' => '0111231231',
                'email' => 'buivank@gmail.com',
                'chuc_danh_id' => 5, // Cán bộ
                'ngay_bat_dau_lam_viec' => '2026-01-15',
                'parent_id' => 3,
            ],
            [
                'id' => 12,
                'ho_ten' => 'Ngô Văn L',
                'cap_bac' => 'Hạ sĩ',
                'dien_thoai' => '0111231231',
                'email' => 'nothil@gmail.com',
                'chuc_danh_id' => 5, // Cán bộ
                'ngay_bat_dau_lam_viec' => '2026-01-15',
                'parent_id' => 4,
            ],
            [
                'id' => 13,
                'ho_ten' => 'Dương Thị M',
                'cap_bac' => 'Hạ sĩ',
                'dien_thoai' => '0111231231',
                'email' => 'duongthim@gmail.com',
                'chuc_danh_id' => 5, // Cán bộ
                'ngay_bat_dau_lam_viec' => '2026-01-15',
                'parent_id' => 4,
            ],
            [
                'id' => 14,
                'ho_ten' => 'Phan Văn N',
                'cap_bac' => 'Hạ sĩ',
                'dien_thoai' => '0111231231',
                'email' => 'phanvann@gmail.com',
                'chuc_danh_id' => 5, // Cán bộ
                'ngay_bat_dau_lam_viec' => '2026-01-15',
                'parent_id' => 4,
            ],
        ];

        foreach ($officers as $officer) {
            Officer::create(
                $officer
            );
        }
    }
}

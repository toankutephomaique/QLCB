<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PostType;
use Illuminate\Support\Str;

class PostTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Hoạt động', 'slug' => 'hoat_dong', 'loai_posttypes' => 'hoat_dong'],
            ['name' => 'Bài viết', 'slug' => 'bai_viet', 'loai_posttypes' => null],
            ['name' => 'Tin tức', 'slug' => 'tin_tuc', 'loai_posttypes' => null],
            ['name' => 'Sự kiện', 'slug' => 'su_kien', 'loai_posttypes' => 'hoat_dong'],
            ['name' => 'Hội thao', 'slug' => 'hoi_thao', 'loai_posttypes' => 'hoat_dong'],
            ['name' => 'Hội nghị', 'slug' => 'hoi_nghi', 'loai_posttypes' => 'hoat_dong'],
            ['name' => 'Thi đua', 'slug' => 'thi_dua', 'loai_posttypes' => 'hoat_dong'],
            ['name' => 'Từ thiện', 'slug' => 'tu_thien', 'loai_posttypes' => 'hoat_dong'],
            ['name' => 'Xuất quân', 'slug' => 'xuat_quan', 'loai_posttypes' => 'hoat_dong'],
            ['name' => 'Huấn luyện', 'slug' => 'huan_luyen', 'loai_posttypes' => 'hoat_dong'],
        ];

        foreach ($types as $type) {
            PostType::updateOrCreate(
                ['slug' => $type['slug']],
                [
                    'name' => $type['name'],
                    'loai_posttypes' => $type['loai_posttypes'] ?? null
                ]
            );
        }
    }
}

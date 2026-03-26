<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use Illuminate\Support\Str;
use App\Models\PostType;
use Illuminate\Support\Facades\Auth;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userId = 1;

        $types = PostType::pluck('id', 'slug')->toArray();

        $posts = [
            [
                'title' => 'Hoạt động đầu tuần',
                'slug' => Str::slug('Hoạt động đầu tuần'),
                'content' => 'Nội dung chi tiết về hoạt động đầu tuần...',
                'excerpt' => 'Tóm tắt hoạt động đầu tuần',
                'thumbnail' => 'https://via.placeholder.com/150',
                'post_type_id' => $types['hoat_dong'],
                'status' => 'published',
                'created_by' => $userId,
            ],
            [
                'title' => 'Hướng dẫn sử dụng hệ thống',
                'slug' => Str::slug('Hướng dẫn sử dụng hệ thống'),
                'content' => 'Nội dung hướng dẫn sử dụng hệ thống...',
                'excerpt' => 'Tóm tắt hướng dẫn sử dụng hệ thống',
                'thumbnail' => 'https://via.placeholder.com/150',
                'post_type_id' => $types['bai_viet'],
                'status' => 'published',
                'created_by' => $userId,
            ],
            [
                'title' => 'Tin tức mới nhất',
                'slug' => Str::slug('Tin tức mới nhất'),
                'content' => 'Nội dung tin tức mới nhất...',
                'excerpt' => 'Tóm tắt tin tức mới nhất',
                'thumbnail' => 'https://via.placeholder.com/150',
                'post_type_id' => $types['tin_tuc'],
                'status' => 'published',
                'created_by' => $userId,
            ],
            [
                'title' => 'Bài viết về đào tạo',
                'slug' => Str::slug('Bài viết về đào tạo'),
                'content' => 'Nội dung chi tiết về đào tạo...',
                'excerpt' => 'Tóm tắt bài viết về đào tạo',
                'thumbnail' => 'https://via.placeholder.com/150',
                'post_type_id' => $types['bai_viet'],
                'status' => 'draft',
                'created_by' => $userId,
            ],
            [
                'title' => 'Hoạt động ngoại khóa',
                'slug' => Str::slug('Hoạt động ngoại khóa'),
                'content' => 'Nội dung hoạt động ngoại khóa...',
                'excerpt' => 'Tóm tắt hoạt động ngoại khóa',
                'thumbnail' => 'https://via.placeholder.com/150',
                'post_type_id' => $types['hoat_dong'],
                'status' => 'published',
                'created_by' => $userId,
            ],
        ];

        foreach ($posts as $post) {
            Post::create($post);
        }
    }
}

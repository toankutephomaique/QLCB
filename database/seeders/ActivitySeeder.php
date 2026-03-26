<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Activity;
use App\Models\Post;
use App\Models\PostType;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userId = 1;

        // Lấy post_type_id cho các loại hoạt động
        $postTypes = PostType::where('loai_posttypes', 'hoat_dong')->pluck('id', 'slug')->toArray();

        $activitiesData = [
            [
                'title' => 'Hội nghị tổng kết công tác năm 2024',
                'content' => 'Nội dung chi tiết về hội nghị tổng kết công tác năm 2024, đánh giá những thành tựu đạt được, những tồn tại cần khắc phục và phương hướng nhiệm vụ cho năm 2025.',
                'excerpt' => 'Hội nghị tổng kết công tác năm 2024 của Cục Cảnh sát quản lý hành chính về trật tự xã hội',
                'post_type_slug' => 'hoi_nghi',
                'ngay_to_chuc' => '2024-12-28',
                'dia_diem' => 'Hội trường Bộ Công an',
                'loai_hoat_dong' => 'hoi_nghi',
                'so_nguoi_tham_gia' => 150,
                'thumbnail' => 'https://via.placeholder.com/400x250?text=Hoi+Nghi+2024',
                'created_by' => $userId,
            ],
            [
                'title' => 'Thi đua lập thành tích chào mừng ngày truyền thống Công an nhân dân',
                'content' => 'Tổ chức các hoạt động thi đua sôi nổi, phát động phong trào thi đua quyết thắng trong toàn thể cán bộ chiến sĩ, phấn đấu hoàn thành xuất sắc nhiệm vụ được giao.',
                'excerpt' => 'Chương trình thi đua lập thành tích chào mừng 79 năm ngày truyền thống Công an nhân dân Việt Nam',
                'post_type_slug' => 'thi_dua',
                'ngay_to_chuc' => '2025-01-15',
                'dia_diem' => 'Trụ sở Cục',
                'loai_hoat_dong' => 'thi_dua',
                'so_nguoi_tham_gia' => 200,
                'thumbnail' => 'https://via.placeholder.com/400x250?text=Thi+Dua',
                'created_by' => $userId,
            ],
            [
                'title' => 'Chương trình từ thiện "Cùng em đến trường"',
                'content' => 'Chương trình nhằm hỗ trợ các em học sinh có hoàn cảnh khó khăn, động viên các em tiếp tục đến trường, góp phần nâng cao chất lượng giáo dục và giảm tỷ lệ học sinh bỏ học.',
                'excerpt' => 'Chương trình trao tặng quà và học bổng cho học sinh nghèo vượt khó trên địa bàn Hà Nội',
                'post_type_slug' => 'tu_thien',
                'ngay_to_chuc' => '2025-01-20',
                'dia_diem' => 'Trường THPT Việt Đức, Hà Nội',
                'loai_hoat_dong' => 'tu_thien',
                'so_nguoi_tham_gia' => 80,
                'thumbnail' => 'https://via.placeholder.com/400x250?text=Tu+Thien',
                'created_by' => $userId,
            ],
            [
                'title' => 'Lễ xuất quân đảm bảo ANTT Tết Nguyên đán 2025',
                'content' => 'Triển khai các biện pháp đảm bảo an ninh trật tự trong dịp Tết Nguyên đán, tăng cường tuần tra kiểm soát, phòng chống tội phạm và tai nạn giao thông.',
                'excerpt' => 'Lễ xuất quân đảm bảo an ninh trật tự Tết Nguyên đán Ất Tỵ 2025',
                'post_type_slug' => 'xuat_quan',
                'ngay_to_chuc' => '2025-01-25',
                'dia_diem' => 'Sân Trung tâm Cục',
                'loai_hoat_dong' => 'xuat_quan',
                'so_nguoi_tham_gia' => 300,
                'thumbnail' => 'https://via.placeholder.com/400x250?text=Xuat+Quan',
                'created_by' => $userId,
            ],
            [
                'title' => 'Khóa huấn luyện kỹ năng nghiệp vụ cho cán bộ mới',
                'content' => 'Nội dung huấn luyện bao gồm kỹ năng quản lý hành chính, xử lý hồ sơ, ứng dụng công nghệ thông tin trong công tác quản lý và các kỹ năng mềm cần thiết.',
                'excerpt' => 'Khóa huấn luyện nâng cao kỹ năng nghiệp vụ cơ bản cho cán bộ mới tuyển dụng năm 2024',
                'post_type_slug' => 'huan_luyen',
                'ngay_to_chuc' => '2025-02-05',
                'dia_diem' => 'Phòng hội thảo Cục',
                'loai_hoat_dong' => 'huan_luyen',
                'so_nguoi_tham_gia' => 25,
                'thumbnail' => 'https://via.placeholder.com/400x250?text=Huan+Luyen',
                'created_by' => $userId,
            ],
            [
                'title' => 'Hội thảo nâng cao chất lượng công tác văn thư lưu',
                'content' => 'Trao đổi các phương pháp quản lý, lưu trữ và xử lý văn bản hiệu quả, ứng dụng công nghệ số hóa trong công tác văn thư.',
                'excerpt' => 'Hội thảo trao đổi kinh nghiệm và nâng cao chất lượng công tác văn thư lưu trong đơn vị',
                'post_type_slug' => 'hoi_nghi',
                'ngay_to_chuc' => '2025-02-10',
                'dia_diem' => 'Phòng họp tầng 3',
                'loai_hoat_dong' => 'hoi_nghi',
                'so_nguoi_tham_gia' => 45,
                'thumbnail' => 'https://via.placeholder.com/400x250?text=Hoi+Thao',
                'created_by' => $userId,
            ],
            [
                'title' => 'Chương trình thiện nguyện "Xuân ấm áp"',
                'content' => 'Thăm hỏi và tặng quà cho các gia đình chính sách, người có công với cách mạng, góp phần chung tay vì cộng đồng và xã hội.',
                'excerpt' => 'Chương trình thiện nguyện tặng quà cho người có công và gia đình chính sách nhân dịp Tết Nguyên đán',
                'post_type_slug' => 'tu_thien',
                'ngay_to_chuc' => '2025-02-15',
                'dia_diem' => 'Các huyện ngoại thành Hà Nội',
                'loai_hoat_dong' => 'tu_thien',
                'so_nguoi_tham_gia' => 60,
                'thumbnail' => 'https://via.placeholder.com/400x250?text=Xuan+Am+Ap',
                'created_by' => $userId,
            ],
            [
                'title' => 'Đợt thi đua cao điểm bảo đảm ANTT mùa lễ hội xuân',
                'content' => 'Tăng cường công tác bảo vệ an ninh trật tự tại các điểm lễ hội, chùa chiền, di tích lịch sử trên địa bàn thủ đô.',
                'excerpt' => 'Thi đua cao điểm bảo đảm an ninh trật tự trong mùa lễ hội xuân 2025',
                'post_type_slug' => 'thi_dua',
                'ngay_to_chuc' => '2025-02-20',
                'dia_diem' => 'Các điểm lễ hội Hà Nội',
                'loai_hoat_dong' => 'thi_dua',
                'so_nguoi_tham_gia' => 120,
                'thumbnail' => 'https://via.placeholder.com/400x250?text=Thi+Dua+Le+Hoi',
                'created_by' => $userId,
            ],
            [
                'title' => 'Khóa tập huấn kỹ năng phòng cháy chữa cháy',
                'content' => 'Trang bị kiến thức và kỹ năng cần thiết về phòng cháy chữa cháy, sơ cứu ban đầu và các biện pháp an toàn trong công tác.',
                'excerpt' => 'Khóa tập huấn kỹ năng phòng cháy chữa cháy và cứu nạn cứu hộ cho cán bộ chiến sĩ',
                'post_type_slug' => 'huan_luyen',
                'ngay_to_chuc' => '2025-03-01',
                'dia_diem' => 'Sân tập Cục',
                'loai_hoat_dong' => 'huan_luyen',
                'so_nguoi_tham_gia' => 50,
                'thumbnail' => 'https://via.placeholder.com/400x250?text=PCCC',
                'created_by' => $userId,
            ],
            [
                'title' => 'Hội nghị cán bộ công chức viên chức năm 2025',
                'content' => 'Đánh giá kết quả thực hiện nghị quyết hội nghị cán bộ công chức viên chức năm 2024, đề ra phương hướng nhiệm vụ năm 2025.',
                'excerpt' => 'Hội nghị cán bộ công chức viên chức năm 2025',
                'post_type_slug' => 'hoi_nghi',
                'ngay_to_chuc' => '2025-03-10',
                'dia_diem' => 'Hội trường lớn',
                'loai_hoat_dong' => 'hoi_nghi',
                'so_nguoi_tham_gia' => 180,
                'thumbnail' => 'https://via.placeholder.com/400x250?text=Hoi+Nghi+CBCC',
                'created_by' => $userId,
            ],
        ];

        foreach ($activitiesData as $data) {
            // Tạo hoặc cập nhật post
            $post = Post::updateOrCreate(
                [
                    'slug' => Str::slug($data['title'])
                ],
                [
                    'title' => $data['title'],
                    'content' => $data['content'],
                    'excerpt' => $data['excerpt'],
                    'thumbnail' => $data['thumbnail'],
                    'post_type_id' => $postTypes[$data['post_type_slug']] ?? null,
                    'status' => 'published',
                    'created_by' => $userId,
                ]
            );

            // Tạo hoặc cập nhật activity nếu post_type có loai_posttypes = 'hoat_dong'
            if ($post->postType && $post->postType->loai_posttypes === 'hoat_dong') {
                Activity::updateOrCreate(
                    ['post_id' => $post->id],
                    [
                        'ngay_to_chuc' => $data['ngay_to_chuc'],
                        'dia_diem' => $data['dia_diem'],
                        'loai_hoat_dong' => $data['loai_hoat_dong'],
                        'so_nguoi_tham_gia' => $data['so_nguoi_tham_gia'],
                        'thumbnail' => $data['thumbnail'],
                        'created_by' => $userId,
                    ]
                );
            }
        }
    }
}
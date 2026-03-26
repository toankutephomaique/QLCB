<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Post;

use App\Traits\HandlesFileStorage;

class Activity extends Model
{
    use HasFactory, HandlesFileStorage;

    protected $table = 'activities';

    protected $primaryKey = 'post_id';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'post_id',
        'ngay_to_chuc',
        'dia_diem',
        'loai_hoat_dong',
        'so_nguoi_tham_gia',
        'thumbnail',
        'album_id',
        'created_by',
    ];

    protected $casts = [
        'ngay_to_chuc' => 'date',
        'post_id' => 'int',
    ];

    public function post()
    {
        return $this->belongsTo(Post::class, 'post_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getLoaiHoatDongTextAttribute()
    {
        $loaiMap = [
            'hoi_nghi' => 'Hội nghị',
            'thi_dua' => 'Thi đua',
            'tu_thien' => 'Từ thiện',
            'xuat_quan' => 'Xuất quân',
            'huan_luyen' => 'Huấn luyện',
            'khac' => 'Khác'
        ];

        return $loaiMap[$this->loai_hoat_dong] ?? 'Khác';
    }

    public function getThumbnailUrlAttribute()
    {
        return $this->getFileUrl($this->thumbnail);
    }
}

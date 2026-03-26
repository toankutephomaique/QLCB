<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Traits\HandlesFileStorage;

class PhotoAlbum extends Model
{
    use HandlesFileStorage;
    protected $fillable = [
        'tieu_de',
        'mo_ta',
        'danh_sach_anh',
        'created_by',
        'time'
    ];
    protected $appends = ['danh_sach_anh_urls'];

    protected $casts = [
        'danh_sach_anh' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'time' => 'date',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get full URLs for the list of images.
     */
    public function getDanhSachAnhUrlsAttribute()
    {
        $images = $this->danh_sach_anh;
        if (!is_array($images)) {
            return [];
        }

        return array_map(function ($path) {
            return $this->getFileUrl($path);
        }, $images);
    }
}

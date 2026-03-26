<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PostType;
use App\Models\User;
use App\Models\Activity;

use App\Traits\HandlesFileStorage;

class Post extends Model
{
    use HasFactory, HandlesFileStorage;

    protected $table = 'posts';

    protected $fillable = [
        'title',
        'slug',
        'content',
        'excerpt',
        'thumbnail',
        'loai_bai_viet',
        'status',
        'post_type_id',
        'created_by',
    ];

    public function postType()
    {
        return $this->belongsTo(PostType::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function activity()
    {
        return $this->hasOne(Activity::class, 'post_id');
    }
    public function getThumbnailUrlAttribute()
    {
        return $this->getFileUrl($this->thumbnail);
    }
}

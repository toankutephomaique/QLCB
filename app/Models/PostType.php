<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PostType extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'slug', 'description', 'loai_posttypes'];

    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}

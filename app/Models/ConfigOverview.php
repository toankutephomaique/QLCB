<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConfigOverview extends Model
{
    use HasFactory;

    protected $table = 'configs';
    
    protected $fillable = [
        'key',
        'val'
    ];

    /**
     * Lấy giá trị theo key
     */
    public static function getValue(string $key): ?string
    {
        $config = static::where('key', $key)->first();
        return $config ? $config->val : null;
    }

    /**
     * Cập nhật hoặc tạo mới theo key
     */
    public static function setValue(string $key, string $value): static
    {
        return static::updateOrCreate(
            ['key' => $key],
            ['val' => $value]
        );
    }
}
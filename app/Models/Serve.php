<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

use App\Traits\HandlesFileStorage;

class Serve extends Model
{
    use HandlesFileStorage;

    protected $fillable = [
        'so_quyet_dinh',
        'officer_id',
        'trang_thai',
        'file_tham_chieu',
        'chuc_vu_moi',
        'don_vi_moi',
        'time',
    ];

    public function officer(): BelongsTo
    {
        return $this->belongsTo(Officer::class, 'officer_id');
    }

    public function getFileThamChieuUrlAttribute()
    {
        return $this->getFileUrl($this->file_tham_chieu);
    }

    /**
     * Get latest serve for officer with proper sorting
     * Sort by: time DESC → created_at DESC → id DESC
     * This ensures correct ordering even when multiple serves on same day
     * 
     * @param int $officerId
     * @return Serve|null
     */
    public static function getLatestForOfficer($officerId)
    {
        return static::where('officer_id', $officerId)
            ->orderByDesc('time')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();
    }

    /**
     * Validate ngày cho Serve record của officer
     * Đảm bảo ngày mới >= ngày Serve gần nhất
     * 
     * @param int $officerId
     * @param string|Carbon $newDate
     * @param int|null $excludeServeId - ID của Serve cần exclude khi validating (for update)
     * @return bool
     * @throws \Exception
     */
    public static function validateDateForOfficer($officerId, $newDate, $excludeServeId = null)
    {
        $newDateObj = Carbon::parse($newDate);

        // Lấy Serve gần nhất (mới nhất theo time)
        $latestServe = static::where('officer_id', $officerId)
            ->when($excludeServeId, fn($q) => $q->where('id', '!=', $excludeServeId))
            ->orderByDesc('time')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();

        // Nếu không có Serve cũ, không cần validate
        if (!$latestServe) {
            return true;
        }

        $latestDate = Carbon::parse($latestServe->time);

        // Ngày mới phải >= ngày cũ
        if ($newDateObj->lt($latestDate)) {
            throw new \Exception(
                'Ngày cập nhật phải từ ngày ' . $latestDate->format('d/m/Y') . ' trở đi'
            );
        }

        return true;
    }
}

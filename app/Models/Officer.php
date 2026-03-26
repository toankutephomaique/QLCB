<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PostType;
use App\Models\User;

use App\Traits\HandlesFileStorage;

class Officer extends Model
{
    use HasFactory, HandlesFileStorage;

    protected $fillable = [
        'ho_ten',
        'ngay_sinh',
        'cap_bac',
        'so_hieu',
        'dien_thoai',
        'email',
        'cccd',
        'que_quan',
        'noi_o',
        'chuc_danh_id',
        'chuc_vu_chuyen_mon',
        'chuc_vu_dang',
        'chuc_vu_doan',
        'chuc_vu_hoi',
        'trang_thai',
        'ngay_nhan_cong_tac',
        'so_quyet_dinh_nhan_nhiem',
        'ngay_chuyen_cong_tac',
        'so_quyet_dinh_chuyen_di',
        'don_vi_moi',
        'chuc_vu_moi',
        'ngay_nghi_huu',
        'anh_dai_dien',
        'qua_trinh_cong_tac',
        'ghi_chu',
        'ngay_bat_dau_lam_viec',
        'luong_hien_tai',
        'trinh_do_hoc_van',
        'nhiem_vu_cong_viec',
        'parent_id',
        'trinh_do_nghiep_vu',
        'trinh_do_khac',
        'chuyen_nganh',
        'ly_luan_chinh_tri',
        'boi_duong_nghiep_vu',
        'chung_nhan_anqp',
        'quy_hoach',
        'sat_hach_vien_hang',
        'phan_loai_chuyen_mon_hang_nam',
        'phan_loai_thi_dua_hang_nam',
        'anh_nhan_cong_tac',
        'so_quyet_dinh_nhan_cong_tac'
    ];

    public function position()
    {
        return $this->belongsTo(Position::class, 'chuc_danh_id');
    }

    public function officerPositionDepartments()
    {
        return $this->hasMany(OfficerPositionDepartment::class, 'officer_id');
    }

    public function currentPositionDepartment()
    {
        return $this->hasOne(OfficerPositionDepartment::class)
            ->whereNull('end_date');
    }

    public function parentOfficer()
    {
        return $this->belongsTo(Officer::class, 'parent_id');
    }

    public function subordinates()
    {
        return $this->hasMany(Officer::class, 'parent_id');
    }

    /**
     * Lấy các cấp dưới đang công tác (trang_thai = 'dang_cong_tac')
     * Dùng cho sơ đồ tổ chức để filter người đã chuyển/nghỉ hưu
     */
    public function activeSubordinates()
    {
        return $this->hasMany(Officer::class, 'parent_id')
            ->where('trang_thai', 'dang_cong_tac');
    }

    public function AchievementsViolations()
    {
        return $this->hasMany(Achievements_Violations::class, 'officer_id');
    }

    public function Serves()
    {
        return $this->hasMany(Serve::class, 'officer_id')
            ->latest('time');
    }

    /**
     * Lấy trạng thái công tác từ bản ghi Serve gần nhất
     * @return string
     */
    public function getLatestServeStatus()
    {
        $latestServe = Serve::getLatestForOfficer($this->id);
        return $latestServe?->trang_thai ?? 'dang_cong_tac';
    }

    /**
     * Đồng bộ trạng thái Officer từ bản ghi Serve gần nhất
     */
    public function syncStatusFromLatestServe()
    {
        $status = $this->getLatestServeStatus();
        $this->update(['trang_thai' => $status]);
    }

    /**
     * Check xem officer có Serve cuối cùng với status là 'nghi_huu' hoặc 'da_chuyen' không
     * Dùng cho sơ đồ tổ chức - exclude những officer đã nghi hưu hoặc chuyển công tác
     * @return bool
     */
    public function hasInactiveLatestServe()
    {
        $latestServe = Serve::getLatestForOfficer($this->id);
        if (!$latestServe) {
            return false; // Không có Serve record thì được hiển thị
        }
        return in_array($latestServe->trang_thai, haystack: ['nghi_huu', 'da_chuyen']);
    }

    /**
     * ✅ Phase 2: Lấy TẤT CẢ cấp dưới (recursive)
     * Dùng để notify admin khi leader thay đổi status
     * @return \Illuminate\Support\Collection
     */
    public function getAllSubordinates()
    {
        $allSubordinates = collect();

        foreach ($this->subordinates as $subordinate) {
            $allSubordinates->push($subordinate);
            // Recursive lấy cấp dưới của cấp dưới
            $allSubordinates = $allSubordinates->merge($subordinate->getAllSubordinates());
        }

        return $allSubordinates;
    }

    /**
     * ✅ Phase 2: Lấy cấp dưới ACTIVE cần update
     * Khi leader chuyển công tác/nghỉ hưu
     * @return \Illuminate\Support\Collection
     */
    public function getActiveSubordinatesToUpdate()
    {
        return $this->getAllSubordinates()
            ->filter(fn($officer) => $officer->trang_thai === 'dang_cong_tac');
    }

    /**
     * ✅ Phase 3: Count tất cả subordinates trong tree
     * Dùng để calculate stats chính xác
     * @return int
     */
    public function countAllSubordinates()
    {
        $count = $this->activeSubordinates()->count();

        foreach ($this->activeSubordinates as $subordinate) {
            $count += $subordinate->countAllSubordinates();
        }

        return $count;
    }

    public function getAnhDaiDienUrlAttribute()
    {
        return $this->getFileUrl($this->anh_dai_dien);
    }

    public function getAnhNhanCongTacUrlAttribute()
    {
        return $this->getFileUrl($this->anh_nhan_cong_tac);
    }
}

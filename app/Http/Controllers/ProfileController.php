<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Hiển thị trang hồ sơ cá nhân
     */
    public function index()
    {
        $user = Auth::user();
        $officer = $user->officer;

        // Nếu user không có officer_id, trả về view với dữ liệu null
        if (!$officer) {
            return view('system.profile', [
                'profileData' => null
            ]);
        }

        // Load các quan hệ cần thiết
        $officer->load(['position', 'currentPositionDepartment.department']);

        // Xử lý avatar - đảm bảo đường dẫn đầy đủ
        $avatar = asset('images/default-avatar.png');
        if ($officer->anh_dai_dien) {
            // Nếu là đường dẫn đầy đủ (http/https), giữ nguyên
            if (filter_var($officer->anh_dai_dien, FILTER_VALIDATE_URL)) {
                $avatar = $officer->anh_dai_dien;
            } else {
                // Nếu là đường dẫn tương đối, thêm asset()
                $avatar = asset($officer->anh_dai_dien);
            }
        }

        $serves = $officer->serves;

        $latestServe = $serves->sortByDesc('time')->first();
        $startDate = $latestServe ? $latestServe->time : null;

        // Chuẩn bị dữ liệu profile
        $profileData = [
            'id' => $officer->id,
            'name' => $officer->ho_ten ?? 'Chưa cập nhật',
            'role' => $user->role === 'admin' ? 'Quản trị viên' : 'Cán bộ',
            'phone' => $officer->dien_thoai ?? '',
            'email' => $officer->email ?? '',
            'department' => $officer->currentPositionDepartment?->department?->name ?? 'Chưa cập nhật',
            'position' => $officer->position?->ten_chuc_danh ?? 'Chưa cập nhật',
            'avatar' => $avatar,
            'startDate' => $startDate ?? 'Chưa cập nhật',
            'salary' => $officer->luong_hien_tai ?? null,
            'education' => $officer->trinh_do_hoc_van ?? 'Chưa cập nhật',
            'address' => $officer->noi_o ?? 'Chưa cập nhật',
            'duties' => $officer->nhiem_vu_cong_viec ?? 'Chưa cập nhật',
            'description' => $officer->ghi_chu ?? 'Chưa cập nhật',
        ];

        return view('system.profile', [
            'profileData' => $profileData
        ]);
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
        ], [
            'email.required' => 'Vui lòng nhập email',
            'email.email' => 'Email không đúng định dạng',
            'email.max' => 'Email không được vượt quá 255 ký tự',
            'phone.max' => 'Số điện thoại không được vượt quá 20 ký tự',
        ]);

        $user = Auth::user();
        $officer = $user->officer;

        if ($officer) {
            $officer->update([
                'email' => $request->email,
                'dien_thoai' => $request->phone,
            ]);
        }

        return back()->with('success', 'Cập nhật thông tin thành công!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed|different:current_password',
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại',
            'new_password.required' => 'Vui lòng nhập mật khẩu mới',
            'new_password.min' => 'Mật khẩu mới phải có ít nhất 8 ký tự',
            'new_password.confirmed' => 'Xác nhận mật khẩu mới không khớp',
            'new_password.different' => 'Mật khẩu mới phải khác mật khẩu hiện tại',
        ]);

        $user = Auth::user();

        if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không chính xác']);
        }

        $user->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->new_password)
        ]);

        return back()->with('success', 'Đổi mật khẩu thành công!');
    }
}

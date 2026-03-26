<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Officer;
use App\Models\OfficerPositionDepartment;
use App\Models\Position;
use App\Models\User;
use App\Models\Achievements_Violations; // Import model newly
use App\Models\Serve;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

use App\Traits\HandlesFileStorage;

class OfficerController extends Controller
{
    use HandlesFileStorage;

    /**
     * Xóa một bản ghi Serve của Officer
     * Sau khi xóa, đồng bộ lại officer.trang_thai từ serve còn lại
     */
    public function destroyServe(string $officerId, string $serveId)
    {
        try {
            $officer = Officer::findOrFail($officerId);
            $serve = Serve::where('officer_id', $officer->id)->findOrFail($serveId);

            $serve->delete();

            // Đồng bộ lại trang_thai từ serve còn lại (nếu xóa hết → về default dang_cong_tac)
            $officer->syncStatusFromLatestServe();

            return redirect()->back()->with('success', 'Đã xóa bản ghi công tác.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Có lỗi khi xóa: ' . $e->getMessage());
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Officer::query();

        // Filter by name (ho_ten)
        if ($request->filled('ho_ten')) {
            $query->where('ho_ten', 'like', '%' . $request->input('ho_ten') . '%');
        }

        // Filter by rank (cap_bac)
        if ($request->filled('cap_bac')) {
            $query->where('cap_bac', $request->input('cap_bac'));
        }

        // Filter by position (chuc_danh_id)
        if ($request->filled('chuc_danh_id')) {
            $query->where('chuc_danh_id', $request->input('chuc_danh_id'));
        }

        $positions = Position::all();
        $capBacList = [
            'Đại tướng',
            'Thượng tướng',
            'Trung tướng',
            'Thiếu tướng',
            'Đại tá',
            'Thượng tá',
            'Trung tá',
            'Thiếu tá',
            'Đại úy',
            'Thượng úy',
            'Trung úy',
            'Thiếu úy',
            'Thượng sĩ',
            'Trung sĩ',
            'Hạ sĩ',
            'Thượng binh',
            'Hạ binh',
            'Học viên',
        ];

        if ($request->filled('chuc_danh_id') || $request->filled('ho_ten') || $request->filled('cap_bac')) {
            $officers = $query->with(['Serves', 'position'])->get();

            $groups = [
                'working' => [],
                'transferred' => [],
                'retired' => []
            ];

            $capOrder = ['doi_truong', 'pho_doi_truong', 'truong_phong', 'pho_phong', 'can_bo'];
            foreach ($groups as $groupKey => $_) {
                foreach ($capOrder as $cap) {
                    $filtered = $officers->filter(function($officer) use ($groupKey, $cap) {
                        $statusMap = [
                            'working' => 'dang_cong_tac',
                            'transferred' => 'da_chuyen',
                            'retired' => 'nghi_huu',
                        ];
                        $status = $officer->trang_thai;
                        return $status === $statusMap[$groupKey] && $officer->position && $officer->position->cap === $cap;
                    })->sortBy('ho_ten');
                    foreach ($filtered as $officer) {
                        $groups[$groupKey][] = $officer;
                    }
                }
            }

            return view('admin.officers.index', compact('groups', 'positions', 'capBacList'));
        }

        // Không lọc: vẫn chia nhóm, sắp xếp theo cấp bậc
        $officers = $query->with('position')->get();
        $groups = [
            'working' => [],
            'transferred' => [],
            'retired' => []
        ];
        $capOrder = ['doi_truong', 'pho_doi_truong', 'truong_phong', 'pho_phong', 'can_bo'];
        foreach ($groups as $groupKey => $_) {
            foreach ($capOrder as $cap) {
                $filtered = $officers->filter(function($officer) use ($groupKey, $cap) {
                    $statusMap = [
                        'working' => 'dang_cong_tac',
                        'transferred' => 'da_chuyen',
                        'retired' => 'nghi_huu',
                    ];
                    $status = $officer->trang_thai;
                    return $status === $statusMap[$groupKey] && $officer->position && $officer->position->cap === $cap;
                })->sortBy('ho_ten');
                foreach ($filtered as $officer) {
                    $groups[$groupKey][] = $officer;
                }
            }
        }
        return view('admin.officers.index', compact('groups', 'positions', 'capBacList'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $positions = Position::all();
        $departments = Department::all();
        $capBacCongAn = [
            'Đại tướng',
            'Thượng tướng',
            'Trung tướng',
            'Thiếu tướng',

            'Đại tá',
            'Thượng tá',
            'Trung tá',
            'Thiếu tá',

            'Đại úy',
            'Thượng úy',
            'Trung úy',
            'Thiếu úy',

            'Thượng sĩ',
            'Trung sĩ',
            'Hạ sĩ',

            'Thượng binh',
            'Hạ binh',

            'Học viên',
        ];

        return view('admin.officers.create', compact('positions', 'departments', 'capBacCongAn'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'dob' => 'required|date|before:today',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|unique:officers,email',
            'que_quan' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'cap_bac' => 'nullable|string|max:100',
            'cccd' => 'nullable|string|max:12|unique:officers,cccd',
            'position' => 'required|exists:positions,id',
            'parent' => 'nullable|exists:officers,id',

            'education' => 'nullable|string|max:255',
            'trinh_do_nghiep_vu' => 'nullable|string|max:255',
            'trinh_do_khac' => 'nullable|string|max:255',
            'chuyen_nganh' => 'nullable|string|max:255',
            'ly_luan_chinh_tri' => 'nullable|string|in:Sơ cấp,Trung cấp,Cao cấp',
            'boi_duong_nghiep_vu' => 'nullable|string|max:255',
            'chung_nhan_anqp' => 'nullable|string|max:255',
            'quy_hoach' => 'nullable|string|max:255',
            'sat_hach_vien_hang' => 'nullable|string|max:255',
            'phan_loai_chuyen_mon_hang_nam' => 'nullable|string|max:255',
            'phan_loai_thi_dua_hang_nam' => 'nullable|string|max:255',
            'salary' => 'nullable|numeric|min:0',
            'duties' => 'nullable|string',
            'description' => 'nullable|string',
            'anh_dai_dien' => 'nullable|string',
            'khen_thuong' => 'nullable|string',
            'file_khen_thuong' => 'nullable|string',
            'ky_luat' => 'nullable|string',
            'file_ky_luat' => 'nullable|string',
            'department' => 'required|exists:departments,id',
            'is_create_user' => 'nullable',
            'username' => [
                'nullable',
                'max:255',
                'unique:users,username',
                'required_if:is_create_user, 1',
            ],
            'password' => [
                'nullable',
                'min:8',
                'confirmed',
                'required_if:is_create_user, 1',
            ],
            'serve_status' => 'required|in:dang_cong_tac,chuyen_cong_tac,nghi_huu',
            'serve_decision' => 'required|string|max:255',
            'serve_date' => 'required|date',
            'serve_file' => 'nullable|string|max:255',
        ], [
            'name.required' => 'Tên nhân viên là bắt buộc.',
            'dob.required' => 'Ngày tháng năm sinh là bắt buộc.',
            'dob.date' => 'Định dạng ngày sinh không hợp lệ.',
            'dob.before' => 'Ngày sinh phải là ngày trong quá khứ.',
            'phone.required' => 'Số điện thoại là bắt buộc.',
            'phone.max' => 'Số điện thoại không được vượt quá 20 ký tự.',
            'email.email' => 'Định dạng email không hợp lệ.',
            'email.unique' => 'Email đã được sử dụng bởi nhân viên khác.',
            'que_quan.max' => 'Quê quán không được vượt quá 255 ký tự.',
            'address.max' => 'Địa chỉ không được vượt quá 255 ký tự.',
            'cap_bac.max' => 'Cấp bậc không được vượt quá 100 ký tự.',
            'cccd.max' => 'CCCD không được vượt quá 12 ký tự.',
            'cccd.unique' => 'CCCD này đã được sử dụng.',
            'position.required' => 'Chức vụ là bắt buộc.',
            'position.exists' => 'Chức vụ không tồn tại.',
            'parent.exists' => 'Cấp trên trực tiếp không tồn tại.',

            'education.max' => 'Trình độ học vấn không được vượt quá 255 ký tự.',
            'trinh_do_nghiep_vu.max' => 'Trình độ nghiệp vụ không được vượt quá 255 ký tự.',
            'trinh_do_khac.max' => 'Trình độ khác không được vượt quá 255 ký tự.',
            'chuyen_nganh.max' => 'Chuyên ngành không được vượt quá 255 ký tự.',
            'ly_luan_chinh_tri.in' => 'Lý luận chính trị không hợp lệ.',
            'boi_duong_nghiep_vu.max' => 'Bồi dưỡng nghiệp vụ không được vượt quá 255 ký tự.',
            'chung_nhan_anqp.max' => 'Chứng nhận An Ninh Quốc Phòng không được vượt quá 255 ký tự.',
            'quy_hoach.max' => 'Quy hoạch không được vượt quá 255 ký tự.',
            'sat_hach_vien_hang.max' => 'Sát hạch viên hạng không được vượt quá 255 ký tự.',
            'phan_loai_chuyen_mon_hang_nam.max' => 'Phân loại chuyên môn hàng năm không được vượt quá 255 ký tự.',
            'phan_loai_thi_dua_hang_nam.max' => 'Phân loại thi đua hàng năm không được vượt quá 255 ký tự.',
            'salary.numeric' => 'Mức lương phải là một số.',
            'salary.min' => 'Mức lương phải lớn hơn hoặc bằng 0.',
            'department.required' => 'Phòng ban là bắt buộc.',
            'department.exists' => 'Phòng ban không tồn tại.',
            'username.required_if' => 'Tên đăng nhập là bắt buộc khi tạo tài khoản người dùng.',
            'username.unique' => 'Tên đăng nhập đã được sử dụng.',
            'password.required_if' => 'Mật khẩu là bắt buộc khi tạo tài khoản người dùng.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
            'serve_status.required' => 'Trạng thái công tác là bắt buộc.',
            'serve_status.in' => 'Trạng thái công tác không hợp lệ.',
            'serve_decision.required' => 'Số quyết định là bắt buộc.',
            'serve_date.required' => 'Ngày quyết định là bắt buộc.',
            'serve_date.date' => 'Định dạng ngày quyết định không hợp lệ.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        $departmentId = $request->input('department');
        $positionId = $request->input('position');

        try {
            DB::beginTransaction();

            $data = [
                'ho_ten' => $request->input('name'),
                'ngay_sinh' => $request->input('dob'),
                'dien_thoai' => $request->input('phone'),
                'email' => $request->input('email'),
                'que_quan' => $request->input('que_quan'),
                'noi_o' => $request->input('address'),
                'cap_bac' => $request->input('cap_bac'),
                'cccd' => $request->input('cccd'),
                'chuc_danh_id' => $request->input('position'),
                'parent_id' => $request->input('parent'),
                'trinh_do_hoc_van' => $request->input('education'),
                'trinh_do_nghiep_vu' => $request->input('trinh_do_nghiep_vu'),
                'trinh_do_khac' => $request->input('trinh_do_khac'),
                'chuyen_nganh' => $request->input('chuyen_nganh'),
                'ly_luan_chinh_tri' => $request->input('ly_luan_chinh_tri'),
                'boi_duong_nghiep_vu' => $request->input('boi_duong_nghiep_vu'),
                'chung_nhan_anqp' => $request->input('chung_nhan_anqp'),
                'quy_hoach' => $request->input('quy_hoach'),
                'sat_hach_vien_hang' => $request->input('sat_hach_vien_hang'),
                'phan_loai_chuyen_mon_hang_nam' => $request->input('phan_loai_chuyen_mon_hang_nam'),
                'phan_loai_thi_dua_hang_nam' => $request->input('phan_loai_thi_dua_hang_nam'),
                'luong_hien_tai' => $request->input('salary'),
                'nhiem_vu_cong_viec' => $request->input('duties'),
                'ghi_chu' => $request->input('description'),
                'anh_dai_dien' => $this->cleanPath($request->input('anh_dai_dien')),
                'is_create_user' => $request->input('is_create_user') ? true : false,
            ];

            $officer = Officer::create($data);

            // Tạo user nếu được chọn
            if ($request->input('is_create_user')) {
                $userData = [
                    'username' => $request->input('username'),
                    'password' => bcrypt($request->input('password')),
                    'role' => 'user',
                    'status' => 'active',
                    'officer_id' => $officer->id,
                ];
                User::create($userData);
            }

            OfficerPositionDepartment::create([
                'officer_id' => $officer->id,
                'department_id' => $departmentId,
                'position_id' => $positionId,
                'start_date' => now(),
                'end_date' => null,
            ]);

            if ($request->has('achievements') && is_array($request->achievements)) {
                foreach ($request->achievements as $item) {
                    if (!empty($item['description']) || !empty($item['file'])) {
                        Achievements_Violations::create([
                            'officer_id' => $officer->id,
                            'type' => 'achievement',
                            'year' => $item['year'] ?? null,
                            'description' => $item['description'] ?? null,
                            'document_reference' => $this->cleanPath($item['file']) ?? null,
                        ]);
                    }
                }
            }

            if ($request->has('violations') && is_array($request->violations)) {
                foreach ($request->violations as $item) {
                    if (!empty($item['description']) || !empty($item['file'])) {
                        Achievements_Violations::create([
                            'officer_id' => $officer->id,
                            'type' => 'violation',
                            'year' => $item['year'] ?? null,
                            'description' => $item['description'] ?? null,
                            'document_reference' => $this->cleanPath($item['file']) ?? null,
                        ]);
                    }
                }
            }

            // ========================================
            // XỬ LY SERVE RECORD (QUÁ TRÌNH CÔNG TẠC) — bắt buộc khi tạo mới
            // ========================================
            $inputStatus = $request->input('serve_status');
            $inputDecision = $request->input('serve_decision');
            $inputDate = $request->input('serve_date');
            $inputFile = $this->cleanPath($request->input('serve_file'));

            try {
                Serve::validateDateForOfficer($officer->id, $inputDate);

                Serve::create([
                    'officer_id' => $officer->id,
                    'trang_thai' => $inputStatus,
                    'so_quyet_dinh' => $inputDecision,
                    'file_tham_chieu' => $inputFile,
                    'time' => $inputDate,
                ]);

                $officer->syncStatusFromLatestServe();
            } catch (\Exception $e) {
                DB::rollBack();
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Lỗi cập nhật công tác: ' . $e->getMessage());
            }

            DB::commit();
            return redirect()->route('admin.officer.index')->with('success', 'Thêm nhân viên thành công.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Có lỗi xảy ra khi thêm nhân viên. ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $officer = Officer::with([
            'position',
            'parentOfficer',
            'currentPositionDepartment.department',
            'currentPositionDepartment.department',
            'AchievementsViolations',
            'Serves'
        ])->findOrFail($id);

        return view('admin.officers.show', compact('officer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $officer = Officer::with([
            'currentPositionDepartment.department',
            'AchievementsViolations',
            'Serves',
            'activeSubordinates'  // ✅ Load cấp dưới
        ])->findOrFail($id);

        $positions = Position::all();
        $departments = Department::all();

        // ✅ Phase 1: Calculate subordinates count & check if leader
        // Đếm tất cả cấp dưới ngoại trừ những người đã nghỉ hưu hoặc chuyển công tác
        $subordinatesCount = $officer->subordinates()
            ->whereNotIn('trang_thai', ['da_chuyen', 'nghi_huu'])
            ->count();
        $isLeader = in_array($officer->position->cap ?? null, ['doi_truong', 'pho_doi_truong']);

        $capBacCongAn = [
            'Đại tướng',
            'Thượng tướng',
            'Trung tướng',
            'Thiếu tướng',

            'Đại tá',
            'Thượng tá',
            'Trung tá',
            'Thiếu tá',

            'Đại úy',
            'Thượng úy',
            'Trung úy',
            'Thiếu úy',

            'Thượng sĩ',
            'Trung sĩ',
            'Hạ sĩ',

            'Thượng binh',
            'Hạ binh',

            'Học viên',
        ];
        return view('admin.officers.edit', compact(
            'officer',
            'positions',
            'departments',
            'capBacCongAn',
            'subordinatesCount',  // ✅
            'isLeader'            // ✅
        ));
    }

    public function update(Request $request, string $id)
    {
        // Initial validation
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'dob' => 'nullable|date|before:today',
            'phone' => 'required|string|max:20',
            'email' => [
                'nullable',
                'email',
                Rule::unique('officers', 'email')->ignore($id),
            ],
            'que_quan' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'cap_bac' => 'nullable|string|max:100',
            'cccd' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('officers', 'cccd')->ignore($id),
            ],
            'position' => 'required|exists:positions,id',
            'parent' => 'nullable|exists:officers,id',

            'education' => 'nullable|string|max:255',
            'trinh_do_nghiep_vu' => 'nullable|string|max:255',
            'trinh_do_khac' => 'nullable|string|max:255',
            'chuyen_nganh' => 'nullable|string|max:255',
            'ly_luan_chinh_tri' => 'nullable|string|in:Sơ cấp,Trung cấp,Cao cấp',
            'boi_duong_nghiep_vu' => 'nullable|string|max:255',
            'chung_nhan_anqp' => 'nullable|string|max:255',
            'quy_hoach' => 'nullable|string|max:255',
            'sat_hach_vien_hang' => 'nullable|string|max:255',
            'phan_loai_chuyen_mon_hang_nam' => 'nullable|string|max:255',
            'phan_loai_thi_dua_hang_nam' => 'nullable|string|max:255',
            'salary' => 'nullable|numeric|min:0',
            'duties' => 'nullable|string',
            'description' => 'nullable|string',
            'anh_dai_dien' => 'nullable|string',
            'khen_thuong' => 'nullable|string',
            'file_khen_thuong' => 'nullable|string',
            'ky_luat' => 'nullable|string',
            'file_ky_luat' => 'nullable|string',
            'department' => 'required|exists:departments,id',
            'serve_status' => 'nullable|in:dang_cong_tac,chuyen_cong_tac,nghi_huu',
            'serve_decision' => 'nullable|string|max:255',
            'serve_date' => 'nullable|date',
        ], [
            'name.required' => 'Tên nhân viên là bắt buộc.',
            'dob.date' => 'Định dạng ngày sinh không hợp lệ.',
            'dob.before' => 'Ngày sinh phải là ngày trong quá khứ.',
            'phone.required' => 'Số điện thoại là bắt buộc.',
            'phone.max' => 'Số điện thoại không được vượt quá 20 ký tự.',
            'email.email' => 'Định dạng email không hợp lệ.',
            'email.unique' => 'Email đã được sử dụng bởi nhân viên khác.',
            'que_quan.max' => 'Quê quán không được vượt quá 255 ký tự.',
            'address.max' => 'Địa chỉ không được vượt quá 255 ký tự.',
            'cap_bac.max' => 'Cấp bậc không được vượt quá 100 ký tự.',
            'cccd.max' => 'CCCD không được vượt quá 20 ký tự.',
            'cccd.unique' => 'CCCD này đã được sử dụng.',
            'position.required' => 'Chức vụ là bắt buộc.',
            'position.exists' => 'Chức vụ không tồn tại.',
            'parent.exists' => 'Cấp trên trực tiếp không tồn tại.',

            'education.max' => 'Trình độ học vấn không được vượt quá 255 ký tự.',
            'trinh_do_nghiep_vu.max' => 'Trình độ nghiệp vụ không được vượt quá 255 ký tự.',
            'trinh_do_khac.max' => 'Trình độ khác không được vượt quá 255 ký tự.',
            'chuyen_nganh.max' => 'Chuyên ngành không được vượt quá 255 ký tự.',
            'ly_luan_chinh_tri.in' => 'Lý luận chính trị không hợp lệ.',
            'boi_duong_nghiep_vu.max' => 'Bồi dưỡng nghiệp vụ không được vượt quá 255 ký tự.',
            'chung_nhan_anqp.max' => 'Chứng nhận An Ninh Quốc Phòng không được vượt quá 255 ký tự.',
            'quy_hoach.max' => 'Quy hoạch không được vượt quá 255 ký tự.',
            'sat_hach_vien_hang.max' => 'Sát hạch viên hạng không được vượt quá 255 ký tự.',
            'phan_loai_chuyen_mon_hang_nam.max' => 'Phân loại chuyên môn hàng năm không được vượt quá 255 ký tự.',
            'phan_loai_thi_dua_hang_nam.max' => 'Phân loại thi đua hàng năm không được vượt quá 255 ký tự.',
            'salary.numeric' => 'Mức lương phải là một số.',
            'salary.min' => 'Mức lương phải lớn hơn hoặc bằng 0.',
            'department.required' => 'Phòng ban là bắt buộc.',
            'department.exists' => 'Phòng ban không tồn tại.',
            'serve_status.in' => 'Trạng thái công tác không hợp lệ.',
            'serve_decision.required' => 'Số quyết định là bắt buộc khi đã chọn trạng thái.',
            'serve_date.required' => 'Ngày cập nhật là bắt buộc khi đã chọn trạng thái.',
            'serve_date.date' => 'Định dạng ngày cập nhật không hợp lệ.',
        ])->after(function ($validator) use ($request) {
            // Conditional validation: if serve_status is set, serve_decision and serve_date must be provided
            if ($request->filled('serve_status')) {
                if (empty($request->input('serve_decision'))) {
                    $validator->errors()->add('serve_decision', 'Số quyết định là bắt buộc khi đã chọn trạng thái.');
                }
                if (empty($request->input('serve_date'))) {
                    $validator->errors()->add('serve_date', 'Ngày cập nhật là bắt buộc khi đã chọn trạng thái.');
                }
            }
        });

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // =========================
            // 1. LẤY OFFICER
            // =========================
            $officer = Officer::with(['currentPositionDepartment'])->findOrFail($id);

            $newDepartmentId = $request->input('department');
            $newPositionId = $request->input('position');

            // =========================
            // 2. LẤY QUAN HỆ HIỆN TẠI
            // =========================
            $currentRelation = OfficerPositionDepartment::where('officer_id', $officer->id)
                ->whereNull('end_date')
                ->first();

            // =========================
            // 3. KIỂM TRA CÓ THAY ĐỔI PHÒNG / CHỨC KHÔNG
            // =========================
            $isChanged = !$currentRelation
                || $currentRelation->department_id != $newDepartmentId
                || $currentRelation->position_id != $newPositionId;

            // =========================
            // 4. NẾU CÓ THAY ĐỔI → KẾT THÚC QUAN HỆ CŨ + TẠO MỚI
            // =========================
            if ($isChanged) {

                if ($currentRelation) {
                    $currentRelation->update([
                        'end_date' => now(),
                    ]);
                }

                OfficerPositionDepartment::create([
                    'officer_id' => $officer->id,
                    'department_id' => $newDepartmentId,
                    'position_id' => $newPositionId,
                    'start_date' => now(),
                    'end_date' => null,
                ]);
            }

            // =========================
            // 5. UPDATE THÔNG TIN OFFICER
            // =========================
            $data = [
                'ho_ten' => $request->name,
                'ngay_sinh' => $request->dob,
                'dien_thoai' => $request->phone,
                'email' => $request->email,
                'que_quan' => $request->que_quan,
                'noi_o' => $request->address,
                'cap_bac' => $request->cap_bac,
                'cccd' => $request->cccd,
                'chuc_danh_id' => $newPositionId,
                'parent_id' => $request->parent,
                'trinh_do_hoc_van' => $request->education,
                'trinh_do_nghiep_vu' => $request->trinh_do_nghiep_vu,
                'trinh_do_khac' => $request->trinh_do_khac,
                'chuyen_nganh' => $request->chuyen_nganh,
                'ly_luan_chinh_tri' => $request->ly_luan_chinh_tri,
                'boi_duong_nghiep_vu' => $request->boi_duong_nghiep_vu,
                'chung_nhan_anqp' => $request->chung_nhan_anqp,
                'quy_hoach' => $request->quy_hoach,
                'sat_hach_vien_hang' => $request->sat_hach_vien_hang,
                'phan_loai_chuyen_mon_hang_nam' => $request->phan_loai_chuyen_mon_hang_nam,
                'phan_loai_thi_dua_hang_nam' => $request->phan_loai_thi_dua_hang_nam,
                'luong_hien_tai' => $request->salary,
                'nhiem_vu_cong_viec' => $request->duties,
                'ghi_chu' => $request->description,
                'anh_dai_dien' => $this->cleanPath($request->anh_dai_dien),
                // 'khen_thuong' => $request->khen_thuong,
                // 'file_khen_thuong' => $request->file_khen_thuong,
                // 'ky_luat' => $request->ky_luat,
                // 'file_ky_luat' => $request->file_ky_luat,
            ];

            $officer->update($data);

            // Update Khen Thuong (Multiple)
            // Delete old achievements
            Achievements_Violations::where('officer_id', $officer->id)
                ->where('type', 'achievement')
                ->delete();

            if ($request->has('achievements') && is_array($request->achievements)) {
                foreach ($request->achievements as $item) {
                    if (!empty($item['description']) || !empty($item['file'])) {
                        Achievements_Violations::create([
                            'officer_id' => $officer->id,
                            'type' => 'achievement',
                            'year' => $item['year'] ?? null,
                            'description' => $item['description'] ?? null,
                            'document_reference' => $this->cleanPath($item['file']) ?? null,
                        ]);
                    }
                }
            }

            // Update Ky Luat (Multiple)
            // Delete old violations
            Achievements_Violations::where('officer_id', $officer->id)
                ->where('type', 'violation')
                ->delete();

            if ($request->has('violations') && is_array($request->violations)) {
                foreach ($request->violations as $item) {
                    if (!empty($item['description']) || !empty($item['file'])) {
                        Achievements_Violations::create([
                            'officer_id' => $officer->id,
                            'type' => 'violation',
                            'year' => $item['year'] ?? null,
                            'description' => $item['description'] ?? null,
                            'document_reference' => $this->cleanPath($item['file']) ?? null,
                        ]);
                    }
                }
            }

            // ========================================
            // XỬ LÝ SERVE RECORD (QUÁ TRÌNH CÔNG TÁC)
            // Logic 3 nhánh theo plan:
            //   A/B/C: serve_id có + status GIỮ → UPDATE (validate ngày vs bản ghi kề trước)
            //   D/E:   serve_id có + status ĐỔI → CREATE NEW (validate ngày >= latest)
            //   F:     serve_id không có        → CREATE đầu tiên (không validate)
            // ========================================
            if ($request->filled('serve_status')) {
                $inputStatus   = $request->input('serve_status');
                $inputDecision = $request->input('serve_decision');
                $inputDate     = $request->input('serve_date');
                $inputFile     = $this->cleanPath($request->input('serve_file'));
                $inputServeId  = $request->input('serve_id');

                try {
                    $latestServe = Serve::getLatestForOfficer($officer->id);

                    // ── NHÁNH 1: serve_id có + status GIỮ NGUYÊN (Case A / B / C)
                    if (
                        $inputServeId && $latestServe && $inputServeId == $latestServe->id
                        && $inputStatus === $latestServe->trang_thai
                    ) {
                        // Validate: ngày mới phải >= ngày của bản ghi kề trước (loại trừ serve này)
                        Serve::validateDateForOfficer($officer->id, $inputDate, $inputServeId);

                        // UPDATE bản ghi hiện tại
                        $latestServe->update([
                            'so_quyet_dinh' => $inputDecision,
                            'file_tham_chieu' => $inputFile,
                            'time' => $inputDate,
                        ]);
                    }
                    // ── NHÁNH 2: serve_id có + status ĐỔI (Case D / E)
                    elseif ($inputServeId && $latestServe) {
                        // Validate: ngày mới phải >= ngày latest serve (không exclude)
                        // Case E sẽ bị block ở đây nếu ngày quá khứ
                        Serve::validateDateForOfficer($officer->id, $inputDate);

                        // CREATE bản ghi mới với status mới
                        Serve::create([
                            'officer_id'     => $officer->id,
                            'trang_thai'     => $inputStatus,
                            'so_quyet_dinh'  => $inputDecision,
                            'time'           => $inputDate,
                            'file_tham_chieu' => $inputFile,
                        ]);
                    }
                    // ── NHÁNH 3: Chưa có serve_id (Case F — lần đầu thêm công tác)
                    else {
                        Serve::create([
                            'officer_id'     => $officer->id,
                            'trang_thai'     => $inputStatus,
                            'so_quyet_dinh'  => $inputDecision,
                            'time'           => $inputDate,
                            'file_tham_chieu' => $inputFile,
                        ]);
                    }

                    // Đồng bộ officer.trang_thai từ Serve gần nhất
                    $officer->syncStatusFromLatestServe();
                } catch (\Exception $e) {
                    DB::rollBack();
                    return redirect()->back()
                        ->withInput()
                        ->withErrors(['serve_date' => $e->getMessage()]);
                }
            }

            DB::commit();
            return redirect()
                ->route('admin.officer.index')
                ->with('success', 'Cập nhật nhân viên thành công.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra khi cập nhật nhân viên.' . $e->getMessage());
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $officer = Officer::findOrFail($id);
            $officer->delete();

            return redirect()->route('admin.officer.index')->with('success', 'Xóa nhân viên thành công.');
        } catch (\Exception $e) {
            return redirect()->route('admin.officer.index')->with('error', 'Có lỗi xảy ra khi xóa nhân viên.');
        }
    }

    public function getOfficersHigher(int $positionId)
    {
        $position = Position::find($positionId);
        if (!$position) {
            return response()->json(['error' => 'Chức danh không tồn tại.'], 404);
        }

        $higherPositions = Position::where('id', $positionId)->get();

        $officers = Officer::with('position')->where('trang_thai', 'dang_cong_tac')->whereIn('chuc_danh_id', $higherPositions->pluck('bao_cao_cho'))->get();

        Log::info('Lấy danh sách cán bộ cấp cao hơn cho chức danh ID: ' . $positionId, [
            'higher_positions' => $higherPositions->pluck('id'),
            'officers_count' => $officers,
        ]);
        return response()->json(['officers' => $officers]);
    }
}

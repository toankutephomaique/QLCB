<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PositionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $positions = Position::orderBy('updated_at', 'desc')->paginate(10);
        return view('admin.positions.index', compact(['positions']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $positionsList = Position::all();
        return view('admin.positions.create', compact('positionsList'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'ten_chuc_danh' => 'required|string|max:100',
            'la_lanh_dao_phong' => 'required|boolean',
            'la_chi_huy_doi' => 'required|boolean',
            'bao_cao_cho' => 'nullable|exists:positions,id',
            'thu_tu_hien_thi' => 'required|integer|min:0',
            'mo_ta' => 'nullable|string',
        ],[
            'ten_chuc_danh.required' => 'Tên chức danh là bắt buộc.',
            'ten_chuc_danh.max' => 'Tên chức danh không được vượt quá 100 ký tự.',
            'la_lanh_dao_phong.required' => 'Vui lòng chọn liệu chức danh có phải là lãnh đạo phòng hay không.',
            'la_lanh_dao_phong.boolean' => 'Giá trị lãnh đạo phòng không hợp lệ.',
            'la_chi_huy_doi.required' => 'Vui lòng chọn liệu chức danh có phải là chỉ huy đội hay không.',
            'la_chi_huy_doi.boolean' => 'Giá trị chỉ huy đội không hợp lệ.',
            'bao_cao_cho.exists' => 'Chức danh báo cáo cho không tồn tại.',
            'thu_tu_hien_thi.required' => 'Thứ tự hiển thị là bắt buộc.',
            'thu_tu_hien_thi.integer' => 'Thứ tự hiển thị phải là một số nguyên.',
            'thu_tu_hien_thi.min' => 'Thứ tự hiển thị phải lớn hơn hoặc bằng 0.',
        ]);
        try {
            DB::beginTransaction();
            Position::create([
                'ten_chuc_danh' => $request->ten_chuc_danh,
                'la_lanh_dao_phong' => $request->la_lanh_dao_phong,
                'la_chi_huy_doi' => $request->la_chi_huy_doi,
                'bao_cao_cho' => $request->bao_cao_cho,
                'thu_tu_hien_thi' => $request->thu_tu_hien_thi,
                'mo_ta' => $request->mo_ta,
            ]);
            DB::commit();
            return redirect()->route('admin.positions.index')->with('success', 'Tạo chức danh thành công.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Đã có lỗi xảy ra: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $position = Position::findOrFail($id);
        $positionsList = Position::where('id', '!=', $id)->get();
        return view('admin.positions.edit', compact(['position', 'positionsList']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'ten_chuc_danh' => 'required|string|max:100',
            'la_lanh_dao_phong' => 'required|boolean',
            'la_chi_huy_doi' => 'required|boolean',
            'bao_cao_cho' => 'nullable|exists:positions,id',
            'thu_tu_hien_thi' => 'required|integer|min:0',
            'mo_ta' => 'nullable|string',
        ],[
            'ten_chuc_danh.required' => 'Tên chức danh là bắt buộc.',
            'ten_chuc_danh.max' => 'Tên chức danh không được vượt quá 100 ký tự.',
            'la_lanh_dao_phong.required' => 'Vui lòng chọn liệu chức danh có phải là lãnh đạo phòng hay không.',
            'la_lanh_dao_phong.boolean' => 'Giá trị lãnh đạo phòng không hợp lệ.',
            'la_chi_huy_doi.required' => 'Vui lòng chọn liệu chức danh có phải là chỉ huy đội hay không.',
            'la_chi_huy_doi.boolean' => 'Giá trị chỉ huy đội không hợp lệ.',
            'bao_cao_cho.exists' => 'Chức danh báo cáo cho không tồn tại.',
            'thu_tu_hien_thi.required' => 'Thứ tự hiển thị là bắt buộc.',
            'thu_tu_hien_thi.integer' => 'Thứ tự hiển thị phải là một số nguyên.',
            'thu_tu_hien_thi.min' => 'Thứ tự hiển thị phải lớn hơn hoặc bằng 0.',
        ]);
        try{
            DB::beginTransaction();
            $position = Position::findOrFail($id);
            $position->update([
                'ten_chuc_danh' => $request->ten_chuc_danh,
                'la_lanh_dao_phong' => $request->la_lanh_dao_phong,
                'la_chi_huy_doi' => $request->la_chi_huy_doi,
                'bao_cao_cho' => $request->bao_cao_cho,
                'thu_tu_hien_thi' => $request->thu_tu_hien_thi,
                'mo_ta' => $request->mo_ta,
            ]);
            DB::commit();
            return redirect()->route('admin.positions.index')->with('success', 'Cập nhật chức danh thành công.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Đã có lỗi xảy ra: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            DB::beginTransaction();
            $position = Position::findOrFail($id);
            $position->delete();
            DB::commit();
            return redirect()->route('admin.positions.index')->with('success', 'Xóa chức danh thành công.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Đã có lỗi xảy ra: ' . $e->getMessage());
        }
    }
}

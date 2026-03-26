<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $departments = Department::orderBy('updated_at', 'desc')->paginate(10);
        return view('admin.departments.index', compact('departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departments = Department::all();
        return view('admin.departments.create', compact('departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:departments,id',
            'status' => 'required|boolean',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'Tên phòng ban là bắt buộc.',
            'name.max' => 'Tên phòng ban không được vượt quá 255 ký tự.',
            'parent_id.exists' => 'Phòng ban cấp trên không tồn tại.',
            'status.required' => 'Trạng thái là bắt buộc.',
            'status.boolean' => 'Trạng thái không hợp lệ.',
        ]);

        try {
            DB::beginTransaction();
            $data = [
                'name' => $request->input('name'),
                'parent_id' => $request->input('parent_id'),
                'status' => $request->input('status'),
                'description' => $request->input('description'),
            ];
            Department::create($data);
            DB::commit();
            return redirect()->route('admin.departments.index')->with('success', 'Tạo phòng ban mới thành công.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Đã có lỗi xảy ra khi tạo phòng ban: ' . $e->getMessage());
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
        $department = Department::findOrFail($id);
        $departmentList = Department::where('id', '!=', $id)->get();
        return view('admin.departments.edit', compact('department', 'departmentList'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:departments,id',
            'status' => 'required|boolean',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'Tên phòng ban là bắt buộc.',
            'name.max' => 'Tên phòng ban không được vượt quá 255 ký tự.',
            'parent_id.exists' => 'Phòng ban cấp trên không tồn tại.',
            'status.required' => 'Trạng thái là bắt buộc.',
            'status.boolean' => 'Trạng thái không hợp lệ.',
        ]);
        try {
            DB::beginTransaction();
            $department = Department::findOrFail($id);
            $department->name = $request->input('name');
            $department->parent_id = $request->input('parent_id');
            $department->status = $request->input('status');
            $department->description = $request->input('description');
            $department->save();
            DB::commit();
            return redirect()->route('admin.departments.index')->with('success', 'Cập nhật phòng ban thành công.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Đã có lỗi xảy ra khi cập nhật phòng ban: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            DB::beginTransaction();
            $department = Department::findOrFail($id);
            $department->delete();
            DB::commit();
            return redirect()->route('admin.departments.index')->with('success', 'Xóa phòng ban thành công.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Đã có lỗi xảy ra khi xóa phòng ban: ' . $e->getMessage());
        }
    }
}

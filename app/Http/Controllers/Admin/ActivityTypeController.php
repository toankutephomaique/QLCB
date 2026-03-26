<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PostType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ActivityTypeController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Auth::user()->role !== 'admin', 403);

        $query = PostType::where('loai_posttypes', 'hoat_dong');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $activityTypes = $query->orderBy('name')->paginate(10);

        return view('admin.activity_types.index', compact('activityTypes'));
    }

    public function create()
    {
        abort_if(Auth::user()->role !== 'admin', 403);
        return view('admin.activity_types.create');
    }

    public function store(Request $request)
    {
        abort_if(Auth::user()->role !== 'admin', 403);

        $request->validate([
            'name' => 'required|string|max:255|unique:post_types,name',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'Tên danh mục là bắt buộc.',
            'name.max' => 'Tên danh mục không được vượt quá 255 ký tự.',
            'name.unique' => 'Tên danh mục đã tồn tại.',
        ]);

        PostType::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'loai_posttypes' => 'hoat_dong',
        ]);

        return redirect()->route('admin.activity-types.index')
            ->with('success', 'Danh mục hoạt động đã được tạo thành công.');
    }

    public function show($id)
    {
        abort_if(Auth::user()->role !== 'admin', 403);

        $activityType = PostType::where('loai_posttypes', 'hoat_dong')->findOrFail($id);
        return view('admin.activity_types.show', compact('activityType'));
    }

    public function edit($id)
    {
        abort_if(Auth::user()->role !== 'admin', 403);

        $activityType = PostType::where('loai_posttypes', 'hoat_dong')->findOrFail($id);
        return view('admin.activity_types.edit', compact('activityType'));
    }

    public function update(Request $request, $id)
    {
        abort_if(Auth::user()->role !== 'admin', 403);

        $activityType = PostType::where('loai_posttypes', 'hoat_dong')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:post_types,name,' . $id,
            'description' => 'nullable|string',
        ], [
            'name.required' => 'Tên danh mục là bắt buộc.',
            'name.max' => 'Tên danh mục không được vượt quá 255 ký tự.',
            'name.unique' => 'Tên danh mục đã tồn tại.',
        ]);

        $activityType->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
        ]);

        return redirect()->route('admin.activity-types.index')
            ->with('success', 'Danh mục hoạt động đã được cập nhật thành công.');
    }

    public function destroy($id)
    {
        abort_if(Auth::user()->role !== 'admin', 403);

        $activityType = PostType::where('loai_posttypes', 'hoat_dong')->findOrFail($id);

        // Check if there are posts using this type
        if ($activityType->posts()->count() > 0) {
            return redirect()->back()
                ->withErrors(['error' => 'Không thể xóa danh mục này vì đang có bài viết sử dụng.']);
        }

        $activityType->delete();

        return redirect()->route('admin.activity-types.index')
            ->with('success', 'Danh mục hoạt động đã được xóa thành công.');
    }
}
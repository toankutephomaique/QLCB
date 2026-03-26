<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PostType;
use Illuminate\Support\Str;
use App\Models\Post;
use Illuminate\Support\Facades\DB;

class PostTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $postTypes = PostType::orderBy('updated_at', 'desc')->paginate(10);
        return view('admin.post_types.index', compact('postTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.post_types.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'nullable|string|max:255',
        ], [
            'name.required' => 'Tên loại bài viết là bắt buộc.',
            'description.max' => 'Mô tả không được vượt quá 255 ký tự.',
        ]);

        try {
            DB::beginTransaction();
            PostType::create([
                'name' => $request->input('name'),
                'slug' => Str::slug($request->input('name')),
                'description' => $request->input('description'),
            ]);

            DB::commit();

            return redirect()->route('admin.post-types.index')->with('success', 'Loại bài viết đã được tạo.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Đã xảy ra lỗi khi tạo loại bài viết: ' . $e->getMessage()])->withInput();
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
        $postType = PostType::findOrFail($id);
        return view('admin.post_types.edit', compact('postType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PostType $postType)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'nullable|string|max:255',
        ], [
            'name.required' => 'Tên loại bài viết là bắt buộc.',
            'description.max' => 'Mô tả không được vượt quá 255 ký tự.',
        ]);

        try {
            DB::beginTransaction();

            $postType->update([
                'name' => $request->input('name'),
                'slug' => Str::slug($request->input('name')),
                'description' => $request->input('description'),
            ]);

            DB::commit();

            return redirect()->route('admin.post-types.index')->with('success', 'Loại bài viết đã được cập nhật.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Đã xảy ra lỗi khi cập nhật loại bài viết: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PostType $postType)
    {
        try {
            DB::beginTransaction();

            $postType->delete();

            DB::commit();
            return redirect()->route('admin.post-types.index')->with('success', 'Loại bài viết đã bị xóa.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Đã xảy ra lỗi khi xóa loại bài viết: ' . $e->getMessage()]);
        }
    }
}

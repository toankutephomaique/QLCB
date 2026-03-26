<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Post;
use App\Models\PostType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

use App\Traits\HandlesFileStorage;

class ActivityController extends Controller
{
    use HandlesFileStorage;
    public function index(Request $request)
    {
        $activities = Activity::with('creator', 'post.postType')
            ->join('posts', 'activities.post_id', '=', 'posts.id')
            ->orderBy('ngay_to_chuc', 'desc')
            ->where('posts.loai_bai_viet', 'hoat_dong') // Chỉ lấy các hoạt động có loai_bai_viet là null
            ->paginate(10);
        // $activities = Post::where('loai_bai_viet', 'hoat_dong')
        //     ->orderBy('updated_at', 'desc')
        //     ->paginate(10);

        return view('admin.activities.index', compact('activities'));
    }

    public function create()
    {
        abort_if(Auth::user()->role !== 'admin', 403);
        $postTypes = PostType::where('loai_posttypes', 'hoat_dong')->get();
        return view('admin.activities.create', compact('postTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'post_type_id' => 'required|exists:post_types,id',
            'ngay_to_chuc' => 'required|date',
        ], [
            'title.required' => 'Tiêu đề là bắt buộc.',
            'content.required' => 'Nội dung là bắt buộc.',
            'post_type_id.required' => 'Loại hoạt động là bắt buộc.',
            'post_type_id.exists' => 'Loại hoạt động không tồn tại.',
            'ngay_to_chuc.required' => 'Ngày tổ chức là bắt buộc.',
            'ngay_to_chuc.date' => 'Ngày tổ chức không hợp lệ.',
        ]);

        try {
            DB::beginTransaction();

            // Lấy post type để kiểm tra
            $postType = PostType::find($request->post_type_id);
            if (!$postType || $postType->loai_posttypes !== 'hoat_dong') {
                throw new \Exception('Invalid post type for activity');
            }

            // Tạo post trước
            $post = Post::create([
                'title' => $request->title,
                'slug' => Str::slug($request->title),
                'content' => $request->content,
                'excerpt' => $request->excerpt,
                'thumbnail' => $this->cleanPath($request->thumbnail),
                'status' => 'published',
                'post_type_id' => $request->post_type_id,
                'loai_bai_viet' => 'hoat_dong', // Set theo loại bài viết chung cho hoạt động
                // 'loai_bai_viet' => $postType->slug, // Set theo slug của post_type (ví dụ: 'su_kien', 'hoi_nghi', ...)
                'created_by' => Auth::id() ?? 1,
            ]);

            // Map post_type slug to activity type
            // $activityTypeMap = [
            //     'hoi_nghi' => 'hoi_nghi',
            //     'thi_dua' => 'thi_dua',
            //     'tu_thien' => 'tu_thien',
            //     'xuat_quan' => 'xuat_quan',
            //     'huan_luyen' => 'huan_luyen',
            //     'su_kien' => 'khac',
            //     'hoi_thao' => 'khac',
            //     'hoat_dong' => 'khac',
            // ];

            $activityType = $activityTypeMap[$postType->slug] ?? 'khac';

            // Tạo activity liên kết với post
            Activity::create([
                'post_id' => $post->id,
                'ngay_to_chuc' => $request->ngay_to_chuc,
                'dia_diem' => $request->dia_diem,
                'loai_hoat_dong' => $activityType,
                'so_nguoi_tham_gia' => $request->so_nguoi_tham_gia,
                'thumbnail' => $this->cleanPath($request->thumbnail),
                'created_by' => Auth::id() ?? 1,
            ]);

            DB::commit();
            return redirect()->route('admin.activities.index')
                ->with('success', 'Hoạt động đã được tạo thành công.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withErrors(['error' => 'Đã xảy ra lỗi khi tạo hoạt động: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function show($postId)
    {
        $activity = Activity::with('creator', 'post.postType')->where('post_id', $postId)->firstOrFail();
        return view('admin.activities.show', compact('activity'));
    }

    public function edit($postId)
    {
        abort_if(Auth::user()->role !== 'admin', 403);
        $activity = Activity::with('post.postType')->where('post_id', $postId)->firstOrFail();
        $postTypes = PostType::where('loai_posttypes', 'hoat_dong')->get();
        return view('admin.activities.edit', compact('activity', 'postTypes'));
    }

    public function update(Request $request, $postId)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'post_type_id' => 'required|exists:post_types,id',
            'ngay_to_chuc' => 'required|date',
        ], [
            'title.required' => 'Tiêu đề là bắt buộc.',
            'content.required' => 'Nội dung là bắt buộc.',
            'post_type_id.required' => 'Loại hoạt động là bắt buộc.',
            'post_type_id.exists' => 'Loại hoạt động không tồn tại.',
            'ngay_to_chuc.required' => 'Ngày tổ chức là bắt buộc.',
            'ngay_to_chuc.date' => 'Ngày tổ chức không hợp lệ.',
        ]);

        try {
            DB::beginTransaction();

            $activity = Activity::where('post_id', $postId)->firstOrFail();
            $post = $activity->post;

            // Lấy post type để kiểm tra
            $postType = PostType::find($request->post_type_id);
            if (!$postType || $postType->loai_posttypes !== 'hoat_dong') {
                throw new \Exception('Invalid post type for activity');
            }

            // Cập nhật post
            $post->update([
                'title' => $request->title,
                'slug' => Str::slug($request->title),
                'content' => $request->content,
                'excerpt' => $request->excerpt,
                'thumbnail' => $this->cleanPath($request->thumbnail),
                'post_type_id' => $request->post_type_id,
                // 'loai_bai_viet' => $postType->slug, // Set theo slug của post_type
                'loai_bai_viet' => 'hoat_dong', // Set theo loại bài viết chung cho hoạt động
            ]);

            // Map post_type slug to activity type
            $activityTypeMap = [
                'hoi_nghi' => 'hoi_nghi',
                'thi_dua' => 'thi_dua',
                'tu_thien' => 'tu_thien',
                'xuat_quan' => 'xuat_quan',
                'huan_luyen' => 'huan_luyen',
                'su_kien' => 'khac',
                'hoi_thao' => 'khac',
                'hoat_dong' => 'khac',
            ];

            $activityType = $activityTypeMap[$postType->slug] ?? 'khac';

            // Cập nhật activity
            $activity->update([
                'ngay_to_chuc' => $request->ngay_to_chuc,
                'dia_diem' => $request->dia_diem,
                'loai_hoat_dong' => $activityType,
                'so_nguoi_tham_gia' => $request->so_nguoi_tham_gia,
                'thumbnail' => $this->cleanPath($request->thumbnail),
            ]);

            DB::commit();
            return redirect()->route('admin.activities.index')
                ->with('success', 'Hoạt động đã được cập nhật thành công.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withErrors(['error' => 'Đã xảy ra lỗi khi cập nhật hoạt động: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function destroy($postId)
    {
        $activity = Activity::where('post_id', $postId)->firstOrFail();
        $post = $activity->post;

        try {
            DB::beginTransaction();

            // Xóa post trước, activity sẽ tự động bị xóa do cascade delete
            // (activities.post_id có foreign key constraint với onDelete('cascade'))
            if ($post) {
                $post->delete();
            } else {
                // Nếu không tìm thấy post, xóa activity trực tiếp
                $activity->delete();
            }

            DB::commit();

            return redirect()->route('admin.activities.index')
                ->with('success', 'Hoạt động đã được xóa thành công.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withErrors(['error' => 'Đã xảy ra lỗi khi xóa hoạt động: ' . $e->getMessage()]);
        }
    }
}

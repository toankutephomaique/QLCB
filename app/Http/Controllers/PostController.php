<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Models\PostType;
use App\Models\User;
use Illuminate\Support\Facades\DB;

use App\Traits\HandlesFileStorage;

class PostController extends Controller
{
    use HandlesFileStorage;

    public function userIndex(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Check login (Guests are allowed to view)
        // if (!$user) {
        //     return redirect()->route('login');
        // }

        // if ($user->isAdmin()) {
        //     // Admin sees all posts
        //     $posts = Post::with('postType', 'author')->orderBy('updated_at', 'desc')->paginate(10);
        //     return view('admin.posts.index', compact('posts'));
        // } else {
        // User sees only published posts with wireframe layout
        $query = Post::with('postType', 'author')
            ->where('loai_bai_viet', null)
            ->where('status', 'published');

        // Apply filters
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('post_type')) {
            // Filter by specific post type when selected
            $query->whereHas('postType', function ($q) use ($request) {
                $q->where('slug', $request->post_type);
            });
        } else {
            // Default: show both tin_tuc and bai_viet when no filter selected
            $query->whereHas('postType', function ($q) {
                $q->whereIn('slug', ['tin_tuc', 'bai_viet']);
            });
        }

        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->year);
        }

        $posts = $query->orderBy('updated_at', 'desc')->paginate(12);

        // Get all post types for filter
        $postTypes = PostType::all();

        return view('user.posts.index', compact('posts', 'postTypes'));
        // }
    }

    // READ – danh sách bài viết
    public function index(Request $request)
    {

        abort_if(Auth::user()->role !== 'admin', 403);

        $query = Post::with('postType', 'author');

        // Apply filters
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('post_type')) {
            // Filter by specific post type when selected
            $query->whereHas('postType', function ($q) use ($request) {
                $q->where('slug', $request->post_type);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->year);
        }

        $posts = $query->where('loai_bai_viet', null)->orderBy('updated_at', 'desc')->paginate(10);

        // Get all post types for filter
        $postTypes = PostType::all();

        return view('admin.posts.index', compact('posts', 'postTypes'));
    }

    // CREATE – admin
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'loai_bai_viet' => 'nullable|string|max:255',
            'post_type_id' => 'required|exists:post_types,id',
            'status' => 'required|in:draft,published',
        ], [
            'title.required' => 'Tiêu đề là bắt buộc.',
            'title.max' => 'Tiêu đề không được vượt quá 255 ký tự.',
            'loai_bai_viet.max' => 'Loại bài viết không được vượt quá 255 ký tự.',
            'post_type_id.required' => 'Loại bài viết là bắt buộc.',
            'post_type_id.exists' => 'Loại bài viết không tồn tại.',
            'status.required' => 'Trạng thái bài viết là bắt buộc.',
            'status.in' => 'Trạng thái bài viết không hợp lệ. Chỉ chấp nhận "draft" hoặc "published".',
        ]);
        try {
            DB::beginTransaction();

            // Kiểm tra post_type để set loai_bai_viet
            $postType = PostType::find($request->post_type_id);
            // Nếu post_type có loai_posttypes = 'hoat_dong', set loai_bai_viet = slug của post_type
            // if ($postType && $postType->loai_posttypes === 'hoat_dong') {
            //     $loaiBaiViet = $postType->slug; // Ví dụ: 'su_kien', 'hoi_nghi', 'hoat_dong', ...
            // } else {
            //     $loaiBaiViet = $request->input('loai_bai_viet');
            // }

            $thumbnail = $this->cleanPath($request->input('thumbnail'));
            if (empty($thumbnail)) {
                $thumbnail = 'images/logo.png';
            }
            $post = Post::create([
                'title' => $request->input('title'),
                'slug' => Str::slug($request->input('title')),
                'content' => $request->input('content'),
                'excerpt' => $request->input('excerpt'),
                'thumbnail' => $thumbnail,
                'loai_bai_viet' => null,
                'status' => $request->input('status'),
                'post_type_id' => $request->post_type_id,
                'created_by' => Auth::id(),
            ]);

            // Tạo activity nếu post_type có loai_posttypes = 'hoat_dong'
            // if ($postType && $postType->loai_posttypes === 'hoat_dong') {
            //     Activity::create([
            //         'post_id' => $post->id,
            //         'ngay_to_chuc' => $request->input('ngay_to_chuc'),
            //         'dia_diem' => $request->input('dia_diem'),
            //         'loai_hoat_dong' => $postType->slug, // Sử dụng slug của post_type làm loai_hoat_dong
            //         'so_nguoi_tham_gia' => $request->input('so_nguoi_tham_gia'),
            //         'thumbnail' => $this->cleanPath($request->input('thumbnail')),
            //         'created_by' => Auth::id(),
            //     ]);
            // }

            DB::commit();
            return redirect()->route('admin.posts.index')
                ->with('success', 'Bài viết đã được tạo.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Đã xảy ra lỗi khi tạo bài viết: ' . $e->getMessage()])->withInput();
        }
    }

    // READ – chi tiết bài viết
    public function show($slug)
    {
        $post = Post::with('activity', 'postType')->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Nếu admin thì xem admin view, user thì xem user view
        // if ($user && $user->isAdmin()) {
        return view('admin.posts.show', compact('post'));
        // } else {
        //     return view('user.posts.show', compact('post'));
        // }
    }

    //EDIT – admin
    public function edit($id)
    {
        abort_if(Auth::user()->role !== 'admin', 403);

        $post = Post::findOrFail($id);
        // $postTypes = PostType::all();
        $postTypes = PostType::where('loai_posttypes', null)->get();
        return view('admin.posts.edit', compact('post', 'postTypes'));
    }

    // UPDATE – admin
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        $request->validate([
            'title' => 'required|string|max:255',
            'loai_bai_viet' => 'nullable|string|max:255',
            'post_type_id' => 'required|exists:post_types,id',
            'status' => 'required|in:draft,published',
            'ngay_to_chuc' => 'nullable|date',
            'dia_diem' => 'nullable|string|max:255',
            'so_nguoi_tham_gia' => 'nullable|integer|min:1',
        ], [
            'title.required' => 'Tiêu đề là bắt buộc.',
            'title.max' => 'Tiêu đề không được vượt quá 255 ký tự.',
            'loai_bai_viet.max' => 'Loại bài viết không được vượt quá 255 ký tự.',
            'post_type_id.required' => 'Loại bài viết là bắt buộc.',
            'post_type_id.exists' => 'Loại bài viết không tồn tại.',
            'status.required' => 'Trạng thái bài viết là bắt buộc.',
            'status.in' => 'Trạng thái bài viết không hợp lệ. Chỉ chấp nhận "draft" hoặc "published".',
            'ngay_to_chuc.date' => 'Ngày tổ chức không hợp lệ.',
            'dia_diem.max' => 'Địa điểm không được vượt quá 255 ký tự.',
            'so_nguoi_tham_gia.integer' => 'Số người tham gia phải là số nguyên.',
            'so_nguoi_tham_gia.min' => 'Số người tham gia phải lớn hơn 0.',
        ]);
        try {
            DB::beginTransaction();

            $oldPostTypeId = $post->post_type_id;
            $newPostTypeId = $request->input('post_type_id') ?? $post->post_type_id;

            // Xử lý activity
            $newPostType = PostType::find($newPostTypeId);
            $oldPostType = PostType::find($oldPostTypeId);

            // Tự động set loai_bai_viet dựa trên post_type
            // Nếu post_type mới có loai_posttypes = 'hoat_dong', set loai_bai_viet = slug của post_type
            if ($newPostType && $newPostType->loai_posttypes === 'hoat_dong') {
                $loaiBaiViet = $newPostType->slug; // Ví dụ: 'su_kien', 'hoi_nghi', 'hoat_dong', ...
            } else {
                // Nếu không phải hoạt động, dùng giá trị từ input hoặc giữ nguyên giá trị cũ
                $loaiBaiViet = $request->input('loai_bai_viet') ?? $post->loai_bai_viet;
            }

            $post->update([
                'title' => $request->input('title') ?? $post->title,
                'slug' => Str::slug($request->input('title') ?? $post->title),
                'content' => $request->input('content') ?? $post->content,
                'excerpt' => $request->input('excerpt') ?? $post->excerpt,
                'thumbnail' => $this->cleanPath($request->input('thumbnail')) ?? $post->thumbnail,
                // 'loai_bai_viet' => $loaiBaiViet,
                'loai_bai_viet' => null,
                'status' => $request->input('status') ?? $post->status,
                'post_type_id' => $newPostTypeId,
            ]);

            // Nếu post_type cũ có loai_posttypes = 'hoat_dong' nhưng mới không có, xóa activity
            if (
                $oldPostType && $oldPostType->loai_posttypes === 'hoat_dong' &&
                (!$newPostType || $newPostType->loai_posttypes !== 'hoat_dong')
            ) {
                $post->activity()->delete();
            }
            // Nếu post_type mới có loai_posttypes = 'hoat_dong', tạo hoặc cập nhật activity
            elseif ($newPostType && $newPostType->loai_posttypes === 'hoat_dong') {
                $activityData = [
                    'post_id' => $post->id,
                    'ngay_to_chuc' => $request->input('ngay_to_chuc'),
                    'dia_diem' => $request->input('dia_diem'),
                    'loai_hoat_dong' => $newPostType->slug,
                    'so_nguoi_tham_gia' => $request->input('so_nguoi_tham_gia'),
                    'thumbnail' => $this->cleanPath($request->input('thumbnail')),
                    'created_by' => Auth::id(),
                ];

                Activity::updateOrCreate(
                    ['post_id' => $post->id],
                    $activityData
                );
            }

            DB::commit();

            return redirect()->route('admin.posts.index')
                ->with('success', 'Bài viết đã được cập nhật.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Đã xảy ra lỗi khi cập nhật bài viết: ' . $e->getMessage()])->withInput();
        }
    }

    public function create()
    {
        $postTypes = PostType::where('loai_posttypes', null)->get();
        return view('admin.posts.create', compact('postTypes'));
    }

    // ACTIVITIES – danh sách hoạt động cho user
    public function activities(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Check login (Guests are allowed to view)
        // if (!$user) {
        //     return redirect()->route('login');
        // }

        // Get posts that have post_type with loai_posttypes = 'hoat_dong'
        $query = Post::with('postType', 'author')
            ->where('status', 'published')
            ->whereHas('postType', function ($q) {
                $q->where('loai_posttypes', 'hoat_dong');
            });

        // Apply filters
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('post_type')) {
            // Filter by specific post type when selected
            $query->whereHas('postType', function ($q) use ($request) {
                $q->where('slug', $request->post_type);
            });
        }

        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->year);
        }

        $posts = $query->orderBy('updated_at', 'desc')->paginate(12);

        // Get all post types for filter (only those with loai_posttypes = 'hoat_dong')
        $postTypes = PostType::where('loai_posttypes', 'hoat_dong')->get();

        return view('user.posts.activities', compact('posts', 'postTypes'));
    }

    // DELETE – admin
    public function destroy($id)
    {

        $post = Post::findOrFail($id);
        try {
            DB::beginTransaction();
            $post->delete();
            DB::commit();
            return redirect()->route('admin.posts.index')->with('success', 'Bài viết đã bị xóa.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Đã xảy ra lỗi khi xóa bài viết: ' . $e->getMessage()]);
        }
    }
}

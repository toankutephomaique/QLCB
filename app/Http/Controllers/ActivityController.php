<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityController extends Controller
{
    /**
     * Display a listing of activities for users.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Check login (Guests are allowed to view)
        // if (!$user) {
        //     return redirect()->route('login');
        // }

        // Get posts that have post_type with loai_posttypes = 'hoat_dong'
        $query = \App\Models\Post::with('postType', 'author', 'activity')
            ->where('status', 'published')
            ->whereHas('postType', function ($q) {
                $q->where('loai_posttypes', 'hoat_dong');
            });

        // Apply filters
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                ->orWhere('content', 'like', '%' . $request->search . '%')
                ->orWhere('excerpt', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('post_type')) {
            // Filter by specific post type when selected
            $query->whereHas('postType', function ($q) use ($request) {
                $q->where('slug', $request->post_type);
            });
        }

        if ($request->filled('year')) {
            $query->whereHas('activity', function ($q) use ($request) {
                $q->whereYear('ngay_to_chuc', $request->year);
            });
        }

        $posts = $query->orderBy('created_at', 'desc')->paginate(12);

        // Get all post types for filter (only those with loai_posttypes = 'hoat_dong')
        $postTypes = \App\Models\PostType::where('loai_posttypes', 'hoat_dong')->get();

        $years = \App\Models\Activity::selectRaw('YEAR(ngay_to_chuc) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        return view('user.posts.activities', compact('posts', 'postTypes', 'years'));
    }

    /**
     * Display the specified activity.
     */
    public function show($slug)
    {
        $post = \App\Models\Post::with('activity', 'postType', 'author')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->whereHas('postType', function ($q) {
                $q->where('loai_posttypes', 'hoat_dong');
            })
            ->firstOrFail();

        // Không cần kiểm tra activity nữa, vì post có postType với loai_posttypes = 'hoat_dong' 
        // là đủ để xác định đây là hoạt động
        return view('user.posts.show', compact('post'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\PhotoAlbum;
use Illuminate\Http\Request;

use App\Traits\HandlesFileStorage;

class PhotoAlbumController extends Controller
{
    use HandlesFileStorage;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = PhotoAlbum::query();

        // Filter by Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('tieu_de', 'like', "%{$search}%")
                    ->orWhere('mo_ta', 'like', "%{$search}%");
            });
        }

        // Filter by Year
        if ($request->filled('year')) {
            $query->whereYear('time', $request->year);
        }

        // Get available years for filter
        $years = PhotoAlbum::selectRaw('YEAR(time) as year')
            ->whereNotNull('time')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        $albums = $query->orderByRaw('time DESC, created_at DESC')->paginate(12);

        return view('admin.photo-albums.index', compact('albums', 'years'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.photo-albums.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tieu_de' => 'required|string|max:255',
            'mo_ta' => 'nullable|string',
            'danh_sach_anh' => 'nullable|string',
            'time' => 'nullable|date',
        ]);

        // Parse JSON array của ảnh
        $images = [];
        if ($validated['danh_sach_anh']) {
            $images = json_decode($validated['danh_sach_anh'], true);
            if (!is_array($images)) {
                $images = [];
            }
        }

        // Clean paths for each image
        $images = array_map(function ($path) {
            return $this->cleanPath($path);
        }, $images);

        $validated['danh_sach_anh'] = $images;
        $validated['created_by'] = auth()->id();

        PhotoAlbum::create($validated);

        return redirect()->route('admin.photo-albums.index')
            ->with('success', 'Tạo thư viện ảnh thành công!');
    }

    /**
     * Display the specified resource.
     */
    public function show(PhotoAlbum $photoAlbum)
    {
        return view('admin.photo-albums.show', compact('photoAlbum'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PhotoAlbum $photoAlbum)
    {
        return view('admin.photo-albums.edit', compact('photoAlbum'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PhotoAlbum $photoAlbum)
    {
        $validated = $request->validate([
            'tieu_de' => 'required|string|max:255',
            'mo_ta' => 'nullable|string',
            'danh_sach_anh' => 'nullable|string',
            'time' => 'nullable|date',
        ]);

        // Parse JSON array của ảnh
        $images = [];
        if ($validated['danh_sach_anh']) {
            $images = json_decode($validated['danh_sach_anh'], true);
            if (!is_array($images)) {
                $images = [];
            }
        }

        // Clean paths for each image
        $images = array_map(function ($path) {
            return $this->cleanPath($path);
        }, $images);

        $validated['danh_sach_anh'] = $images;
        $photoAlbum->update($validated);

        return redirect()->route('admin.photo-albums.index')
            ->with('success', 'Cập nhật thư viện ảnh thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PhotoAlbum $photoAlbum)
    {
        $photoAlbum->delete();
        return redirect()->route('admin.photo-albums.index')
            ->with('success', 'Xóa thư viện ảnh thành công!');
    }
}

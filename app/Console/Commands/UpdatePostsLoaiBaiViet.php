<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Post;
use App\Models\PostType;
use Illuminate\Support\Facades\DB;

class UpdatePostsLoaiBaiViet extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'posts:update-loai-bai-viet';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update loai_bai_viet for all posts with activity post types';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking posts with activity post types...');
        
        // Lấy tất cả post types có loai_posttypes = 'hoat_dong'
        $activityPostTypes = PostType::where('loai_posttypes', 'hoat_dong')->get();
        
        if ($activityPostTypes->isEmpty()) {
            $this->warn('No post types found with loai_posttypes = "hoat_dong"');
            return;
        }
        
        $this->info('Found ' . $activityPostTypes->count() . ' activity post types:');
        foreach ($activityPostTypes as $type) {
            $this->line('  - ' . $type->name . ' (ID: ' . $type->id . ', slug: ' . $type->slug . ')');
        }
        
        // Update từng post dựa trên slug của post_type
        $postTypeIds = $activityPostTypes->pluck('id')->toArray();
        $allPosts = Post::whereIn('post_type_id', $postTypeIds)->with('postType')->get();
        
        $updated = 0;
        foreach ($allPosts as $post) {
            if ($post->postType && $post->loai_bai_viet !== $post->postType->slug) {
                $post->loai_bai_viet = $post->postType->slug;
                $post->save();
                $updated++;
            }
        }
        
        $this->info('Updated ' . $updated . ' posts');
        
        // Verify
        $allActivityPosts = Post::whereIn('post_type_id', $postTypeIds)->count();
        $postsWithCorrectValue = 0;
        $postsWithNull = 0;
        
        foreach ($allPosts as $post) {
            if ($post->postType) {
                if ($post->loai_bai_viet === $post->postType->slug) {
                    $postsWithCorrectValue++;
                }
            }
            if (is_null($post->loai_bai_viet)) {
                $postsWithNull++;
            }
        }
        
        $this->info('Total activity posts: ' . $allActivityPosts);
        $this->info('Posts with correct loai_bai_viet (matching slug): ' . $postsWithCorrectValue);
        $this->info('Posts with loai_bai_viet = null: ' . $postsWithNull);
        
        // Hiển thị chi tiết các posts
        if ($postsWithNull > 0) {
            $this->warn('Posts with null loai_bai_viet:');
            $nullPosts = Post::whereIn('post_type_id', $postTypeIds)
                ->whereNull('loai_bai_viet')
                ->with('postType')
                ->get();
            foreach ($nullPosts as $post) {
                $this->line('  - ID: ' . $post->id . ', Title: ' . $post->title . ', Post Type: ' . ($post->postType ? $post->postType->name : 'N/A'));
            }
        }
    }
}

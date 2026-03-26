<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;

trait HandlesFileStorage
{
    /**
     * Clean the path to store only the relative path in storage.
     * Strips full URLs and 'storage/' prefix.
     */
    public function cleanPath($path)
    {
        if (empty($path)) {
            return null;
        }

        // Handle full URLs
        if (filter_var($path, FILTER_VALIDATE_URL)) {
            $path = parse_url($path, PHP_URL_PATH);
        }

        // Normalize path and remove leading /
        $path = ltrim($path, '/');

        // Remove 'storage/' prefix if it exists
        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, 8);
        }

        return $path;
    }

    /**
     * Get the full URL for a given relative path.
     */
    public function getFileUrl($path)
    {
        if (empty($path)) {
            return null;
        }

        // If it's already a full URL, return as is (for safety during migration)
        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }

        return Storage::url($path);
    }
}

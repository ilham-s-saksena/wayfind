<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Handles Landing Page image uploads on the public disk.
 * Stores web-relative paths (e.g. /storage/landing/foo.jpg) so the existing
 * Vue components can render them without knowing the application host.
 */
class LandingImage
{
    public const DIRECTORY = 'landing';

    public const PUBLIC_PREFIX = '/storage/';

    /**
     * Store an uploaded image and return its public path. Deletes the previous file
     * when it lives on the managed disk, preventing orphaned uploads.
     */
    public function replace(?UploadedFile $file, ?string $currentPath): ?string
    {
        if (! $file) {
            return $currentPath;
        }

        $path = $file->store(self::DIRECTORY, 'public');
        $this->delete($currentPath);

        return self::PUBLIC_PREFIX.$path;
    }

    /**
     * Resolve the stored path from a request carrying either a new upload or an
     * explicit removal flag set by the admin image field.
     */
    public function resolve(?UploadedFile $file, ?string $currentPath, bool $remove): ?string
    {
        if ($file) {
            return $this->replace($file, $currentPath);
        }

        if ($remove) {
            $this->delete($currentPath);

            return null;
        }

        return $currentPath;
    }

    /**
     * Remove a previously managed file. Paths pointing at bundled /images assets
     * (the original seed content) are left untouched.
     */
    public function delete(?string $path): void
    {
        $relative = $this->relativePath($path);

        if ($relative !== null && Storage::disk('public')->exists($relative)) {
            Storage::disk('public')->delete($relative);
        }
    }

    protected function relativePath(?string $path): ?string
    {
        if (! $path || ! str_starts_with($path, self::PUBLIC_PREFIX)) {
            return null;
        }

        return ltrim(substr($path, strlen(self::PUBLIC_PREFIX)), '/');
    }
}

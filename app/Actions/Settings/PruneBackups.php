<?php

namespace App\Actions\Settings;

use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * Deletes backup files older than the configured retention window so the
 * backup folder doesn't grow forever. Called after every successful
 * RunBackup and from the scheduler tick. Returns the number of files
 * removed.
 */
class PruneBackups
{
    public function __invoke(): int
    {
        $settings = app_backup();
        $disk     = Storage::disk(array_key_exists($settings['target_disk'], config('filesystems.disks', [])) ? $settings['target_disk'] : 'local');
        $cutoff   = Carbon::now()->subDays(max(1, (int) $settings['retention_days']))->timestamp;

        $deleted = 0;
        foreach ($disk->files('backups') as $file) {
            if (! str_ends_with($file, '.zip')) {
                continue;
            }
            if ($disk->lastModified($file) < $cutoff) {
                $disk->delete($file);
                $deleted++;
            }
        }
        return $deleted;
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use App\Models\Item;

class MediaCleanup extends Command
{
    protected $signature = 'media:cleanup {--dry-run : Show actions without deleting}';
    protected $description = 'Cleanup unreferenced item images under storage/app/public/items and report duplicates';

    public function handle(): int
    {
        $this->info('Starting media cleanup...');
        $dryRun = (bool) $this->option('dry-run');

        $disk = Storage::disk('public');
        $dir = 'items';
        if (! $disk->exists($dir)) {
            $this->info("Directory '$dir' does not exist on public disk. Nothing to do.");
            return self::SUCCESS;
        }

        $referenced = collect(Item::pluck('image_path'))
            ->filter()
            ->map(function($p){ return ltrim($p, '/'); })
            ->values();

        $files = collect($disk->allFiles($dir));
        $unreferenced = $files->reject(function($f) use ($referenced) {
            return $referenced->contains($f);
        })->values();

        $this->info('Total files: '.$files->count());
        $this->info('Referenced files: '.$referenced->count());
        $this->info('Unreferenced files to delete: '.$unreferenced->count());

        if ($unreferenced->isNotEmpty()) {
            foreach ($unreferenced as $file) {
                $this->line(($dryRun ? '[DRY] ' : '').'Deleting unreferenced: '.$file);
                if (! $dryRun) {
                    $disk->delete($file);
                }
            }
        }

        // Duplicate report among referenced files based on hash
        $this->info('Scanning referenced files for duplicates (by hash)...');
        $hashMap = [];
        foreach ($referenced as $file) {
            if ($disk->exists($file)) {
                $contents = $disk->get($file);
                $hash = sha1($contents);
                $hashMap[$hash] = $hashMap[$hash] ?? [];
                $hashMap[$hash][] = $file;
            }
        }
        $duplicates = collect($hashMap)->filter(function($paths){ return count($paths) > 1; });
        if ($duplicates->isEmpty()) {
            $this->info('No duplicate referenced files found.');
        } else {
            $this->warn('Duplicate referenced files detected:');
            foreach ($duplicates as $hash => $paths) {
                $this->line('Hash '.$hash.' ->');
                foreach ($paths as $p) {
                    $this->line('  - '.$p);
                }
            }
            $this->line('Tip: You can consolidate duplicates manually by updating items to reference a single canonical file, then re-run cleanup to remove any unreferenced copies.');
        }

        $this->info('Media cleanup completed.');
        return self::SUCCESS;
    }
}

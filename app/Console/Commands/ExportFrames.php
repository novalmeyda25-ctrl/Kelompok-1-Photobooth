<?php

namespace App\Console\Commands;

use App\Models\Frame;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ExportFrames extends Command
{
    protected $signature = 'frames:export';

    protected $description = 'Ekspor frame dari database (data + gambar) ke database/seeders/data agar bisa di-commit ke Git';

    public function handle(): int
    {
        $dir    = database_path('seeders/data');
        $imgDir = $dir . '/frame-images';

        File::ensureDirectoryExists($imgDir);

        $rows = Frame::orderBy('id')->get()->map(function (Frame $frame) use ($imgDir) {
            $file   = basename($frame->image_path);
            $source = Storage::disk('public')->path($frame->image_path);

            if (is_file($source)) {
                File::copy($source, $imgDir . '/' . $file);
            } else {
                $this->warn("Gambar tidak ditemukan untuk frame \"{$frame->name}\" ({$frame->image_path})");
            }

            return [
                'name'      => $frame->name,
                'image'     => $file,
                'is_active' => (bool) $frame->is_active,
                'layer'     => $frame->layer ?: 'over',
                'width'     => $frame->width,
                'height'    => $frame->height,
                'slots'     => $frame->slots,
            ];
        })->values()->all();

        File::put(
            $dir . '/frames.json',
            json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );

        $this->info(count($rows) . ' frame diekspor ke database/seeders/data/');
        $this->line('Selanjutnya: git add database/seeders/data, lalu commit dan push.');

        return self::SUCCESS;
    }
}
<?php

namespace Database\Seeders;

use App\Models\Frame;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class FrameSeeder extends Seeder
{
    /**
     * Mengimpor frame dari database/seeders/data/frames.json
     * (dibuat oleh: php artisan frames:export).
     * Gambar disalin ke storage/app/public/frames/.
     * Aman dijalankan berulang kali.
     */
    public function run(): void
    {
        $dir  = database_path('seeders/data');
        $json = $dir . '/frames.json';

        if (!is_file($json)) {
            $this->command?->warn('frames.json tidak ditemukan. Jalankan "php artisan frames:export" di komputer yang punya data frame.');
            return;
        }

        $rows = json_decode(file_get_contents($json), true) ?: [];

        foreach ($rows as $row) {
            $source = $dir . '/frame-images/' . $row['image'];

            if (!is_file($source)) {
                $this->command?->warn("Gambar {$row['image']} tidak ditemukan, frame \"{$row['name']}\" dilewati.");
                continue;
            }

            $path = 'frames/' . $row['image'];

            if (!Storage::disk('public')->exists($path)) {
                Storage::disk('public')->put($path, file_get_contents($source));
            }

            Frame::updateOrCreate(
                ['image_path' => $path],
                [
                    'frame_category_id' => null,
                    'name'              => $row['name'],
                    'is_active'         => $row['is_active'] ?? true,
                    'layer'             => $row['layer'] ?? 'over',
                    'width'             => $row['width'] ?? null,
                    'height'            => $row['height'] ?? null,
                    'slots'             => $row['slots'] ?? null,
                ]
            );

            $this->command?->info("Frame \"{$row['name']}\" diimpor.");
        }
    }
}
<?php

namespace App\Support;

use App\Models\Frame;

/**
 * Mengubah frame di database menjadi format template yang dibaca wb-templates.js
 * (window.WB_TEMPLATES). Dipakai oleh halaman home dan studio.
 */
class FrameTemplates
{
    public static function all(): array
    {
        return Frame::where('is_active', true)
            ->whereNotNull('slots')
            ->whereNotNull('width')
            ->whereNotNull('height')
            ->orderBy('id')
            ->get()
            ->map(function (Frame $frame) {
                $w = (int) $frame->width;
                $h = (int) $frame->height;

                // Database menyimpan posisi dalam persen, JS membutuhkan piksel asli gambar.
                $slots = collect($frame->slots ?? [])->map(fn ($s) => [
                    'x' => round(($s['x'] ?? 0) / 100 * $w, 1),
                    'y' => round(($s['y'] ?? 0) / 100 * $h, 1),
                    'w' => round(($s['w'] ?? 0) / 100 * $w, 1),
                    'h' => round(($s['h'] ?? 0) / 100 * $h, 1),
                ])->values()->all();

                return [
                    'id'      => 'frame-' . $frame->id,
                    'name'    => $frame->name,
                    'tagline' => count($slots) . ' foto',
                    'image'   => asset('storage/' . ltrim($frame->image_path, '/')),
                    'width'   => $w,
                    'height'  => $h,
                    'layer'   => $frame->layer ?: 'over',
                    'slots'   => $slots,
                ];
            })
            ->filter(fn ($t) => count($t['slots']) > 0)
            ->values()
            ->all();
    }

    /** Daftar ID template yang valid (dipakai untuk validasi di route). */
    public static function ids(): array
    {
        return array_column(self::all(), 'id');
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Frame;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FrameController extends Controller
{
    private const MAX_SLOTS = 6;

    public function index()
    {
        $frames = Frame::latest()->get();

        return view('admin.frames.index', compact('frames'));
    }

    public function create()
    {
        return view('admin.frames.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'image'      => 'required|image|mimes:jpg,jpeg,png,webp|max:20480',
            'is_active'  => 'required|in:0,1',
            'layer'      => 'required|in:over,under',
            'slot_count' => 'required|integer|min:1|max:' . self::MAX_SLOTS,
        ]);

        $file = $request->file('image');
        $size = @getimagesize($file->getRealPath());

        $imagePath = $file->store('frames', 'public');

        $frame = Frame::create([
            'frame_category_id' => null,
            'name'              => $request->name,
            'image_path'        => $imagePath,
            'is_active'         => $request->is_active,
            'layer'             => $request->layer,
            'width'             => $size[0] ?? null,
            'height'            => $size[1] ?? null,
            // Posisi awal tersusun otomatis, bisa diatur ulang di halaman edit
            'slots'             => $this->autoSlots((int) $request->slot_count),
        ]);

        return redirect()
            ->route('admin.frames.edit', $frame)
            ->with('success', 'Frame berhasil ditambahkan! Sekarang atur posisi area foto, lalu klik Simpan Perubahan.');
    }

    public function edit(Frame $frame)
    {
        $slots = $frame->slots ?: $this->autoSlots(4);

        return view('admin.frames.edit', compact('frame', 'slots'));
    }

    public function update(Request $request, Frame $frame)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'image'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
            'is_active' => 'required|in:0,1',
            'layer'     => 'required|in:over,under',
            'slots'     => 'required|json',
        ]);

        $slots = $this->parseSlots($request->slots);

        if (!$slots) {
            return back()
                ->withInput()
                ->withErrors(['slots' => 'Posisi foto tidak valid. Gunakan 1 sampai ' . self::MAX_SLOTS . ' area foto.']);
        }

        $data = [
            'name'      => $request->name,
            'is_active' => $request->is_active,
            'layer'     => $request->layer,
            'slots'     => $slots,
        ];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $size = @getimagesize($file->getRealPath());

            if ($frame->image_path) {
                Storage::disk('public')->delete($frame->image_path);
            }

            $data['image_path'] = $file->store('frames', 'public');
            $data['width']      = $size[0] ?? null;
            $data['height']     = $size[1] ?? null;
        } elseif (!$frame->width || !$frame->height) {
            // Frame lama (dibuat sebelum kolom ukuran ada): hitung dari file yang sudah tersimpan
            $full = Storage::disk('public')->path($frame->image_path);

            if (is_file($full) && ($size = @getimagesize($full))) {
                $data['width']  = $size[0];
                $data['height'] = $size[1];
            }
        }

        $frame->update($data);

        return redirect()
            ->route('admin.frames.index')
            ->with('success', 'Frame berhasil diperbarui!');
    }

    public function destroy(Frame $frame)
    {
        if ($frame->image_path) {
            Storage::disk('public')->delete($frame->image_path);
        }

        $frame->delete();

        return redirect()
            ->route('admin.frames.index')
            ->with('success', 'Frame berhasil dihapus!');
    }

    // ------------------------------------------------------------------

    /** Susun N area foto secara vertikal (dalam persen dari ukuran gambar). */
    private function autoSlots(int $count): array
    {
        $count = max(1, min(self::MAX_SLOTS, $count));

        $marginX = 8;
        $top     = 6;
        $bottom  = 12;
        $gap     = 2;

        $height = (100 - $top - $bottom - $gap * ($count - 1)) / $count;
        $slots  = [];

        for ($i = 0; $i < $count; $i++) {
            $slots[] = [
                'x' => $marginX,
                'y' => round($top + $i * ($height + $gap), 2),
                'w' => 100 - 2 * $marginX,
                'h' => round($height, 2),
            ];
        }

        return $slots;
    }

    /** Validasi dan rapikan JSON slots dari editor admin. */
    private function parseSlots(?string $json): ?array
    {
        $data = json_decode($json ?? '', true);

        if (!is_array($data) || count($data) < 1 || count($data) > self::MAX_SLOTS) {
            return null;
        }

        $out = [];

        foreach ($data as $slot) {
            if (!is_array($slot)) {
                return null;
            }

            foreach (['x', 'y', 'w', 'h'] as $key) {
                if (!isset($slot[$key]) || !is_numeric($slot[$key])) {
                    return null;
                }
            }

            $x = max(0, min(99, (float) $slot['x']));
            $y = max(0, min(99, (float) $slot['y']));
            $w = max(1, min(100 - $x, (float) $slot['w']));
            $h = max(1, min(100 - $y, (float) $slot['h']));

            $out[] = [
                'x' => round($x, 2),
                'y' => round($y, 2),
                'w' => round($w, 2),
                'h' => round($h, 2),
            ];
        }

        return $out;
    }
}
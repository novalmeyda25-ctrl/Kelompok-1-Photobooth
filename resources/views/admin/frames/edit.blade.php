@extends('admin.layouts.app')

@section('title', 'Edit Template - WhimsyBooth')
@section('page-title', 'Edit Template')
@section('page-subtitle', 'Atur informasi, posisi, dan ukuran area foto.')

@push('styles')
<style>
    .edit-container {
        max-width: 950px;
        margin: auto;
    }

    .form-card {
        background: white;
        padding: 30px;
        border-radius: 16px;
        border: 1px solid #eee5df;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-group label {
        display: block;
        margin-bottom: 10px;
        font-weight: bold;
        color: #765b83;
    }

    input[type="text"], input[type="file"], select {
        width: 100%;
        padding: 12px;
        border: 1px solid #e5dcd5;
        border-radius: 9px;
        background: white;
        color: #39332f;
        box-sizing: border-box;
    }

    input:focus, select:focus {
        outline: none;
        border-color: #a78bc0;
        box-shadow: 0 0 0 3px rgba(167, 139, 192, 0.12);
    }

    .alert {
        background: #e4f3e6;
        color: #496b4b;
        padding: 15px;
        border-radius: 9px;
        margin-bottom: 20px;
    }

    .editor {
        margin: 30px 0;
        padding: 22px;
        background: #fbf9fc;
        border: 1px solid #eee5f2;
        border-radius: 14px;
    }

    .editor h3 {
        color: #765b83;
        margin-bottom: 10px;
    }

    .slot-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin: 14px 0 6px;
    }

    .slot-counter {
        margin-left: auto;
        color: #765b83;
        font-size: 13px;
        font-weight: bold;
    }

    .stage {
        position: relative;
        width: 100%;
        max-width: 380px;
        margin: 20px auto;
        touch-action: none;
        user-select: none;
        background: repeating-conic-gradient(#f1ecf5 0% 25%, #ffffff 0% 50%) 50% / 20px 20px;
        border: 1px solid #e5dcd5;
    }

    .stage img {
        display: block;
        width: 100%;
        height: auto;
        pointer-events: none;
    }

    .photo-area {
        position: absolute;
        box-sizing: border-box;
        border: 2px solid #a17ac0;
        background: rgba(161, 122, 192, 0.28);
        cursor: move;
        touch-action: none;
    }

    .photo-area span {
        position: absolute;
        top: 5px;
        left: 5px;
        background: #765b83;
        color: white;
        font-size: 11px;
        padding: 4px 8px;
        border-radius: 4px;
        pointer-events: none;
    }

    .resize-handle {
        position: absolute;
        width: 16px;
        height: 16px;
        right: -8px;
        bottom: -8px;
        background: white;
        border: 2px solid #765b83;
        border-radius: 50%;
        cursor: nwse-resize;
        touch-action: none;
    }

    .hint {
        color: #8b817b;
        font-size: 13px;
        line-height: 1.6;
        margin-top: 8px;
    }

    .editor .hint {
        text-align: center;
    }

    .field-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
    }

    .buttons {
        display: flex;
        gap: 12px;
        margin-top: 28px;
        flex-wrap: wrap;
    }

    .btn {
        display: inline-block;
        padding: 12px 20px;
        border: none;
        border-radius: 9px;
        text-decoration: none;
        cursor: pointer;
        font-size: 14px;
    }

    .btn-small {
        padding: 9px 14px;
        font-size: 13px;
    }

    .btn-save {
        background: #8d6eac;
        color: white;
    }

    .btn-back {
        background: #eee5df;
        color: #6b625d;
    }

    .btn-tool {
        background: #efe7f6;
        color: #765b83;
    }

    .btn-danger {
        background: #f3dede;
        color: #c76d6d;
    }

    .btn:hover {
        opacity: 0.85;
    }

    .error {
        color: #c76d6d;
        font-size: 13px;
        margin-top: 7px;
    }

    @media (max-width: 600px) {
        .form-card {
            padding: 18px;
        }

        .field-grid {
            grid-template-columns: 1fr;
        }

        .editor {
            padding: 15px;
        }

        .slot-counter {
            margin-left: 0;
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

@php
    $initialSlots = old('slots')
        ? (json_decode(old('slots'), true) ?: $slots)
        : $slots;
@endphp

<div class="edit-container">

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="form-card">

        <form
            action="{{ route('admin.frames.update', $frame->id) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama Frame</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $frame->name) }}"
                    required
                >

                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="imageInput">Ganti Gambar (Opsional)</label>

                <input
                    type="file"
                    name="image"
                    id="imageInput"
                    accept=".png,.jpg,.jpeg,.webp"
                >

                <p class="hint">
                    Kosongkan jika tidak ingin mengganti gambar.
                    Format PNG, JPG, JPEG, atau WEBP.
                </p>

                @error('image')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field-grid">

                <div class="form-group">
                    <label for="layer">Posisi Gambar Frame</label>

                    <select name="layer" id="layer" required>
                        <option value="over" {{ old('layer', $frame->layer ?? 'over') == 'over' ? 'selected' : '' }}>
                            Di atas foto (lubang transparan)
                        </option>

                        <option value="under" {{ old('layer', $frame->layer ?? 'over') == 'under' ? 'selected' : '' }}>
                            Di bawah foto
                        </option>
                    </select>

                    @error('layer')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="is_active">Status Frame</label>

                    <select name="is_active" id="is_active" required>

                        <option value="1"
                            {{ old('is_active', $frame->is_active ? 1 : 0) == 1 ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="0"
                            {{ old('is_active', $frame->is_active ? 1 : 0) == 0 ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>

                    </select>

                    @error('is_active')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            {{-- EDITOR POSISI AREA FOTO --}}
            <div class="editor">

                <h3>Posisi Area Foto</h3>

                <p class="hint">
                    Seret kotak ungu untuk memindahkan. Tarik titik putih di pojok kanan bawah kotak
                    untuk mengubah ukuran. Satu kotak mewakili satu foto yang diambil pengguna.
                </p>

                <div class="slot-toolbar">
                    <button type="button" class="btn btn-small btn-tool" id="addSlot">+ Tambah area</button>
                    <button type="button" class="btn btn-small btn-danger" id="removeSlot">− Hapus area terakhir</button>
                    <button type="button" class="btn btn-small btn-tool" id="autoSlots">Susun otomatis</button>

                    <span class="slot-counter" id="slotCounter"></span>
                </div>

                <div class="stage" id="stage">
                    <img
                        id="frameImage"
                        src="{{ asset('storage/' . $frame->image_path) }}"
                        alt="{{ $frame->name }}"
                    >
                </div>

                <input type="hidden" name="slots" id="slotsInput">

                @error('slots')
                    <div class="error" style="text-align:center">{{ $message }}</div>
                @enderror

            </div>

            <div class="buttons">

                <button type="submit" class="btn btn-save">
                    Simpan Perubahan
                </button>

                <a
                    href="{{ route('admin.frames.index') }}"
                    class="btn btn-back"
                >
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

@endsection

@push('scripts')
<script>
    const MAX_SLOTS = 6;

    const stage = document.getElementById('stage');
    const slotsInput = document.getElementById('slotsInput');
    const slotCounter = document.getElementById('slotCounter');
    const frameImage = document.getElementById('frameImage');

    // Posisi dalam PERSEN dari ukuran gambar
    let slots = @json($initialSlots);

    function clamp(value, min, max) {
        return Math.min(max, Math.max(min, value));
    }

    function applyBoxStyle(box, slot) {
        box.style.left = slot.x + '%';
        box.style.top = slot.y + '%';
        box.style.width = slot.w + '%';
        box.style.height = slot.h + '%';
    }

    function syncInput() {
        slotsInput.value = JSON.stringify(slots.map(function (s) {
            return {
                x: +s.x.toFixed(2),
                y: +s.y.toFixed(2),
                w: +s.w.toFixed(2),
                h: +s.h.toFixed(2)
            };
        }));

        slotCounter.textContent = slots.length + ' / ' + MAX_SLOTS + ' area foto';
    }

    function render() {
        stage.querySelectorAll('.photo-area').forEach(function (el) {
            el.remove();
        });

        slots.forEach(function (slot, index) {
            const box = document.createElement('div');

            box.className = 'photo-area';
            box.dataset.index = index;
            box.innerHTML =
                '<span>Foto ' + (index + 1) + '</span>' +
                '<div class="resize-handle"></div>';

            applyBoxStyle(box, slot);
            stage.appendChild(box);
        });

        syncInput();
    }

    // ---------- seret dan ubah ukuran ----------
    let drag = null;

    stage.addEventListener('pointerdown', function (event) {
        const box = event.target.closest('.photo-area');

        if (!box) return;

        event.preventDefault();

        const rect = stage.getBoundingClientRect();
        const index = parseInt(box.dataset.index, 10);

        drag = {
            index: index,
            mode: event.target.classList.contains('resize-handle') ? 'resize' : 'move',
            startX: event.clientX,
            startY: event.clientY,
            original: Object.assign({}, slots[index]),
            width: rect.width,
            height: rect.height
        };

        stage.setPointerCapture(event.pointerId);
    });

    stage.addEventListener('pointermove', function (event) {
        if (!drag) return;

        const dx = (event.clientX - drag.startX) / drag.width * 100;
        const dy = (event.clientY - drag.startY) / drag.height * 100;
        const slot = slots[drag.index];
        const o = drag.original;

        if (drag.mode === 'move') {
            slot.x = clamp(o.x + dx, 0, 100 - o.w);
            slot.y = clamp(o.y + dy, 0, 100 - o.h);
        } else {
            slot.w = clamp(o.w + dx, 3, 100 - o.x);
            slot.h = clamp(o.h + dy, 3, 100 - o.y);
        }

        const box = stage.querySelector('.photo-area[data-index="' + drag.index + '"]');

        if (box) applyBoxStyle(box, slot);

        syncInput();
    });

    function stopDrag() {
        drag = null;
    }

    stage.addEventListener('pointerup', stopDrag);
    stage.addEventListener('pointercancel', stopDrag);

    // ---------- tombol ----------
    function autoLayout(count) {
        const marginX = 8, top = 6, bottom = 12, gap = 2;
        const height = (100 - top - bottom - gap * (count - 1)) / count;
        const result = [];

        for (let i = 0; i < count; i++) {
            result.push({
                x: marginX,
                y: top + i * (height + gap),
                w: 100 - 2 * marginX,
                h: height
            });
        }

        return result;
    }

    document.getElementById('addSlot').addEventListener('click', function () {
        if (slots.length >= MAX_SLOTS) {
            alert('Maksimal ' + MAX_SLOTS + ' area foto.');
            return;
        }

        const offset = (slots.length * 4) % 40;

        slots.push({ x: 10 + offset / 2, y: 10 + offset, w: 80, h: 18 });
        render();
    });

    document.getElementById('removeSlot').addEventListener('click', function () {
        if (slots.length <= 1) {
            alert('Minimal harus ada 1 area foto.');
            return;
        }

        slots.pop();
        render();
    });

    document.getElementById('autoSlots').addEventListener('click', function () {
        slots = autoLayout(slots.length);
        render();
    });

    // ---------- preview gambar baru ----------
    document.getElementById('imageInput').addEventListener('change', function () {
        if (this.files && this.files[0]) {
            frameImage.src = URL.createObjectURL(this.files[0]);
        }
    });

    render();
</script>
@endpush
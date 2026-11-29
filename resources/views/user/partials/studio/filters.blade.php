{{-- CARD 2: CHOOSE YOUR MOOD --}}
<div class="w-full bg-white rounded-3xl border border-[#FBCFE8] shadow-[0_4px_25px_rgba(244,114,182,0.14)] p-5 sm:p-6 flex flex-col">

    <div class="flex items-center justify-between pb-3.5 border-b border-[#FCE7F3]">

        <h3 class="font-serif text-[22px] font-medium text-[#970046] tracking-tight">
            Choose your mood
        </h3>

        <span class="text-[11px] font-bold text-[#BE185D] tracking-[0.14em] uppercase">
            STUDIO PHOTO FILTERS
        </span>

    </div>

    {{-- FILTER ITEMS --}}
    <div class="flex flex-nowrap gap-3 pt-4 pb-3 overflow-x-auto filter-scroll w-full min-w-0">

        {{-- Original (selalu ada, tanpa efek) --}}
        <button class="filter-item w-[140px] min-w-[140px] shrink-0 p-2 rounded-2xl border-2 border-[#BE185D] bg-[#FFE4E8]/60 transition-all text-center cursor-pointer"
                data-filter="original"
                data-filter-css="none"
                data-title="Original"
                type="button">

            <div class="w-full h-14 rounded-xl mb-2 shadow-inner border border-[#FBCFE8]"
                 style="background: linear-gradient(135deg, #FFF0F4 0%, #FCE7F3 50%, #FFE4E8 100%);">
            </div>

            <span class="text-[12.5px] font-bold text-[#970046]">
                Original
            </span>
        </button>

        {{-- Filter dari database (dikelola admin) --}}
        @foreach (($filters ?? []) as $filter)
            <button class="filter-item w-[140px] min-w-[140px] shrink-0 p-2 rounded-2xl border border-[#FCE7F3] bg-white hover:border-[#F472B6] transition-all text-center cursor-pointer"
                    data-filter="{{ \Illuminate\Support\Str::slug($filter->name) }}"
                    data-filter-css="{{ $filter->css_filter }}"
                    data-title="{{ $filter->name }}"
                    type="button">

                {{-- Thumbnail: foto contoh yang diberi efek filter. Jika gambarnya tidak ada, gradasi pink tetap tampil. --}}
                <div class="relative w-full h-14 rounded-xl mb-2 shadow-inner border border-[#FCE7F3] overflow-hidden"
                     style="background: linear-gradient(135deg, #FFF0F4 0%, #FBCFE8 100%);">
                    <img src="{{ asset('images/filter-preview.jpg') }}"
                         alt=""
                         class="absolute inset-0 w-full h-full object-cover"
                         style="filter: {{ $filter->css_filter }};"
                         onerror="this.remove()">
                </div>

                <span class="text-[12.5px] font-medium text-[#594046]">
                    {{ $filter->name }}
                </span>
            </button>
        @endforeach

    </div>
</div>

{{-- FAIRY ENCHANT BANNER --}}
<div class="fairy-enchant-banner">
    <img
        src="{{ asset('images/whimsybooth/fairy-enchant.png') }}"
        alt="Fairies enchant this area">
</div>

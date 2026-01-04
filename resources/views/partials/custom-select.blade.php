{{-- Custom Icon-Supported Select Partial --}}
@php
    $uniqueId = 'select_' . bin2hex(random_bytes(4));
    $selectedOption = collect($options)->firstWhere('value', $value) ?? $options[0] ?? null;
@endphp

<div class="relative custom-select-container" id="{{ $uniqueId }}" data-name="{{ $name }}">
    <input type="hidden" name="{{ $name }}" id="{{ $id ?? $name }}" value="{{ $selectedOption['value'] ?? '' }}" class="custom-select-input">
    
    {{-- Trigger --}}
    <button type="button" class="custom-select-trigger w-full bg-slate-100 dark:bg-zinc-800 border-0 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-primary-500 flex items-center justify-between text-left transition-all">
        <div class="flex items-center gap-2 truncate">
            @if($selectedOption && isset($selectedOption['icon_view']))
                {!! $selectedOption['icon_view'] !!}
            @elseif($selectedOption && isset($selectedOption['icon']))
                <i class="{{ $selectedOption['icon'] }} {{ $selectedOption['icon_color'] ?? '' }}"></i>
            @endif
            <span class="custom-select-label font-bold dark:text-white capitalize truncate">
                {{ $selectedOption['label'] ?? 'Select Option' }}
            </span>
        </div>
        <i class="fa-solid fa-chevron-down text-slate-400 text-xs transition-transform duration-200"></i>
    </button>

    {{-- Dropdown Menu --}}
    <div class="custom-select-dropdown absolute z-[60] left-0 right-0 mt-2 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-700 rounded-xl shadow-2xl hidden animate-in fade-in zoom-in-95 duration-100 origin-top">
        <div class="py-1 max-h-60 overflow-y-auto no-scrollbar">
            @foreach($options as $option)
            <button 
                type="button" 
                data-value="{{ $option['value'] }}"
                data-label="{{ $option['label'] }}"
                class="custom-select-option w-full flex items-center gap-3 px-4 py-2.5 hover:bg-slate-50 dark:hover:bg-zinc-800 transition-colors text-left"
            >
                <div class="flex-shrink-0 w-5 flex justify-center">
                    @if(isset($option['icon_view']))
                        {!! $option['icon_view'] !!}
                    @elseif(isset($option['icon']))
                        <i class="{{ $option['icon'] }} {{ $option['icon_color'] ?? '' }} text-sm"></i>
                    @endif
                </div>
                <span class="text-sm font-bold text-slate-700 dark:text-zinc-200 capitalize">
                    {{ $option['label'] }}
                </span>
                @if($selectedOption && $selectedOption['value'] === $option['value'])
                    <i class="fa-solid fa-check ms-auto text-primary-500 text-xs"></i>
                @endif
            </button>
            @endforeach
        </div>
    </div>
</div>

@props(['value', 'label', 'color' => 'primary'])
<div class="card p-5">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-{{ $color }}-100 flex items-center justify-center text-{{ $color }}-600">{{ $icon ?? '' }}</div>
        <div>
            <div class="text-2xl font-bold text-gray-900">{{ $value }}</div>
            <div class="text-xs text-gray-500">{{ $label }}</div>
        </div>
    </div>
</div>

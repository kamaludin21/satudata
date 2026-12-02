@props([
    'type',
    'size' => 'base' // Menambahkan default prop size
])

@php
    $formattedType = strtoupper($type);
    
    // Class dasar (struktur utama, flex, rounded, dll)
    $baseClasses = 'inline-flex items-center justify-center rounded-sm font-bold shrink-0';
    
    // Class untuk ukuran (padding dan ukuran font)
    $sizeClasses = match ($size) {
        'small' => 'px-1.5 py-0.5 text-[9px]',
        default => 'mt-1 px-2 py-1 text-[10px]',
    };

    // Class untuk warna dan border
    $typeClasses = match ($formattedType) {
        'CSV' => 'bg-zinc-900 text-zinc-50',
        'XLSX', 'XLS' => 'border border-zinc-300 bg-white text-zinc-900',
        'JSON' => 'bg-blue-50 border border-blue-200 text-blue-700',
        'PDF' => 'bg-red-50 border border-red-200 text-red-600',
        default => 'bg-gray-100 border border-gray-200 text-gray-600', 
    };
@endphp

<span {{ $attributes->merge(['class' => "$baseClasses $sizeClasses $typeClasses"]) }}>
  {{ $formattedType }}
</span>
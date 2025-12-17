@props(['statusOf'])

<x-group
    class="w-full px-3 py-2 font-bold rounded-lg md:w-auto text-black-fix/60 gap-2 
    {{ $statusOf->documents !== null ? 'bg-info-100 animate-bounce' : 'bg-warning-200 animate-pulse' }}"
>
    <i class="ph ph-info text-2xl"></i>
    <span>
        @if ($statusOf->documents !== null)
            {{ $statusOf->documents->documentStatus() }}
        @else
            Dokumen Belum Diverifikasi
        @endif
    </span>
</x-group>

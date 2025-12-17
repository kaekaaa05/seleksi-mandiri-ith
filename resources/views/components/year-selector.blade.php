@php
    $years = [];
    $selectedYear = session('selected_year', now()->year) ?? now()->year;
    for ($i = 2022; $i <= now()->year; $i++) {
        $years[] = ['value' => $i, 'label' => $i];
    }  
@endphp

<form 
    action="{{ route('set.year') }}" 
    method="POST" 
    x-data="{ selectedYear: '{{ $selectedYear }}' }"
    x-init="$watch('selectedYear', value => { $el.submit() })"
>
    @csrf
    <input name="year" class="hidden" x-bind:value="selectedYear" />
    <x-select :data="$years" x-model="selectedYear"
    />
</form>
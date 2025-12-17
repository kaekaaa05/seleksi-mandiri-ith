@php
    $chartRef = Reference::generate('ChartRef');
@endphp

<x-stack
    {{ $attributes->twMerge('w-full  text-center') }}
    x-data="{
        chart: null,
        labels: {{ $labels }},
        values: {{ $values }},
    }"
    x-init="() => {
        Chart.overrides.doughnut = {
            plugins: {
                legend: {
                    display: false,
                },
            }
        }
        chart = new Chart(document.getElementById('{{ $chartRef }}').getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    label: '{{ $title }}',
                    data: [values[0], parseFloat(values[1]) - parseFloat(values[0])],
                    backgroundColor: [
                        '#DBD44D',
                        '#E6E8E9',
                    ],
                    borderWidth: 0,
                    cutout: '70%',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
            }
        })
    
        chart.canvas.parentNode.style.height = '192px';
        chart.canvas.parentNode.style.width = '192px';
    
    }"
>
    <div class="relative mx-auto z-[0]">
        <canvas id="{{ $chartRef }}" class="z-[0]"></canvas>
        <span
            class="doughnut-percentage font-bold text-3xl md:text-[2rem] flex absolute inset-0 justify-center items-center "
            x-text="
            isNaN(Math.round((parseFloat(values[0]) / parseFloat(values[1])) * 10000) / 100)
                ? '0%' 
                : (Math.round((parseFloat(values[0]) / parseFloat(values[1])) * 10000) / 100) + '%'
        "></span>
    </div>

    <x-text
        class="w-full lg:mx-auto lg:w-2/3 text-center text-md md:text-lg lg:text-xl text-base-300 mt-6"
        x-text="values[0] + '/' + values[1] + ' {{ $caption }}'"
    />
</x-stack>
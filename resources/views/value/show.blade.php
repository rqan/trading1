@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-[#0B0F19] text-gray-800 dark:text-gray-200 py-8 font-sans transition-colors duration-300">
    <div class="max-w-6xl mx-auto px-4">
        
        <a href="{{ route('value.index') }}" class="text-sm font-bold text-gray-500 hover:text-[#FF6B6B] flex items-center gap-2 mb-6">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Kembali ke Daftar
        </a>

        <div class="flex flex-col md:flex-row gap-8">
            <!-- Left: Info & Chart -->
            <div class="w-full md:w-2/3">
                <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-200 dark:border-gray-700 mb-6 flex flex-col md:flex-row gap-6 items-center">
                    <img src="{{ $casting->image_url }}" class="w-40 h-40 object-cover rounded-2xl bg-gray-100 dark:bg-gray-900 border border-gray-200 dark:border-gray-700">
                    <div class="flex-1 text-center md:text-left">
                        <span class="text-[10px] px-2 py-1 rounded bg-gray-200 dark:bg-gray-700 font-bold uppercase tracking-wider">{{ $casting->rarity_tier ?? 'Mainline' }}</span>
                        <h1 class="text-3xl font-black mt-2 mb-1 dark:text-white">{{ $casting->name }}</h1>
                        <p class="text-sm text-gray-500 dark:text-gray-400 font-bold">{{ $casting->brand ?? 'Hot Wheels' }} • {{ $casting->series }}</p>
                        
                        <div class="flex gap-4 justify-center md:justify-start mt-6">
                            <button onclick="addToCalc('your')" class="px-6 py-2.5 rounded-xl bg-black dark:bg-white text-white dark:text-black font-bold text-sm shadow hover:scale-105 transition">Tambah ke Your Offer</button>
                            <button onclick="addToCalc('their')" class="px-6 py-2.5 rounded-xl border-2 border-black dark:border-white text-black dark:text-white font-bold text-sm hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black transition">Tambah ke Their Offer</button>
                        </div>
                    </div>
                </div>

                <!-- Grafik Historis -->
                <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-bold text-lg dark:text-white">Historis Value 90 Hari</h3>
                    </div>
                    <div class="relative h-64 w-full">
                        <canvas id="historyChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Right: Stats & Variants -->
            <div class="w-full md:w-1/3 space-y-6">
                <!-- Stats Card -->
                <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
                    <p class="text-xs font-bold text-gray-400 mb-1">VALUE DASAR</p>
                    <p class="text-4xl font-black text-[#FF6B6B] font-mono">{{ number_format($casting->base_value) }}</p>
                    
                    <div class="grid grid-cols-2 gap-4 mt-6">
                        <div class="bg-gray-50 dark:bg-gray-900/50 p-3 rounded-xl border border-gray-100 dark:border-gray-700">
                            <p class="text-[10px] font-bold text-gray-500 uppercase">Perubahan 7H</p>
                            <p class="text-lg font-black {{ $casting->cached_trend_7d > 0 ? 'text-green-500' : ($casting->cached_trend_7d < 0 ? 'text-red-500' : 'text-gray-400') }}">
                                {{ $casting->cached_trend_7d > 0 ? '+' : '' }}{{ $casting->cached_trend_7d }}%
                            </p>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-900/50 p-3 rounded-xl border border-gray-100 dark:border-gray-700">
                            <p class="text-[10px] font-bold text-gray-500 uppercase">Perubahan 90H</p>
                            <p class="text-lg font-black {{ $casting->cached_trend_90d > 0 ? 'text-green-500' : ($casting->cached_trend_90d < 0 ? 'text-red-500' : 'text-gray-400') }}">
                                {{ $casting->cached_trend_90d > 0 ? '+' : '' }}{{ $casting->cached_trend_90d }}%
                            </p>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm font-bold text-gray-600 dark:text-gray-400">Demand</span>
                            <span class="text-sm font-black">{{ $casting->demand }}/100</span>
                        </div>
                        <div class="h-2 w-full bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                            <div class="h-full bg-[#FF6B6B]" style="width: {{ $casting->demand }}%"></div>
                        </div>
                    </div>
                </div>

                <!-- Variants Table -->
                <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
                    <h3 class="font-bold text-lg dark:text-white mb-4">Semua Varian</h3>
                    <div class="space-y-3 max-h-80 overflow-y-auto pr-2 custom-scrollbar">
                        @foreach($variants as $var)
                        <div class="flex justify-between items-center p-3 rounded-xl bg-gray-50 dark:bg-gray-900/50 border border-gray-100 dark:border-gray-700">
                            <span class="text-sm font-bold text-gray-700 dark:text-gray-300">{{ $var['name'] }}</span>
                            <span class="text-sm font-black text-[#FF6B6B] font-mono">{{ number_format($var['value']) }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    fetch(`/api/values/{{ $casting->slug }}/history?range=90`)
        .then(res => res.json())
        .then(data => {
            const ctx = document.getElementById('historyChart').getContext('2d');
            const isDark = document.documentElement.classList.contains('dark');
            const textColor = isDark ? '#9CA3AF' : '#6B7280';
            const gridColor = isDark ? '#374151' : '#F3F4F6';

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Value',
                        data: data.data,
                        borderColor: '#FF6B6B',
                        backgroundColor: 'rgba(255, 107, 107, 0.1)',
                        borderWidth: 2,
                        pointRadius: 0,
                        pointHoverRadius: 6,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false }, tooltip: { mode: 'index', intersect: false } },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: textColor, maxTicksLimit: 6 } },
                        y: { border: { display: false }, grid: { color: gridColor }, ticks: { color: textColor } }
                    },
                    interaction: { mode: 'nearest', axis: 'x', intersect: false }
                }
            });
        });

    function addToCalc(side) {
        const item = {
            id: Date.now(),
            casting_id: {{ $casting->id }},
            name: "{{ $casting->name }}",
            image_url: "{{ $casting->image_url }}",
            base_value: {{ $casting->base_value }},
            condition: "carded_mint",
            flags: [],
            quantity: 1
        };
        
        let saved = localStorage.getItem('dcasttrade_calc');
        let state = saved ? JSON.parse(saved) : { your: [], their: [] };
        if(state[side].length < 9) {
            state[side].push(item);
            localStorage.setItem('dcasttrade_calc', JSON.stringify(state));
            window.location.href = "/calculator";
        } else {
            alert('Slot grid penuh (Maksimal 9 item)!');
        }
    }
</script>
<style>
.custom-scrollbar::-webkit-scrollbar { width: 4px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: #E5E7EB; border-radius: 4px; }
.dark .custom-scrollbar::-webkit-scrollbar-thumb { background: #4B5563; }
</style>
@endsection

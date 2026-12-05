@extends('layouts.app')

@section('content')
<div x-data="valueList()" x-init="initList()" class="min-h-screen bg-gray-50 dark:bg-[#0B0F19] text-gray-800 dark:text-gray-200 transition-colors duration-300 py-8 font-sans">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8">
            <nav class="flex text-sm text-gray-500 dark:text-gray-400 mb-4" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center"><a href="/" class="hover:text-[#FF6B6B]">Beranda</a></li>
                    <li><div class="flex items-center"><span class="mx-2">/</span> <span class="text-gray-700 dark:text-gray-200 font-bold">Value List</span></div></li>
                </ol>
            </nav>
            
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <h1 class="text-3xl md:text-4xl font-black text-gray-900 dark:text-white">Value List Diecast</h1>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 border border-green-200 dark:border-green-800">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                            Diperbarui: {{ $lastUpdate ? \Carbon\Carbon::parse($lastUpdate)->format('M Y') : 'Baru' }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 max-w-2xl">Daftar harga pasar (value) terkini, demand, dan tren 7 hari terakhir. Gunakan daftar ini sebagai referensi.</p>
                    <p class="text-xs font-bold text-gray-400 mt-2">{{ number_format($totalCastings) }} casting dasar ditampilkan.</p>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="flex flex-wrap gap-2 mt-6">
                <button @click="setFilter('rarity', 'Super Treasure Hunt')" class="px-4 py-1.5 rounded-full text-xs font-bold bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 hover:border-[#FF6B6B] dark:hover:border-[#FF6B6B] transition">🏆 Tier Super TH</button>
                <button @click="setFilter('rarity', 'Premium')" class="px-4 py-1.5 rounded-full text-xs font-bold bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 hover:border-[#FF6B6B] dark:hover:border-[#FF6B6B] transition">🚙 Tier Premium</button>
                <button @click="setFilter('trend', 'up')" class="px-4 py-1.5 rounded-full text-xs font-bold bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 hover:border-green-500 transition">📈 Sedang Naik</button>
            </div>
        </div>

        <!-- Toolbar & Search -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-4 mb-6 shadow-sm flex flex-col md:flex-row gap-4 justify-between items-center relative z-10">
            <div class="relative w-full md:w-96">
                <input type="text" x-model="search" placeholder="Filter nama, alias, series..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl focus:ring-2 focus:ring-[#FF6B6B] focus:border-transparent dark:text-white transition">
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            
            <div class="flex gap-2 w-full md:w-auto">
                <button @click="toggleTheme()" class="p-2.5 rounded-xl border border-gray-200 dark:border-gray-700 text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                    <svg x-show="!isDark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                    <svg x-show="isDark" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </button>
            </div>
        </div>

        <!-- Tabel List -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-3xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-900/50 text-xs font-bold uppercase text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-700">
                        <tr>
                            <th scope="col" class="px-6 py-4 cursor-pointer hover:text-[#FF6B6B]" @click="sortBy('name')">Item <span x-show="sort === 'name'" x-text="dir === 'asc' ? '↑' : '↓'"></span></th>
                            <th scope="col" class="px-6 py-4 cursor-pointer hover:text-[#FF6B6B]" @click="sortBy('base_value')">Value <span x-show="sort === 'base_value'" x-text="dir === 'asc' ? '↑' : '↓'"></span></th>
                            <th scope="col" class="px-6 py-4 cursor-pointer hover:text-[#FF6B6B]" @click="sortBy('demand')">Demand <span x-show="sort === 'demand'" x-text="dir === 'asc' ? '↑' : '↓'"></span></th>
                            <th scope="col" class="px-6 py-4 cursor-pointer hover:text-[#FF6B6B]" @click="sortBy('cached_trend_7d')">Tren 7H <span x-show="sort === 'cached_trend_7d'" x-text="dir === 'asc' ? '↑' : '↓'"></span></th>
                            <th scope="col" class="px-6 py-4 hidden md:table-cell">Volatilitas</th>
                            <th scope="col" class="px-6 py-4 hidden md:table-cell text-center">90 Hari</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        
                        <!-- Skeleton -->
                        <template x-if="isLoading">
                            <template x-for="i in 5">
                                <tr class="animate-pulse">
                                    <td class="px-6 py-4"><div class="h-10 bg-gray-200 dark:bg-gray-700 rounded w-3/4"></div></td>
                                    <td class="px-6 py-4"><div class="h-6 bg-gray-200 dark:bg-gray-700 rounded w-1/2"></div></td>
                                    <td class="px-6 py-4"><div class="h-2 bg-gray-200 dark:bg-gray-700 rounded w-full"></div></td>
                                    <td class="px-6 py-4"><div class="h-6 bg-gray-200 dark:bg-gray-700 rounded w-1/2"></div></td>
                                    <td class="px-6 py-4 hidden md:table-cell"><div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-8"></div></td>
                                    <td class="px-6 py-4 hidden md:table-cell"><div class="h-6 bg-gray-200 dark:bg-gray-700 rounded w-full"></div></td>
                                </tr>
                            </template>
                        </template>

                        <!-- Data Rows -->
                        <template x-for="item in items" :key="item.id">
                            <tr @click="window.location.href = '/value/' + item.slug" class="hover:bg-gray-50 dark:hover:bg-gray-700/50 cursor-pointer transition group">
                                <td class="px-6 py-3 flex items-center gap-4">
                                    <img :src="item.image_url" class="w-12 h-12 rounded-xl object-cover bg-gray-100 dark:bg-gray-800 border border-gray-200 dark:border-gray-700">
                                    <div>
                                        <p class="font-bold text-gray-900 dark:text-white text-base group-hover:text-[#FF6B6B] transition" x-text="item.name"></p>
                                        <span class="text-[10px] px-1.5 py-0.5 rounded font-bold uppercase tracking-wider" 
                                              :class="getRarityColor(item.rarity)" x-text="item.rarity"></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-mono font-black text-lg text-[#FF6B6B]" x-text="formatNumber(item.value)"></td>
                                <td class="px-6 py-4 w-32">
                                    <div class="h-1.5 w-full bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden" title="Demand Scale">
                                        <div class="h-full rounded-full transition-all" :class="getDemandColor(item.demand)" :style="`width: ${item.demand}%`"></div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-1 font-bold text-sm" :class="item.trend_7d > 0 ? 'text-green-500' : (item.trend_7d < 0 ? 'text-red-500' : 'text-gray-400')">
                                        <svg x-show="item.trend_7d > 0" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                                        <svg x-show="item.trend_7d < 0" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                                        <svg x-show="item.trend_7d === 0" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 12h14"></path></svg>
                                        <span x-text="Math.abs(item.trend_7d) + '%'"></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 hidden md:table-cell">
                                    <!-- Signal Bars for Volatility -->
                                    <div class="flex items-end gap-0.5 h-4 opacity-80" :title="'Volatilitas: ' + item.volatility">
                                        <div class="w-1.5 bg-gray-400 dark:bg-gray-500 rounded-t-sm h-1/3" :class="item.volatility >= 1 ? '!bg-[#FF6B6B]' : ''"></div>
                                        <div class="w-1.5 bg-gray-300 dark:bg-gray-600 rounded-t-sm h-2/3" :class="item.volatility >= 2 ? '!bg-[#FF6B6B]' : ''"></div>
                                        <div class="w-1.5 bg-gray-200 dark:bg-gray-700 rounded-t-sm h-full" :class="item.volatility >= 3 ? '!bg-[#FF6B6B]' : ''"></div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 hidden md:table-cell w-32">
                                    <svg viewBox="0 0 80 24" class="w-full h-8 overflow-visible" preserveAspectRatio="none">
                                        <polyline fill="none" :stroke="item.trend_90d >= 0 ? '#10B981' : '#F43F5E'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" :points="item.sparkline"></polyline>
                                    </svg>
                                </td>
                            </tr>
                        </template>
                        
                        <tr x-show="!isLoading && items.length === 0">
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">Data tidak ditemukan.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 flex justify-between items-center bg-gray-50 dark:bg-gray-900/50">
                <span class="text-sm text-gray-500" x-text="`Halaman ${page} dari ${lastPage}`"></span>
                <div class="flex gap-2">
                    <button @click="changePage(page - 1)" :disabled="page <= 1" class="px-3 py-1 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg disabled:opacity-50 text-sm font-bold shadow-sm">Prev</button>
                    <button @click="changePage(page + 1)" :disabled="page >= lastPage" class="px-3 py-1 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg disabled:opacity-50 text-sm font-bold shadow-sm">Next</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function valueList() {
    return {
        items: [],
        page: parseInt(new URLSearchParams(window.location.search).get('page')) || 1,
        lastPage: 1,
        search: new URLSearchParams(window.location.search).get('q') || '',
        sort: new URLSearchParams(window.location.search).get('sort') || 'base_value',
        dir: new URLSearchParams(window.location.search).get('dir') || 'desc',
        filterRarity: new URLSearchParams(window.location.search).get('rarity') || '',
        filterTrend: new URLSearchParams(window.location.search).get('trend') || '',
        isLoading: true,
        searchTimeout: null,
        isDark: document.documentElement.classList.contains('dark'),

        initList() {
            this.fetchData();
            this.$watch('search', () => { this.page = 1; this.debounceFetch(); });
            this.$watch('sort', () => { this.page = 1; this.fetchData(); });
            this.$watch('dir', () => { this.page = 1; this.fetchData(); });
        },

        debounceFetch() {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => { this.fetchData(); }, 300);
        },

        fetchData() {
            this.isLoading = true;
            this.updateUrl();
            
            let query = `?page=${this.page}&sort=${this.sort}&dir=${this.dir}`;
            if(this.search) query += `&q=${encodeURIComponent(this.search)}`;
            if(this.filterRarity) query += `&rarity=${encodeURIComponent(this.filterRarity)}`;
            if(this.filterTrend) query += `&trend=${encodeURIComponent(this.filterTrend)}`;

            fetch(`/api/values${query}`)
                .then(res => res.json())
                .then(res => {
                    this.items = res.data;
                    this.lastPage = res.meta.last_page;
                    this.isLoading = false;
                });
        },

        sortBy(col) {
            if (this.sort === col) {
                this.dir = this.dir === 'asc' ? 'desc' : 'asc';
            } else {
                this.sort = col;
                this.dir = 'desc';
            }
        },

        setFilter(type, val) {
            if (type === 'rarity') this.filterRarity = this.filterRarity === val ? '' : val;
            if (type === 'trend') this.filterTrend = this.filterTrend === val ? '' : val;
            this.page = 1;
            this.fetchData();
        },

        changePage(p) {
            if (p >= 1 && p <= this.lastPage) {
                this.page = p;
                this.fetchData();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        },

        updateUrl() {
            let url = new URL(window.location);
            if(this.search) url.searchParams.set('q', this.search); else url.searchParams.delete('q');
            if(this.filterRarity) url.searchParams.set('rarity', this.filterRarity); else url.searchParams.delete('rarity');
            if(this.filterTrend) url.searchParams.set('trend', this.filterTrend); else url.searchParams.delete('trend');
            url.searchParams.set('sort', this.sort);
            url.searchParams.set('dir', this.dir);
            if(this.page > 1) url.searchParams.set('page', this.page); else url.searchParams.delete('page');
            window.history.pushState({}, '', url);
        },

        toggleTheme() {
            this.isDark = !this.isDark;
            if (this.isDark) document.documentElement.classList.add('dark');
            else document.documentElement.classList.remove('dark');
            localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
        },

        formatNumber(num) {
            return parseFloat(num).toLocaleString('id-ID');
        },

        getRarityColor(r) {
            const map = {
                'Mainline': 'bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-300',
                'Premium': 'bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300',
                'Treasure Hunt': 'bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300',
                'Super Treasure Hunt': 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-400',
                'RLC Exclusive': 'bg-purple-100 text-purple-800 dark:bg-purple-900/50 dark:text-purple-300'
            };
            return map[r] || map['Mainline'];
        },

        getDemandColor(d) {
            if (d >= 80) return 'bg-green-500';
            if (d >= 50) return 'bg-yellow-400';
            return 'bg-red-500';
        }
    }
}
if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
  document.documentElement.classList.add('dark')
} else {
  document.documentElement.classList.remove('dark')
}
</script>
@endsection

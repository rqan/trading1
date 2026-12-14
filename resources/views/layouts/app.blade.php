<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="antialiased">
<head>
    <!-- SEO: Google Search Console Verification -->
    <meta name="google-site-verification" content="YOUR_GOOGLE_SITE_VERIFICATION_CODE" />

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">

    {{-- Title dinamis: Livewire #[Title] → $title slot → fallback --}}
    <title>{{ isset($title) ? $title . ' – Ruang64' : 'Ruang64 – Platform Diecast Indonesia' }}</title>

    {{-- Meta Description dinamis --}}
    <meta name="description" content="{{ $description ?? 'Temukan, tawarkan, dan tukar koleksi diecast & Hot Wheels dengan aman bersama komunitas Ruang64.' }}">

    {{-- Canonical URL --}}
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph (Facebook, WhatsApp, Telegram preview) --}}
    <meta property="og:type"        content="website">
    <meta property="og:site_name"   content="Ruang64">
    <meta property="og:title"       content="{{ isset($title) ? $title . ' – Ruang64' : 'Ruang64 – Platform Diecast Indonesia' }}">
    <meta property="og:description" content="{{ $description ?? 'Temukan, tawarkan, dan tukar koleksi diecast & Hot Wheels dengan aman.' }}">
    <meta property="og:url"         content="{{ url()->current() }}">
    <meta property="og:image"       content="{{ $ogImage ?? asset('og-default.png') }}">

    {{-- Twitter / X Card --}}
    <meta name="twitter:card"        content="summary">
    <meta name="twitter:title"       content="{{ isset($title) ? $title . ' – Ruang64' : 'Ruang64' }}">
    <meta name="twitter:description" content="{{ $description ?? 'Platform barter diecast / Hot Wheels terpercaya.' }}">

    {{-- Preconnect ke origin --}}
    <link rel="preconnect" href="{{ config('app.url') }}">

    {{-- PWA / Mobile --}}
    <meta name="theme-color" content="#ea580c">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

    {{-- SYSTEM FONTS ONLY: Zero network request, CLS 0 --}}
    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol";
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: .5; }
        }
        .animate-pulse { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
    </style>

    <x-cdn-scripts />

    {{-- Slot untuk style tambahan per-halaman (misal: Leaflet CSS di halaman jurnal) --}}
    @stack('styles')
    
    {{-- SEO: JSON-LD Schema --}}
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@graph": [
        {
          "@@type": "WebSite",
          "@@id": "{{ url('/') }}#website",
          "url": "{{ url('/') }}",
          "name": "Ruang64",
          "description": "Platform komunitas dan pertukaran diecast / Hot Wheels terpercaya di Indonesia.",
          "publisher": {
            "@@id": "{{ url('/') }}#organization"
          }
        },
        {
          "@@type": "Organization",
          "@@id": "{{ url('/') }}#organization",
          "name": "Ruang64",
          "url": "{{ url('/') }}",
          "logo": "{{ asset('logo.png') }}"
        }
      ]
    }
    </script>
</head>
<body class="bg-slate-50 text-slate-900 overflow-x-hidden">
    
    {{-- Notifikasi Offline Minimalis --}}
    <div x-data="{ offline: !navigator.onLine }" 
         @offline.window="offline = true" 
         @online.window="offline = false"
         x-show="offline" 
         style="display: none;"
         class="bg-red-600 text-white text-sm py-2 px-4 text-center fixed top-0 w-full z-50">
        Koneksi terputus. Beberapa fitur mungkin tidak berjalan.
    </div>

    {{-- Navbar Utama (Responsif, Mobile First) --}}
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-40">
        <div class="max-w-5xl mx-auto px-4 h-14 flex items-center justify-between gap-2">
            {{-- Logo --}}
            <a href="/" class="font-bold text-lg text-orange-600 tracking-tight flex items-center gap-2 min-h-[44px] shrink-0">
                <img src="{{ asset('images/logo-icon.png') }}" alt="Ruang64" class="h-8 w-8 rounded-lg object-cover">
                Ruang64
            </a>

            {{-- Nav Links (desktop) --}}
            @auth
            <div class="hidden sm:flex items-center gap-1 flex-1 justify-center">
                @php $cur = request()->path(); @endphp
                <a href="{{ route('values') }}" wire:navigate
                   class="min-h-[44px] px-3 py-2 text-sm font-medium transition-colors
                          {{ str_starts_with($cur,'values') || str_starts_with($cur,'casting') ? 'text-orange-600 border-b-2 border-orange-600' : 'text-slate-600 hover:text-orange-600' }}">
                    Value
                </a>
                <a href="{{ route('listings') }}" wire:navigate
                   class="min-h-[44px] px-3 py-2 text-sm font-medium transition-colors
                          {{ str_starts_with($cur,'listings') ? 'text-orange-600 border-b-2 border-orange-600' : 'text-slate-600 hover:text-orange-600' }}">
                    Market
                </a>
                <a href="{{ route('clubs.index') }}" wire:navigate
                   class="min-h-[44px] px-3 py-2 text-sm font-medium transition-colors
                          {{ str_starts_with($cur,'clubs') || str_starts_with($cur,'community') ? 'text-orange-600 border-b-2 border-orange-600' : 'text-slate-600 hover:text-orange-600' }}">
                    Club
                </a>
                <a href="{{ route('my.trades') }}" wire:navigate
                   class="min-h-[44px] px-3 py-2 text-sm font-medium transition-colors
                          {{ str_starts_with($cur,'my-trades') ? 'text-orange-600 border-b-2 border-orange-600' : 'text-slate-600 hover:text-orange-600' }}">
                    Trade
                </a>
                <a href="{{ route('my.listings') }}" wire:navigate
                   class="min-h-[44px] px-3 py-2 text-sm font-medium transition-colors
                          {{ str_starts_with($cur,'my-listings') ? 'text-orange-600 border-b-2 border-orange-600' : 'text-slate-600 hover:text-orange-600' }}">
                    Listing
                </a>
                <a href="{{ route('my.journals') }}" wire:navigate
                   class="min-h-[44px] px-3 py-2 text-sm font-medium transition-colors
                          {{ str_starts_with($cur,'journals') ? 'text-orange-600 border-b-2 border-orange-600' : 'text-slate-600 hover:text-orange-600' }}">
                    Journal
                </a>
            </div>

            {{-- Notification Bell (desktop) --}}
            <div class="hidden sm:flex items-center">
                @persist('notification-bell')
                    @livewire('notification-bell')
                @endpersist
            </div>

            {{-- User Dropdown (desktop) --}}
            <div class="hidden sm:block relative" x-data="{ open: false }">
                <button @click="open = !open" @click.outside="open = false"
                        class="flex items-center gap-2 min-h-[44px] px-3 py-2 text-sm font-medium text-slate-600 hover:text-orange-600 transition-colors">
                    <span class="h-7 w-7 rounded-full bg-orange-100 flex items-center justify-center text-xs font-bold text-orange-700">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <span class="max-w-[100px] truncate">{{ auth()->user()->name }}</span>
                    <svg class="h-4 w-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="open" x-transition
                     class="absolute right-0 mt-1 w-48 bg-white border border-slate-200 rounded-lg shadow-lg py-1 text-sm z-50">
                    <a href="{{ route('user.profile', auth()->id()) }}" wire:navigate
                       class="block px-4 py-2 text-slate-700 hover:bg-orange-50 hover:text-orange-600">
                        Profil Saya
                    </a>
                    <a href="{{ route('dashboard') }}" wire:navigate
                       class="block px-4 py-2 text-slate-700 hover:bg-orange-50 hover:text-orange-600">
                        Koleksi
                    </a>
                    <a href="{{ route('my.listings') }}" wire:navigate
                       class="block px-4 py-2 text-slate-700 hover:bg-orange-50 hover:text-orange-600">
                        My Listings
                    </a>
                    <a href="{{ route('my.trades') }}" wire:navigate
                       class="block px-4 py-2 text-slate-700 hover:bg-orange-50 hover:text-orange-600">
                        My Trades
                    </a>
                    <a href="{{ route('my.journals') }}" wire:navigate
                       class="block px-4 py-2 text-slate-700 hover:bg-orange-50 hover:text-orange-600">
                        📔 Jurnal Saya
                    </a>
                    <a href="{{ route('dashboard') }}?tab=wishlist" wire:navigate
                       class="block px-4 py-2 text-slate-700 hover:bg-orange-50 hover:text-orange-600">
                        ❤️ My Wishlist
                    </a>
                    <hr class="my-1 border-slate-100">
                    <a href="{{ route('profile') }}" wire:navigate
                       class="block px-4 py-2 text-slate-700 hover:bg-orange-50 hover:text-orange-600">
                        Pengaturan
                    </a>
                    <hr class="my-1 border-slate-100">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>

            {{-- Hamburger mobile --}}
            <div class="sm:hidden" x-data="{ mobileOpen: false }">
                <button @click="mobileOpen = !mobileOpen" class="p-2 rounded-md text-slate-600 hover:text-orange-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
                <div x-show="mobileOpen" x-transition
                     class="absolute top-14 left-0 right-0 bg-white border-b border-slate-200 shadow-md py-2 z-50">
                    <a href="{{ route('values') }}" wire:navigate class="block px-5 py-3 text-sm font-medium text-slate-700 hover:bg-orange-50">Values</a>
                    <a href="{{ route('listings') }}" wire:navigate class="block px-5 py-3 text-sm font-medium text-slate-700 hover:bg-orange-50">Market</a>
                    <a href="{{ route('clubs.index') }}" wire:navigate class="block px-5 py-3 text-sm font-medium text-slate-700 hover:bg-orange-50">Clubs</a>
                    <a href="{{ route('my.trades') }}" wire:navigate class="block px-5 py-3 text-sm font-medium text-slate-700 hover:bg-orange-50">My Trades</a>
                    <a href="{{ route('my.listings') }}" wire:navigate class="block px-5 py-3 text-sm font-medium text-slate-700 hover:bg-orange-50">My Listings</a>
                    <a href="{{ route('my.journals') }}" wire:navigate class="block px-5 py-3 text-sm font-medium text-slate-700 hover:bg-orange-50">📔 Jurnal</a>
                    <a href="{{ route('dashboard') }}?tab=wishlist" wire:navigate class="block px-5 py-3 text-sm font-medium text-slate-700 hover:bg-orange-50">❤️ Wishlist</a>
                    <hr class="my-1 border-slate-100">
                    <a href="{{ route('user.profile', auth()->id()) }}" wire:navigate class="block px-5 py-3 text-sm text-slate-700 hover:bg-orange-50">Profil Saya</a>
                    <a href="{{ route('profile') }}" wire:navigate class="block px-5 py-3 text-sm text-slate-700 hover:bg-orange-50">Pengaturan</a>
                    <form method="POST" action="{{ route('logout') }}" class="px-5 py-2">
                        @csrf
                        <button type="submit" class="text-sm text-red-600">Keluar</button>
                    </form>
                </div>
            </div>
            @else
            <div class="flex items-center gap-2">
                <a href="{{ route('login') }}" class="px-3 py-2 text-sm font-medium text-slate-600 hover:text-orange-600">Masuk</a>
                <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-medium bg-orange-600 text-white rounded-lg hover:bg-orange-700">Daftar</a>
            </div>
            @endauth
        </div>
    </nav>

    {{-- Konten Utama --}}
    <main class="max-w-4xl mx-auto px-4 py-6 min-h-[80vh]">
        @if (session('status'))
            <div x-data="{ show: true }"
                 x-show="show"
                 x-init="setTimeout(() => show = false, 6000)"
                 x-transition
                 role="alert"
                 class="mb-6 flex items-center justify-between gap-3 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 shadow-sm">
                <div class="flex items-center gap-2.5">
                    <svg class="h-5 w-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('status') }}</span>
                </div>
                <button type="button" @click="show = false" class="text-emerald-600 hover:text-emerald-800 focus:outline-none" aria-label="Tutup pemberitahuan">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        @endif

        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="bg-white border-t border-slate-200 mt-12">
        <div class="max-w-5xl mx-auto px-4 py-10">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center gap-2 font-bold text-orange-600 text-lg mb-2">
                        <img src="{{ asset('images/logo-icon.png') }}" alt="Ruang64" class="h-6 w-6 rounded-md object-cover">
                        Ruang64
                    </div>
                    <p class="text-sm text-slate-500 leading-relaxed">Platform komunitas dan pertukaran diecast / Hot Wheels terpercaya.</p>
                </div>
                <div>
                    <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">Aplikasi</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('values') }}" class="text-slate-600 hover:text-orange-600">Values</a></li>
                        <li><a href="{{ route('listings') }}" class="text-slate-600 hover:text-orange-600">Market</a></li>
                        <li><a href="{{ route('clubs.index') }}" class="text-slate-600 hover:text-orange-600">Clubs</a></li>
                        <li><a href="{{ route('my.trades') }}" class="text-slate-600 hover:text-orange-600">My Trades</a></li>
                        <li><a href="{{ route('my.listings') }}" class="text-slate-600 hover:text-orange-600">My Listings</a></li>
                        <li><a href="{{ route('notifications') }}" class="text-slate-600 hover:text-orange-600">Notifikasi</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">Info</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('tentang') }}" class="text-slate-600 hover:text-orange-600">Tentang Ruang64</a></li>
                        <li><a href="{{ route('aturan') }}" class="text-slate-600 hover:text-orange-600">Aturan Komunitas</a></li>
                        <li><a href="{{ route('privasi') }}" class="text-slate-600 hover:text-orange-600">Kebijakan Privasi</a></li>
                        <li><a href="mailto:support@dcasttrade.com" class="text-slate-600 hover:text-orange-600">Hubungi Kami</a></li>
                    </ul>
                </div>
            </div>
            <div class="mt-8 pt-6 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-400">
                <span>&copy; {{ date('Y') }} Ruang64. Jangan pernah follow IG @regandewad.</span>
                <div class="flex gap-3">
                    <a href="{{ route('aturan') }}" class="hover:text-orange-600">Aturan</a>
                    <a href="{{ route('privasi') }}" class="hover:text-orange-600">Privasi</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Slot untuk script tambahan per-halaman (misal: Chart.js di casting detail) --}}
    @stack('scripts')

</body>
</html>

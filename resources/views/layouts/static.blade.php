<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- SEO: Google Search Console Verification -->
    <meta name="google-site-verification" content="YOUR_GOOGLE_SITE_VERIFICATION_CODE" />

    <title>{{ $title ?? 'Ruang64' }}</title>
    <meta name="description" content="{{ $description ?? 'Platform pertukaran diecast / Hot Wheels terpercaya.' }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type"        content="website">
    <meta property="og:site_name"   content="Ruang64">
    <meta property="og:title"       content="{{ $title ?? 'Ruang64' }}">
    <meta property="og:description" content="{{ $description ?? 'Platform pertukaran diecast / Hot Wheels terpercaya.' }}">
    <meta property="og:url"         content="{{ url()->current() }}">
    <meta name="twitter:card"       content="summary">
    <meta name="theme-color"        content="#ea580c">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <style>
        body { font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
    </style>
    <x-cdn-scripts />

    {{-- SEO: JSON-LD Schema --}}
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@graph": [
        {
          "@type": "WebSite",
          "@id": "{{ url('/') }}#website",
          "url": "{{ url('/') }}",
          "name": "Ruang64",
          "description": "Platform komunitas dan pertukaran diecast / Hot Wheels terpercaya di Indonesia.",
          "publisher": {
            "@id": "{{ url('/') }}#organization"
          }
        },
        {
          "@type": "Organization",
          "@id": "{{ url('/') }}#organization",
          "name": "Ruang64",
          "url": "{{ url('/') }}",
          "logo": "{{ asset('logo.png') }}"
        }
      ]
    }
    </script>
</head>
<body class="bg-slate-50 text-slate-900">

    {{-- Navbar minimal --}}
    <nav class="bg-white border-b border-slate-200">
        <div class="max-w-4xl mx-auto px-4 h-14 flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="font-bold text-lg text-orange-600 tracking-tight flex items-center gap-2">
                <img src="{{ asset('images/logo-icon.png') }}" alt="Ruang64" class="h-8 w-8 rounded-lg object-cover">
                Ruang64
            </a>
            <a href="{{ route('dashboard') }}" class="text-sm text-slate-500 hover:text-orange-600">← Kembali ke App</a>
        </div>
    </nav>

    <main class="max-w-3xl mx-auto px-4 py-12">
        {{ $slot }}
    </main>

    <footer class="border-t border-slate-200 mt-16 py-8">
        <div class="max-w-4xl mx-auto px-4 flex flex-wrap justify-between items-center gap-4 text-sm text-slate-400">
            <span>© {{ date('Y') }} Ruang64</span>
            <div class="flex gap-4">
                <a href="{{ route('aturan') }}" class="hover:text-orange-600">Aturan</a>
                <a href="{{ route('privasi') }}" class="hover:text-orange-600">Privasi</a>
                <a href="{{ route('tentang') }}" class="hover:text-orange-600">Tentang</a>
            </div>
        </div>
    </footer>
</body>
</html>

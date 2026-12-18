<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Inventaris CBT FK Unand</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Playfair+Display:ital,wght@0,600;0,700;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                        mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace'],
                    },
                }
            }
        }
    </script>
    <style>
        .bg-editorial-grid {
            background-color: #FCF7F4;
            background-image:
                linear-gradient(to right, rgba(226, 178, 195, 0.14) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(226, 178, 195, 0.14) 1px, transparent 1px);
            background-size: 28px 28px;
        }
    </style>
</head>
<body class="bg-editorial-grid text-[#2F3A26] font-sans antialiased">
<div class="min-h-screen flex flex-col">

    <!-- Top Navigation Bar -->
    <header class="sticky top-0 z-30 bg-[#FFFDFB]/95 backdrop-blur-md border-b border-[#F1D5DF]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">

            <!-- Brand -->
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 shrink-0 group">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#FCEAF0] to-[#EEF4E5] border border-[#F0C8D6] flex items-center justify-center text-[#DC5484] group-hover:scale-105 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 14.25h13.5m-13.5 0a3 3 0 01-3-3m3 3a3 3 0 100 6h13.5a3 3 0 100-6m-16.5-3a3 3 0 013-3h13.5a3 3 0 013 3m-19.5 0a4.5 4.5 0 01.9-2.7L5.737 5.1a3.375 3.375 0 012.7-1.35h7.126c1.062 0 2.062.5 2.7 1.35l2.587 3.45a4.5 4.5 0 01.9 2.7m0 0a3 3 0 01-3 3"/>
                    </svg>
                </div>
                <div class="leading-tight">
                    <span class="font-serif italic text-base font-bold text-[#2F3A26] block">SIM-CBT FK Unand</span>
                    <span class="text-[10px] font-medium text-[#788766] block">Lab TKITI &bull; FK Unand</span>
                </div>
            </a>

            <!-- Desktop Center Navigation -->
            <nav class="hidden md:flex items-center gap-1 bg-[#FAF1F4] border border-[#F1D5DF] p-1 rounded-full">
                <a href="{{ route('dashboard') }}"
                   class="px-4 py-1.5 rounded-full text-xs font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-[#E15888] text-white shadow-xs' : 'text-[#4A583D] hover:text-[#B93968] hover:bg-white/80' }}">
                    Dashboard
                </a>
                <a href="{{ route('ruangan.index') }}"
                   class="px-4 py-1.5 rounded-full text-xs font-semibold transition {{ request()->routeIs('ruangan.*') ? 'bg-[#E15888] text-white shadow-xs' : 'text-[#4A583D] hover:text-[#B93968] hover:bg-white/80' }}">
                    Ruangan CBT
                </a>
                <a href="{{ route('perangkat.index') }}"
                   class="px-4 py-1.5 rounded-full text-xs font-semibold transition {{ request()->routeIs('perangkat.*') ? 'bg-[#E15888] text-white shadow-xs' : 'text-[#4A583D] hover:text-[#B93968] hover:bg-white/80' }}">
                    Perangkat TI
                </a>
                <a href="{{ route('pemeliharaan.index') }}"
                   class="px-4 py-1.5 rounded-full text-xs font-semibold transition {{ request()->routeIs('pemeliharaan.*') ? 'bg-[#E15888] text-white shadow-xs' : 'text-[#4A583D] hover:text-[#B93968] hover:bg-white/80' }}">
                    Pengecekan &amp; Perbaikan
                </a>
            </nav>

            <!-- Right User & Logout -->
            <div class="flex items-center gap-2.5 shrink-0">
                <div class="hidden sm:flex items-center gap-2 pl-2 pr-3 py-1 rounded-full bg-[#FFF7FA] border border-[#F1D5DF]">
                    <div class="w-7 h-7 rounded-full bg-[#E15888] flex items-center justify-center text-white text-[11px] font-bold shrink-0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <div class="leading-tight">
                        <p class="text-xs font-bold text-[#2F3A26] max-w-[120px] truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] font-semibold {{ auth()->user()->isAdmin() ? 'text-[#48632C]' : 'text-[#B63563]' }}">
                            {{ auth()->user()->isAdmin() ? 'Admin (Teknisi)' : 'Aslab / Pengawas' }}
                        </p>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="hidden sm:block">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full border border-[#F1D5DF] bg-white hover:bg-[#FCE6EE] text-xs font-semibold text-[#B63563] transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                        </svg>
                        Keluar
                    </button>
                </form>

                <!-- Mobile Menu Toggle -->
                <button onclick="toggleMobileNav()" class="md:hidden p-2 rounded-xl border border-[#F1D5DF] text-[#4A583D] hover:bg-[#FCECF2]" aria-label="Buka menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Dropdown Navigation -->
        <div id="mobile-nav" class="hidden md:hidden border-t border-[#F1D5DF] bg-[#FFFDFB] px-4 py-3 space-y-1.5">
            <a href="{{ route('dashboard') }}"
               class="block px-4 py-2 rounded-2xl text-xs font-semibold {{ request()->routeIs('dashboard') ? 'bg-[#E15888] text-white' : 'text-[#435037] hover:bg-[#FCECF2]' }}">
                Dashboard
            </a>
            <a href="{{ route('ruangan.index') }}"
               class="block px-4 py-2 rounded-2xl text-xs font-semibold {{ request()->routeIs('ruangan.*') ? 'bg-[#E15888] text-white' : 'text-[#435037] hover:bg-[#FCECF2]' }}">
                Ruangan CBT
            </a>
            <a href="{{ route('perangkat.index') }}"
               class="block px-4 py-2 rounded-2xl text-xs font-semibold {{ request()->routeIs('perangkat.*') ? 'bg-[#E15888] text-white' : 'text-[#435037] hover:bg-[#FCECF2]' }}">
                Perangkat TI
            </a>
            <a href="{{ route('pemeliharaan.index') }}"
               class="block px-4 py-2 rounded-2xl text-xs font-semibold {{ request()->routeIs('pemeliharaan.*') ? 'bg-[#E15888] text-white' : 'text-[#435037] hover:bg-[#FCECF2]' }}">
                Pengecekan &amp; Perbaikan
            </a>
            <div class="pt-2 mt-2 border-t border-[#F3DCE4] flex items-center justify-between px-2">
                <div class="text-xs">
                    <span class="font-bold text-[#2F3A26]">{{ auth()->user()->name }}</span>
                    <span class="text-[#788766]">({{ auth()->user()->isAdmin() ? 'Admin' : 'User' }})</span>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs font-semibold text-[#C23B6A]">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <!-- Page Content -->
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Page Title Header -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2 pb-4 border-b border-[#EFE0E6]">
            <div class="min-w-0">
                <h1 class="font-serif italic text-2xl font-bold text-[#2F3A26] tracking-tight">@yield('header', 'Dashboard')</h1>
                @hasSection('subheader')
                    <p class="text-xs text-[#6E7D5E] mt-0.5">@yield('subheader')</p>
                @endif
            </div>
            <span class="self-start sm:self-auto inline-flex items-center gap-2 text-[11px] font-medium text-[#4D5D3E] bg-[#EEF3E6] border border-[#D4DFC4] px-3 py-1 rounded-full shrink-0">
                <span class="w-1.5 h-1.5 rounded-full bg-[#E15888]"></span>
                {{ auth()->user()->unit_kerja ?? 'Ruang CBT FK Unand' }}
            </span>
        </div>

        @if (session('success'))
            <div class="mb-5 flex items-start gap-3 p-4 rounded-2xl bg-[#EEF4E5] border border-[#C7DAA8] text-[#3B5124] text-sm shadow-xs">
                <svg class="w-5 h-5 text-[#678544] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 flex items-start gap-3 p-4 rounded-2xl bg-[#FCE6EE] border border-[#F2B8CD] text-[#A2234F] text-sm shadow-xs">
                <svg class="w-5 h-5 text-[#D84276] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 p-4 rounded-2xl bg-[#FCE6EE] border border-[#F2B8CD] text-[#A2234F] text-sm shadow-xs">
                <p class="font-semibold mb-1">Terdapat kesalahan pada input formulir:</p>
                <ul class="list-disc list-inside space-y-0.5 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t border-[#F1D5DF] bg-[#FFFDFB]/90 px-6 py-3.5 text-center text-xs text-[#7D8A6D]">
        <span class="font-serif italic text-[#C84977]">SIM-CBT FK Unand</span> &copy; {{ date('Y') }} Ruang CBT/UTBK Fakultas Kedokteran Universitas Andalas &bull; Magang Lab TKITI
    </footer>
</div>

<script>
    function toggleMobileNav() {
        document.getElementById('mobile-nav').classList.toggle('hidden');
    }
</script>
@stack('scripts')
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — SIM-CBT FK Unand</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Playfair+Display:ital,wght@0,600;0,700;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                        mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        .bg-editorial-grid {
            background-color: #FCF7F4;
            background-image:
                linear-gradient(to right, rgba(226, 178, 195, 0.16) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(226, 178, 195, 0.16) 1px, transparent 1px);
            background-size: 28px 28px;
        }
    </style>
</head>
<body class="min-h-screen bg-editorial-grid font-sans antialiased flex items-center justify-center p-4 text-[#2F3A26]">
<div class="w-full max-w-3xl bg-[#FFFDFB] rounded-3xl shadow-xl shadow-[#E15888]/10 border border-[#F1D5DF] overflow-hidden grid grid-cols-1 md:grid-cols-12">

    <!-- Left Editorial Blush & Sage Panel -->
    <div class="md:col-span-5 bg-gradient-to-br from-[#FBE3EC] via-[#FDF3F6] to-[#E8F0DC] p-8 flex flex-col justify-center relative overflow-hidden border-b md:border-b-0 md:border-r border-[#F1D5DF]">
        <div class="absolute -top-20 -right-20 w-56 h-56 rounded-full bg-[#F2A7C2]/30 blur-2xl"></div>
        <div class="absolute -bottom-20 -left-20 w-56 h-56 rounded-full bg-[#A8BE89]/30 blur-2xl"></div>

        <div class="relative z-10">
            <div class="w-12 h-12 rounded-2xl bg-white/90 border border-[#F0C8D6] shadow-xs flex items-center justify-center text-[#DC5484] mb-5">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 14.25h13.5m-13.5 0a3 3 0 01-3-3m3 3a3 3 0 100 6h13.5a3 3 0 100-6m-16.5-3a3 3 0 013-3h13.5a3 3 0 013 3m-19.5 0a4.5 4.5 0 01.9-2.7L5.737 5.1a3.375 3.375 0 012.7-1.35h7.126c1.062 0 2.062.5 2.7 1.35l2.587 3.45a4.5 4.5 0 01.9 2.7m0 0a3 3 0 01-3 3"/>
                </svg>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-white/80 text-[#B83B67] border border-[#F0C8D6] mb-3.5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#7F9A5C]"></span>
                Ruang CBT/UTBK FK Unand &bull; Lab TKITI
                <span class="w-1.5 h-1.5 rounded-full bg-[#7F9A5C]"></span>
            </span>
            <h1 class="font-serif italic text-2xl font-bold tracking-tight leading-snug text-[#2F3A26]">
                Manajemen Inventaris Infrastruktur TI Ruang CBT
            </h1>
        </div>
    </div>

    <!-- Right Form Panel -->
    <div class="md:col-span-7 p-8 sm:p-10 bg-[#FFFDFB] flex flex-col justify-center">
        <div class="mb-6">
            <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#C84A77] mb-1">Portal Autentikasi</p>
            <h2 class="font-serif italic text-2xl font-bold text-[#2F3A26]">Masuk ke Akun Anda</h2>
            <p class="text-xs text-[#6E7D5E] mt-1">Masukkan username atau email terdaftar untuk melanjutkan.</p>
        </div>

        @if (session('success'))
            <div class="mb-4 p-3 rounded-2xl bg-[#EEF4E5] border border-[#C7DAA8] text-[#3B5124] text-xs font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 p-3 rounded-2xl bg-[#FCE6EE] border border-[#F2B8CD] text-[#A2234F] text-xs font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" autocomplete="off" class="space-y-4">
            @csrf
            <div>
                <label for="login" class="block text-xs font-semibold text-[#435037] mb-1.5">Username atau Email</label>
                <input type="text" id="login" name="login" value="" required autofocus autocomplete="off"
                       placeholder="Masukkan username atau email"
                       class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] bg-[#FFFCFA] text-sm focus:outline-none focus:ring-2 focus:ring-[#E15888] focus:border-[#E15888] transition">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-[#435037] mb-1.5">Password</label>
                <input type="password" id="password" name="password" value="" required autocomplete="off"
                       placeholder="Masukkan password"
                       class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] bg-[#FFFCFA] text-sm focus:outline-none focus:ring-2 focus:ring-[#E15888] focus:border-[#E15888] transition">
            </div>

            <div class="flex items-center justify-between">
                <label class="inline-flex items-center gap-2 text-xs text-[#5B694B] cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-[#DFC2CD] text-[#E15888] focus:ring-[#E15888]">
                    <span>Ingat sesi saya</span>
                </label>
                <a href="{{ route('register') }}" class="text-xs font-semibold text-[#C84573] hover:text-[#A42E57]">
                    Belum punya akun? Daftar
                </a>
            </div>

            <button type="submit"
                    class="w-full py-2.5 px-5 rounded-full bg-[#E15888] hover:bg-[#CD4575] text-white font-semibold text-sm shadow-sm shadow-[#E15888]/25 transition">
                Masuk ke SIM-CBT FK Unand
            </button>
        </form>
    </div>
</div>
</body>
</html>

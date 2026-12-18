<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — SIM-CBT FK Unand</title>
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
<div class="w-full max-w-md bg-[#FFFDFB] rounded-3xl shadow-xl shadow-[#E15888]/10 border border-[#F1D5DF] p-8">
    <div class="mb-6 text-center">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#FCEAF0] text-[#B83B67] border border-[#F0C8D6] mb-3">
            <span class="w-1.5 h-1.5 rounded-full bg-[#7F9A5C]"></span>
            Ruang CBT FK Unand &bull; Lab TKITI
            <span class="w-1.5 h-1.5 rounded-full bg-[#7F9A5C]"></span>
        </span>
        <h1 class="font-serif italic text-2xl font-bold text-[#2F3A26]">Registrasi Akun Aslab / Pengawas</h1>
        <p class="text-xs text-[#6E7D5E] mt-1">Akun baru terdaftar dengan peran User (Aslab / Pengawas Ujian) dan password di-hash dengan bcrypt.</p>
    </div>

    @if ($errors->any())
        <div class="mb-4 p-3 rounded-2xl bg-[#FCE6EE] border border-[#F2B8CD] text-[#A2234F] text-xs">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-xs font-semibold text-[#435037] mb-1">Nama Lengkap <span class="text-[#D44374]">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required
                   placeholder="Contoh: Budi Santoso"
                   class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] bg-[#FFFCFA] text-sm focus:outline-none focus:ring-2 focus:ring-[#E15888]">
        </div>
        <div>
            <label for="username" class="block text-xs font-semibold text-[#435037] mb-1">Username <span class="text-[#D44374]">*</span></label>
            <input type="text" id="username" name="username" value="{{ old('username') }}" required
                   placeholder="Contoh: aslab_budi"
                   class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] bg-[#FFFCFA] text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#E15888]">
        </div>
        <div>
            <label for="email" class="block text-xs font-semibold text-[#435037] mb-1">Email (Opsional)</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   placeholder="nama@cbt-fk.unand.ac.id"
                   class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] bg-[#FFFCFA] text-sm focus:outline-none focus:ring-2 focus:ring-[#E15888]">
        </div>
        <div>
            <label for="unit_kerja" class="block text-xs font-semibold text-[#435037] mb-1">Unit / Peran Tugas</label>
            <input type="text" id="unit_kerja" name="unit_kerja" value="{{ old('unit_kerja') }}"
                   placeholder="Contoh: Aslab TKITI / Pengawas CBT"
                   class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] bg-[#FFFCFA] text-sm focus:outline-none focus:ring-2 focus:ring-[#E15888]">
        </div>
        <div>
            <label for="password" class="block text-xs font-semibold text-[#435037] mb-1">Password (min. 8 karakter) <span class="text-[#D44374]">*</span></label>
            <input type="password" id="password" name="password" required
                   class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] bg-[#FFFCFA] text-sm focus:outline-none focus:ring-2 focus:ring-[#E15888]">
        </div>
        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-[#435037] mb-1">Konfirmasi Password <span class="text-[#D44374]">*</span></label>
            <input type="password" id="password_confirmation" name="password_confirmation" required
                   class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] bg-[#FFFCFA] text-sm focus:outline-none focus:ring-2 focus:ring-[#E15888]">
        </div>

        <button type="submit" class="w-full py-2.5 px-5 rounded-full bg-[#E15888] hover:bg-[#CD4575] text-white font-semibold text-sm shadow-sm transition">
            Buat Akun Aslab / Pengawas
        </button>
    </form>

    <p class="mt-5 text-center text-xs text-[#6E7D5E]">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-[#C84573] hover:text-[#A42E57]">Masuk di sini</a>
    </p>
</div>
</body>
</html>

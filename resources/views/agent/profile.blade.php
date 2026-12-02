<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Konter — {{ $user->store_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0F172A; }
    </style>
</head>
<body class="min-h-screen text-slate-100 pb-16">

    <!-- Top Header Navigation -->
    <header class="sticky top-0 z-30 bg-slate-900/90 backdrop-blur border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-emerald-500 flex items-center justify-center text-slate-950 font-bold text-lg">S</div>
                <div>
                    <p class="text-xs text-slate-400">Panel Agen Konter,</p>
                    <h1 class="font-bold text-base sm:text-lg text-white leading-tight">{{ $user->store_name }}</h1>
                </div>
            </div>

            <nav class="hidden md:flex items-center gap-1 bg-slate-950 p-1 rounded-xl border border-slate-800">
                <a href="{{ route('agent.dashboard') }}" class="px-4 py-2 rounded-lg text-xs font-semibold text-slate-400 hover:text-white transition">
                    Beli Paket & Pulsa
                </a>
                <a href="{{ route('agent.history') }}" class="px-4 py-2 rounded-lg text-xs font-semibold text-slate-400 hover:text-white transition">
                    Riwayat & Struk
                </a>
                <a href="{{ route('agent.profile') }}" class="px-4 py-2 rounded-lg text-xs font-semibold bg-slate-800 text-white">
                    Profil Konter
                </a>
            </nav>

            <div class="flex items-center gap-3">
                <div class="bg-slate-950 border border-slate-800 px-4 py-2 rounded-xl text-right">
                    <p class="text-[11px] text-slate-400">Saldo Aktif</p>
                    <p class="text-sm sm:text-base font-bold text-emerald-400">
                        Rp {{ number_format($user->balance, 0, ',', '.') }}
                    </p>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="px-3.5 py-2.5 rounded-xl bg-slate-800 hover:bg-red-500/20 hover:text-red-400 border border-slate-700 text-xs font-semibold text-slate-300 transition">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 space-y-6">

        @if (session('success'))
            <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-xs space-y-1">
                @foreach ($errors->all() as $err)
                    <p>• {{ $err }}</p>
                @endforeach
            </div>
        @endif

        <!-- Kartu 1: Informasi & Biodata Konter -->
        <section class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl">
            <div class="flex items-center justify-between pb-4 mb-5 border-b border-slate-800">
                <div>
                    <h2 class="text-lg font-bold text-white">Biodata & Identitas Konter</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Nama konter akan otomatis tampil pada bagian atas struk transaksi pembeli.</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 uppercase">
                    Status: {{ $user->status }}
                </span>
            </div>

            <form action="{{ route('agent.profile.update') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Nama Konter / Toko</label>
                        <input type="text" name="store_name" value="{{ old('store_name', $user->store_name) }}" required
                            class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-sm text-white focus:outline-none focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Nama Pemilik</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                            class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-sm text-white focus:outline-none focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Nomor HP (WhatsApp)</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required
                            class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-sm text-white focus:outline-none focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Alamat Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                            class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-sm text-white focus:outline-none focus:border-emerald-500">
                    </div>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs font-bold transition">
                        Simpan Perubahan Biodata
                    </button>
                </div>
            </form>
        </section>

        <!-- Grid 2 Kolom: Ubah PIN Transaksi & Ubah Password -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Kartu 2: Ubah PIN Transaksi -->
            <section class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl">
                <h3 class="text-base font-bold text-white">Ubah PIN Transaksi (6 Digit)</h3>
                <p class="text-xs text-slate-400 mt-1 mb-5">PIN digunakan setiap kali melakukan pembelian paket/pulsa.</p>

                <form action="{{ route('agent.profile.pin') }}" method="POST" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">PIN Lama (6 Digit)</label>
                        <input type="password" name="current_pin" maxlength="6" pattern="\d{6}" required placeholder="••••••"
                            class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-sm tracking-widest text-white focus:outline-none focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">PIN Baru (6 Digit)</label>
                        <input type="password" name="new_pin" maxlength="6" pattern="\d{6}" required placeholder="••••••"
                            class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-sm tracking-widest text-white focus:outline-none focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Konfirmasi PIN Baru</label>
                        <input type="password" name="new_pin_confirmation" maxlength="6" pattern="\d{6}" required placeholder="••••••"
                            class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-sm tracking-widest text-white focus:outline-none focus:border-emerald-500">
                    </div>

                    <button type="submit"
                        class="w-full py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-bold transition mt-2">
                        Perbarui PIN Transaksi
                    </button>
                </form>
            </section>

            <!-- Kartu 3: Ubah Password Akun -->
            <section class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl">
                <h3 class="text-base font-bold text-white">Ubah Password Login</h3>
                <p class="text-xs text-slate-400 mt-1 mb-5">Gunakan minimal 6 karakter untuk keamanan akun konter.</p>

                <form action="{{ route('agent.profile.password') }}" method="POST" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Password Lama</label>
                        <input type="password" name="current_password" required placeholder="Masukkan password saat ini"
                            class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-sm text-white focus:outline-none focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Password Baru</label>
                        <input type="password" name="new_password" required placeholder="Minimal 6 karakter"
                            class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-sm text-white focus:outline-none focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Konfirmasi Password Baru</label>
                        <input type="password" name="new_password_confirmation" required placeholder="Ulangi password baru"
                            class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-sm text-white focus:outline-none focus:border-emerald-500">
                    </div>

                    <button type="submit"
                        class="w-full py-2.5 rounded-xl bg-slate-800 hover:bg-emerald-500 hover:text-slate-950 border border-slate-700 text-xs font-bold text-white transition mt-2">
                        Simpan Password Baru
                    </button>
                </form>
            </section>
        </div>
    </main>
</body>
</html>
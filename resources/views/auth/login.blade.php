<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk & Daftar Konter — SakuData Mitra Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0F172A; }
    </style>
</head>
<body class="min-h-screen text-slate-100 flex items-center justify-center p-4">

    <div class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-2 bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-2xl">
        
        <!-- Bagian Kiri: Branding & Value Proposition -->
        <div class="hidden lg:flex flex-col justify-between p-10 bg-gradient-to-br from-slate-900 via-slate-800 to-emerald-950/40 border-r border-slate-800">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-emerald-500 flex items-center justify-center text-slate-950 font-bold text-xl shadow-lg shadow-emerald-500/20">
                    S
                </div>
                <div>
                    <h1 class="font-bold text-xl tracking-tight text-white">SakuData</h1>
                    <p class="text-xs font-semibold tracking-widest text-emerald-400">MITRA DIGITAL</p>
                </div>
            </div>

            <div class="space-y-4">
                <span class="inline-block px-3 py-1 text-xs font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 rounded-full">
                    Server Pulsa & Bundling Grosir B2B
                </span>
                <h2 class="text-3xl font-bold leading-snug text-white">
                    Pusat Grosir Paket Data & Pulsa Termurah untuk Konter.
                </h2>
                <p class="text-slate-400 text-sm leading-relaxed">
                    Transaksi hitungan detik langsung terhubung ke server pusat, harga bundling khusus agen, dan cetak struk thermal siap pakai.
                </p>
            </div>

            <div class="text-xs text-slate-500">
                &copy; 2026 SakuData Mitra Digital. Sistem Reseller Resmi.
            </div>
        </div>

        <!-- Bagian Kanan: Form Login & Register -->
        <div class="p-8 sm:p-10 bg-slate-900/90">
            <!-- Logo Mobile -->
            <div class="flex lg:hidden items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-xl bg-emerald-500 flex items-center justify-center text-slate-950 font-bold text-lg">S</div>
                <div>
                    <h1 class="font-bold text-lg text-white">SakuData</h1>
                    <p class="text-[11px] font-semibold tracking-widest text-emerald-400">MITRA DIGITAL</p>
                </div>
            </div>

            <h3 id="form-title" class="text-2xl font-bold text-white">Selamat datang kembali</h3>
            <p id="form-subtitle" class="text-sm text-slate-400 mt-1">Masuk untuk mengelola transaksi dan saldo konter Anda.</p>

            <!-- Tab Switcher -->
            <div class="grid grid-cols-2 gap-2 p-1 bg-slate-950 border border-slate-800 rounded-xl mt-6">
                <button type="button" id="tab-login" onclick="switchTab('login')"
                    class="py-2.5 text-sm font-semibold rounded-lg bg-slate-800 text-white transition">
                    Masuk Agen
                </button>
                <button type="button" id="tab-register" onclick="switchTab('register')"
                    class="py-2.5 text-sm font-semibold rounded-lg text-slate-400 hover:text-white transition">
                    Daftar Konter Baru
                </button>
            </div>

            <!-- Alert Error Validasi -->
            @if ($errors->any())
                <div class="mt-4 p-3.5 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-xs space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- FORM LOGIN -->
            <form id="form-login" action="{{ route('login.post') }}" method="POST" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Nomor HP / Email</label>
                    <input type="text" name="login_id" value="{{ old('login_id') }}" required
                        placeholder="081234567890 atau agen@sakudata.id"
                        class="w-full px-4 py-3 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Password</label>
                    <input type="password" name="password" required placeholder="Masukkan password"
                        class="w-full px-4 py-3 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500">
                </div>

                <button type="submit"
                    class="w-full py-3 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold text-sm transition shadow-lg shadow-emerald-500/20">
                    Masuk ke Dashboard
                </button>
            </form>

            <!-- FORM REGISTER KONTER BARU -->
            <form id="form-register" action="{{ route('register.post') }}" method="POST" class="hidden mt-6 space-y-3.5">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Nama Konter</label>
                        <input type="text" name="store_name" required placeholder="Contoh: Berkah Cell"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Nama Pemilik</label>
                        <input type="text" name="name" required placeholder="Nama lengkap"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Nomor HP (WhatsApp)</label>
                        <input type="text" name="phone" required placeholder="08xxxxxxxxxx"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Email Aktif</label>
                        <input type="email" name="email" required placeholder="konter@email.com"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Password Akun</label>
                        <input type="password" name="password" required placeholder="Min. 6 karakter"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Buat PIN Transaksi (6 Digit)</label>
                        <input type="password" name="pin" maxlength="6" pattern="\d{6}" required placeholder="Contoh: 123456"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500">
                    </div>
                </div>

                <button type="submit"
                    class="w-full py-3 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold text-sm transition shadow-lg shadow-emerald-500/20">
                    Daftarkan Konter Sekarang
                </button>
            </form>

            <!-- Tombol Bantuan WhatsApp CS -->
            <div class="mt-6 pt-5 border-t border-slate-800">
                <a href="https://wa.me/6281100000000?text=Halo%20Admin%20SakuData,%20saya%20butuh%20bantuan%20aktivasi%20akun%20konter." target="_blank"
                    class="w-full py-2.5 px-4 rounded-xl border border-slate-700 hover:border-emerald-500/50 hover:bg-slate-800/60 text-slate-300 text-xs font-medium flex items-center justify-center gap-2 transition">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    Hubungi Admin CS untuk Aktivasi / Bantuan Akun
                </a>
            </div>
        </div>
    </div>

    <script>
        function switchTab(tab) {
            const formLogin = document.getElementById('form-login');
            const formRegister = document.getElementById('form-register');
            const tabLogin = document.getElementById('tab-login');
            const tabRegister = document.getElementById('tab-register');
            const title = document.getElementById('form-title');
            const subtitle = document.getElementById('form-subtitle');

            if (tab === 'login') {
                formLogin.classList.remove('hidden');
                formRegister.classList.add('hidden');
                tabLogin.className = 'py-2.5 text-sm font-semibold rounded-lg bg-slate-800 text-white transition';
                tabRegister.className = 'py-2.5 text-sm font-semibold rounded-lg text-slate-400 hover:text-white transition';
                title.innerText = 'Selamat datang kembali';
                subtitle.innerText = 'Masuk untuk mengelola transaksi dan saldo konter Anda.';
            } else {
                formLogin.classList.add('hidden');
                formRegister.classList.remove('hidden');
                tabRegister.className = 'py-2.5 text-sm font-semibold rounded-lg bg-slate-800 text-white transition';
                tabLogin.className = 'py-2.5 text-sm font-semibold rounded-lg text-slate-400 hover:text-white transition';
                title.innerText = 'Mulai jadi mitra kami';
                subtitle.innerText = 'Daftarkan konter Anda dan nikmati harga grosir terbaik.';
            }
        }
    </script>
</body>
</html>
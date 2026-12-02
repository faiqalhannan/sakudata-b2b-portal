<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Agen — {{ $user->store_name }}</title>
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
            <!-- Brand & Store Info -->
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-emerald-500 flex items-center justify-center text-slate-950 font-bold text-lg shadow-lg shadow-emerald-500/20">
                    S
                </div>
                <div>
                    <p class="text-xs text-slate-400">Selamat datang kembali,</p>
                    <h1 class="font-bold text-base sm:text-lg text-white leading-tight">{{ $user->store_name }}</h1>
                </div>
            </div>

            <!-- Menu Tab Navigasi -->
            <nav class="hidden md:flex items-center gap-1 bg-slate-950 p-1 rounded-xl border border-slate-800">
                <a href="{{ route('agent.dashboard') }}" class="px-4 py-2 rounded-lg text-xs font-semibold bg-slate-800 text-white">
                    Beli Paket & Pulsa
                </a>
                <a href="{{ route('agent.history') }}" class="px-4 py-2 rounded-lg text-xs font-semibold text-slate-400 hover:text-white transition">
                    Riwayat & Struk
                </a>
                <a href="{{ route('agent.profile') }}" class="px-4 py-2 rounded-lg text-xs font-semibold text-slate-400 hover:text-white transition">
                    Profil Konter
                </a>
            </nav>

            <!-- Balance & Logout -->
            <div class="flex items-center gap-3">
                <div class="bg-slate-950 border border-slate-800 px-4 py-2 rounded-xl text-right">
                    <p class="text-[11px] text-slate-400">Saldo Aktif</p>
                    <p class="text-sm sm:text-base font-bold text-emerald-400">
                        Rp {{ number_format($user->balance, 0, ',', '.') }}
                    </p>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" title="Keluar"
                        class="px-3.5 py-2.5 rounded-xl bg-slate-800 hover:bg-red-500/20 hover:text-red-400 border border-slate-700 text-xs font-semibold text-slate-300 transition">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 space-y-8">

        <!-- Notifikasi Sukses / Error -->
        @if (session('success'))
            <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-sm font-medium flex items-center justify-between">
                <span>{{ session('success') }}</span>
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

        <!-- Kotak Input Nomor HP Tujuan -->
        <section class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                <div>
                    <span class="text-xs font-bold tracking-wider uppercase text-emerald-400">Transaksi Baru</span>
                    <h2 class="text-xl sm:text-2xl font-bold text-white mt-0.5">Beli Paket & Pulsa</h2>
                </div>
                <span class="text-xs text-slate-400">Masukkan nomor pelanggan untuk deteksi operator otomatis</span>
            </div>

            <div class="relative mt-4">
                <label for="target_phone_input" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">
                    Nomor HP Tujuan
                </label>
                <div class="relative flex items-center">
                    <input type="tel" id="target_phone_input" value="{{ old('target_phone') }}"
                        placeholder="0812xxxxxxxx"
                        oninput="detectOperator(this.value)"
                        class="w-full pl-5 pr-44 py-4 rounded-xl bg-slate-950 border border-slate-700 text-xl sm:text-2xl font-bold tracking-wider text-white placeholder-slate-600 focus:outline-none focus:border-emerald-500 transition">

                    <!-- Lencana Operator Otomatis -->
                    <div id="operator-badge" class="hidden absolute right-3 px-3.5 py-2 rounded-lg bg-slate-800 border border-slate-700 flex items-center gap-2">
                        <span id="operator-dot" class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                        <span id="operator-name" class="text-xs sm:text-sm font-bold text-white">Operator</span>
                    </div>
                </div>
            </div>

            <!-- Filter Kategori Paket -->
            <div class="flex flex-wrap items-center gap-2 mt-6">
                <button type="button" onclick="filterCategory('all', this)"
                    class="cat-btn px-4 py-2 rounded-full text-xs font-semibold bg-emerald-500 text-slate-950 transition">
                    Semua Paket
                </button>
                <button type="button" onclick="filterCategory('bundling', this)"
                    class="cat-btn px-4 py-2 rounded-full text-xs font-semibold bg-slate-800 text-slate-300 hover:bg-slate-700 transition">
                    Bundling Hot
                </button>
                <button type="button" onclick="filterCategory('kuota_harian', this)"
                    class="cat-btn px-4 py-2 rounded-full text-xs font-semibold bg-slate-800 text-slate-300 hover:bg-slate-700 transition">
                    Kuota Harian
                </button>
                <button type="button" onclick="filterCategory('pulsa_reguler', this)"
                    class="cat-btn px-4 py-2 rounded-full text-xs font-semibold bg-slate-800 text-slate-300 hover:bg-slate-700 transition">
                    Pulsa Reguler
                </button>
            </div>
        </section>

        <!-- Grid Pilihan Produk -->
        <section>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-white">Pilihan Produk</h3>
                <span id="product-count" class="text-xs text-slate-400">{{ $products->count() }} produk tersedia</span>
            </div>

            <div id="product-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($products as $product)
                    <div class="product-card bg-slate-900 border border-slate-800 hover:border-emerald-500/50 rounded-2xl p-5 flex flex-col justify-between transition"
                        data-operator="{{ $product->operator->code }}"
                        data-category="{{ $product->category }}">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="px-2.5 py-1 rounded-md text-[11px] font-bold text-white"
                                    style="background-color: {{ $product->operator->badge_color }}33; border: 1px solid {{ $product->operator->badge_color }}66;">
                                    {{ $product->operator->name }}
                                </span>
                                @if ($product->is_hot)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-400 border border-amber-500/30">
                                        TERLARIS
                                    </span>
                                @endif
                            </div>

                            <h4 class="font-bold text-base text-white">{{ $product->name }}</h4>
                            <p class="text-xs text-slate-400 mt-1 line-clamp-2">{{ $product->description }}</p>
                        </div>

                        <div class="mt-5 pt-4 border-t border-slate-800/80 flex items-end justify-between gap-3">
                            <div>
                                @if ($product->suggested_retail_price)
                                    <p class="text-xs text-slate-500 line-through">
                                        Rp {{ number_format($product->suggested_retail_price, 0, ',', '.') }}
                                    </p>
                                @endif
                                <p class="text-lg font-bold text-emerald-400">
                                    Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                </p>
                            </div>

                            <button type="button"
                                onclick="openPinModal({{ $product->id }}, '{{ addslashes($product->name) }}', '{{ number_format($product->selling_price, 0, ',', '.') }}')"
                                class="px-5 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-xs transition shadow-lg shadow-emerald-500/10">
                                Beli
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Riwayat 5 Transaksi Terakhir -->
        <section id="riwayat-terbaru" class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <h3 class="text-base font-bold text-white mb-4">5 Transaksi Terakhir</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-800 text-[11px] uppercase text-slate-400">
                            <th class="py-3 px-3">Waktu</th>
                            <th class="py-3 px-3">No. Tujuan</th>
                            <th class="py-3 px-3">Produk</th>
                            <th class="py-3 px-3">Harga Agen</th>
                            <th class="py-3 px-3">SN / Keterangan</th>
                            <th class="py-3 px-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/70 text-xs">
                        @forelse ($recentTransactions as $trx)
                            <tr>
                                <td class="py-3 px-3 text-slate-400">{{ $trx->created_at->format('d M H:i') }}</td>
                                <td class="py-3 px-3 font-semibold text-white">{{ $trx->target_phone }}</td>
                                <td class="py-3 px-3 text-slate-300">{{ $trx->product->name }}</td>
                                <td class="py-3 px-3 font-semibold text-emerald-400">Rp {{ number_format($trx->agent_price, 0, ',', '.') }}</td>
                                <td class="py-3 px-3 font-mono text-slate-300">{{ $trx->sn ?? '-' }}</td>
                                <td class="py-3 px-3">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                        {{ strtoupper($trx->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-slate-500">Belum ada transaksi. Masukkan nomor HP di atas untuk mulai transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <!-- MODAL KONFIRMASI PIN TRANSAKSI -->
    <div id="pin-modal" class="hidden fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="w-full max-w-md bg-slate-900 border border-slate-700 rounded-2xl p-6 shadow-2xl">
            <h3 class="text-lg font-bold text-white">Konfirmasi Transaksi</h3>
            <p class="text-xs text-slate-400 mt-1">Periksa detail pesanan dan masukkan PIN transaksi 6 digit Anda.</p>

            <form action="{{ route('agent.purchase') }}" method="POST" class="mt-5 space-y-4">
                @csrf
                <input type="hidden" name="product_id" id="modal-product-id">
                <input type="hidden" name="target_phone" id="modal-target-phone">

                <div class="bg-slate-950 border border-slate-800 rounded-xl p-4 space-y-2 text-xs">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Nomor Tujuan:</span>
                        <span id="display-phone" class="font-bold text-white text-sm">-</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Paket Dipilih:</span>
                        <span id="display-product" class="font-semibold text-slate-200">-</span>
                    </div>
                    <div class="flex justify-between pt-2 border-t border-slate-800">
                        <span class="text-slate-400">Total Potong Saldo:</span>
                        <span id="display-price" class="font-bold text-emerald-400 text-sm">-</span>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">PIN Transaksi (6 Digit)</label>
                    <input type="password" name="pin" maxlength="6" pattern="\d{6}" required placeholder="••••••"
                        class="w-full px-4 py-3 rounded-xl bg-slate-950 border border-slate-700 text-center text-xl tracking-[0.5em] font-bold text-white focus:outline-none focus:border-emerald-500">
                </div>

                <div class="grid grid-cols-2 gap-3 pt-2">
                    <button type="button" onclick="closePinModal()"
                        class="py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition">
                        Batal
                    </button>
                    <button type="submit"
                        class="py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs font-bold transition">
                        Konfirmasi Bayar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Data prefix operator dari database MySQL
        const operatorsData = @json($operators);
        let activeOperatorCode = 'ALL';
        let activeCategory = 'all';

        function detectOperator(phoneInput) {
            // Bersihkan spasi/strip, ubah 628... jadi 08...
            let clean = phoneInput.replace(/\D/g, '');
            if (clean.startsWith('62')) {
                clean = '0' + clean.substring(2);
            }

            const badge = document.getElementById('operator-badge');
            const opName = document.getElementById('operator-name');
            const opDot = document.getElementById('operator-dot');

            if (clean.length < 4) {
                badge.classList.add('hidden');
                activeOperatorCode = 'ALL';
                applyFilters();
                return;
            }

            const prefix = clean.substring(0, 4);
            let matched = null;

            for (const op of operatorsData) {
                const prefixList = op.prefixes.split(',').map(p => p.trim());
                if (prefixList.includes(prefix)) {
                    matched = op;
                    break;
                }
            }

            if (matched) {
                badge.classList.remove('hidden');
                opName.innerText = matched.name;
                opDot.style.backgroundColor = matched.badge_color;
                activeOperatorCode = matched.code;
            } else {
                badge.classList.add('hidden');
                activeOperatorCode = 'ALL';
            }

            applyFilters();
        }

        function filterCategory(cat, btnElement) {
            activeCategory = cat;
            document.querySelectorAll('.cat-btn').forEach(btn => {
                btn.className = 'cat-btn px-4 py-2 rounded-full text-xs font-semibold bg-slate-800 text-slate-300 hover:bg-slate-700 transition';
            });
            btnElement.className = 'cat-btn px-4 py-2 rounded-full text-xs font-semibold bg-emerald-500 text-slate-950 transition';
            applyFilters();
        }

        function applyFilters() {
            const cards = document.querySelectorAll('.product-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const cardOp = card.getAttribute('data-operator');
                const cardCat = card.getAttribute('data-category');

                const matchOp = (activeOperatorCode === 'ALL' || cardOp === activeOperatorCode);
                const matchCat = (activeCategory === 'all' || cardCat === activeCategory);

                if (matchOp && matchCat) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });

            document.getElementById('product-count').innerText = visibleCount + ' produk tersedia';
        }

        function openPinModal(productId, productName, formattedPrice) {
            const phone = document.getElementById('target_phone_input').value.trim();
            if (phone.length < 10) {
                alert('Masukkan Nomor HP Tujuan minimal 10 digit terlebih dahulu!');
                document.getElementById('target_phone_input').focus();
                return;
            }

            document.getElementById('modal-product-id').value = productId;
            document.getElementById('modal-target-phone').value = phone;
            document.getElementById('display-phone').innerText = phone;
            document.getElementById('display-product').innerText = productName;
            document.getElementById('display-price').innerText = 'Rp ' + formattedPrice;

            document.getElementById('pin-modal').classList.remove('hidden');
        }

        function closePinModal() {
            document.getElementById('pin-modal').classList.add('hidden');
        }
    </script>
</body>
</html>
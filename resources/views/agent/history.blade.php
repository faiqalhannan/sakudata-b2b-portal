<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat & Struk — {{ $user->store_name }}</title>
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
                <a href="{{ route('agent.history') }}" class="px-4 py-2 rounded-lg text-xs font-semibold bg-slate-800 text-white">
                    Riwayat & Struk
                </a>
                <a href="{{ route('agent.profile') }}" class="px-4 py-2 rounded-lg text-xs font-semibold text-slate-400 hover:text-white transition">
                    Profil Konter
                </a>
            </nav>

            <div class="flex items-center gap-3">
                <button type="button" onclick="openTopupModal()"
                    class="bg-slate-950 hover:border-emerald-500/50 border border-slate-800 px-4 py-2 rounded-xl text-right transition">
                    <p class="text-[11px] text-slate-400">Saldo Aktif (+ Top Up)</p>
                    <p class="text-sm sm:text-base font-bold text-emerald-400">
                        Rp {{ number_format($user->balance, 0, ',', '.') }}
                    </p>
                </button>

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

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 space-y-8">

        @if (session('success'))
            <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        <!-- Filter & Pencarian Riwayat Transaksi -->
        <section class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-xl font-bold text-white">Riwayat Transaksi & Cetak Struk</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Klik "Cetak Struk" untuk mengatur harga jual eceran dan mencetak nota thermal.</p>
                </div>

                <form method="GET" action="{{ route('agent.history') }}" class="flex flex-wrap items-center gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari No. HP / SN / Kode TRX..."
                        class="px-3.5 py-2 rounded-xl bg-slate-950 border border-slate-700 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500">

                    <select name="status" onchange="this.form.submit()"
                        class="px-3.5 py-2 rounded-xl bg-slate-950 border border-slate-700 text-xs text-white focus:outline-none focus:border-emerald-500">
                        <option value="all" {{ request('status') === 'all' ? 'selected' : '' }}>Semua Status</option>
                        <option value="success" {{ request('status') === 'success' ? 'selected' : '' }}>Sukses</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Gagal</option>
                    </select>

                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs font-bold transition">
                        Cari
                    </button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-800 text-[11px] uppercase text-slate-400">
                            <th class="py-3 px-3">Waktu & Kode</th>
                            <th class="py-3 px-3">No. Tujuan</th>
                            <th class="py-3 px-3">Produk</th>
                            <th class="py-3 px-3">Harga Modal</th>
                            <th class="py-3 px-3">Nomor SN</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/70 text-xs">
                        @forelse ($transactions as $trx)
                            <tr class="hover:bg-slate-800/30">
                                <td class="py-3.5 px-3">
                                    <p class="font-semibold text-white">{{ $trx->created_at->format('d M Y, H:i') }}</p>
                                    <p class="text-[11px] font-mono text-slate-500">{{ $trx->trx_code }}</p>
                                </td>
                                <td class="py-3.5 px-3 font-bold text-white">{{ $trx->target_phone }}</td>
                                <td class="py-3.5 px-3 text-slate-300">{{ $trx->product->name }}</td>
                                <td class="py-3.5 px-3 font-semibold text-emerald-400">Rp {{ number_format($trx->agent_price, 0, ',', '.') }}</td>
                                <td class="py-3.5 px-3 font-mono text-slate-300">{{ $trx->sn ?? '-' }}</td>
                                <td class="py-3.5 px-3">
                                    @if ($trx->status === 'success')
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">SUKSES</span>
                                    @elseif ($trx->status === 'pending')
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/20">PENDING</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-red-500/10 text-red-400 border border-red-500/20">GAGAL</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-3 text-right">
                                    @if ($trx->status === 'success')
                                        <a href="{{ route('agent.receipt', $trx->id) }}" target="_blank"
                                            class="inline-block px-3.5 py-1.5 rounded-lg bg-slate-800 hover:bg-emerald-500 hover:text-slate-950 border border-slate-700 text-xs font-semibold text-white transition">
                                            Cetak Struk
                                        </a>
                                    @else
                                        <span class="text-slate-600">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-500">Tidak ada riwayat transaksi ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $transactions->links() }}
            </div>
        </section>

        <!-- Riwayat Pengajuan Top Up Saldo -->
        <section class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-white">Riwayat Pengajuan Top Up Saldo</h3>
                <button type="button" onclick="openTopupModal()"
                    class="px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs font-bold transition">
                    + Ajukan Top Up
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-800 text-[11px] uppercase text-slate-400">
                            <th class="py-3 px-3">Invoice</th>
                            <th class="py-3 px-3">Tanggal</th>
                            <th class="py-3 px-3">Metode</th>
                            <th class="py-3 px-3">Nominal</th>
                            <th class="py-3 px-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/70 text-xs">
                        @forelse ($deposits as $dep)
                            <tr>
                                <td class="py-3 px-3 font-mono font-semibold text-white">{{ $dep->invoice_code }}</td>
                                <td class="py-3 px-3 text-slate-400">{{ $dep->created_at->format('d M Y, H:i') }}</td>
                                <td class="py-3 px-3 text-slate-300">{{ $dep->payment_method }}</td>
                                <td class="py-3 px-3 font-bold text-emerald-400">Rp {{ number_format($dep->amount, 0, ',', '.') }}</td>
                                <td class="py-3 px-3">
                                    @if ($dep->status === 'approved')
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-500/10 text-emerald-400">DISETUJUI</span>
                                    @elseif ($dep->status === 'pending')
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-500/10 text-amber-400">MENUNGGU ADMIN</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-red-500/10 text-red-400">DITOLAK</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-slate-500">Belum ada pengajuan isi saldo.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <!-- MODAL TOP UP SALDO -->
    <div id="topup-modal" class="hidden fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="w-full max-w-md bg-slate-900 border border-slate-700 rounded-2xl p-6 shadow-2xl">
            <h3 class="text-lg font-bold text-white">Ajukan Top Up Saldo Deposit</h3>
            <p class="text-xs text-slate-400 mt-1">Pilih nominal deposit dan metode transfer ke rekening pusat.</p>

            <form action="{{ route('agent.deposit') }}" method="POST" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">Nominal Cepat</label>
                    <div class="grid grid-cols-3 gap-2">
                        <button type="button" onclick="setAmount(100000)" class="py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-semibold">Rp 100.000</button>
                        <button type="button" onclick="setAmount(500000)" class="py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-semibold">Rp 500.000</button>
                        <button type="button" onclick="setAmount(1000000)" class="py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-semibold">Rp 1.000.000</button>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Nominal Deposit (Min. Rp 50.000)</label>
                    <input type="number" name="amount" id="topup-amount" min="50000" step="1000" required placeholder="Contoh: 250000"
                        class="w-full px-4 py-3 rounded-xl bg-slate-950 border border-slate-700 text-sm font-bold text-white focus:outline-none focus:border-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Metode Pembayaran</label>
                    <select name="payment_method" required
                        class="w-full px-4 py-3 rounded-xl bg-slate-950 border border-slate-700 text-sm text-white focus:outline-none focus:border-emerald-500">
                        <option value="BCA">Transfer Bank BCA (1234567890 a.n. Pusat Server TGP)</option>
                        <option value="BRI">Transfer Bank BRI (0987654321 a.n. Pusat Server TGP)</option>
                        <option value="Mandiri">Transfer Bank Mandiri (1122334455 a.n. Pusat Server TGP)</option>
                        <option value="QRIS">QRIS Instant</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-2">
                    <button type="button" onclick="closeTopupModal()"
                        class="py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition">
                        Batal
                    </button>
                    <button type="submit"
                        class="py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs font-bold transition">
                        Kirim Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openTopupModal() {
            document.getElementById('topup-modal').classList.remove('hidden');
        }
        function closeTopupModal() {
            document.getElementById('topup-modal').classList.add('hidden');
        }
        function setAmount(val) {
            document.getElementById('topup-amount').value = val;
        }
    </script>
</body>
</html>
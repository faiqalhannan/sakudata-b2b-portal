<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Server — SakuData</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0F172A; }
    </style>
</head>
<body class="min-h-screen text-slate-100 pb-16">

    <!-- Header Super Admin -->
    <header class="sticky top-0 z-30 bg-slate-900/90 backdrop-blur border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-amber-500 flex items-center justify-center text-slate-950 font-bold text-lg shadow-lg shadow-amber-500/20">
                    A
                </div>
                <div>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/10 text-amber-400 border border-amber-500/30">
                        SUPER ADMIN SERVER
                    </span>
                    <h1 class="font-bold text-base sm:text-lg text-white leading-tight mt-0.5">{{ $admin->store_name }}</h1>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-red-500/20 hover:text-red-400 border border-slate-700 text-xs font-semibold text-slate-300 transition">
                    Keluar Admin
                </button>
            </form>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 space-y-8">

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

        <!-- Baris 4 KPI Metrics -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                <p class="text-xs text-slate-400">Total Omzet Hari Ini</p>
                <p class="text-2xl font-bold text-white mt-1.5">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                <p class="text-xs text-slate-400">Estimasi Profit Bersih Hari Ini</p>
                <p class="text-2xl font-bold text-emerald-400 mt-1.5">Rp {{ number_format($todayProfit, 0, ',', '.') }}</p>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                <p class="text-xs text-slate-400">Transaksi Sukses Hari Ini</p>
                <p class="text-2xl font-bold text-white mt-1.5">{{ $todaySuccessCount }} <span class="text-xs font-normal text-slate-400">Trx</span></p>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                <p class="text-xs text-slate-400">Pending Approval Deposit</p>
                <p class="text-2xl font-bold text-amber-400 mt-1.5">{{ $pendingDeposits->count() }} <span class="text-xs font-normal text-slate-400">Konter</span></p>
            </div>
        </section>

        <!-- Permintaan Approval Deposit Konter -->
        <section class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl">
            <h2 class="text-lg font-bold text-white mb-1">Permintaan Deposit Saldo Konter</h2>
            <p class="text-xs text-slate-400 mb-5">Pastikan mutasi rekening bank sudah masuk sebelum klik Approve.</p>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-800 text-[11px] uppercase text-slate-400">
                            <th class="py-3 px-3">Invoice & Waktu</th>
                            <th class="py-3 px-3">Nama Konter</th>
                            <th class="py-3 px-3">Metode</th>
                            <th class="py-3 px-3">Nominal Deposit</th>
                            <th class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/70 text-xs">
                        @forelse ($pendingDeposits as $dep)
                            <tr>
                                <td class="py-3.5 px-3">
                                    <p class="font-mono font-semibold text-white">{{ $dep->invoice_code }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $dep->created_at->format('d M Y, H:i') }}</p>
                                </td>
                                <td class="py-3.5 px-3">
                                    <p class="font-bold text-white">{{ $dep->user->store_name }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $dep->user->phone }}</p>
                                </td>
                                <td class="py-3.5 px-3">
                                    <span class="px-2.5 py-1 rounded-md bg-slate-800 border border-slate-700 font-semibold text-slate-200">
                                        {{ $dep->payment_method }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-3 font-bold text-emerald-400 text-sm">
                                    Rp {{ number_format($dep->amount, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-3 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <form action="{{ route('admin.deposit.approve', $dep->id) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="px-3.5 py-1.5 rounded-lg bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-xs transition">
                                                Approve
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.deposit.reject', $dep->id) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="px-3.5 py-1.5 rounded-lg bg-red-500/10 hover:bg-red-500 hover:text-white border border-red-500/30 text-red-400 font-semibold text-xs transition">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-slate-500">Tidak ada permintaan deposit yang menunggu persetujuan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
        
        <!-- Form Tambah Produk Baru (Kode TGP) -->
     <section class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl">
         <h2 class="text-lg font-bold text-white mb-1">Tambah Produk Paket / Pulsa Baru</h2>
         <p class="text-xs text-slate-400 mb-5">Pastikan Kode Produk TGP sama persis dengan kode yang ada di software Tiga Putri.</p>

         <form action="{{ route('admin.product.store') }}" method="POST" class="space-y-4">
             @csrf
             <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                 <div>
                     <label class="block text-xs font-semibold text-slate-300 mb-1">Operator</label>
                     <select name="operator_id" required
                         class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-xs text-white focus:outline-none focus:border-emerald-500">
                         @foreach ($operators as $op)
                             <option value="{{ $op->id }}">{{ $op->name }}</option>
                         @endforeach
                     </select>
                 </div>

                 <div>
                     <label class="block text-xs font-semibold text-slate-300 mb-1">Kode Produk TGP</label>
                     <input type="text" name="tgp_code" required placeholder="Contoh: TSEL25GB"
                         class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-xs font-mono uppercase text-white focus:outline-none focus:border-emerald-500">
                 </div>

                 <div>
                     <label class="block text-xs font-semibold text-slate-300 mb-1">Nama Paket di Web</label>
                     <input type="text" name="name" required placeholder="Contoh: Bundling Data 25GB 30 Hari"
                         class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-xs text-white focus:outline-none focus:border-emerald-500">
                 </div>

                 <div>
                     <label class="block text-xs font-semibold text-slate-300 mb-1">Kategori</label>
                     <select name="category" required
                         class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-xs text-white focus:outline-none focus:border-emerald-500">
                         <option value="bundling">Bundling Hot</option>
                         <option value="kuota_harian">Kuota Harian</option>
                         <option value="pulsa_reguler">Pulsa Reguler</option>
                     </select>
                 </div>
             </div>

             <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                 <div>
                     <label class="block text-xs font-semibold text-slate-300 mb-1">Harga Modal TGP (Rp)</label>
                     <input type="number" name="modal_price" min="0" required placeholder="55000"
                         class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-xs text-white focus:outline-none focus:border-emerald-500">
                 </div>

                 <div>
                     <label class="block text-xs font-semibold text-slate-300 mb-1">Margin Profit (+Rp)</label>
                     <input type="number" name="margin" min="0" value="500" required
                         class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-xs text-amber-400 font-bold focus:outline-none focus:border-emerald-500">
                 </div>

                 <div>
                     <label class="block text-xs font-semibold text-slate-300 mb-1">Harga Coret / Eceran (Opsional)</label>
                     <input type="number" name="suggested_retail_price" min="0" placeholder="62000"
                         class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-xs text-white focus:outline-none focus:border-emerald-500">
                 </div>

                 <div>
                     <label class="block text-xs font-semibold text-slate-300 mb-1">Deskripsi Singkat</label>
                     <input type="text" name="description" placeholder="Kuota utama 24 jam..."
                         class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-xs text-white focus:outline-none focus:border-emerald-500">
                 </div>
             </div>

             <div class="flex items-center justify-between pt-2">
                 <label class="inline-flex items-center gap-2 text-xs text-slate-300 cursor-pointer">
                     <input type="checkbox" name="is_hot" value="1" class="rounded bg-slate-950 border-slate-700 text-emerald-500">
                     Tandai sebagai Produk Terlaris (Badge TERLARIS)
                 </label>

                 <button type="submit"
                     class="px-5 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs font-bold transition">
                     + Simpan Produk Baru
                 </button>
             </div>
         </form>
     </section>

        <!-- Pengaturan Margin Harga Jual -->
        <section class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-6 border-b border-slate-800">
                <div>
                    <h2 class="text-lg font-bold text-white">Pengaturan Margin & Harga Jual Agen</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Atur keuntungan massal untuk semua paket sekaligus atau ubah per produk.</p>
                </div>

                <!-- Form Bulk Margin Global -->
                <form action="{{ route('admin.margin.global') }}" method="POST" class="flex items-center gap-2">
                    @csrf
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-xs text-slate-400">+ Rp</span>
                        <input type="number" name="global_margin" min="0" step="50" required placeholder="500"
                            class="w-36 pl-11 pr-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-xs font-bold text-white focus:outline-none focus:border-amber-500">
                    </div>
                    <button type="submit"
                        class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-bold transition">
                        Terapkan ke Semua Produk
                    </button>
                </form>
            </div>

            <div class="overflow-x-auto mt-5">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-800 text-[11px] uppercase text-slate-400">
                            <th class="py-3 px-3">Kode TGP</th>
                            <th class="py-3 px-3">Operator & Produk</th>
                            <th class="py-3 px-3">Modal TGP (Rp)</th>
                            <th class="py-3 px-3">Margin (+Rp)</th>
                            <th class="py-3 px-3">Harga Agen</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-3 text-right">Simpan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/70 text-xs">
                        @foreach ($products as $prod)
                            <tr>
                                <td class="py-3 px-3 font-mono font-semibold text-slate-300">{{ $prod->tgp_code }}</td>
                                <td class="py-3 px-3">
                                    <span class="text-[10px] font-bold text-emerald-400">{{ $prod->operator->name }}</span>
                                    <p class="font-semibold text-white">{{ $prod->name }}</p>
                                </td>
                                <td class="py-3 px-3">
                                    <input type="number" name="modal_price" form="update-prod-{{ $prod->id }}" value="{{ intval($prod->modal_price) }}" required
                                        class="w-28 px-2.5 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                                </td>
                                <td class="py-3 px-3">
                                    <input type="number" name="margin" form="update-prod-{{ $prod->id }}" value="{{ intval($prod->margin) }}" required
                                        class="w-24 px-2.5 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-amber-400 font-bold">
                                </td>
                                <td class="py-3 px-3 font-bold text-emerald-400">
                                    Rp {{ number_format($prod->selling_price, 0, ',', '.') }}
                                </td>
                                <td class="py-3 px-3">
                                    <form action="{{ route('admin.product.toggle', $prod->id) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="px-2.5 py-1 rounded-full text-[11px] font-bold transition {{ $prod->is_available ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30' : 'bg-red-500/10 text-red-400 border border-red-500/30' }}">
                                            {{ $prod->is_available ? 'AKTIF' : 'GANGGUAN' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="py-3 px-3 text-right">
                                    <form id="update-prod-{{ $prod->id }}" action="{{ route('admin.margin.product', $prod->id) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-emerald-500 hover:text-slate-950 border border-slate-700 text-xs font-semibold text-white transition">
                                            Update
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
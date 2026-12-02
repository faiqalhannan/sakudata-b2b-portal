<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk {{ $transaction->trx_code }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; padding: 0 !important; }
            #receipt-paper { box-shadow: none !important; border: none !important; width: 58mm !important; margin: 0 !important; }
        }
    </style>
</head>
<body class="min-h-screen bg-slate-950 text-slate-900 flex flex-col items-center justify-center p-4">

    <!-- Panel Kontrol Harga Jual Eceran Konter (Tidak Ikut Tercetak) -->
    <div class="no-print w-full max-w-sm bg-slate-900 border border-slate-800 text-slate-100 rounded-2xl p-4 mb-5 space-y-3">
        <p class="text-xs font-semibold text-emerald-400">Pengaturan Struk Konter</p>
        <div>
            <label class="block text-[11px] text-slate-400 mb-1">Harga Jual ke Pembeli (Rp)</label>
            <input type="number" id="custom-retail-price" value="{{ intval($transaction->retail_price) }}"
                oninput="updateReceiptPrice(this.value)"
                class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-sm font-bold text-white">
        </div>
        <div class="grid grid-cols-2 gap-2 pt-1">
            <button type="button" onclick="window.print()"
                class="py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs font-bold transition">
                Print Struk (58mm/80mm)
            </button>
            <button type="button" onclick="window.close()"
                class="py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition">
                Tutup
            </button>
        </div>
    </div>

    <!-- Kertas Struk Thermal Putih -->
    <div id="receipt-paper" class="w-full max-w-[300px] bg-white text-black p-5 rounded-lg shadow-2xl font-mono text-xs leading-relaxed">
        <div class="text-center border-b border-dashed border-black pb-3 mb-3">
            <h1 class="font-bold text-sm uppercase">{{ $user->store_name }}</h1>
            <p class="text-[10px]">Agen Pulsa & Paket Data Resmi</p>
            <p class="text-[10px]">Telp: {{ $user->phone }}</p>
        </div>

        <div class="space-y-1 text-[11px] border-b border-dashed border-black pb-3 mb-3">
            <div class="flex justify-between">
                <span>TGL:</span>
                <span>{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="flex justify-between">
                <span>TRX:</span>
                <span>{{ $transaction->trx_code }}</span>
            </div>
            <div class="flex justify-between">
                <span>STATUS:</span>
                <span class="font-bold">BERHASIL</span>
            </div>
        </div>

        <div class="space-y-1.5 text-[11px] border-b border-dashed border-black pb-3 mb-3">
            <div>
                <p class="text-[10px] text-gray-600">PRODUK:</p>
                <p class="font-bold">{{ $transaction->product->name }}</p>
            </div>
            <div>
                <p class="text-[10px] text-gray-600">NOMOR TUJUAN:</p>
                <p class="font-bold text-xs">{{ $transaction->target_phone }}</p>
            </div>
            <div>
                <p class="text-[10px] text-gray-600">SERIAL NUMBER (SN):</p>
                <p class="font-bold break-all">{{ $transaction->sn }}</p>
            </div>
        </div>

        <div class="flex justify-between items-center font-bold text-sm border-b border-dashed border-black pb-3 mb-3">
            <span>TOTAL BAYAR</span>
            <span id="receipt-total-display">Rp {{ number_format($transaction->retail_price, 0, ',', '.') }}</span>
        </div>

        <div class="text-center text-[10px] space-y-1">
            <p class="font-bold">TERIMA KASIH</p>
            <p>Simpan struk ini sebagai bukti transaksi yang sah.</p>
        </div>
    </div>

    <script>
        function updateReceiptPrice(val) {
            const num = parseInt(val) || 0;
            document.getElementById('receipt-total-display').innerText = 'Rp ' + num.toLocaleString('id-ID');
        }
    </script>
</body>
</html>
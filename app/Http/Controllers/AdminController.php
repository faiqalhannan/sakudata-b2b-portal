<?php

namespace App\Http\Controllers;

use App\Models\BalanceMutation;
use App\Models\Deposit;
use App\Models\Operator;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    private function checkAdmin()
    {
        /** @var User $user */
        $user = Auth::user();
        if (!$user || $user->role !== 'admin') {
            abort(403, 'Akses ditolak. Halaman ini khusus Admin pemilik server.');
        }
        return $user;
    }

    public function dashboard()
    {
        $admin = $this->checkAdmin();

        $today = now()->toDateString();

        $todayRevenue = Transaction::whereDate('created_at', $today)
            ->where('status', 'success')
            ->sum('agent_price');

        $todayModal = Transaction::whereDate('created_at', $today)
            ->where('status', 'success')
            ->sum('modal_price');

        $todayProfit = $todayRevenue - $todayModal;

        $todaySuccessCount = Transaction::whereDate('created_at', $today)
            ->where('status', 'success')
            ->count();

        $pendingDeposits = Deposit::with('user')
            ->where('status', 'pending')
            ->latest()
            ->get();

        $products = Product::with('operator')
            ->orderBy('operator_id')
            ->orderBy('selling_price')
            ->get();

        $operators = Operator::where('is_active', true)->get();

        return view('admin.dashboard', compact(
         'admin',
         'todayRevenue',
         'todayProfit',
         'todaySuccessCount',
         'pendingDeposits',
         'products',
         'operators'
        ));
    }

    public function approveDeposit($id)
    {
        $admin = $this->checkAdmin();

        try {
            DB::transaction(function () use ($id, $admin) {
                $deposit = Deposit::where('id', $id)->lockForUpdate()->firstOrFail();

                if ($deposit->status !== 'pending') {
                    throw new \Exception('Pengajuan deposit ini sudah diproses sebelumnya.');
                }

                $agent = User::where('id', $deposit->user_id)->lockForUpdate()->firstOrFail();

                $balanceBefore = $agent->balance;
                $balanceAfter = $balanceBefore + $deposit->amount;

                // Tambah saldo agen
                $agent->balance = $balanceAfter;
                $agent->save();

                // Update status deposit
                $deposit->status = 'approved';
                $deposit->approved_by = $admin->id;
                $deposit->approved_at = now();
                $deposit->save();

                // Catat mutasi kredit saldo
                BalanceMutation::create([
                    'user_id' => $agent->id,
                    'reference_code' => $deposit->invoice_code,
                    'type' => 'credit',
                    'amount' => $deposit->amount,
                    'balance_before' => $balanceBefore,
                    'balance_after' => $balanceAfter,
                    'description' => 'Top Up Saldo Disetujui (' . $deposit->payment_method . ')',
                ]);
            });

            return back()->with('success', 'Deposit berhasil disetujui dan saldo agen otomatis bertambah!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function rejectDeposit($id)
    {
        $admin = $this->checkAdmin();

        $deposit = Deposit::findOrFail($id);
        if ($deposit->status !== 'pending') {
            return back()->with('error', 'Pengajuan deposit ini sudah diproses.');
        }

        $deposit->update([
            'status' => 'rejected',
            'approved_by' => $admin->id,
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Pengajuan deposit ditolak.');
    }

    public function updateGlobalMargin(Request $request)
    {
        $this->checkAdmin();

        $request->validate([
            'global_margin' => 'required|numeric|min:0',
        ]);

        $margin = $request->global_margin;

        // Hitung ulang selling_price = modal_price + margin baru untuk semua produk
        DB::table('products')->update([
            'margin' => $margin,
            'selling_price' => DB::raw("modal_price + {$margin}"),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Margin global seluruh produk berhasil diubah menjadi +Rp ' . number_format($margin, 0, ',', '.'));
    }

    public function updateProductMargin(Request $request, $id)
    {
        $this->checkAdmin();

        $request->validate([
            'modal_price' => 'required|numeric|min:0',
            'margin' => 'required|numeric|min:0',
        ]);

        $product = Product::findOrFail($id);
        $product->modal_price = $request->modal_price;
        $product->margin = $request->margin;
        $product->selling_price = $request->modal_price + $request->margin;
        $product->save();

        return back()->with('success', "Harga produk {$product->name} berhasil diperbarui!");
    }
    
    public function storeProduct(Request $request)
    {
        $this->checkAdmin();

        $request->validate([
         'operator_id' => 'required|exists:operators,id',
         'tgp_code' => 'required|string|max:50|unique:products,tgp_code',
         'name' => 'required|string|max:120',
         'category' => 'required|in:bundling,kuota_harian,pulsa_reguler',
         'modal_price' => 'required|numeric|min:0',
         'margin' => 'required|numeric|min:0',
         'suggested_retail_price' => 'nullable|numeric|min:0',
         'description' => 'nullable|string|max:255',
     ], [
         'tgp_code.unique' => 'Kode produk TGP tersebut sudah terdaftar!',
     ]);

     Product::create([
         'operator_id' => $request->operator_id,
         'tgp_code' => strtoupper(trim($request->tgp_code)),
         'name' => $request->name,
         'category' => $request->category,
         'description' => $request->description,
         'modal_price' => $request->modal_price,
         'margin' => $request->margin,
         'selling_price' => $request->modal_price + $request->margin,
         'suggested_retail_price' => $request->suggested_retail_price,
         'is_hot' => $request->has('is_hot'),
         'is_available' => true,
     ]);

        return back()->with('success', 'Produk baru berhasil ditambahkan ke katalog!');
    }

    public function toggleProductStatus($id)
    {
     $this->checkAdmin();

     $product = Product::findOrFail($id);
     $product->is_available = !$product->is_available;
     $product->save();

     $statusText = $product->is_available ? 'AKTIF (Tersedia)' : 'GANGGUAN (Disembunyikan)';
     return back()->with('success', "Status produk {$product->name} diubah menjadi {$statusText}.");
    }
}
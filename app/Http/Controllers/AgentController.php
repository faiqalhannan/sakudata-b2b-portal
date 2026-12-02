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
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AgentController extends Controller
{
    public function dashboard()
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $operators = Operator::where('is_active', true)->get();
        $products = Product::with('operator')
            ->where('is_available', true)
            ->orderBy('is_hot', 'desc')
            ->orderBy('selling_price', 'asc')
            ->get();

        $recentTransactions = Transaction::with('product')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('agent.dashboard', compact('user', 'operators', 'products', 'recentTransactions'));
    }

    public function purchase(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'target_phone' => 'required|string|min:10|max:15',
            'pin' => 'required|digits:6',
        ], [
            'target_phone.required' => 'Nomor HP tujuan wajib diisi.',
            'target_phone.min' => 'Nomor HP tujuan minimal 10 digit.',
            'pin.digits' => 'PIN Transaksi wajib 6 digit angka.',
        ]);

        /** @var User $user */
        $user = Auth::user();

        if (!Hash::check($request->pin, $user->pin)) {
            return back()->withInput()->with('error', 'PIN Transaksi salah! Silakan coba lagi.');
        }

        $product = Product::findOrFail($request->product_id);

        if (!$product->is_available) {
            return back()->withInput()->with('error', 'Produk sedang gangguan, silakan pilih paket lain.');
        }

        try {
            $trx = DB::transaction(function () use ($user, $product, $request) {
                $lockedUser = User::where('id', $user->id)->lockForUpdate()->first();

                if ($lockedUser->balance < $product->selling_price) {
                    throw new \Exception('Saldo deposit Anda tidak mencukupi. Silakan Top Up saldo terlebih dahulu.');
                }

                $balanceBefore = $lockedUser->balance;
                $balanceAfter = $balanceBefore - $product->selling_price;

                $lockedUser->balance = $balanceAfter;
                $lockedUser->save();

                $trxCode = 'TRX-' . date('Ymd') . '-' . strtoupper(Str::random(6));

                $transaction = Transaction::create([
                    'trx_code' => $trxCode,
                    'user_id' => $lockedUser->id,
                    'product_id' => $product->id,
                    'target_phone' => $request->target_phone,
                    'modal_price' => $product->modal_price,
                    'agent_price' => $product->selling_price,
                    'retail_price' => $product->suggested_retail_price ?? ($product->selling_price + 3000),
                    'sn' => 'SN-' . rand(100000000000, 999999999999),
                    'status' => 'success',
                    'tgp_raw_response' => 'SIMULASI_SUKSES_LOKAL',
                ]);

                BalanceMutation::create([
                    'user_id' => $lockedUser->id,
                    'reference_code' => $trxCode,
                    'type' => 'debit',
                    'amount' => $product->selling_price,
                    'balance_before' => $balanceBefore,
                    'balance_after' => $balanceAfter,
                    'description' => 'Pembelian ' . $product->name . ' ke ' . $request->target_phone,
                ]);

                return $transaction;
            });

            return redirect()->route('agent.dashboard')
                ->with('success', "Transaksi {$trx->trx_code} ke {$trx->target_phone} BERHASIL! SN: {$trx->sn}");
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function history(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $query = Transaction::with('product')
            ->where('user_id', $user->id)
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('target_phone', 'like', "%{$search}%")
                  ->orWhere('sn', 'like', "%{$search}%")
                  ->orWhere('trx_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $transactions = $query->paginate(15)->withQueryString();
        $deposits = Deposit::where('user_id', $user->id)->latest()->take(10)->get();

        return view('agent.history', compact('user', 'transactions', 'deposits'));
    }

    public function receipt($id)
    {
        /** @var User $user */
        $user = Auth::user();

        $transaction = Transaction::with('product')
            ->where('user_id', $user->id)
            ->findOrFail($id);

        return view('agent.receipt', compact('user', 'transaction'));
    }

    public function requestDeposit(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:50000',
            'payment_method' => 'required|string|in:BCA,BRI,Mandiri,QRIS',
        ], [
            'amount.min' => 'Minimal pengajuan Top Up saldo adalah Rp 50.000.',
        ]);

        /** @var User $user */
        $user = Auth::user();

        $invoiceCode = 'DEP-' . date('Ymd') . '-' . strtoupper(Str::random(5));

        Deposit::create([
            'user_id' => $user->id,
            'invoice_code' => $invoiceCode,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'status' => 'pending',
        ]);

        return back()->with('success', "Pengajuan Top Up {$invoiceCode} sebesar Rp " . number_format($request->amount, 0, ',', '.') . " berhasil dikirim! Menunggu persetujuan Admin.");
    }
    
    public function profile()
    {
        /** @var User $user */
        $user = Auth::user();

        return view('agent.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'store_name' => 'required|string|max:100',
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20|unique:users,phone,' . $user->id,
            'email' => 'required|email|unique:users,email,' . $user->id,
        ], [
            'phone.unique' => 'Nomor HP sudah digunakan oleh akun lain.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
        ]);

        $user->update([
            'store_name' => $request->store_name,
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
        ]);

        return back()->with('success', 'Biodata konter berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:6|confirmed',
        ], [
            'new_password.min' => 'Password baru minimal 6 karakter.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        /** @var User $user */
        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Password lama yang Anda masukkan salah!');
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password akun berhasil diubah!');
    }

    public function updatePin(Request $request)
    {
        $request->validate([
            'current_pin' => 'required|digits:6',
            'new_pin' => 'required|digits:6|confirmed',
        ], [
            'current_pin.digits' => 'PIN lama wajib 6 digit angka.',
            'new_pin.digits' => 'PIN baru wajib 6 digit angka.',
            'new_pin.confirmed' => 'Konfirmasi PIN baru tidak cocok.',
        ]);

        /** @var User $user */
        $user = Auth::user();

        if (!Hash::check($request->current_pin, $user->pin)) {
            return back()->with('error', 'PIN transaksi lama salah!');
        }

        $user->pin = Hash::make($request->new_pin);
        $user->save();

        return back()->with('success', 'PIN transaksi 6 digit berhasil diperbarui!');
    }
}
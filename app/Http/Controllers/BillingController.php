<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\SimilarityChecker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BillingController extends Controller
{
    public function index(Request $request)
    {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.transactions.index');
        }

        $packages = [
            ['id' => 'paket_1', 'name' => 'Paket Satuan (1 Jurnal)', 'quota' => 1, 'price' => 5000],
            ['id' => 'paket_2', 'name' => 'Paket Hemat (3 Jurnal)', 'quota' => 3, 'price' => 10000],
            ['id' => 'paket_3', 'name' => 'Paket Skripsi (5 Jurnal)', 'quota' => 5, 'price' => 25000],
            ['id' => 'paket_4', 'name' => 'Paket Borongan (10 Jurnal)', 'quota' => 10, 'price' => 40000],
        ];

        $selectedPackageId = $request->query('paket', 'paket_1');
        $transactions = Transaction::where('user_id', Auth::id())->latest()->get();

        return view('billing.index', compact('packages', 'transactions', 'selectedPackageId'));
    }

    public function store(Request $request, SimilarityChecker $checker)
    {
        $request->validate([
            'package_name' => 'required|string',
            'quota_amount' => 'required|integer|min:1',
            'price'        => 'required|integer|min:5001',
            'proof_image'  => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Validasi anti-manipulasi nominal (harga paket + kode unik 1..100)
        $basePrices = [
            1  => 5000,
            3  => 10000,
            5  => 25000,
            10 => 40000,
        ];

        $quota = (int) $request->quota_amount;
        $submittedPrice = (int) $request->price;

        if (!isset($basePrices[$quota])) {
            return back()->with('error', 'Paket kuota tidak valid.');
        }

        $minExpected = $basePrices[$quota] + 1;
        $maxExpected = $basePrices[$quota] + 100;

        if ($submittedPrice < $minExpected || $submittedPrice > $maxExpected) {
            return back()->with('error', 'Nominal transfer dengan kode unik tidak valid. Silakan muat ulang halaman.');
        }

        $file = $request->file('proof_image');
        $mimeType = $file->getMimeType();
        $base64Data = base64_encode(file_get_contents($file->getRealPath()));
        $path = 'data:' . $mimeType . ';base64,' . $base64Data;
        $user = Auth::user();

        // Cegah spam: maksimal 1 transaksi auto_approved yang belum diaudit admin
        $unverifiedCount = Transaction::where('user_id', $user->id)
            ->where('status', 'auto_approved')
            ->count();

        if ($unverifiedCount >= 1) {
            Transaction::create([
                'user_id'      => $user->id,
                'package_name' => $request->package_name,
                'quota_amount' => $quota,
                'price'        => $submittedPrice,
                'proof_image'  => $path,
                'status'       => 'pending',
            ]);

            return redirect()->route('billing.waiting')
                ->with('info', 'Bukti dikirim. Karena transaksi sebelumnya masih dalam tahap audit, top-up ini menunggu konfirmasi admin.');
        }

        // Simpan transaksi dengan status auto_approved & langsung tambah token
        Transaction::create([
            'user_id'      => $user->id,
            'package_name' => $request->package_name,
            'quota_amount' => $quota,
            'price'        => $submittedPrice,
            'proof_image'  => $path,
            'status'       => 'auto_approved',
        ]);

        $user->increment('download_quota', $quota);

        // Otomatis proses dokumen yang tertunda (need_confirm) jika ada
        $pendingSubmissions = $user->submissions()
            ->where('status', 'need_confirm')
            ->oldest()
            ->take($quota)
            ->get();

        foreach ($pendingSubmissions as $sub) {
            if (($user->fresh()->download_quota ?? 0) <= 0) {
                break;
            }

            $report = $checker->check($sub->extracted_text, $sub->title, [
                'exclude_bibliography' => true,
                'exclude_quotes'       => false,
                'min_words'            => 6,
            ]);

            $sub->update([
                'status'           => 'completed',
                'similarity_score' => $report['score'],
                'matched_words'    => $report['matched_words'],
                'total_words'      => $report['total_words'],
                'report_data'      => $report,
                'completed_at'     => now(),
            ]);

            $user->decrement('download_quota');
        }

        if ($pendingSubmissions->isNotEmpty()) {
            return redirect()->route('submissions.index')
                ->with('success', "Pembayaran diterima! +{$quota} token aktif dan dokumen tertunda Anda sudah diproses.");
        }

        return redirect()->route('submissions.create')
            ->with('success', "Pembayaran diterima! +{$quota} token langsung aktif. Silakan unggah dokumen Anda.");
    }

    public function waiting()
    {
        $pendingTransactions = Transaction::where('user_id', Auth::id())
            ->where('status', 'pending')
            ->latest()
            ->get();

        if ($pendingTransactions->isEmpty()) {
            return redirect()->route('dashboard')
                ->with('success', 'Pembayaran Anda telah dikonfirmasi.');
        }

        $pendingSubmissions = Auth::user()->submissions()
            ->where('status', 'need_confirm')
            ->latest()
            ->get();

        return view('billing.waiting', compact('pendingTransactions', 'pendingSubmissions'));
    }
}
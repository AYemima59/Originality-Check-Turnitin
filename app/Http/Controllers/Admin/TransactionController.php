<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\SimilarityChecker;

class TransactionController extends Controller
{
    // Halaman 1: Daftar Persetujuan & Audit Pembayaran
    public function index()
    {
        $transactions = Transaction::with('user')
            ->whereIn('status', ['pending', 'auto_approved'])
            ->latest()
            ->get();

        return view('transactions.index', compact('transactions'));
    }

    // Halaman 2: Histori Transaksi Selesai
    public function history()
    {
        $transactions = Transaction::with('user')
            ->whereIn('status', ['approved', 'rejected'])
            ->latest()
            ->get();

        return view('transactions.history', compact('transactions'));
    }

    public function approve(Transaction $transaction, SimilarityChecker $checker)
    {
        if ($transaction->status === 'approved') {
            return back()->with('error', 'Transaksi ini sudah disetujui sebelumnya.');
        }

        $wasAutoApproved = ($transaction->status === 'auto_approved');
        $transaction->update(['status' => 'approved']);

        if (!$wasAutoApproved && $transaction->user) {
            $user = $transaction->user;
            $user->increment('download_quota', $transaction->quota_amount);

            $pendingSubmissions = $user->submissions()
                ->where('status', 'need_confirm')
                ->oldest()
                ->take($transaction->quota_amount)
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

            return back()->with('success', "Transaksi disetujui! +{$transaction->quota_amount} token ditambahkan ke {$user->name}.");
        }

        return back()->with('success', "Mutasi Rp " . number_format($transaction->price, 0, ',', '.') . " dikonfirmasi valid dan dipindahkan ke Histori Transaksi.");
    }

    public function reject(Transaction $transaction)
    {
        if ($transaction->status === 'rejected') {
            return back()->with('error', 'Transaksi ini sudah ditolak sebelumnya.');
        }

        $wasAutoApproved = ($transaction->status === 'auto_approved');
        $transaction->update(['status' => 'rejected']);

        if ($wasAutoApproved && $transaction->user) {
            $user = $transaction->user;
            $deduct = min($user->download_quota ?? 0, $transaction->quota_amount);
            if ($deduct > 0) {
                $user->decrement('download_quota', $deduct);
            }
            return back()->with('success', "Transaksi ditolak dan {$deduct} token ditarik kembali dari akun {$user->name}.");
        }

        return back()->with('success', 'Transaksi pembayaran ditolak dan dipindahkan ke Histori Transaksi.');
    }
}
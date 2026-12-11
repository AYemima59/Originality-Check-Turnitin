<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\Transaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function show(Request $request, Submission $submission)
    {
        abort_unless($submission->user_id === $request->user()->id || $request->user()->isAdmin(), 403);

        if ($submission->status === 'need_confirm') {
            $hasPendingTrx = Transaction::where('user_id', $request->user()->id)
                ->where('status', 'pending')
                ->exists();

            if ($hasPendingTrx) {
                return redirect()->route('billing.waiting');
            }

            return redirect()->route('billing.index')
                ->with('error', 'Report belum dapat dibuka. Silakan selesaikan pembayaran QRIS terlebih dahulu.');
        }

        return view('reports.show', compact('submission'));
    }
}
@extends('layouts.app')
@section('title', 'My submissions')
@section('crumb', 'My submissions')

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">HISTORY &amp; REPORTS</div>
        <h1>My submissions</h1>
        <p>All documents you have uploaded for originality checking.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('submissions.create') }}">＋ New submission</a>
</div>

@php
    $hasPendingPayment = auth()->check()
        ? \App\Models\Transaction::where('user_id', auth()->id())->where('status', 'pending')->exists()
        : false;
@endphp

<div class="panel table-panel">
    @if($submissions->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">▤</div>
            <h3>No submissions yet</h3>
            <p>Upload your first document to generate a similarity report.</p>
            <a class="btn btn-primary" href="{{ route('submissions.create') }}">Check a document</a>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>DOCUMENT</th>
                    <th>DATE</th>
                    <th>SIMILARITY</th>
                    <th>STATUS</th>
                    <th>ACTION</th>
                </tr>
            </thead>
            <tbody>
            @foreach($submissions as $item)
                <tr>
                    <td>
                        <div class="file-cell">
                            <span class="file-icon">{{ strtoupper($item->file_type) }}</span>
                            <div>
                                <strong>{{ $item->title }}</strong>
                                <small>{{ $item->original_filename }}</small>
                            </div>
                        </div>
                    </td>
                    <td>{{ $item->created_at->format('d M Y') }}</td>
                    <td>
                        @if($item->status === 'completed')
                            <span class="score-pill {{ $item->similarity_score < 20 ? 'score-low' : ($item->similarity_score <= 35 ? 'score-mid' : 'score-high') }}">
                                {{ number_format($item->similarity_score, 2) }}%
                            </span>
                        @else
                            <span style="font-size:12px; color:#94a3b8; font-weight:600;">— Menunggu Proses</span>
                        @endif
                    </td>
                    <td>
                        @if($item->status === 'completed')
                            <span class="status-complete">● Completed</span>
                        @else
                            <span class="score-pill score-mid">● Need Confirm</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex; align-items:center; gap:12px;">
                            @if($item->status === 'completed')
                                <a class="row-action" href="{{ route('reports.show', $item) }}">View report →</a>
                            @else
                                @if($hasPendingPayment)
                                    <a class="row-action" href="{{ route('billing.waiting') }}" style="color:#b45309; font-weight:600;">
                                        Menunggu Persetujuan →
                                    </a>
                                @else
                                    <a class="row-action" href="{{ route('billing.index') }}" style="color:#dc2626; font-weight:600;">
                                        Bayar / Top Up →
                                    </a>
                                @endif
                            @endif

                            <form method="POST" action="{{ route('submissions.destroy', $item) }}" onsubmit="return confirm('Hapus riwayat dokumen ini?');" style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background:none; border:none; color:#ef4444; font-size:12px; cursor:pointer; padding:0;">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        @if($submissions->hasPages())
            <div style="padding:16px 20px; border-top:1px solid #e2e8f0;">
                {{ $submissions->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
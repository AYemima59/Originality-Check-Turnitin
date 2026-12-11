@extends('layouts.app')
@section('title','Overview')
@section('crumb','Overview')
@section('content')

<!-- ALERT KUOTA GRATIS (SEBELUM LOGIN & SETELAH LOGIN) -->
@guest
    <div class="notice" style="background:#eef7fc; border:1px solid #b6dcf2; color:#0c4a6e; margin-bottom:20px; display:flex; align-items:center; justify-content:space-between; gap:16px;">
        <div style="display:flex; align-items:flex-start; gap:12px;">
            <span style="font-size:18px;">🎁</span>
            <div>
                <strong>Promo Pengguna Baru: Kuota Gratis Cek Plagiarisme!</strong>
                <p style="margin:4px 0 0;">Daftar akun sekarang dan langsung dapatkan <strong>kuota gratis</strong> untuk pengecekan orisinalitas dokumen PDF/DOCX secara mendalam tanpa masuk repository.</p>
            </div>
        </div>
        <div style="display:flex; gap:8px; shrink:0;">
            <a href="{{ route('register') }}" class="btn btn-primary" style="white-space:nowrap;">Klaim Kuota Gratis →</a>
        </div>
    </div>
@else
    @php $quota = auth()->user()->download_quota ?? 0; @endphp
    <div class="notice" style="background:{{ $quota > 0 ? '#f0faf5' : '#fdf3f2' }}; border:1px solid {{ $quota > 0 ? '#a7e3c4' : '#f3b7b5' }}; color:{{ $quota > 0 ? '#126643' : '#9e3330' }}; margin-bottom:20px; display:flex; align-items:center; justify-content:space-between; gap:16px;">
        <div style="display:flex; align-items:flex-start; gap:12px;">
            <span style="font-size:18px;">{{ $quota > 0 ? '🎟️' : '⚠️' }}</span>
            <div>
                <strong>
                    {{ $quota > 0 ? "Kuota Gratis / Token Anda Aktif ({$quota} Token Tersedia)" : "Kuota Token Anda Habis (0 Token)" }}
                </strong>
                <p style="margin:4px 0 0;">
                    {{ $quota > 0 ? 'Setiap 1x pengecekan dokumen baru menggunakan 1 token. Anda dapat menambah kuota kapan saja via QRIS.' : 'Token Anda sudah habis. Silakan lakukan Top Up via QRIS agar dapat kembali mengunggah dan mengecek dokumen.' }}
                </p>
            </div>
        </div>
        <a href="{{ route('billing.index') }}" class="btn btn-primary" style="white-space:nowrap;">+ Top Up Kuota</a>
    </div>
@endguest

<div class="page-heading">
    <div>
        <div class="eyebrow">YOUR WORKSPACE</div>
        <h1>{{ auth()->check() ? 'Good to see you, ' . auth()->user()->name . '.' : 'Welcome to Originality Check.' }}</h1>
        <p>Review your document originality and manage your submissions.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('submissions.create') }}">＋ New submission</a>
</div>

<div class="stats-grid" style="grid-template-columns:repeat(4,1fr);">
    <div class="stat-card">
        <div class="stat-top"><span>Total submissions</span><span class="stat-icon blue">▤</span></div>
        <div class="stat-value">{{ $total ?? 0 }}</div>
        <div class="stat-foot">{{ $completed ?? 0 }} completed reports</div>
    </div>
    <div class="stat-card">
        <div class="stat-top"><span>Average similarity</span><span class="stat-icon purple">◉</span></div>
        <div class="stat-value">{{ number_format($average ?? 0, 1) }}<small>%</small></div>
        <div class="stat-foot">Across all checked files</div>
    </div>
    <div class="stat-card">
        <div class="stat-top"><span>Score distribution</span><span class="stat-icon green">✓</span></div>
        <div class="stat-value" style="font-size:18px;margin-top:18px;">
            <span style="color:#188458;">{{ $lowCount ?? 0 }} Low</span> ·
            <span style="color:#ad7a12;">{{ $midCount ?? 0 }} Mid</span> ·
            <span style="color:#c34e4b;">{{ $highCount ?? 0 }} High</span>
        </div>
        <div class="stat-foot">&lt;20% safe · 20–35% review · &gt;35% high</div>
    </div>
    <div class="stat-card">
        <div class="stat-top"><span>Indexed sources</span><span class="stat-icon blue">◈</span></div>
        <div class="stat-value">{{ number_format($sourceCount ?? 0) }}</div>
        <div class="stat-foot">Journals &amp; web sources cached</div>
    </div>
</div>

<div class="section-heading">
    <div>
        <h2>Recent submissions</h2>
        <p>Your latest document checks</p>
    </div>
    <a class="text-link" href="{{ route('submissions.index') }}">View all →</a>
</div>

@php
    $hasPendingPayment = auth()->check()
        ? \App\Models\Transaction::where('user_id', auth()->id())->where('status', 'pending')->exists()
        : false;
@endphp

<div class="panel table-panel">
    @if(!isset($recent) || $recent->isEmpty())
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
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @foreach($recent as $item)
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
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</div>

<div class="notice">
    <span>ⓘ</span>
    <div>
        <strong>Deep Research &amp; No Repository Active</strong>
        <p>Every check automatically scans academic indexes (OpenAlex, Crossref, DOAJ, Semantic Scholar) and web repositories while keeping your private submissions excluded from public indexing unless unchecked.</p>
    </div>
</div>
@endsection
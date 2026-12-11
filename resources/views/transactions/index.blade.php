@extends('layouts.app')
@section('title', 'Verifikasi Pembayaran')
@section('crumb', 'Verifikasi Pembayaran')

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">ADMINISTRATION</div>
        <h1>Verifikasi &amp; Audit Pembayaran QRIS</h1>
        <p>Cocokkan 3 digit kode unik pada mutasi masuk dengan bukti transfer member.</p>
    </div>
</div>

<div class="panel table-panel">
    @if($transactions->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">✓</div>
            <h3>Belum ada transaksi</h3>
            <p>Daftar pembayaran top-up member akan muncul di sini.</p>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>TANGGAL</th>
                    <th>MEMBER</th>
                    <th>PAKET &amp; KODE UNIK</th>
                    <th>BUKTI QRIS</th>
                    <th>STATUS</th>
                    <th>AKSI AUDIT</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $trx)
                    <tr>
                        <td>{{ $trx->created_at->format('d M Y, H:i') }}</td>
                        <td>
                            <strong>{{ $trx->user->name ?? 'User' }}</strong>
                            <small style="display:block; color:#64748b;">{{ $trx->user->email ?? '-' }}</small>
                        </td>
                        <td>
                            <strong>{{ $trx->package_name }}</strong> (+{{ $trx->quota_amount }} Token)
                            <div style="font-size:13px; color:#087fbd; font-weight:700;">
                                Rp {{ number_format($trx->price, 0, ',', '.') }}
                            </div>
                        </td>
                        <td>
                            @if($trx->proof_image)
                                <a href="{{ asset('storage/' . $trx->proof_image) }}" target="_blank" class="row-action" style="font-size:12px;">
                                    Lihat Bukti ↗
                                </a>
                            @else
                                <span style="font-size:12px; color:#94a3b8;">Tidak ada bukti</span>
                            @endif
                        </td>
                        <td>
                            @if($trx->status === 'approved')
                                <span class="score-pill score-low">● Terverifikasi</span>
                            @elseif($trx->status === 'auto_approved')
                                <span class="score-pill score-mid">● Auto-Cair (Audit)</span>
                            @elseif($trx->status === 'rejected')
                                <span class="score-pill score-high">● Ditolak</span>
                            @else
                                <span class="score-pill score-mid">● Menunggu</span>
                            @endif
                        </td>
                        <td>
                            @if(in_array($trx->status, ['pending', 'auto_approved']))
                                <div style="display:flex; gap:8px; align-items:center;">
                                    <form action="{{ route('admin.transactions.approve', $trx) }}" method="POST" style="margin:0;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-primary" style="padding:6px 12px; font-size:12px; background:#188458; border-color:#188458;">
                                            ✓ {{ $trx->status === 'auto_approved' ? 'Valid' : 'Approve' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.transactions.reject', $trx) }}" method="POST" onsubmit="return confirm('Tolak pembayaran ini{{ $trx->status === 'auto_approved' ? ' dan tarik kembali token user' : '' }}?');" style="margin:0;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-secondary" style="padding:6px 12px; font-size:12px; color:#dc2626; border-color:#fca5a5;">
                                            ✕ {{ $trx->status === 'auto_approved' ? 'Tolak & Tarik' : 'Reject' }}
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span style="font-size:12px; color:#94a3b8;">Selesai diaudit</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
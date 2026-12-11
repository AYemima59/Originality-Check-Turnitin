@extends('layouts.app')
@section('title', 'Histori Transaksi')
@section('crumb', 'Histori Transaksi')

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">ADMINISTRATION</div>
        <h1>Histori Transaksi Pembayaran</h1>
        <p>Arsip seluruh pembayaran QRIS member yang telah selesai diverifikasi atau ditolak.</p>
    </div>
    <a class="btn btn-secondary" href="{{ route('admin.transactions.index') }}">← Kembali ke Persetujuan</a>
</div>

<div class="panel table-panel">
    @if($transactions->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">▤</div>
            <h3>Belum ada histori transaksi</h3>
            <p>Transaksi yang sudah selesai diverifikasi atau ditolak akan tercatat di sini.</p>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>TANGGAL MASUK</th>
                    <th>MEMBER</th>
                    <th>PAKET &amp; NOMINAL</th>
                    <th>BUKTI QRIS</th>
                    <th>STATUS AKHIR</th>
                    <th>WAKTU VERIFIKASI</th>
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
                            @else
                                <span class="score-pill score-high">● Ditolak</span>
                            @endif
                        </td>
                        <td style="font-size:12.5px; color:#64748b;">
                            {{ $trx->updated_at->format('d M Y, H:i') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
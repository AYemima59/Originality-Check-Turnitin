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
                                @php
                                    $imgSrc = str_starts_with($trx->proof_image, 'data:')
                                        ? $trx->proof_image
                                        : asset('storage/' . $trx->proof_image);
                                @endphp
                                <button type="button" onclick="openProofModal('{{ $imgSrc }}')" class="row-action" style="background:none; border:none; padding:0; cursor:pointer; font-size:12px; color:#087fbd; font-weight:600;">
                                    Lihat Bukti ↗
                                </button>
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

<!-- Modal Preview Bukti Pembayaran -->
<div id="proofModal" onclick="closeProofModal()" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.75); z-index:9999; align-items:center; justify-content:center; padding:20px;">
    <div onclick="event.stopPropagation()" style="background:#fff; padding:16px; border-radius:12px; max-width:480px; width:100%; box-shadow:0 20px 25px -5px rgba(0,0,0,0.2);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
            <strong style="font-size:15px;">Bukti Transfer QRIS</strong>
            <button type="button" onclick="closeProofModal()" style="background:none; border:none; font-size:18px; cursor:pointer; color:#64748b;">✕</button>
        </div>
        <img id="proofModalImg" src="" alt="Bukti Transfer" style="width:100%; max-height:70vh; object-fit:contain; border-radius:8px; border:1px solid #e2e8f0;">
    </div>
</div>

<script>
function openProofModal(src) {
    document.getElementById('proofModalImg').src = src;
    document.getElementById('proofModal').style.display = 'flex';
}
function closeProofModal() {
    document.getElementById('proofModal').style.display = 'none';
    document.getElementById('proofModalImg').src = '';
}
</script>
@endsection
@extends('layouts.app')
@section('title', 'Menunggu Persetujuan Admin')
@section('crumb', 'Menunggu Persetujuan')

@section('content')
<div class="panel" style="max-width:620px; margin:24px auto; padding:36px 28px; text-align:center;">
    <div style="width:64px; height:64px; background:#fef9c3; color:#b45309; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:28px; margin:0 auto 16px;">
        ⏳
    </div>
    <div class="eyebrow" style="margin-bottom:6px;">VERIFIKASI PEMBAYARAN QRIS</div>
    <h1 style="margin:0 0 10px; font-size:22px; color:#142944;">Menunggu Persetujuan Admin</h1>
    <p style="font-size:14px; color:#64748b; line-height:1.6; margin:0 0 24px;">
        Terima kasih! Bukti pembayaran QRIS kamu sudah kami terima dan sedang dalam proses pengecekan oleh admin. Setelah disetujui, kuota token otomatis bertambah dan dokumen berstatus <strong>Need Confirm</strong> dapat segera diproses.
    </p>

    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:16px; text-align:left; margin-bottom:24px;">
        <div style="font-size:12px; font-weight:700; color:#475569; text-transform:uppercase; margin-bottom:10px;">Detail Transaksi Pending</div>
        @foreach($pendingTransactions as $trx)
            <div style="display:flex; justify-content:space-between; align-items:center; padding:8px 0; border-bottom:1px solid #e2e8f0; font-size:13.5px;">
                <div>
                    <strong>{{ $trx->package_name }}</strong> (+{{ $trx->quota_amount }} Token)
                    <div style="font-size:12px; color:#64748b;">Dikirim pada {{ $trx->created_at->format('d M Y, H:i') }}</div>
                </div>
                <span class="score-pill score-mid">● Menunggu Approval</span>
            </div>
        @endforeach

        @if($pendingSubmissions->isNotEmpty())
            <div style="margin-top:14px; font-size:12px; font-weight:700; color:#475569; text-transform:uppercase; margin-bottom:6px;">Dokumen Menunggu Konfirmasi</div>
            @foreach($pendingSubmissions as $sub)
                <div style="font-size:13px; color:#1e293b; padding:4px 0;">
                    • <strong>{{ $sub->title }}</strong> <span style="color:#ad7a12;">(Need Confirm)</span>
                </div>
            @endforeach
        @endif
    </div>

    <div style="display:flex; gap:10px; justify-content:center;">
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">← Kembali ke Dashboard</a>
        <a href="{{ route('billing.waiting') }}" class="btn btn-primary">↻ Cek Status Terbaru</a>
    </div>
</div>
@endsection
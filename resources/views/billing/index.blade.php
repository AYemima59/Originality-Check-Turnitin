@extends('layouts.app')
@section('title', 'Top-Up Kuota')
@section('crumb', 'Top-Up Kuota')

@section('content')
<style>
    .billing-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }
    .quota-badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 10px 16px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(16, 43, 78, 0.04);
    }
    .quota-badge-pill .dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #087fbd;
    }

    /* Grid 4 Kartu Paket */
    .pkg-cards-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }
    .pkg-select-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        cursor: pointer;
        transition: all 0.18s ease;
        position: relative;
        text-align: left;
    }
    .pkg-select-card:hover {
        border-color: #7dd3fc;
        transform: translateY(-2px);
    }
    .pkg-select-card.active {
        border-color: #087fbd;
        background: #f4faff;
        box-shadow: 0 8px 20px -6px rgba(8, 127, 189, 0.2);
    }
    .pkg-select-card .check-circle {
        position: absolute;
        top: 14px;
        right: 14px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 1.5px solid #cbd5e1;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        color: transparent;
        background: #ffffff;
        transition: all 0.15s;
    }
    .pkg-select-card.active .check-circle {
        background: #087fbd;
        border-color: #087fbd;
        color: #ffffff;
    }
    .pkg-card-tag {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        margin-bottom: 6px;
    }
    .pkg-select-card.active .pkg-card-tag {
        color: #087fbd;
    }
    .pkg-card-price {
        font-size: 22px;
        font-weight: 800;
        color: #142944;
        margin-bottom: 4px;
    }
    .pkg-card-quota {
        font-size: 13px;
        font-weight: 600;
        color: #475569;
    }

    /* Checkout 2 Kolom */
    .checkout-grid {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 20px;
        margin-bottom: 32px;
        align-items: start;
    }
    .checkout-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 4px 16px rgba(16, 43, 78, 0.03);
    }
    .step-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #eef7fc;
        color: #087fbd;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 99px;
        margin-bottom: 10px;
    }

    /* Box Rincian Harga */
    .summary-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 18px;
    }
    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13.5px;
        color: #475569;
        margin-bottom: 8px;
    }
    .summary-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 10px;
        border-top: 1px dashed #cbd5e1;
        margin-top: 8px;
    }
    .copy-btn {
        background: #eef7fc;
        color: #087fbd;
        border: 1px solid #bae6fd;
        border-radius: 6px;
        padding: 4px 10px;
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s;
    }
    .copy-btn:hover {
        background: #087fbd;
        color: #ffffff;
    }

    /* Custom Upload Dropzone */
    .upload-dropzone {
        border: 1.5px dashed #cbd5e1;
        border-radius: 12px;
        padding: 22px 16px;
        text-align: center;
        background: #fafafa;
        cursor: pointer;
        transition: all 0.15s;
        display: block;
    }
    .upload-dropzone:hover {
        border-color: #087fbd;
        background: #f4faff;
    }
    .upload-dropzone input[type="file"] {
        display: none;
    }

    /* QRIS Card Kanan */
    .qris-frame {
        background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        text-align: center;
    }
    .qris-img-box {
        background: #ffffff;
        padding: 12px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        display: inline-block;
        box-shadow: 0 6px 18px rgba(16, 43, 78, 0.06);
    }
    .qris-img-box img {
        width: 230px;
        height: 230px;
        object-fit: contain;
        display: block;
        border-radius: 6px;
    }

    @media (max-width: 960px) {
        .pkg-cards-grid { grid-template-columns: repeat(2, 1fr); }
        .checkout-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 520px) {
        .pkg-cards-grid { grid-template-columns: 1fr; }
    }
</style>

<!-- Header Halaman -->
<div class="billing-header">
    <div>
        <div class="eyebrow">BILLING &amp; QUOTA</div>
        <h1 style="margin:2px 0 4px;">Top-Up Token Pengecekan</h1>
        <p style="margin:0; color:#64748b; font-size:14px;">Pilih paket token, scan QRIS, dan langsung aktif otomatis dalam hitungan detik.</p>
    </div>

    <div class="quota-badge-pill">
        <span class="dot"></span>
        <div>
            <span style="display:block; font-size:11px; color:#64748b;">Sisa Saldo Token</span>
            <strong style="font-size:15px; color:#142944;">{{ auth()->user()->download_quota ?? 0 }} Token Tersedia</strong>
        </div>
    </div>
</div>

@if(session('error'))
    <div class="notice" style="border-color:#c34e4b; background:#fdf3f2; color:#9e3330; margin-bottom:20px;">
        <span>⚠</span>
        <div>
            <strong>Perhatian</strong>
            <p>{{ session('error') }}</p>
        </div>
    </div>
@endif

@if(session('success'))
    <div class="notice" style="border-color:#188458; background:#f0faf5; color:#126643; margin-bottom:20px;">
        <span>✓</span>
        <div>
            <strong>Berhasil</strong>
            <p>{{ session('success') }}</p>
        </div>
    </div>
@endif

<!-- LANGKAH 1: PILIH PAKET (4 KARTU INTERAKTIF) -->
<div style="margin-bottom:10px; display:flex; align-items:center; justify-content:space-between;">
    <span style="font-size:13px; font-weight:700; color:#142944;">1. Pilih Paket Token</span>
    <span style="font-size:12px; color:#64748b;">1 Token = 1x Cek Dokumen Lengkap</span>
</div>

<div class="pkg-cards-grid">
    @foreach($packages as $pkg)
        @php
            $isSelected = ($selectedPackageId ?? 'paket_1') === $pkg['id'];
        @endphp
        <button type="button"
                class="pkg-select-card {{ $isSelected ? 'active' : '' }}"
                data-id="{{ $pkg['id'] }}"
                data-name="{{ $pkg['name'] }}"
                data-quota="{{ $pkg['quota'] }}"
                data-price="{{ $pkg['price'] }}"
                onclick="selectPackageCard(this)">
            <span class="check-circle">✓</span>
            <div class="pkg-card-tag">{{ $pkg['quota'] }} Jurnal</div>
            <div class="pkg-card-price">Rp {{ number_format($pkg['price'], 0, ',', '.') }}</div>
            <div class="pkg-card-quota">{{ $pkg['name'] }}</div>
        </button>
    @endforeach
</div>

<!-- LANGKAH 2 & 3: CHECKOUT & SCAN QRIS -->
<div class="checkout-grid">
    <!-- Kiri: Rincian Pembayaran & Upload Bukti -->
    <div class="checkout-card">
        <span class="step-badge">2. RINCIAN &amp; KONFIRMASI BUKTI</span>
        <h3 style="margin:0 0 14px; font-size:17px; color:#142944;">Ringkasan Pembayaran</h3>

        <div class="summary-box">
            <div class="summary-row">
                <span id="summary-pkg-name">{{ $packages[0]['name'] }}</span>
                <strong id="summary-base-price">Rp {{ number_format($packages[0]['price'], 0, ',', '.') }}</strong>
            </div>
            <div class="summary-row">
                <span>Kode Unik Otomatis (Verifikasi Instan)</span>
                <strong id="summary-unique-code" style="color:#087fbd;">+Rp 0</strong>
            </div>
            <div class="summary-total">
                <div>
                    <span style="font-size:12px; color:#64748b; display:block;">Total Transfer Tepat</span>
                    <strong id="summary-total-price" style="font-size:21px; color:#087fbd;">Rp {{ number_format($packages[0]['price'], 0, ',', '.') }}</strong>
                </div>
                <button type="button" class="copy-btn" id="btn-copy-nominal" onclick="copyNominal()">
                    Salin Nominal
                </button>
            </div>
        </div>

        <form action="{{ route('billing.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="package_name" id="package_name" value="{{ $packages[0]['name'] }}">
            <input type="hidden" name="quota_amount" id="quota_amount" value="{{ $packages[0]['quota'] }}">
            <input type="hidden" name="price" id="price" value="{{ $packages[0]['price'] }}">

            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:13px; font-weight:600; color:#142944; margin-bottom:8px;">
                    Upload Screenshot Bukti Bayar QRIS
                </label>

                <label class="upload-dropzone" for="proof_image_input">
                    <div id="upload-placeholder">
                        <div style="font-size:24px; margin-bottom:6px; color:#087fbd;">⬆</div>
                        <div style="font-size:13.5px; font-weight:600; color:#142944;">Klik untuk pilih screenshot bukti transfer</div>
                        <div style="font-size:12px; color:#64748b; margin-top:2px;">Format JPG, PNG, atau JPEG (Maks. 2MB)</div>
                    </div>

                    <div id="upload-preview-box" style="display:none;">
                        <img id="proof-preview-img" src="" alt="Preview Bukti" style="max-height:130px; border-radius:8px; margin:0 auto 8px; border:1px solid #cbd5e1;">
                        <div id="proof-file-name" style="font-size:12px; font-weight:600; color:#087fbd;"></div>
                        <div style="font-size:11px; color:#64748b;">Klik lagi untuk mengganti gambar</div>
                    </div>

                    <input type="file" id="proof_image_input" name="proof_image" accept="image/*" required onchange="previewProofImage(this)">
                </label>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; padding:12px 18px; font-size:14px;">
                Kirim Bukti &amp; Aktifkan Token Sekarang →
            </button>
        </form>
    </div>

    <!-- Kanan: Kartu Scan QRIS -->
    <div class="checkout-card">
        <span class="step-badge">3. SCAN QRIS</span>
        <h3 style="margin:0 0 6px; font-size:17px; color:#142944;">Scan Kode QRIS</h3>
        <p style="margin:0 0 16px; font-size:13px; color:#64748b;">
            Mendukung semua e-wallet &amp; mobile banking (Dana, GoPay, OVO, ShopeePay, BCA, Mandiri, BRI, Jago).
        </p>

        <div class="qris-frame">
            <div class="qris-img-box">
                <img src="{{ asset('images/qris.jpeg') }}" alt="QRIS Originality Check">
            </div>

            <div style="margin-top:12px; font-size:12px; font-weight:700; color:#142944;">
                ORIGINALITY CHECK
            </div>

            <div style="margin-top:8px; background:#eef7fc; border:1px solid #bae6fd; border-radius:8px; padding:8px 12px; font-size:12px; color:#0c4a6e;">
                Pastikan nominal bayar sesuai hingga <strong>2–3 digit terakhir</strong> (<strong id="qris-side-total">Rp 0</strong>) agar token langsung cair otomatis.
            </div>

            <div style="margin-top:12px;">
                <a href="{{ asset('images/qris.png') }}" download="QRIS-Originality-Check.png" style="font-size:12.5px; font-weight:600; color:#087fbd; text-decoration:none;">
                    ↓ Simpan / Perbesar Gambar QRIS
                </a>
            </div>
        </div>
    </div>
</div>

<!-- RIWAYAT PEMBELIAN -->
<div class="section-heading">
    <div>
        <h2>Riwayat Pembelian Kuota</h2>
        <p>Daftar transaksi top-up token Anda</p>
    </div>
</div>

<div class="panel table-panel">
    @if($transactions->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">▤</div>
            <h3>Belum ada transaksi</h3>
            <p>Riwayat pembelian kuota Anda akan muncul di sini.</p>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>TANGGAL</th>
                    <th>PAKET</th>
                    <th>NOMINAL TRANSFER</th>
                    <th>METODE</th>
                    <th>STATUS</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $trx)
                    <tr>
                        <td>{{ $trx->created_at->format('d M Y, H:i') }}</td>
                        <td><strong>{{ $trx->package_name }}</strong> (+{{ $trx->quota_amount }} Token)</td>
                        <td><strong>Rp {{ number_format($trx->price, 0, ',', '.') }}</strong></td>
                        <td><span style="font-weight:600; color:#087fbd;">QRIS</span></td>
                        <td>
                            @if($trx->status === 'approved')
                                <span class="score-pill score-low">● Terverifikasi</span>
                            @elseif($trx->status === 'auto_approved')
                                <span class="score-pill score-low">● Token Aktif</span>
                            @elseif($trx->status === 'rejected')
                                <span class="score-pill score-high">● Ditolak</span>
                            @else
                                <span class="score-pill score-mid">● Menunggu Verifikasi</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<script>
    // Generate kode unik 1 - 100 sekali saat halaman dibuka
    const uniqueCode = Math.floor(Math.random() * 100) + 1;
    let currentTotalNumeric = 0;

    function selectPackageCard(cardEl) {
        // Hapus class active dari semua kartu, lalu pasang ke kartu yang diklik
        document.querySelectorAll('.pkg-select-card').forEach(c => c.classList.remove('active'));
        cardEl.classList.add('active');

        const name = cardEl.getAttribute('data-name');
        const quota = parseInt(cardEl.getAttribute('data-quota'));
        const basePrice = parseInt(cardEl.getAttribute('data-price'));
        const totalWithCode = basePrice + uniqueCode;
        currentTotalNumeric = totalWithCode;

        // Update input form
        document.getElementById('package_name').value = name;
        document.getElementById('quota_amount').value = quota;
        document.getElementById('price').value = totalWithCode;

        // Update tampilan ringkasan
        const formattedTotal = 'Rp ' + totalWithCode.toLocaleString('id-ID');
        document.getElementById('summary-pkg-name').textContent = name;
        document.getElementById('summary-base-price').textContent = 'Rp ' + basePrice.toLocaleString('id-ID');
        document.getElementById('summary-unique-code').textContent = '+Rp ' + uniqueCode;
        document.getElementById('summary-total-price').textContent = formattedTotal;
        document.getElementById('qris-side-total').textContent = formattedTotal;
    }

    function copyNominal() {
        if (!currentTotalNumeric) return;
        navigator.clipboard.writeText(currentTotalNumeric.toString()).then(() => {
            const btn = document.getElementById('btn-copy-nominal');
            btn.textContent = '✓ Tersalin!';
            setTimeout(() => { btn.textContent = 'Salin Nominal'; }, 1800);
        });
    }

    function previewProofImage(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('proof-preview-img').src = e.target.result;
                document.getElementById('proof-file-name').textContent = file.name;
                document.getElementById('upload-placeholder').style.display = 'none';
                document.getElementById('upload-preview-box').style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const activeCard = document.querySelector('.pkg-select-card.active') || document.querySelector('.pkg-select-card');
        if (activeCard) {
            selectPackageCard(activeCard);
        }
    });
</script>
@endsection
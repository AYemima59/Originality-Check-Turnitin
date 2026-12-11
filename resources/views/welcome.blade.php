<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OriginallyCheck by Joki Tugas MLG — Pengecekan Orisinalitas Dokumen</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #FAFAFA;
            color: #2B3440;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }
        a { text-decoration: none; }

        /* Top Navigation */
        .navbar {
            width: 100%;
            position: sticky;
            top: 0;
            background: rgba(250, 250, 250, 0.92);
            backdrop-filter: blur(8px);
            z-index: 50;
            transition: box-shadow 0.2s ease;
        }
        .navbar.scrolled {
            box-shadow: 0 4px 20px rgba(16, 43, 78, 0.06);
            background: rgba(255, 255, 255, 0.96);
        }
        .nav-inner {
            max-width: 1140px;
            margin: 0 auto;
            padding: 20px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 21px;
            font-weight: 700;
            color: #087fbd;
            letter-spacing: -0.02em;
        }
        .brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, #087fbd 0%, #38bdf8 100%);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 16px;
        }
        .nav-right {
            display: flex;
            align-items: center;
            gap: 28px;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 26px;
        }
        .nav-links a {
            font-size: 13.5px;
            font-weight: 600;
            color: #5A6577;
            transition: color 0.15s;
        }
        .nav-links a:hover, .nav-links a.active { color: #087fbd; }

        .nav-buttons {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .btn-outline {
            padding: 8px 18px;
            border: 1.5px solid #087fbd;
            color: #087fbd;
            background: #ffffff;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.15s;
        }
        .btn-outline:hover { background: #eef7fc; }
        .btn-solid {
            padding: 9px 18px;
            border: 1.5px solid #087fbd;
            background: #087fbd;
            color: #ffffff;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.15s;
        }
        .btn-solid:hover {
            background: #06699e;
            border-color: #06699e;
        }

        /* Hero Section */
        .hero-wrapper {
            display: flex;
            align-items: center;
            max-width: 1140px;
            width: 100%;
            margin: 0 auto;
            padding: 32px 32px 64px;
        }
        .hero-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 48px;
            align-items: center;
            width: 100%;
        }

        .reveal {
            opacity: 0;
            transform: translateY(18px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .quota-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #eef7fc;
            border: 1px solid #cbe6f7;
            color: #087fbd;
            font-size: 12.5px;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 99px;
            margin-bottom: 18px;
        }
        .hero-title {
            margin: 0 0 18px;
            font-size: 40px;
            font-weight: 800;
            line-height: 1.22;
            color: #2B3440;
            letter-spacing: -0.025em;
        }
        .hero-desc {
            margin: 0 0 28px;
            font-size: 15.5px;
            line-height: 1.7;
            color: #64748B;
            max-width: 500px;
        }
        .hero-cta-group {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
        }
        .hero-cta {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 28px;
            background: #087fbd;
            color: #ffffff;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 8px 20px -4px rgba(8, 127, 189, 0.35);
            transition: all 0.2s;
            border: none;
            cursor: pointer;
        }
        .hero-cta:hover {
            background: #06699e;
            transform: translateY(-2px);
        }
        .hero-demo-btn {
            padding: 13px 20px;
            background: #ffffff;
            color: #087fbd;
            border: 1.5px solid #cbd5e1;
            border-radius: 6px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .hero-demo-btn:hover {
            border-color: #087fbd;
            background: #eef7fc;
        }

        /* Hero Right Visual */
        .hero-visual {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 360px;
            perspective: 900px;
        }
        .pastel-circle {
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: #dff2fb;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.2s ease-out;
        }
        .doc-mockup {
            width: 235px;
            background: #ffffff;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 16px 32px -8px rgba(16, 43, 78, 0.12);
            border: 1px solid #e2e8f0;
            z-index: 2;
            position: relative;
            overflow: hidden;
        }
        .scan-laser {
            position: absolute;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, transparent, #087fbd, transparent);
            top: 0;
            opacity: 0;
            pointer-events: none;
        }
        .doc-mockup.scanning .scan-laser {
            opacity: 1;
            animation: scanMove 1.4s ease-in-out infinite;
        }
        @keyframes scanMove {
            0% { top: 8%; }
            50% { top: 88%; }
            100% { top: 8%; }
        }
        .doc-line {
            height: 8px;
            background: #e2e8f0;
            border-radius: 99px;
            margin-bottom: 9px;
        }
        .doc-line.highlight { background: #bae6fd; width: 85%; }
        .doc-line.short { width: 60%; }

        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-7px); }
        }
        .float-bars {
            position: absolute;
            top: 18px;
            left: 10px;
            background: #ffffff;
            border-radius: 12px;
            padding: 14px 16px;
            box-shadow: 0 12px 28px -6px rgba(16, 43, 78, 0.1);
            border: 1px solid #f1f5f9;
            display: flex;
            align-items: flex-end;
            gap: 7px;
            height: 86px;
            z-index: 3;
            animation: floatSlow 4s ease-in-out infinite;
        }
        .bar-item {
            width: 6px;
            background: #bae6fd;
            border-radius: 99px;
            transition: height 0.4s ease;
        }
        .bar-item.active { background: #087fbd; }
        .float-shield {
            position: absolute;
            top: 96px;
            left: 76px;
            background: #087fbd;
            color: #ffffff;
            padding: 7px 12px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            box-shadow: 0 8px 18px rgba(8, 127, 189, 0.3);
            z-index: 4;
            animation: floatSlow 4.5s ease-in-out infinite 0.5s;
        }
        .float-status {
            position: absolute;
            right: 4px;
            bottom: 68px;
            background: #087fbd;
            color: #ffffff;
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 10px 24px rgba(8, 127, 189, 0.32);
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 4;
            cursor: pointer;
            border: none;
            animation: floatSlow 3.8s ease-in-out infinite 0.8s;
        }

        /* Section Wrapper */
        .section-block {
            max-width: 1140px;
            width: 100%;
            margin: 0 auto;
            padding: 72px 32px;
            scroll-margin-top: 76px;
        }
        .section-header {
            text-align: center;
            max-width: 640px;
            margin: 0 auto 48px;
        }
        .section-eyebrow {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #087fbd;
            margin-bottom: 8px;
        }
        .section-header h2 {
            margin: 0 0 12px;
            font-size: 28px;
            font-weight: 800;
            color: #2B3440;
            letter-spacing: -0.02em;
        }
        .section-header p {
            margin: 0;
            font-size: 15px;
            color: #64748B;
            line-height: 1.65;
        }

        /* 1. SECTION TENTANG */
        .about-bg {
            background: #ffffff;
            border-top: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
        }
        .about-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        .about-card {
            background: #FAFAFA;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 26px;
            transition: transform 0.2s, border-color 0.2s;
        }
        .about-card:hover {
            transform: translateY(-4px);
            border-color: #087fbd;
        }
        .about-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: #eef7fc;
            color: #087fbd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 16px;
        }
        .about-card h3 {
            margin: 0 0 8px;
            font-size: 17px;
            font-weight: 700;
            color: #2B3440;
        }
        .about-card p {
            margin: 0;
            font-size: 13.5px;
            color: #64748B;
            line-height: 1.6;
        }

        /* 2. SECTION CARA KERJA (3 Simple Steps) */
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
            margin-bottom: 44px;
            text-align: center;
        }
        .step-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: transform 0.25s ease;
        }
        .step-item:hover { transform: translateY(-4px); }
        .step-circle-wrap {
            position: relative;
            width: 96px;
            height: 96px;
            margin-bottom: 20px;
        }
        .step-circle {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            background: #ffffff;
            box-shadow: 0 10px 28px rgba(16, 43, 78, 0.06);
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #f1f5f9;
        }
        .step-number {
            position: absolute;
            top: -4px;
            right: -6px;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #087fbd;
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(8, 127, 189, 0.35);
        }
        .step-label {
            margin: 0 0 6px;
            font-size: 17px;
            font-weight: 700;
            color: #2B3440;
        }
        .step-sub {
            margin: 0;
            font-size: 13px;
            color: #64748B;
            max-width: 240px;
            line-height: 1.55;
        }

        /* 3. SECTION HARGA & QRIS + CTA HARGA MURAH */
        .pricing-bg {
            background: #ffffff;
            border-top: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
        }
        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }
        .price-card {
            background: #FAFAFA;
            border: 1.5px solid #e2e8f0;
            border-radius: 16px;
            padding: 26px 22px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
            position: relative;
        }
        .price-card:hover {
            transform: translateY(-5px);
            border-color: #087fbd;
            box-shadow: 0 14px 30px -8px rgba(8, 127, 189, 0.14);
        }
        .price-card.popular {
            background: #ffffff;
            border: 2px solid #087fbd;
            box-shadow: 0 14px 30px -8px rgba(8, 127, 189, 0.16);
        }
        .popular-tag {
            position: absolute;
            top: -12px;
            left: 50%;
            transform: translateX(-50%);
            background: #087fbd;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 12px;
            border-radius: 99px;
            white-space: nowrap;
        }
        .pkg-name {
            font-size: 13px;
            font-weight: 700;
            color: #64748B;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 10px;
        }
        .pkg-price {
            font-size: 32px;
            font-weight: 800;
            color: #2B3440;
            line-height: 1.1;
            margin-bottom: 6px;
        }
        .pkg-quota {
            display: inline-block;
            background: #eef7fc;
            color: #087fbd;
            font-size: 13px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 6px;
            margin-bottom: 16px;
        }
        .pkg-features {
            list-style: none;
            padding: 0;
            margin: 0 0 22px;
            font-size: 13px;
            color: #475569;
        }
        .pkg-features li {
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .pkg-btn {
            width: 100%;
            text-align: center;
            padding: 11px 16px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 600;
            transition: all 0.15s;
        }

        /* Banner CTA Harga Murah */
        .promo-cta-banner {
            background: linear-gradient(135deg, #087fbd 0%, #0369a1 100%);
            border-radius: 16px;
            padding: 32px 36px;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            flex-wrap: wrap;
            box-shadow: 0 16px 35px -8px rgba(8, 127, 189, 0.35);
        }
        .promo-cta-banner h3 {
            margin: 0 0 6px;
            font-size: 22px;
            font-weight: 800;
        }
        .promo-cta-banner p {
            margin: 0;
            font-size: 14.5px;
            color: #e0f2fe;
            max-width: 600px;
        }
        .btn-white {
            background: #ffffff;
            color: #087fbd;
            padding: 13px 26px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            white-space: nowrap;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .btn-white:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        /* Footer */
        .site-footer {
            background: #FAFAFA;
            margin-top: auto;
        }
        .footer-container {
            max-width: 1140px;
            width: 100%;
            margin: 0 auto;
            padding: 44px 32px 48px;
        }
        .footer-top { margin-bottom: 18px; }
        .footer-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }
        .footer-copy {
            font-size: 12.5px;
            color: #64748B;
            margin: 0;
        }
        .footer-links {
            display: flex;
            align-items: center;
            gap: 26px;
        }
        .footer-links a {
            font-size: 12.5px;
            font-weight: 600;
            color: #475569;
            transition: color 0.15s;
        }
        .footer-links a:hover { color: #087fbd; }

        @media (max-width: 960px) {
            .pricing-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 860px) {
            .nav-links { display: none; }
            .hero-grid { grid-template-columns: 1fr; text-align: center; }
            .hero-desc { margin-left: auto; margin-right: auto; }
            .hero-cta-group { justify-content: center; }
            .hero-title { font-size: 32px; }
            .about-grid, .steps-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 560px) {
            .pricing-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- Top Navbar -->
    <header class="navbar" id="top-navbar">
        <div class="nav-inner">
           <a href="{{ url('/') }}" class="brand">
            <span class="brand-icon">O</span>
            <span style="display:inline-flex; flex-direction:column; line-height:1.15;">
                <span>originally<span style="font-weight:400;">check</span></span>
                <span style="font-size:10.5px; font-weight:600; color:#64748b; letter-spacing:0.01em;">by Joki Tugas MLG</span>
            </span>
        </a>

            <div class="nav-right">
                <nav class="nav-links">
                    <a href="#tentang">Tentang</a>
                    <a href="#cara-kerja">Cara Kerja</a>
                    <a href="#harga-qris">Harga &amp; QRIS</a>
                </nav>

                <div class="nav-buttons">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-solid">Buka Dashboard →</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-outline">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-solid">Sign up</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <main class="hero-wrapper">
        <div class="hero-grid">
            <div class="reveal">
                <div class="quota-pill">🎁 Gratis Kuota Cek Dokumen untuk Member Baru · Mulai Rp 5.000</div>
                <h1 class="hero-title">
                    Cek orisinalitas dokumen akademik dengan cepat dan aman
                </h1>
                <p class="hero-desc">
                    Originality Check membantu memindai kemiripan teks pada file PDF maupun DOCX terhadap jutaan jurnal ilmiah secara mendalam tanpa menyimpan dokumen ke repository publik.
                </p>

                <div class="hero-cta-group">
                    @auth
                        <a href="{{ route('dashboard') }}" class="hero-cta">Masuk ke Workspace →</a>
                    @else
                        <a href="{{ route('register') }}" class="hero-cta">Mulai Cek Gratis Sekarang</a>
                    @endauth

                    <a href="#harga-qris" class="hero-demo-btn">
                        Lihat Paket Hemat Mulai 5K
                    </a>
                </div>
            </div>

            <div class="hero-visual reveal" id="hero-visual">
                <div class="float-bars" id="demo-bars">
                    <div class="bar-item" style="height:26px;"></div>
                    <div class="bar-item" style="height:44px;"></div>
                    <div class="bar-item" style="height:34px;"></div>
                    <div class="bar-item active" style="height:54px;"></div>
                    <div class="bar-item" style="height:30px;"></div>
                </div>

                <div class="float-shield">✓ No Repository</div>

                <div class="pastel-circle" id="tilt-circle">
                    <div class="doc-mockup" id="doc-card">
                        <div class="scan-laser"></div>
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
                            <span style="font-size:11px; font-weight:700; color:#087fbd;" id="demo-doc-title">SIMILARITY REPORT</span>
                            <span style="background:#eef7fc; color:#087fbd; font-size:11px; font-weight:700; padding:2px 8px; border-radius:99px;" id="demo-score-pill">12%</span>
                        </div>
                        <div class="doc-line"></div>
                        <div class="doc-line highlight"></div>
                        <div class="doc-line"></div>
                        <div class="doc-line short"></div>
                        <div style="margin-top:14px; padding-top:10px; border-top:1px solid #f1f5f9; display:flex; justify-content:space-between; font-size:11px; color:#64748b;">
                            <span>OpenAlex &amp; Crossref</span>
                            <strong style="color:#188458;" id="demo-verified">Verified</strong>
                        </div>
                    </div>
                </div>

                <button type="button" class="float-status" onclick="runDemoScan()" title="Klik untuk simulasi pengecekan">
                    <span id="demo-status-icon">▶</span>
                    <span id="demo-status-text">Klik Simulasi Scan · 88% Unik</span>
                </button>
            </div>
        </div>
    </main>

    <!-- =========================================================
         1. BAGIAN TENTANG (#tentang)
         ========================================================= -->
    <section class="about-bg" id="tentang">
        <div class="section-block reveal">
            <div class="section-header">
                <span class="section-eyebrow">Tentang Originality Check</span>
                <h2>Solusi Cek Plagiarisme Ramah Mahasiswa &amp; Peneliti</h2>
                <p>
                    Kami menyediakan layanan pemeriksaan kemiripan naskah skripsi, tesis, makalah, dan artikel jurnal dengan hasil akurat serta privasi penuh.
                </p>
            </div>

            <div class="about-grid">
                <div class="about-card">
                    <div class="about-icon">🛡️</div>
                    <h3>100% No Repository</h3>
                    <p>
                        Dokumen yang kamu unggah tidak pernah disimpan ke dalam repository publik. Aman dari risiko terdeteksi 100% plagiat saat dicek ulang oleh kampus.
                    </p>
                </div>

                <div class="about-card">
                    <div class="about-icon">📚</div>
                    <h3>Pencocokan Jurnal Ilmiah</h3>
                    <p>
                        Membandingkan dokumen secara mendalam paragraf demi paragraf terhadap indeks OpenAlex, Crossref, DOAJ, Semantic Scholar, dan sumber web.
                    </p>
                </div>

                <div class="about-card">
                    <div class="about-icon">⚙️</div>
                    <h3>Filter Cerdas &amp; Fleksibel</h3>
                    <p>
                        Dilengkapi pengaturan otomatis untuk mengecualikan Daftar Pustaka (Bibliography) dan kutipan langsung agar skor kemiripan lebih objektif.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================
         2. BAGIAN CARA KERJA (#cara-kerja)
         ========================================================= -->
    <section id="cara-kerja">
        <div class="section-block reveal" style="text-align:center;">
            <div class="section-header">
                <span class="section-eyebrow">Cara Kerja</span>
                <h2>Mulai dengan 3 Langkah Mudah</h2>
                <p>Proses pengecekan cepat tanpa perlu instal aplikasi tambahan di perangkatmu.</p>
            </div>

            <div class="steps-grid">
                <div class="step-item">
                    <div class="step-circle-wrap">
                        <div class="step-circle">
                            <svg width="38" height="38" viewBox="0 0 38 38" fill="none">
                                <rect x="8" y="5" width="22" height="28" rx="4" fill="#CBE6F7"/>
                                <path d="M23 5L30 12H25C23.8954 12 23 11.1046 23 10V5Z" fill="#087FBD"/>
                                <rect x="13" y="16" width="12" height="2.6" rx="1.3" fill="#ffffff"/>
                                <rect x="13" y="21" width="12" height="2.6" rx="1.3" fill="#ffffff"/>
                                <rect x="13" y="26" width="8" height="2.6" rx="1.3" fill="#ffffff"/>
                            </svg>
                        </div>
                        <span class="step-number">1</span>
                    </div>
                    <h3 class="step-label">Daftar &amp; Klaim Kuota Gratis</h3>
                    <p class="step-sub">Buat akun dalam hitungan detik dan langsung dapatkan token gratis untuk uji coba pertama.</p>
                </div>

                <div class="step-item">
                    <div class="step-circle-wrap">
                        <div class="step-circle">
                            <svg width="38" height="38" viewBox="0 0 38 38" fill="none">
                                <rect x="17" y="6" width="4" height="7" rx="2" fill="#087FBD"/>
                                <rect x="17" y="25" width="4" height="7" rx="2" fill="#CBE6F7"/>
                                <rect x="6" y="17" width="7" height="4" rx="2" fill="#CBE6F7"/>
                                <rect x="25" y="17" width="7" height="4" rx="2" fill="#087FBD"/>
                                <rect x="9.5" y="11" width="4" height="6.5" rx="2" transform="rotate(-45 9.5 11)" fill="#087FBD"/>
                                <rect x="23.5" y="25" width="4" height="6.5" rx="2" transform="rotate(-45 23.5 25)" fill="#CBE6F7"/>
                                <rect x="26.5" y="8.2" width="4" height="6.5" rx="2" transform="rotate(45 26.5 8.2)" fill="#CBE6F7"/>
                                <rect x="12.5" y="22.2" width="4" height="6.5" rx="2" transform="rotate(45 12.5 22.2)" fill="#087FBD"/>
                            </svg>
                        </div>
                        <span class="step-number">2</span>
                    </div>
                    <h3 class="step-label">Unggah File PDF / DOCX</h3>
                    <p class="step-sub">Pilih file jurnal atau skripsimu, atur filter daftar pustaka, dan jalankan pemindaian otomatis.</p>
                </div>

                <div class="step-item">
                    <div class="step-circle-wrap">
                        <div class="step-circle">
                            <svg width="38" height="38" viewBox="0 0 38 38" fill="none">
                                <path d="M19 7C25.6274 7 31 12.3726 31 19H26.5C26.5 14.8579 23.1421 11.5 19 11.5V7Z" fill="#087FBD"/>
                                <path d="M31 19C31 25.6274 25.6274 31 19 31V26.5C23.1421 26.5 26.5 23.1421 26.5 19H31Z" fill="#CBE6F7"/>
                                <path d="M19 31C12.3726 31 7 25.6274 7 19H11.5C11.5 23.1421 14.8579 26.5 19 26.5V31Z" fill="#087FBD"/>
                                <path d="M7 19C7 12.3726 12.3726 7 19 7V11.5C14.8579 11.5 11.5 14.8579 11.5 19H7Z" fill="#CBE6F7"/>
                            </svg>
                        </div>
                        <span class="step-number">3</span>
                    </div>
                    <h3 class="step-label">Lihat &amp; Unduh Hasil Report</h3>
                    <p class="step-sub">Dapatkan persentase skor similarity beserta sumber yang terdeteksi mirip secara instan.</p>
                </div>
            </div>

            <a href="{{ auth()->check() ? route('submissions.create') : route('register') }}" class="hero-cta">
                Coba Cek Sekarang →
            </a>
        </div>
    </section>

    <!-- =========================================================
         3. BAGIAN HARGA & QRIS (#harga-qris)
         ========================================================= -->
    <section class="pricing-bg" id="harga-qris">
        <div class="section-block reveal">
            <div class="section-header">
                <span class="section-eyebrow">Harga &amp; Pembayaran QRIS</span>
                <h2>Harga Super Terjangkau Mulai Rp 5.000!</h2>
                <p>
                    Tidak perlu berlangganan mahal. Beli token sesuai jumlah jurnal yang ingin kamu cek, bayar praktis pakai QRIS (Dana, GoPay, OVO, ShopeePay, &amp; Mobile Banking).
                </p>
            </div>

            <!-- 4 Paket Harga Urut: 5K, 10K, 25K, 40K -->
            <div class="pricing-grid">
                <!-- Paket 1: 5K 1 Jurnal -->
                <div class="price-card">
                    <div>
                        <div class="pkg-name">Paket Satuan</div>
                        <div class="pkg-price">Rp 5.000</div>
                        <div class="pkg-quota">1 Jurnal / Dokumen</div>
                        <ul class="pkg-features">
                            <li>✓ 1x Token Cek Similarity</li>
                            <li>✓ 100% No Repository</li>
                            <li>✓ Exclude Daftar Pustaka</li>
                            <li>✓ Bayar Instan via QRIS</li>
                        </ul>
                    </div>
                    <a href="{{ route('billing.index', ['paket' => 'paket_1']) }}" class="btn-outline pkg-btn">
                        Pilih Paket 5K
                    </a>
                </div>

                <!-- Paket 2: 10K 3 Jurnal -->
                <div class="price-card popular">
                    <span class="popular-tag">PALING HEMAT &amp; LARIS</span>
                    <div>
                        <div class="pkg-name" style="color:#087fbd;">Paket Hemat</div>
                        <div class="pkg-price">Rp 10.000</div>
                        <div class="pkg-quota">3 Jurnal / Dokumen</div>
                        <ul class="pkg-features">
                            <li>✓ 3x Token Cek Similarity</li>
                            <li>✓ 100% No Repository</li>
                            <li>✓ Exclude Daftar Pustaka</li>
                            <li>✓ Hanya Rp 3.300-an / jurnal</li>
                        </ul>
                    </div>
                    <a href="{{ route('billing.index', ['paket' => 'paket_2']) }}" class="btn-solid pkg-btn">
                        Pilih Paket 10K
                    </a>
                </div>

                <!-- Paket 3: 25K 5 Jurnal -->
                <div class="price-card">
                    <div>
                        <div class="pkg-name">Paket Skripsi</div>
                        <div class="pkg-price">Rp 25.000</div>
                        <div class="pkg-quota">5 Jurnal / Dokumen</div>
                        <ul class="pkg-features">
                            <li>✓ 5x Token Cek Similarity</li>
                            <li>✓ 100% No Repository</li>
                            <li>✓ Cocok untuk Revisi Bab</li>
                            <li>✓ Bayar Instan via QRIS</li>
                        </ul>
                    </div>
                    <a href="{{ route('billing.index', ['paket' => 'paket_3']) }}" class="btn-outline pkg-btn">
                        Pilih Paket 25K
                    </a>
                </div>

                <!-- Paket 4: 40K 10 Jurnal -->
                <div class="price-card">
                    <div>
                        <div class="pkg-name">Paket Borongan</div>
                        <div class="pkg-price">Rp 40.000</div>
                        <div class="pkg-quota">10 Jurnal / Dokumen</div>
                        <ul class="pkg-features">
                            <li>✓ 10x Token Cek Similarity</li>
                            <li>✓ 100% No Repository</li>
                            <li>✓ Masa Aktif Token Selamanya</li>
                            <li>✓ Cocok untuk Tim / Riset</li>
                        </ul>
                    </div>
                    <a href="{{ route('billing.index', ['paket' => 'paket_4']) }}" class="btn-outline pkg-btn">
                        Pilih Paket 40K
                    </a>
                </div>
            </div>

            <!-- CTA Banner Harga Murah -->
            <div class="promo-cta-banner">
                <div>
                    <h3>Cek Plagiarisme Nggak Perlu Mahal — Mulai 5 Ribu Aja!</h3>
                    <p>
                        Daftar sekarang untuk klaim <strong>kuota gratis</strong> pertamamu, atau langsung top-up mulai <strong>Rp 5.000 (1 jurnal)</strong> hingga <strong>Rp 10.000 (3 jurnal)</strong> lewat QRIS dalam hitungan detik.
                    </p>
                </div>
                <a href="{{ auth()->check() ? route('billing.index') : route('register') }}" class="btn-white">
                    {{ auth()->check() ? 'Top Up via QRIS Sekarang →' : 'Daftar & Klaim Kuota Gratis →' }}
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-top">
                <a href="{{ url('/') }}" class="brand" style="font-size:19px;">
                    <span class="brand-icon" style="width:30px; height:30px; font-size:14px;">O</span>
                    <span>originality<span style="font-weight:400;">check</span></span>
                </a>
            </div>

            <div class="footer-bottom">
                <p class="footer-copy">
                    Copyright &copy; Originality Check {{ date('Y') }}. All rights reserved.
                </p>

                <div class="footer-links">
                    <a href="#tentang">Tentang</a>
                    <a href="#cara-kerja">Cara Kerja</a>
                    <a href="#harga-qris">Harga &amp; QRIS</a>
                    <a href="{{ route('login') }}">Masuk</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // 1. Reveal Animation & Navbar Scroll Shadow
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.reveal').forEach((el) => revealObserver.observe(el));
        });

        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('top-navbar');
            navbar.classList.toggle('scrolled', window.scrollY > 12);

            // Highlight menu aktif saat scroll
            const sections = ['tentang', 'cara-kerja', 'harga-qris'];
            sections.forEach(id => {
                const sec = document.getElementById(id);
                const link = document.querySelector(`.nav-links a[href="#${id}"]`);
                if (sec && link) {
                    const top = sec.offsetTop - 130;
                    const bottom = top + sec.offsetHeight;
                    link.classList.toggle('active', window.scrollY >= top && window.scrollY < bottom);
                }
            });
        });

        // 2. Efek Tilt 3D Halus pada Ilustrasi Kanan
        const visualArea = document.getElementById('hero-visual');
        const tiltCircle = document.getElementById('tilt-circle');

        if (visualArea && tiltCircle) {
            visualArea.addEventListener('mousemove', (e) => {
                const rect = visualArea.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;
                tiltCircle.style.transform = `rotateY(${x * 12}deg) rotateX(${-y * 12}deg)`;
            });

            visualArea.addEventListener('mouseleave', () => {
                tiltCircle.style.transform = 'rotateY(0deg) rotateX(0deg)';
            });
        }

        // 3. Simulasi Interaktif Scan Dokumen
        let isScanning = false;
        const sampleResults = [
            { title: 'BAB_1_SKRIPSI.DOCX', score: '8%', unique: '92% Unik', bars: [22, 48, 30, 56, 28] },
            { title: 'ARTIKEL_JURNAL.PDF', score: '14%', unique: '86% Unik', bars: [34, 40, 52, 38, 24] },
            { title: 'PROPOSAL_TA.DOCX', score: '5%', unique: '95% Unik', bars: [18, 32, 26, 58, 36] },
            { title: 'SIMILARITY REPORT', score: '12%', unique: '88% Unik', bars: [26, 44, 34, 54, 30] }
        ];
        let sampleIndex = 0;

        function runDemoScan() {
            if (isScanning) return;
            isScanning = true;

            const docCard = document.getElementById('doc-card');
            const statusText = document.getElementById('demo-status-text');
            const statusIcon = document.getElementById('demo-status-icon');
            const scorePill = document.getElementById('demo-score-pill');
            const verifiedText = document.getElementById('demo-verified');
            const docTitle = document.getElementById('demo-doc-title');
            const bars = document.querySelectorAll('#demo-bars .bar-item');

            docCard.classList.add('scanning');
            statusIcon.textContent = '⏳';
            statusText.textContent = 'Memindai jurnal...';
            scorePill.textContent = '...';
            verifiedText.textContent = 'Scanning';
            verifiedText.style.color = '#087fbd';

            setTimeout(() => {
                const data = sampleResults[sampleIndex % sampleResults.length];
                sampleIndex++;

                docCard.classList.remove('scanning');
                docTitle.textContent = data.title;
                scorePill.textContent = data.score;
                statusIcon.textContent = '✓';
                statusText.textContent = `Scan Selesai · ${data.unique}`;
                verifiedText.textContent = 'Verified';
                verifiedText.style.color = '#188458';

                bars.forEach((bar, i) => {
                    bar.style.height = data.bars[i] + 'px';
                });

                isScanning = false;
            }, 1300);
        }
    </script>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · {{ config('app.name', 'Originality Checker') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark">O</span><span>originality<span class="brand-light">check</span></span></a>
        <div class="nav-label">WORKSPACE</div>
        <a class="nav-link {{ request()->routeIs('dashboard') || request()->routeIs('home') ? 'active' : '' }}" href="{{ route('dashboard') }}">▦ <span>Overview</span></a>
        <a class="nav-link {{ request()->routeIs('submissions.*') ? 'active' : '' }}" href="{{ route('submissions.index') }}">▤ <span>My submissions</span></a>
        <a class="nav-link {{ request()->routeIs('submissions.create') ? 'active' : '' }}" href="{{ route('submissions.create') }}">＋ <span>New submission</span></a>
        
        @auth
            @if(auth()->user()->role !== 'admin')
                <a class="nav-link {{ request()->routeIs('billing.*') ? 'active' : '' }}" href="{{ route('billing.index') }}">◈ <span>Top-Up Kuota</span></a>
            @endif
        @endauth

       @auth
            @if(auth()->user()->role === 'admin')
                <div class="nav-label nav-spaced">ADMINISTRATION</div>
                <a class="nav-link {{ request()->routeIs('admin.sources.*') ? 'active' : '' }}" href="{{ route('admin.sources.index') }}">◈ <span>Source library</span></a>
                <a class="nav-link {{ request()->routeIs('admin.transactions.index') ? 'active' : '' }}" href="{{ route('admin.transactions.index') }}">✓ <span>Verifikasi Pembayaran</span></a>
                <a class="nav-link {{ request()->routeIs('admin.transactions.history') ? 'active' : '' }}" href="{{ route('admin.transactions.history') }}">▤ <span>Histori Transaksi</span></a>
            @endif
        @endauth

        <div class="sidebar-bottom">
            <div class="privacy-card"><span class="privacy-icon">✓</span><div><strong>No Repository</strong><small>Your submissions are not added to the source library.</small></div></div>
            
            @auth
                <div class="user-mini" style="flex-direction:column; align-items:stretch; gap:10px;">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <div class="avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div>
                        <div class="user-meta" style="flex:1;">
                            <strong>{{ auth()->user()->name }}</strong>
                            <small>{{ auth()->user()->role === 'admin' ? 'Administrator' : 'Member' }}</small>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button class="logout" title="Logout">↗</button></form>
                    </div>

                    <!-- Kuota setelah Badge Anggota + Button Top Up -->
                    @if(auth()->user()->role !== 'admin')
                        <div style="display:flex; align-items:center; justify-content:space-between; background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.14); padding:8px 10px; border-radius:8px; font-size:12px;">
                            <div>
                                <span style="opacity:0.8; display:block; font-size:10px;">Sisa Token / Kuota</span>
                                <strong style="font-size:14px; color:#fff;">{{ auth()->user()->download_quota ?? 0 }} Token</strong>
                            </div>
                            <a href="{{ route('billing.index') }}" style="background:#087fbd; color:#fff; padding:5px 10px; border-radius:6px; font-weight:600; font-size:11px; text-decoration:none;">
                                + Top Up
                            </a>
                        </div>
                    @endif
                </div>
            @else
                <div class="user-mini" style="flex-direction:column; align-items:stretch; gap:8px;">
                    <div style="font-size:12px; opacity:0.85;">Masuk untuk klaim kuota gratis &amp; cek dokumen.</div>
                    <div style="display:flex; gap:6px;">
                        <a href="{{ route('login') }}" class="btn btn-primary" style="flex:1; text-align:center; padding:7px; font-size:12px;">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-secondary" style="flex:1; text-align:center; padding:7px; font-size:12px;">Daftar</a>
                    </div>
                </div>
            @endauth
        </div>
    </aside>

    <main class="main-area">
        <header class="topbar">
            <div class="breadcrumb">Workspace <span>/</span> @yield('crumb', 'Overview')</div>
            <div class="topbar-right">
                @auth
                    <span class="status-dot"></span><span>System operational</span>
                    <div class="avatar small">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div>
                @else
                    <a href="{{ route('login') }}" style="font-size:13px; font-weight:600; color:#087fbd; text-decoration:none; margin-right:12px;">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary" style="padding:6px 14px; font-size:12px;">Daftar Gratis</a>
                @endauth
            </div>
        </header>
        <div class="page-content">
            @if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert error">{{ session('error') }}</div>@endif
            @if($errors->any())<div class="alert error">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
            @yield('content')
        </div>
        <footer class="footer">Originality Check · Independent similarity analysis · Not affiliated with Turnitin</footer>
    </main>
</div>
</body>
</html>
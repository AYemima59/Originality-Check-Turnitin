<x-guest-layout>
    <div class="auth-header">
        <h1>Buat Akun Baru</h1>
        <p>Daftar sekarang dan dapatkan kuota gratis cek dokumen.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label for="name" class="form-label">Nama Lengkap</label>
            <input id="name" class="form-control" type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required autofocus autocomplete="name">
            @error('name') <div class="error-text">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autocomplete="username">
            @error('email') <div class="error-text">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input id="password" class="form-control" type="password" name="password" placeholder="Minimal 8 karakter" required autocomplete="new-password">
            @error('password') <div class="error-text">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
            <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" placeholder="Ulangi password" required autocomplete="new-password">
            @error('password_confirmation') <div class="error-text">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn-submit" style="margin-top:8px;">Daftar &amp; Klaim Kuota →</button>

        <div class="auth-footer">
            Sudah punya akun? <a class="auth-link" href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </form>
</x-guest-layout>
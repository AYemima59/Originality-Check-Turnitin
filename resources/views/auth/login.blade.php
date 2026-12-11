<x-guest-layout>
    <div class="auth-header">
        <h1>Masuk ke Akun</h1>
        <p>Lanjutkan pengecekan orisinalitas dokumen Anda.</p>
    </div>

    @if (session('status'))
        <div class="status-box">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus autocomplete="username">
            @error('email') <div class="error-text">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input id="password" class="form-control" type="password" name="password" placeholder="••••••••" required autocomplete="current-password">
            @error('password') <div class="error-text">{{ $message }}</div> @enderror
        </div>

        <div class="row-between">
            <label for="remember_me" class="checkbox-label">
                <input id="remember_me" type="checkbox" name="remember">
                <span>Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="auth-link" href="{{ route('password.request') }}">Lupa password?</a>
            @endif
        </div>

        <button type="submit" class="btn-submit">Masuk →</button>

        <div class="auth-footer">
            Belum punya akun? <a class="auth-link" href="{{ route('register') }}">Daftar gratis sekarang</a>
        </div>
    </form>
</x-guest-layout>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register | Modul Digital Informatika</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="login-body">
    <main class="login-shell register-shell">
        <section class="login-visual">
            <img src="{{ asset('images/tut-wuri-handayani.svg') }}" alt="Logo Tut Wuri Handayani" class="login-logo">
            <span class="eyebrow">Registrasi</span>
            <h1>Buat akun siswa.</h1>
            <p>Registrasi hanya tersedia untuk siswa. Akun guru dibuat secara manual oleh pengelola sistem.</p>
        </section>

        <section class="login-card">
            <div class="login-card-head">
                <span class="eyebrow">Buat Akun</span>
                <h2>Lengkapi data registrasi</h2>
            </div>

            @if ($errors->any())
                <div class="alert danger">
                    <strong>Registrasi belum berhasil.</strong>
                    <p>Periksa kembali data yang Anda isi.</p>
                </div>
            @endif

            <form action="{{ route('register.store') }}" method="POST" class="login-form" id="registerForm">
                @csrf

                <div class="form-group">
                    <label for="name">Nama lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                    @error('name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="nis_nisn">NIS/NISN</label>
                        <input type="text" id="nis_nisn" name="nis_nisn" value="{{ old('nis_nisn') }}" placeholder="Masukkan NIS/NISN" required>
                        @error('nis_nisn')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="kelas">Kelas</label>
                        <input type="text" id="kelas" name="kelas" value="{{ old('kelas') }}" placeholder="Contoh: XI" required>
                        @error('kelas')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group full-width">
                        <label for="jurusan">Jurusan</label>
                        <input type="text" id="jurusan" name="jurusan" value="{{ old('jurusan') }}" placeholder="Contoh: RPL" required>
                        @error('jurusan')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                    @error('email')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" required>
                        @error('password')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" required>
                    </div>
                </div>

                <button type="submit" class="primary-button full-button">Daftar</button>

                <p class="auth-switch">
                    Sudah punya akun?
                    <a href="{{ route('login') }}">Login</a>
                </p>
            </form>
        </section>
    </main>

</body>
</html>

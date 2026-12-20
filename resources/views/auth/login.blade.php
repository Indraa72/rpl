<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · Laju Rental</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
<main class="login">
    <!-- PANEL KIRI: Oranye + Doodle Line-Art + Strip Foto Gelap -->
    <aside class="login__art">
        <svg class="doodles" viewBox="0 0 460 800" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <g fill="none" stroke="var(--color-orange-line)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                <!-- Garis jalan melengkung -->
                <path d="M-20 120 Q 140 80, 260 170 T 470 210"/>
                <path d="M-10 680 Q 180 610, 310 700 T 470 650"/>
                <!-- Setir mobil -->
                <circle cx="345" cy="115" r="34"/>
                <circle cx="345" cy="115" r="8"/>
                <path d="M312 112 L337 115 M353 115 L378 112 M345 123 L345 148"/>
                <!-- Helm -->
                <path d="M300 320 C300 288, 354 286, 362 318 L362 338 L314 338 C304 338, 300 330, 300 320 Z"/>
                <path d="M326 306 L359 314 L356 326 L322 322 Z"/>
                <!-- Kunci kendaraan -->
                <circle cx="330" cy="480" r="16"/>
                <circle cx="330" cy="480" r="5"/>
                <path d="M346 480 L402 480 L402 494 M384 480 L384 492"/>
                <!-- Siluet mobil sederhana -->
                <path d="M275 595 L292 566 L352 566 L372 595 L395 600 L395 622 L262 622 L262 602 Z"/>
                <circle cx="292" cy="624" r="12"/>
                <circle cx="366" cy="624" r="12"/>
                <!-- Siluet motor sederhana -->
                <circle cx="25" cy="410" r="16"/>
                <circle cx="95" cy="410" r="16"/>
                <path d="M25 410 L52 385 L80 385 L95 410 M68 370 L84 370 L80 385"/>
            </g>
        </svg>

        <div class="strip">
            <div class="brand">
                <div class="brand__mark" aria-hidden="true">LR</div>
                <div class="brand__text">
                    <span class="brand__name">Laju Rental</span>
                    <span class="brand__tag">Sistem Rental Kendaraan</span>
                </div>
            </div>

            <div class="collage">
                <img
                    class="photo photo--a"
                    src="{{ asset('images/login/car-hero.svg') }}"
                    alt="Mobil keluarga yang tersedia untuk disewa"
                    width="196"
                    height="196"
                >
                <img
                    class="photo photo--b"
                    src="{{ asset('images/login/motor-hero.svg') }}"
                    alt="Sepeda motor matic yang tersedia untuk disewa"
                    width="148"
                    height="148"
                >
                <img
                    class="photo photo--c"
                    src="{{ asset('images/login/car-detail.svg') }}"
                    alt="Detail kendaraan armada Laju Rental"
                    width="112"
                    height="112"
                >
            </div>

            <ul class="benefits">
                <li>
                    <svg class="benefits__icon" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                    <span>Status kendaraan selalu diperbarui otomatis</span>
                </li>
                <li>
                    <svg class="benefits__icon" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                    <span>Struk sewa siap cetak</span>
                </li>
                <li>
                    <svg class="benefits__icon" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                    <span>Laporan berdasarkan rentang tanggal</span>
                </li>
            </ul>
        </div>
    </aside>

    <!-- PANEL KANAN: Krem + Kurva Oranye + Form -->
    <section class="login__form">
        <!-- Kurva Oranye Pojok Kanan Atas -->
        <svg class="curve" viewBox="0 0 800 400" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0,0 H800 V400 C560,260 280,270 0,0 Z" fill="var(--color-orange)"/>
        </svg>

        <!-- Ilustrasi Grayscale Dekoratif Pojok Kanan Atas (Motor) -->
        <svg class="deco deco--top" viewBox="0 0 240 160" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="62" cy="116" r="28"/>
            <circle cx="62" cy="116" r="12"/>
            <circle cx="182" cy="116" r="28"/>
            <circle cx="182" cy="116" r="12"/>
            <path d="M62 116 L96 76 L142 76 L166 116 M136 52 L156 52 L182 116"/>
            <path d="M72 72 C88 62, 118 62, 136 72"/>
        </svg>

        <!-- Ilustrasi Grayscale Dekoratif Pojok Kanan Bawah (Roda / Bodi Mobil) -->
        <svg class="deco deco--bottom" viewBox="0 0 260 180" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M30 130 C35 92, 65 65, 115 65 L195 65 C225 65, 245 85, 255 112 L255 142 L30 142 Z"/>
            <circle cx="95" cy="142" r="30" fill="var(--color-cream)"/>
            <circle cx="95" cy="142" r="14"/>
            <path d="M98 65 L122 36 L205 36 L228 65"/>
        </svg>

        <!-- Doodle Petir / Zig-zag -->
        <svg class="bolt bolt--1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/>
        </svg>
        <svg class="bolt bolt--2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M4 16l6-6 4 4 6-6"/>
        </svg>
        <svg class="bolt bolt--3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/>
        </svg>
        <svg class="bolt bolt--4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M4 16l6-6 4 4 6-6"/>
        </svg>
        <svg class="bolt bolt--5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/>
        </svg>

        <form class="form-card" id="loginForm" method="POST" action="{{ route('login.proses') }}">
            @csrf

            <h1 class="form-card__title">Masuk ke sistem</h1>
            <p class="form-card__subtitle">Gunakan akun admin atau petugas Anda.</p>

            @if (session('sukses'))
                <div class="alert alert--success" role="status">
                    {{ session('sukses') }}
                </div>
            @endif

            <div class="field {{ $errors->has('username') ? 'field--error' : '' }}">
                <label class="field__label" for="username">Username</label>
                <input
                    class="input-pill"
                    type="text"
                    id="username"
                    name="username"
                    value="{{ old('username') }}"
                    placeholder="Masukkan username"
                    autocomplete="username"
                    @error('username') aria-invalid="true" aria-describedby="err-username" @enderror
                    autofocus
                >
                @error('username')
                    <div class="field__error" id="err-username" role="alert">{{ $message }}</div>
                @enderror
            </div>

            <div class="field {{ $errors->has('password') ? 'field--error' : '' }}">
                <label class="field__label" for="password">Password</label>
                <div class="input-wrap">
                    <input
                        class="input-pill input-pill--password"
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        @error('password') aria-invalid="true" aria-describedby="err-password" @enderror
                    >
                    <button
                        type="button"
                        class="toggle-pw"
                        id="togglePassword"
                        aria-label="Tampilkan password"
                        aria-pressed="false"
                    >
                        <svg id="eyeIcon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <div class="field__error" id="err-password" role="alert">{{ $message }}</div>
                @enderror
            </div>

            <label class="remember">
                <input type="checkbox" name="ingat" value="1" {{ old('ingat') ? 'checked' : '' }}>
                <span>Ingat saya di perangkat ini</span>
            </label>

            @if ($errors->any())
                <div class="alert alert--error" role="alert">
                    <svg width="18" height="18" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" style="flex-shrink:0">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span>Periksa kembali username atau password Anda.</span>
                </div>
            @endif

            <button type="submit" class="btn-submit" id="submitBtn">
                <span class="spinner" aria-hidden="true"></span>
                <span id="submitText">Masuk</span>
            </button>
        </form>
    </section>
</main>

<script>
(function () {
    var pwInput = document.getElementById('password');
    var toggleBtn = document.getElementById('togglePassword');
    var form = document.getElementById('loginForm');
    var submitBtn = document.getElementById('submitBtn');
    var submitText = document.getElementById('submitText');

    if (pwInput && toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            var isHidden = pwInput.type === 'password';
            pwInput.type = isHidden ? 'text' : 'password';
            toggleBtn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
            toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
        });
    }

    if (form && submitBtn && submitText) {
        form.addEventListener('submit', function () {
            submitBtn.disabled = true;
            submitBtn.classList.add('is-loading');
            submitText.textContent = 'Memproses…';
        });
    }
})();
</script>
</body>
</html>

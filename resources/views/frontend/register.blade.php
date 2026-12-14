<!DOCTYPE html>

<html class="light" lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Daftar | coffith Coffee &amp; Kitchen</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-container-highest": "#efe0cd",
                        "on-secondary-fixed-variant": "#53452b",
                        "on-primary-fixed": "#151f06",
                        "on-tertiary-fixed": "#181e00",
                        "background": "#fff8f3",
                        "outline": "#76786e",
                        "on-tertiary-fixed-variant": "#434a24",
                        "on-secondary-container": "#706144",
                        "on-secondary-fixed": "#241a04",
                        "tertiary-fixed": "#dfe7b4",
                        "primary-container": "#354024",
                        "on-tertiary": "#ffffff",
                        "on-background": "#211b0f",
                        "inverse-primary": "#becca6",
                        "on-primary": "#ffffff",
                        "surface-container": "#faecd8",
                        "primary": "#202a10",
                        "error-container": "#ffdad6",
                        "secondary": "#6c5c40",
                        "secondary-fixed-dim": "#d8c4a1",
                        "on-primary-fixed-variant": "#3f4b2e",
                        "on-surface": "#211b0f",
                        "on-error-container": "#93000a",
                        "surface-bright": "#fff8f3",
                        "secondary-container": "#f2ddb9",
                        "surface-container-high": "#f5e6d3",
                        "secondary-fixed": "#f5e0bc",
                        "error": "#ba1a1a",
                        "on-secondary": "#ffffff",
                        "tertiary-fixed-dim": "#c3cb9a",
                        "surface": "#fff8f3",
                        "inverse-on-surface": "#fdefdb",
                        "outline-variant": "#c6c7bc",
                        "tertiary-container": "#39401b",
                        "surface-container-lowest": "#ffffff",
                        "tertiary": "#232a07",
                        "surface-tint": "#576343",
                        "surface-variant": "#efe0cd",
                        "surface-dim": "#e6d8c5",
                        "on-error": "#ffffff",
                        "surface-container-low": "#fff2e1",
                        "primary-fixed": "#dae8c0",
                        "on-primary-container": "#9fac88",
                        "on-tertiary-container": "#a4ac7d",
                        "primary-fixed-dim": "#becca6",
                        "inverse-surface": "#372f22",
                        "on-surface-variant": "#45483f"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "gutter": "24px",
                        "container-margin-mobile": "20px",
                        "container-margin-desktop": "80px",
                        "base": "8px",
                        "section-gap": "64px"
                    },
                    "fontFamily": {
                        "headline-lg": ["Quicksand"],
                        "headline-lg-mobile": ["Quicksand"],
                        "body-lg": ["Quicksand"],
                        "label-md": ["Quicksand"],
                        "headline-md": ["Quicksand"],
                        "display-lg": ["Quicksand"],
                        "body-md": ["Quicksand"],
                        "label-sm": ["Quicksand"]
                    },
                    "fontSize": {
                        "headline-lg": ["32px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "600" }],
                        "headline-lg-mobile": ["28px", { "lineHeight": "36px", "fontWeight": "600" }],
                        "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
                        "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "500" }],
                        "headline-md": ["24px", { "lineHeight": "32px", "fontWeight": "600" }],
                        "display-lg": ["48px", { "lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "label-sm": ["12px", { "lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600" }]
                    }
                },
            },
        }
    </script>
    <style>
        body {
            background-color: #fff8f3;
            color: #211b0f;
            -webkit-font-smoothing: antialiased;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        @view-transition {
            navigation: auto;
        }

        .auth-glass-nav {
            view-transition-name: coffith-auth-navbar;
            position: fixed;
            top: 16px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 50;
            width: min(920px, calc(100% - 28px));
            height: 58px;
            border-radius: 9999px;
            -webkit-backdrop-filter: blur(20px) saturate(180%) brightness(1.03);
            backdrop-filter: blur(20px) saturate(180%) brightness(1.03);
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.82) 0%, rgba(255, 248, 243, 0.66) 55%, rgba(250, 236, 216, 0.54) 100%);
            box-shadow:
                inset 0 1px 0 0 rgba(255, 255, 255, 0.95),
                inset 0 -1px 0 0 rgba(32, 42, 16, 0.05),
                inset 0 0 18px 0 rgba(255, 255, 255, 0.35),
                0 0 0 1px rgba(32, 42, 16, 0.09),
                0 14px 36px -14px rgba(32, 42, 16, 0.20);
        }

        .auth-nav-track {
            position: relative;
        }

        .auth-nav-pill {
            position: absolute;
            top: 50%;
            left: 0;
            height: 34px;
            border-radius: 9999px;
            pointer-events: none;
            opacity: 0;
            transform: translate3d(0, -50%, 0);
            background: rgba(32, 42, 16, 0.08);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.72), 0 0 0 1px rgba(32, 42, 16, 0.08);
            transition: transform 0.34s cubic-bezier(0.22, 1, 0.36, 1), width 0.34s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease;
            z-index: 0;
        }

        .auth-nav-bar {
            position: absolute;
            bottom: 2px;
            left: 0;
            height: 2px;
            border-radius: 9999px;
            pointer-events: none;
            opacity: 0;
            background: #202a10;
            transform: translate3d(0, 0, 0);
            transition: transform 0.34s cubic-bezier(0.22, 1, 0.36, 1), width 0.34s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease;
            z-index: 1;
        }

        .auth-nav-link {
            position: relative;
            z-index: 1;
            color: rgba(33, 27, 15, 0.72);
            font-weight: 500;
            padding: 7px 14px;
            border-radius: 9999px;
            transition: color 0.18s ease;
        }

        .auth-nav-link:hover {
            color: #202a10;
        }

        .auth-switch {
            position: relative;
            background: rgba(32, 42, 16, 0.06);
            box-shadow: inset 0 1px 2px rgba(32, 42, 16, 0.08), 0 0 0 1px rgba(32, 42, 16, 0.08);
        }

        .auth-switch-thumb {
            position: absolute;
            top: 4px;
            bottom: 4px;
            left: 0;
            border-radius: 9999px;
            pointer-events: none;
            background: linear-gradient(180deg, #2b3816 0%, #202a10 100%);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.18), 0 4px 12px -4px rgba(32, 42, 16, 0.45);
            transform: translate3d(0, 0, 0);
            transition: transform 0.34s cubic-bezier(0.22, 1, 0.36, 1), width 0.34s cubic-bezier(0.22, 1, 0.36, 1);
            z-index: 0;
        }

        .auth-switch-item {
            position: relative;
            z-index: 1;
            color: #202a10;
            transition: color 0.22s ease;
        }

        .auth-switch-item.is-selected {
            color: #fff8f3;
        }

        .auth-glass-nav a:focus-visible {
            outline: 2px solid #576343;
            outline-offset: 2px;
        }

        .auth-field-wrap {
            position: relative;
            display: flex;
            align-items: center;
            gap: 10px;
            padding-left: 14px;
            padding-right: 14px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.78);
            border: 1px solid rgba(32, 42, 16, 0.14);
            box-shadow: inset 0 1px 2px rgba(32, 42, 16, 0.03), 0 1px 2px rgba(32, 42, 16, 0.03);
            transition: border-color 0.14s ease, box-shadow 0.14s ease, background-color 0.14s ease;
        }

        .auth-field-wrap:hover {
            border-color: rgba(32, 42, 16, 0.28);
            background: #ffffff;
        }

        .auth-field-wrap:focus-within {
            border-color: #202a10;
            background: #ffffff;
            box-shadow: 0 0 0 3.5px rgba(87, 99, 67, 0.16), 0 2px 8px -2px rgba(32, 42, 16, 0.08);
        }

        .auth-field-icon {
            flex-shrink: 0;
            font-size: 20px;
            color: #76786e;
            pointer-events: none;
            transition: color 0.14s ease;
        }

        .auth-field-wrap:focus-within .auth-field-icon {
            color: #202a10;
        }

        .auth-input {
            flex: 1;
            min-width: 0;
            width: 100%;
            height: 48px;
            padding: 0 !important;
            border: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
            color: #211b0f;
            font-size: 15px;
            font-weight: 500;
            line-height: 1.4;
            outline: none;
        }

        .auth-input::placeholder {
            color: rgba(69, 72, 63, 0.5);
            font-weight: 400;
        }

        .auth-input.has-toggle {
            padding-right: 4px !important;
        }

        .auth-toggle-btn {
            flex-shrink: 0;
            margin-right: -6px;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #76786e;
            transition: color 0.14s ease, background-color 0.14s ease;
        }

        .auth-toggle-btn:hover {
            color: #202a10;
            background: rgba(32, 42, 16, 0.06);
        }

        .auth-submit-btn {
            background: linear-gradient(180deg, #2b3816 0%, #202a10 100%);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.16), 0 8px 20px -8px rgba(32, 42, 16, 0.48);
            transition: transform 0.15s cubic-bezier(0.2, 0.8, 0.2, 1), box-shadow 0.15s ease, filter 0.15s ease;
        }

        .auth-submit-btn:hover {
            filter: brightness(1.06);
            transform: translateY(-1px);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.22), 0 10px 24px -8px rgba(32, 42, 16, 0.55);
        }

        .auth-submit-btn:active {
            transform: translateY(0) scale(0.985);
        }

        @media (prefers-reduced-motion: reduce) {
            .auth-nav-pill,
            .auth-nav-bar,
            .auth-switch-thumb {
                transition: none !important;
            }
        }

        @media (max-width: 767px) {
            @view-transition {
            navigation: auto;
        }

        .auth-glass-nav {
            view-transition-name: coffith-auth-navbar;
                top: 12px;
                width: calc(100% - 24px);
                height: 54px;
            }
        }
    </style>
</head>

<body class="min-h-screen flex flex-col">
    <header class="auth-glass-nav">
        <div class="flex justify-between items-center w-full h-full pl-5 pr-2 md:pl-6 md:pr-2 gap-3">
            <a href="{{ route('frontend.home') }}" class="flex flex-col items-start leading-none rounded-lg py-0.5">
                <span class="font-headline-md text-[20px] md:text-[22px] font-bold tracking-[-0.02em] text-primary">cOffith</span>
                <span class="font-label-sm text-[10px] md:text-[11px] font-semibold tracking-wide text-secondary mt-0.5">Coffee &amp; Kitchen</span>
            </a>

            <nav class="auth-nav-track hidden md:flex items-center gap-1" id="auth-nav-track" aria-label="Navigasi utama">
                <span class="auth-nav-pill" id="auth-nav-pill" aria-hidden="true"></span>
                <span class="auth-nav-bar" id="auth-nav-bar" aria-hidden="true"></span>
                <a class="auth-nav-link font-body-md text-[15px]" href="{{ route('frontend.home') }}">Beranda</a>
                <a class="auth-nav-link font-body-md text-[15px]" href="{{ route('frontend.menu') }}">Menu</a>
                <a class="auth-nav-link font-body-md text-[15px]" href="{{ route('frontend.reservation') }}">Reservasi</a>
            </nav>

            <div class="auth-switch inline-flex items-center p-1 rounded-full gap-0.5" id="auth-switch">
                <span class="auth-switch-thumb" id="auth-switch-thumb" aria-hidden="true"></span>
                <a href="{{ route('login') }}"
                    class="auth-switch-item h-8 md:h-9 px-3.5 md:px-4 inline-flex items-center justify-center rounded-full font-label-md text-[13px] md:text-[13.5px] font-semibold whitespace-nowrap">
                    Masuk
                </a>
                <a href="{{ route('frontend.register') }}" aria-current="page"
                    class="auth-switch-item is-selected h-8 md:h-9 px-3.5 md:px-4 inline-flex items-center justify-center rounded-full font-label-md text-[13px] md:text-[13.5px] font-semibold whitespace-nowrap">
                    Daftar
                </a>
            </div>
        </div>
    </header>
    <div class="h-[80px]" aria-hidden="true"></div>
    <main class="flex-grow flex items-center justify-center py-section-gap px-gutter">
        <div
            class="w-full max-w-[1120px] grid grid-cols-1 md:grid-cols-2 bg-surface-container-low rounded-xl overflow-hidden shadow-[0_20px_40px_rgba(53,64,36,0.04)] border border-secondary/10">
            <div class="hidden md:block relative h-full min-h-[600px]">
                <img alt="coffith Coffee &amp; Kitchen Interior" class="absolute inset-0 w-full h-full object-cover"
                    decoding="async" fetchpriority="high"
                    src="{{ asset('images/coffith-register.png') }}" />
                <div
                    class="absolute inset-0 bg-gradient-to-t from-primary/60 to-transparent flex flex-col justify-end p-12">
                    <h2 class="font-headline-lg text-headline-lg text-white mb-4">Nikmati Cita Rasa Eksklusif</h2>
                    <p class="font-body-md text-body-md text-white/90">Bergabunglah dengan komunitas kuliner Saji dan
                        rasakan pengalaman reservasi yang tenang serta berkelas.</p>
                </div>
            </div>
            <div class="p-8 md:p-16 flex flex-col justify-center bg-surface">
                <div class="mb-10">
                    <h1 class="font-headline-lg text-headline-lg text-primary mb-2">Mulai Perjalanan Anda</h1>
                    <p class="font-body-md text-body-md text-on-surface-variant">Lengkapi data di bawah ini untuk
                        membuat akun coffith baru.</p>
                </div>
                @if (session('info'))
                    <div class="mb-6 rounded-lg bg-primary/10 border border-primary/20 px-4 py-3 font-body-md text-body-md text-primary">
                        {{ session('info') }}
                    </div>
                @endif
                <form class="space-y-4" action="{{ route('frontend.register.submit') }}" method="post">
                    @csrf
                    <div class="space-y-1.5">
                        <label class="block text-[13.5px] font-semibold text-on-surface-variant"
                            for="name">Nama lengkap</label>
                        <div class="auth-field-wrap">
                            <span class="material-symbols-outlined auth-field-icon">person</span>
                            <input class="auth-input" id="name" name="name" placeholder="Masukkan nama lengkap Anda"
                                type="text" autocomplete="name" value="{{ old('name') }}" required />
                        </div>
                        @error('name')
                            <p class="font-label-sm text-label-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-[13.5px] font-semibold text-on-surface-variant"
                            for="email">Email</label>
                        <div class="auth-field-wrap">
                            <span class="material-symbols-outlined auth-field-icon">mail</span>
                            <input class="auth-input" id="email" name="email" placeholder="contoh@email.com"
                                type="email" autocomplete="email" value="{{ old('email') }}" required />
                        </div>
                        @error('email')
                            <p class="font-label-sm text-label-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-[13.5px] font-semibold text-on-surface-variant"
                            for="phone">Nomor telepon</label>
                        <div class="auth-field-wrap">
                            <span class="material-symbols-outlined auth-field-icon">call</span>
                            <input class="auth-input" id="phone" name="phone" placeholder="0812 3456 7890"
                                type="tel" autocomplete="tel" value="{{ old('phone') }}" />
                        </div>
                        @error('phone')
                            <p class="font-label-sm text-label-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-[13.5px] font-semibold text-on-surface-variant"
                            for="password">Kata sandi</label>
                        <div class="auth-field-wrap">
                            <span class="material-symbols-outlined auth-field-icon">lock</span>
                            <input class="auth-input has-toggle" id="password" name="password"
                                placeholder="Minimal 8 karakter" type="password" autocomplete="new-password" required />
                            <button type="button" class="auth-toggle-btn" data-toggle-password="password"
                                aria-label="Tampilkan kata sandi">
                                <span class="material-symbols-outlined text-[19px]">visibility</span>
                            </button>
                        </div>
                        @error('password')
                            <p class="font-label-sm text-label-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <button
                        class="auth-submit-btn w-full h-12 text-white font-label-md text-[15px] font-semibold rounded-xl flex justify-center items-center gap-2 mt-2"
                        type="submit">
                        Daftar
                        <span class="material-symbols-outlined text-[19px]">arrow_forward</span>
                    </button>
                </form>
                <div class="mt-10 pt-6 border-t border-secondary/10 flex flex-col items-center gap-3">
                    <p class="font-body-md text-body-md text-on-surface-variant">Sudah memiliki akun? <a
                            href="{{ route('login') }}"
                            class="text-primary font-bold hover:opacity-70 transition-opacity">Masuk</a></p>
                    <div class="flex items-center gap-3 w-full my-2">
                        <hr class="flex-1 border-secondary/10" />
                        <span
                            class="font-label-sm text-label-sm text-on-surface-variant/50 uppercase tracking-widest">Atau</span>
                        <hr class="flex-1 border-secondary/10" />
                    </div>
                    <a href="{{ route('auth.google.redirect') }}"
                        class="w-full py-3 border border-outline-variant rounded-lg hover:bg-surface-container transition-all flex justify-center items-center gap-2">
                        <svg aria-hidden="true" class="w-5 h-5" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M21.6 12.23c0-.74-.07-1.45-.19-2.13H12v4.03h5.38a4.6 4.6 0 0 1-1.99 3.02v2.51h3.23c1.89-1.74 2.98-4.3 2.98-7.43z" />
                            <path fill="#34A853" d="M12 22c2.7 0 4.96-.89 6.62-2.34l-3.23-2.51c-.9.6-2.04.95-3.39.95-2.6 0-4.8-1.76-5.59-4.12H3.07v2.59A10 10 0 0 0 12 22z" />
                            <path fill="#FBBC05" d="M6.41 13.98A6.01 6.01 0 0 1 6.1 12c0-.69.11-1.35.31-1.98V7.43H3.07A10 10 0 0 0 2 12c0 1.61.39 3.14 1.07 4.57l3.34-2.59z" />
                            <path fill="#EA4335" d="M12 5.9c1.47 0 2.79.51 3.83 1.5l2.86-2.86C16.96 2.93 14.7 2 12 2a10 10 0 0 0-8.93 5.43l3.34 2.59C7.2 7.66 9.4 5.9 12 5.9z" />
                        </svg>
                        <span class="font-label-md text-label-md">Daftar dengan Google</span>
                    </a>
                </div>
            </div>
        </div>
    </main>
    <footer class="w-full mt-section-gap bg-surface-container-low border-t border-secondary/50">
        <div
            class="flex flex-col md:flex-row justify-between items-center px-gutter py-base max-w-[1280px] mx-auto gap-4">
            <div class="font-label-sm text-label-sm text-secondary">© 2026 coffith Coffee &amp; Kitchen. All rights
                reserved.</div>
            <div class="flex gap-6">
                <a class="font-label-sm text-label-sm text-on-secondary-container hover:text-primary transition-colors"
                    href="#">Privacy Policy</a>
                <a class="font-label-sm text-label-sm text-on-secondary-container hover:text-primary transition-colors"
                    href="#">Terms of Service</a>
            </div>
        </div>
    </footer>
    <script>
        (function () {
            const track = document.getElementById('auth-nav-track');
            const pill = document.getElementById('auth-nav-pill');
            const bar = document.getElementById('auth-nav-bar');
            if (track && pill && bar) {
                const links = Array.from(track.querySelectorAll('a.auth-nav-link'));
                function moveNav(target) {
                    if (!target) {
                        pill.style.opacity = '0';
                        bar.style.opacity = '0';
                        return;
                    }
                    const tRect = track.getBoundingClientRect();
                    const lRect = target.getBoundingClientRect();
                    const left = lRect.left - tRect.left;
                    pill.style.width = lRect.width + 'px';
                    pill.style.transform = `translate3d(${left}px, -50%, 0)`;
                    pill.style.opacity = '1';

                    const inset = 14;
                    bar.style.width = Math.max(16, lRect.width - inset * 2) + 'px';
                    bar.style.transform = `translate3d(${left + inset}px, 0, 0)`;
                    bar.style.opacity = '1';
                }
                links.forEach(function (link) {
                    link.addEventListener('mouseenter', function () { moveNav(link); });
                    link.addEventListener('focus', function () { moveNav(link); });
                });
                track.addEventListener('mouseleave', function () { moveNav(null); });
                track.addEventListener('focusout', function (e) {
                    if (!track.contains(e.relatedTarget)) moveNav(null);
                });
            }

            const switcher = document.getElementById('auth-switch');
            const thumb = document.getElementById('auth-switch-thumb');
            if (switcher && thumb) {
                const items = Array.from(switcher.querySelectorAll('a.auth-switch-item'));
                const activeItem = switcher.querySelector('a.auth-switch-item[aria-current="page"]') || items[0];
                const AUTH_STORAGE_KEY = 'coffith_auth_thumb_from';

                function getThumbMetrics(target) {
                    const sRect = switcher.getBoundingClientRect();
                    const iRect = target.getBoundingClientRect();
                    return { left: iRect.left - sRect.left, width: iRect.width };
                }

                function moveThumb(target, instant) {
                    if (!target) return;
                    const m = getThumbMetrics(target);
                    if (instant) thumb.style.transition = 'none';
                    thumb.style.width = m.width + 'px';
                    thumb.style.transform = `translate3d(${m.left}px, 0, 0)`;
                    items.forEach(function (el) { el.classList.toggle('is-selected', el === target); });
                    if (instant) {
                        thumb.getBoundingClientRect();
                        thumb.style.transition = '';
                    }
                }

                items.forEach(function (item) {
                    item.addEventListener('mouseenter', function () { moveThumb(item, false); });
                    item.addEventListener('focus', function () { moveThumb(item, false); });
                    item.addEventListener('click', function () {
                        if (activeItem) {
                            sessionStorage.setItem(AUTH_STORAGE_KEY, JSON.stringify(getThumbMetrics(activeItem)));
                        }
                    });
                });
                switcher.addEventListener('mouseleave', function () { moveThumb(activeItem, false); });
                switcher.addEventListener('focusout', function (e) {
                    if (!switcher.contains(e.relatedTarget)) moveThumb(activeItem, false);
                });

                const syncThumb = function () { moveThumb(activeItem, true); };
                window.addEventListener('resize', syncThumb, { passive: true });

                const prevRaw = sessionStorage.getItem(AUTH_STORAGE_KEY);
                sessionStorage.removeItem(AUTH_STORAGE_KEY);
                if (prevRaw && activeItem) {
                    try {
                        const prev = JSON.parse(prevRaw);
                        thumb.style.transition = 'none';
                        thumb.style.width = prev.width + 'px';
                        thumb.style.transform = `translate3d(${prev.left}px, 0, 0)`;
                        thumb.getBoundingClientRect();
                        thumb.style.transition = '';
                        requestAnimationFrame(function () {
                            moveThumb(activeItem, false);
                        });
                    } catch (_) {
                        syncThumb();
                    }
                } else {
                    if (document.fonts && document.fonts.ready) {
                        document.fonts.ready.then(syncThumb);
                    }
                    syncThumb();
                }
            }
            document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const input = document.getElementById(btn.dataset.togglePassword);
                    if (!input) return;
                    const showing = input.type === 'text';
                    input.type = showing ? 'password' : 'text';
                    const icon = btn.querySelector('.material-symbols-outlined');
                    if (icon) icon.textContent = showing ? 'visibility' : 'visibility_off';
                    btn.setAttribute('aria-label', showing ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
                });
            });
        })();
    </script>
</body>

</html>

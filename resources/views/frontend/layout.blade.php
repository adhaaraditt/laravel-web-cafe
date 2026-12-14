<!DOCTYPE html>
<html class="light" lang="id">

<head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
        <meta charset="utf-8" />
        <title>@yield('title', 'Saji - Pengalaman Kuliner Eksklusif')</title>
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
        @if (request()->routeIs('frontend.status'))
                <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
        @endif
        <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
        <script id="tailwind-config">
                tailwind.config = {
                        darkMode: "class",
                        theme: {
                                extend: {
                                        "colors": {
                                                "on-error-container": "#93000a",
                                                "secondary-fixed-dim": "#d8c4a1",
                                                "error": "#ba1a1a",
                                                "surface-dim": "#e6d8c5",
                                                "on-error": "#ffffff",
                                                "tertiary-fixed-dim": "#c3cb9a",
                                                "on-tertiary-container": "#a4ac7d",
                                                "on-tertiary-fixed": "#181e00",
                                                "on-primary-fixed": "#151f06",
                                                "surface-container-lowest": "#ffffff",
                                                "surface-container-highest": "#efe0cd",
                                                "tertiary-fixed": "#dfe7b4",
                                                "primary-fixed-dim": "#becca6",
                                                "surface-variant": "#efe0cd",
                                                "inverse-primary": "#becca6",
                                                "outline-variant": "#c6c7bc",
                                                "error-container": "#ffdad6",
                                                "surface": "#fff8f3",
                                                "outline": "#76786e",
                                                "on-surface-variant": "#45483f",
                                                "on-surface": "#211b0f",
                                                "on-secondary-fixed": "#241a04",
                                                "on-primary": "#ffffff",
                                                "secondary-container": "#f2ddb9",
                                                "surface-container-high": "#f5e6d3",
                                                "surface-bright": "#fff8f3",
                                                "surface-tint": "#576343",
                                                "secondary-fixed": "#f5e0bc",
                                                "inverse-on-surface": "#fdefdb",
                                                "primary": "#202a10",
                                                "inverse-surface": "#372f22",
                                                "on-primary-container": "#9fac88",
                                                "on-secondary-fixed-variant": "#53452b",
                                                "primary-container": "#354024",
                                                "on-primary-fixed-variant": "#3f4b2e",
                                                "tertiary-container": "#39401b",
                                                "on-tertiary-fixed-variant": "#434a24",
                                                "on-secondary": "#ffffff",
                                                "background": "#fff8f3",
                                                "surface-container-low": "#fff2e1",
                                                "primary-fixed": "#dae8c0",
                                                "surface-container": "#faecd8",
                                                "on-tertiary": "#ffffff",
                                                "on-secondary-container": "#706144",
                                                "secondary": "#6c5c40",
                                                "tertiary": "#232a07",
                                                "bone": "#fff8f3"
                                        },
                                        "borderRadius": {
                                                "DEFAULT": "0.25rem",
                                                "lg": "0.5rem",
                                                "xl": "0.75rem",
                                                "full": "9999px"
                                        },
                                        "spacing": {
                                                "section-gap": "64px",
                                                "base": "8px",
                                                "gutter": "24px",
                                                "container-margin-desktop": "80px",
                                                "container-margin-mobile": "20px"
                                        },
                                        "fontFamily": {
                                                "headline-lg": ["Quicksand"],
                                                "body-md": ["Quicksand"],
                                                "headline-md": ["Quicksand"],
                                                "body-lg": ["Quicksand"],
                                                "display-lg": ["Quicksand"],
                                                "label-md": ["Quicksand"],
                                                "label-sm": ["Quicksand"],
                                                "headline-lg-mobile": ["Quicksand"]
                                        },
                                        "fontSize": {
                                                "headline-lg": ["32px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "600" }],
                                                "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                                                "headline-md": ["24px", { "lineHeight": "32px", "fontWeight": "600" }],
                                                "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
                                                "display-lg": ["48px", { "lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                                                "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "500" }],
                                                "label-sm": ["12px", { "lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600" }],
                                                "headline-lg-mobile": ["28px", { "lineHeight": "36px", "fontWeight": "600" }]
                                        }
                                },
                        },
                }
        </script>
        <style>
                .material-symbols-outlined {
                        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
                }

                html {
                        scroll-behavior: smooth;
                }

                body {
                        padding-top: env(safe-area-inset-top);
                        padding-bottom: env(safe-area-inset-bottom);
                        padding-left: env(safe-area-inset-left);
                        padding-right: env(safe-area-inset-right);
                        background-color: #fff8f3;
                        color: #211b0f;
                        -webkit-font-smoothing: antialiased;
                }

                /* Animasi Fade In */
                .fade-in {
                        opacity: 0;
                        transform: translateY(30px);
                        transition: opacity 0.8s ease-out, transform 0.8s ease-out;
                }

                .fade-in.visible {
                        opacity: 1;
                        transform: translateY(0);
                }

                .lazy-section {
                        content-visibility: auto;
                        contain-intrinsic-size: auto 560px;
                }

                .lazy-card {
                        content-visibility: auto;
                        contain-intrinsic-size: auto 400px;
                }

                @keyframes lazy-shimmer {
                        0% { background-position: 200% 0; }
                        100% { background-position: -200% 0; }
                }

                img[loading="lazy"] {
                        background: linear-gradient(90deg, #f5e6d3 25%, #fff2e1 50%, #f5e6d3 75%);
                        background-size: 200% 100%;
                        animation: lazy-shimmer 1.4s ease-in-out infinite;
                        transition: opacity 0.35s ease, transform 0.5s ease;
                }

                img[loading="lazy"].is-loaded {
                        background: transparent;
                        animation: none;
                }

                @view-transition {
                        navigation: auto;
                }

                :root {
                        --nav-ease-out-expo: cubic-bezier(0.16, 1, 0.3, 1);
                        --nav-ease-in-out: cubic-bezier(0.4, 0, 0.2, 1);
                        --nav-ease-ui: cubic-bezier(0.2, 0.8, 0.2, 1);
                }

                .glass-nav {
                        view-transition-name: coffith-navbar;
                        position: fixed;
                        top: 16px;
                        left: 50%;
                        transform: translateX(-50%);
                        translate: 0;
                        z-index: 50;
                        width: min(980px, calc(100% - 32px));
                        height: 58px;
                        border-radius: 9999px;
                        -webkit-backdrop-filter: blur(20px) saturate(180%) brightness(1.04);
                        backdrop-filter: blur(20px) saturate(180%) brightness(1.04);
                        background: transparent;
                        transition: translate 0.36s var(--nav-ease-out-expo), width 0.32s var(--nav-ease-ui);
                        isolation: isolate;
                        --mx: 50%;
                        --my: 50%;
                }

                .glass-nav[data-tucked="true"] {
                        transition: translate 0.28s var(--nav-ease-in-out);
                        translate: 0 calc(-100% - 44px);
                }

                /* ::before renders dark glass over hero; ::after crossfades to light glass on scroll */
                .glass-nav::before,
                .glass-nav::after {
                        content: "";
                        position: absolute;
                        inset: 0;
                        z-index: -2;
                        border-radius: inherit;
                        pointer-events: none;
                        transition: opacity 0.35s ease;
                }

                .glass-nav::before {
                        opacity: 1;
                        background:
                                radial-gradient(240px circle at var(--mx) var(--my), rgba(255, 255, 255, 0.16), transparent 65%),
                                linear-gradient(180deg, rgba(255, 255, 255, 0.18) 0%, rgba(255, 255, 255, 0.06) 48%, rgba(20, 26, 10, 0.42) 100%);
                        box-shadow:
                                inset 0 1px 0 0 rgba(255, 255, 255, 0.44),
                                inset 0 -1px 0 0 rgba(255, 255, 255, 0.12),
                                inset 0 0 20px 0 rgba(255, 255, 255, 0.06),
                                0 0 0 1px rgba(255, 255, 255, 0.20),
                                0 14px 36px -14px rgba(15, 20, 8, 0.48);
                }

                .glass-nav::after {
                        opacity: 0;
                        background:
                                radial-gradient(240px circle at var(--mx) var(--my), rgba(255, 255, 255, 0.55), transparent 65%),
                                linear-gradient(180deg, rgba(255, 255, 255, 0.80) 0%, rgba(255, 248, 243, 0.64) 55%, rgba(250, 236, 216, 0.54) 100%);
                        box-shadow:
                                inset 0 1px 0 0 rgba(255, 255, 255, 0.94),
                                inset 0 -1px 0 0 rgba(32, 42, 16, 0.06),
                                inset 0 0 18px 0 rgba(255, 255, 255, 0.36),
                                0 0 0 1px rgba(32, 42, 16, 0.09),
                                0 14px 36px -14px rgba(32, 42, 16, 0.22);
                }

                .glass-nav.on-light::before {
                        opacity: 0;
                }

                .glass-nav.on-light::after {
                        opacity: 1;
                }

                .glass-nav .nav-brand-title {
                        color: #fff8f3;
                        transition: color 0.3s ease;
                }

                .glass-nav .nav-brand-sub {
                        color: rgba(255, 248, 243, 0.72);
                        transition: color 0.3s ease;
                }

                .glass-nav .nav-divider {
                        border-color: rgba(255, 255, 255, 0.22);
                        transition: border-color 0.3s ease;
                }

                .glass-nav .nav-loc-btn {
                        color: rgba(255, 248, 243, 0.84);
                        transition: color 0.2s ease;
                }

                .glass-nav .nav-loc-btn:hover {
                        color: #ffffff;
                }

                .glass-nav .nav-links-track {
                        position: relative;
                }

                .glass-nav .nav-hover-pill {
                        position: absolute;
                        top: 50%;
                        left: 0;
                        height: 34px;
                        border-radius: 9999px;
                        pointer-events: none;
                        opacity: 0;
                        transform: translate3d(0, -50%, 0);
                        background: rgba(255, 255, 255, 0.14);
                        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.28), 0 0 0 1px rgba(255, 255, 255, 0.12);
                        transition: transform 0.34s cubic-bezier(0.22, 1, 0.36, 1), width 0.34s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease, background-color 0.3s ease;
                        z-index: 0;
                }

                .glass-nav .nav-active-bar {
                        position: absolute;
                        bottom: 2px;
                        left: 0;
                        height: 2px;
                        border-radius: 9999px;
                        pointer-events: none;
                        opacity: 0;
                        background: #fff8f3;
                        transform: translate3d(0, 0, 0);
                        transition: transform 0.34s cubic-bezier(0.22, 1, 0.36, 1), width 0.34s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease, background-color 0.3s ease;
                        z-index: 1;
                }

                .glass-nav .nav-link {
                        position: relative;
                        z-index: 1;
                        color: rgba(255, 248, 243, 0.86);
                        font-weight: 500;
                        padding: 7px 14px;
                        border-radius: 9999px;
                        transition: color 0.2s ease;
                }

                .glass-nav .nav-link:hover {
                        color: #ffffff;
                }

                .glass-nav .nav-link[aria-current="page"] {
                        color: #ffffff;
                        font-weight: 700;
                }

                .glass-nav .nav-icon-btn {
                        color: #fff8f3;
                        transition: color 0.2s ease, background-color 0.2s ease, transform 0.15s ease;
                }

                .glass-nav .nav-icon-btn:hover {
                        background-color: rgba(255, 255, 255, 0.14);
                }

                .glass-nav .nav-secondary-link {
                        color: rgba(255, 248, 243, 0.92);
                        transition: color 0.2s ease;
                }

                .glass-nav .nav-secondary-link:hover {
                        color: #ffffff;
                }

                .glass-nav .nav-auth-sep {
                        background: rgba(255, 255, 255, 0.22);
                        transition: background-color 0.3s ease;
                }

                .glass-nav .nav-btn-ghost {
                        color: rgba(255, 248, 243, 0.92);
                        background: rgba(255, 255, 255, 0.08);
                        box-shadow:
                                inset 0 1px 0 rgba(255, 255, 255, 0.22),
                                0 0 0 1px rgba(255, 255, 255, 0.20);
                        transition: background-color 0.15s var(--nav-ease-ui), color 0.15s ease, box-shadow 0.2s ease, transform 0.15s var(--nav-ease-ui);
                }

                .glass-nav .nav-btn-ghost:hover {
                        color: #ffffff;
                        background: rgba(255, 255, 255, 0.16);
                        box-shadow:
                                inset 0 1px 0 rgba(255, 255, 255, 0.34),
                                0 0 0 1px rgba(255, 255, 255, 0.32);
                        transform: translateY(-1px);
                }

                .glass-nav .nav-btn-ghost:active {
                        transform: translateY(0) scale(0.985);
                }

                .glass-nav .nav-cta {
                        background: linear-gradient(180deg, #ffffff 0%, #f9efe2 100%);
                        color: #202a10;
                        box-shadow:
                                inset 0 1px 0 rgba(255, 255, 255, 0.96),
                                inset 0 -1px 4px rgba(108, 92, 64, 0.18),
                                0 0 0 1px rgba(255, 255, 255, 0.55),
                                0 6px 16px -6px rgba(15, 20, 8, 0.5);
                        transition: background 0.2s ease, color 0.2s ease, transform 0.15s var(--nav-ease-ui), box-shadow 0.2s ease;
                }

                .glass-nav .nav-cta:hover {
                        background: #ffffff;
                        box-shadow:
                                inset 0 1px 0 #ffffff,
                                0 0 0 1px rgba(255, 255, 255, 0.78),
                                0 8px 20px -6px rgba(15, 20, 8, 0.55);
                        transform: translateY(-1px);
                }

                .glass-nav .nav-cta:active {
                        transform: translateY(0) scale(0.985);
                }

                .glass-nav .nav-cta .nav-arrow {
                        transition: transform 0.15s var(--nav-ease-ui);
                }

                .glass-nav .nav-cta:hover .nav-arrow {
                        transform: translateX(3px);
                }

                .glass-nav .nav-avatar {
                        background: rgba(255, 248, 243, 0.92);
                        color: #202a10;
                        transition: background-color 0.25s ease, color 0.25s ease, transform 0.15s ease;
                }

                .glass-nav.on-light .nav-brand-title {
                        color: #202a10;
                }

                .glass-nav.on-light .nav-brand-sub {
                        color: #6c5c40;
                }

                .glass-nav.on-light .nav-divider {
                        border-color: rgba(32, 42, 16, 0.16);
                }

                .glass-nav.on-light .nav-loc-btn {
                        color: #6c5c40;
                }

                .glass-nav.on-light .nav-loc-btn:hover {
                        color: #202a10;
                }

                .glass-nav.on-light .nav-hover-pill {
                        background: rgba(32, 42, 16, 0.08);
                        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.72), 0 0 0 1px rgba(32, 42, 16, 0.08);
                }

                .glass-nav.on-light .nav-active-bar {
                        background: #202a10;
                }

                .glass-nav.on-light .nav-link {
                        color: rgba(33, 27, 15, 0.74);
                }

                .glass-nav.on-light .nav-link:hover,
                .glass-nav.on-light .nav-link[aria-current="page"] {
                        color: #202a10;
                }

                .glass-nav.on-light .nav-icon-btn {
                        color: #202a10;
                }

                .glass-nav.on-light .nav-icon-btn:hover {
                        background-color: rgba(32, 42, 16, 0.08);
                }

                .glass-nav.on-light .nav-secondary-link {
                        color: #202a10;
                }

                .glass-nav.on-light .nav-secondary-link:hover {
                        color: #6c5c40;
                }

                .glass-nav.on-light .nav-auth-sep {
                        background: rgba(32, 42, 16, 0.14);
                }

                .glass-nav.on-light .nav-btn-ghost {
                        color: #202a10;
                        background: rgba(32, 42, 16, 0.04);
                        box-shadow:
                                inset 0 1px 0 rgba(255, 255, 255, 0.7),
                                0 0 0 1px rgba(32, 42, 16, 0.14);
                }

                .glass-nav.on-light .nav-btn-ghost:hover {
                        color: #151f06;
                        background: rgba(32, 42, 16, 0.09);
                        box-shadow:
                                inset 0 1px 0 rgba(255, 255, 255, 0.85),
                                0 0 0 1px rgba(32, 42, 16, 0.24);
                }

                .glass-nav.on-light .nav-cta {
                        background: linear-gradient(180deg, #2b3816 0%, #202a10 100%);
                        color: #fff8f3;
                        box-shadow:
                                inset 0 1px 0 rgba(255, 255, 255, 0.18),
                                0 0 0 1px rgba(32, 42, 16, 0.12),
                                0 6px 16px -6px rgba(32, 42, 16, 0.45);
                }

                .glass-nav.on-light .nav-cta:hover {
                        background: #2d3a18;
                        box-shadow:
                                inset 0 1px 0 rgba(255, 255, 255, 0.24),
                                0 8px 18px -6px rgba(32, 42, 16, 0.5);
                }

                .glass-nav.on-light .nav-avatar {
                        background: #202a10;
                        color: #fff8f3;
                }

                .glass-panel {
                        -webkit-backdrop-filter: blur(22px) saturate(180%);
                        backdrop-filter: blur(22px) saturate(180%);
                        background: linear-gradient(180deg, rgba(255, 255, 255, 0.88) 0%, rgba(255, 248, 243, 0.80) 100%);
                        box-shadow:
                                inset 0 1px 0 0 rgba(255, 255, 255, 0.95),
                                0 0 0 1px rgba(32, 42, 16, 0.09),
                                0 18px 40px -12px rgba(32, 42, 16, 0.24);
                }

                .glass-nav a:focus-visible,
                .glass-nav button:focus-visible {
                        outline: 2px solid #576343;
                        outline-offset: 2px;
                }

                @media (max-width: 767px) {
                        .glass-nav {
                                top: 12px;
                                width: calc(100% - 24px);
                                height: 54px;
                        }
                }

                @media (prefers-reduced-motion: reduce) {
                        .glass-nav,
                        .glass-nav[data-tucked="true"] {
                                translate: 0 !important;
                                transition: none !important;
                        }
                        .glass-nav::before,
                        .glass-nav::after {
                                transition: none !important;
                        }
                }

                /* Hover Card Effect */
                .hover-card {
                        transition: transform 0.3s ease, box-shadow 0.3s ease;
                }

                .hover-card:hover {
                        transform: translateY(-8px);
                        box-shadow: 0 12px 30px rgba(32, 42, 16, 0.15);
                }

                /* Button Pop Effect */
                .btn-pop {
                        transition: transform 0.2s ease, box-shadow 0.2s ease;
                }

                .btn-pop:hover {
                        transform: scale(1.05);
                }

                .btn-pop:active {
                        transform: scale(0.98);
                }
        </style>
</head>

@php
        $hasHeroBanner = request()->routeIs('frontend.home', 'frontend.reservation');
@endphp

<body class="font-body-md text-body-md overflow-x-hidden">
        <header id="glass-navbar"
                class="glass-nav {{ $hasHeroBanner ? '' : 'on-light' }}"
                data-has-hero="{{ $hasHeroBanner ? 'true' : 'false' }}"
                data-tucked="false">
                <nav class="flex justify-between items-center w-full h-full pl-5 pr-2.5 md:pl-6 md:pr-2.5 gap-3" aria-label="Navigasi utama">
                        <div class="flex items-center gap-2.5 md:gap-3 min-w-0">
                                <a href="{{ route('frontend.home') }}" class="flex flex-col items-start leading-none rounded-lg py-0.5">
                                        <span class="nav-brand-title font-headline-md text-[20px] md:text-[22px] font-bold tracking-[-0.02em]">cOffith</span>
                                        <span class="nav-brand-sub font-label-sm text-[10px] md:text-[11px] font-semibold tracking-wide mt-0.5">Coffee &amp; Kitchen</span>
                                </a>
                                <div class="nav-divider relative inline-flex items-center gap-0.5 border-l pl-2.5 md:pl-3">
                                        <span class="material-symbols-outlined text-[14px] nav-loc-btn pointer-events-none" data-icon="location_on">location_on</span>
                                        <button type="button" id="location-toggle-btn"
                                                aria-expanded="false" aria-controls="location-dropdown"
                                                class="nav-loc-btn flex items-center gap-0.5 text-label-sm cursor-pointer whitespace-nowrap rounded-md px-1 py-1">
                                                <span id="selected-location-text">Depok</span>
                                                <span class="material-symbols-outlined text-[14px]" data-icon="expand_more">expand_more</span>
                                        </button>
                                        <div id="location-dropdown" class="hidden glass-panel absolute top-full left-0 mt-3 w-44 rounded-2xl py-2 z-50">
                                                <button type="button" onclick="selectLocation('depok')" class="w-full text-left px-4 py-2 font-label-sm text-on-surface-variant hover:bg-primary/10 hover:text-primary transition-colors rounded-lg" data-location="depok">Depok</button>
                                                <button type="button" onclick="selectLocation('cibubur')" class="w-full text-left px-4 py-2 font-label-sm text-on-surface-variant hover:bg-primary/10 hover:text-primary transition-colors rounded-lg" data-location="cibubur">Cibubur</button>
                                        </div>
                                </div>
                        </div>

                        <div class="nav-links-track hidden md:flex items-center gap-1" id="desktop-nav-track">
                                <span class="nav-hover-pill" id="nav-hover-pill" aria-hidden="true"></span>
                                <span class="nav-active-bar" id="nav-active-bar" aria-hidden="true"></span>
                                <a class="nav-link font-body-md text-[15px]"
                                        @if(request()->routeIs('frontend.home')) aria-current="page" @endif
                                        href="{{ route('frontend.home') }}">Beranda</a>
                                <a class="nav-link font-body-md text-[15px]"
                                        @if(request()->routeIs('frontend.menu')) aria-current="page" @endif
                                        href="{{ route('frontend.menu') }}">Menu</a>
                                <a class="nav-link font-body-md text-[15px]"
                                        @if(request()->routeIs('frontend.reservation')) aria-current="page" @endif
                                        href="{{ route('frontend.reservation') }}">Reservasi</a>
                                <a class="nav-link font-body-md text-[15px]"
                                        @if(request()->routeIs('frontend.status')) aria-current="page" @endif
                                        href="{{ route('frontend.status') }}">Status</a>
                        </div>

                        <div class="flex items-center gap-1.5 md:gap-2.5">
                                <a href="{{ route('frontend.cart') }}" aria-label="Keranjang Belanja"
                                        class="nav-icon-btn relative w-9 h-9 rounded-full flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[21px]" data-icon="shopping_bag">shopping_bag</span>
                                        <span id="cart-count" class="hidden absolute -top-0.5 -right-0.5 bg-error text-on-error text-[10px] font-bold min-w-[18px] h-[18px] flex items-center justify-center rounded-full px-1 shadow-sm">0</span>
                                </a>
                                @auth
                                        <div class="relative hidden md:flex items-center gap-2" id="user-menu">
                                                <span class="nav-secondary-link font-label-md text-[14px] max-w-[110px] truncate">{{ auth()->user()->name }}</span>
                                                <button type="button" id="user-menu-btn" aria-expanded="false" aria-controls="user-dropdown"
                                                        class="nav-avatar w-9 h-9 rounded-full flex items-center justify-center font-label-md text-sm font-bold cursor-pointer">
                                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                                </button>
                                                <div id="user-dropdown" class="glass-panel absolute top-full right-0 mt-3 w-52 rounded-2xl py-2 z-50 hidden">
                                                        <p class="px-4 py-2 font-label-sm text-on-surface-variant truncate">{{ auth()->user()->email }}</p>
                                                        <hr class="border-outline-variant/30 my-1">
                                                        <a href="{{ route('frontend.profile') }}" class="w-full flex items-center gap-2 px-4 py-2 font-body-md text-on-surface-variant hover:bg-primary/10 hover:text-primary transition-colors">
                                                                <span class="material-symbols-outlined text-[18px]">edit</span>
                                                                Edit Profil
                                                        </a>
                                                        <form method="POST" action="{{ route('frontend.logout') }}">
                                                                @csrf
                                                                <button type="submit" class="w-full text-left px-4 py-2 font-body-md text-error hover:bg-error/10 transition-colors flex items-center gap-2">
                                                                        <span class="material-symbols-outlined text-[18px]">logout</span>
                                                                        Keluar
                                                                </button>
                                                        </form>
                                                </div>
                                        </div>
                                        <form method="POST" action="{{ route('frontend.logout') }}" class="md:hidden">
                                                @csrf
                                                <button type="submit" aria-label="Keluar" class="nav-icon-btn w-9 h-9 rounded-full flex items-center justify-center">
                                                        <span class="material-symbols-outlined text-[20px]" data-icon="logout">logout</span>
                                                </button>
                                        </form>
                                @else
                                        <span class="nav-auth-sep hidden md:block h-4 w-px mx-0.5" aria-hidden="true"></span>
                                        <div class="flex items-center gap-1.5">
                                                <a href="{{ route('frontend.register') }}"
                                                        class="nav-btn-ghost hidden md:inline-flex items-center justify-center h-9 px-4 rounded-full font-label-md text-[13.5px] font-semibold tracking-[-0.01em] whitespace-nowrap">
                                                        Daftar
                                                </a>
                                                <a href="{{ route('login') }}"
                                                        class="nav-cta h-9 md:h-10 pl-4 pr-3.5 md:pl-4.5 md:pr-3.5 inline-flex items-center justify-center gap-1.5 rounded-full font-label-md text-[13.5px] font-semibold tracking-[-0.01em] whitespace-nowrap">
                                                        <span>Masuk</span>
                                                        <svg class="nav-arrow w-3.5 h-3.5" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                                                <path d="M3.5 8h9m0 0-3.25-3.25M12.5 8l-3.25 3.25" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                                                        </svg>
                                                </a>
                                        </div>
                                @endauth

                                <button type="button" id="mobile-menu-btn"
                                        aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-nav-panel"
                                        class="nav-icon-btn md:hidden w-9 h-9 rounded-full flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[22px]" id="mobile-menu-icon">menu</span>
                                </button>
                        </div>
                </nav>

                <div id="mobile-nav-panel" class="hidden md:hidden glass-panel absolute top-full left-0 right-0 mt-2.5 rounded-3xl p-3 z-50">
                        <div class="flex flex-col gap-1">
                                <a href="{{ route('frontend.home') }}"
                                        class="px-4 py-3 rounded-2xl font-body-md text-[15px] transition-colors {{ request()->routeIs('frontend.home') ? 'bg-primary text-on-primary font-semibold' : 'text-on-surface hover:bg-primary/10' }}">
                                        Beranda
                                </a>
                                <a href="{{ route('frontend.menu') }}"
                                        class="px-4 py-3 rounded-2xl font-body-md text-[15px] transition-colors {{ request()->routeIs('frontend.menu') ? 'bg-primary text-on-primary font-semibold' : 'text-on-surface hover:bg-primary/10' }}">
                                        Menu
                                </a>
                                <a href="{{ route('frontend.reservation') }}"
                                        class="px-4 py-3 rounded-2xl font-body-md text-[15px] transition-colors {{ request()->routeIs('frontend.reservation') ? 'bg-primary text-on-primary font-semibold' : 'text-on-surface hover:bg-primary/10' }}">
                                        Reservasi
                                </a>
                                <a href="{{ route('frontend.status') }}"
                                        class="px-4 py-3 rounded-2xl font-body-md text-[15px] transition-colors {{ request()->routeIs('frontend.status') ? 'bg-primary text-on-primary font-semibold' : 'text-on-surface hover:bg-primary/10' }}">
                                        Status
                                </a>
                                @auth
                                        <hr class="border-outline-variant/30 my-1">
                                        <a href="{{ route('frontend.profile') }}"
                                                class="px-4 py-3 rounded-2xl font-body-md text-[15px] text-on-surface hover:bg-primary/10 flex items-center gap-2">
                                                <span class="material-symbols-outlined text-[18px]">edit</span>
                                                Edit Profil ({{ auth()->user()->name }})
                                        </a>
                                @else
                                        <hr class="border-outline-variant/30 my-1">
                                        <a href="{{ route('frontend.register') }}"
                                                class="px-4 py-3 rounded-2xl font-body-md text-[15px] text-primary font-semibold hover:bg-primary/10">
                                                Daftar Akun Baru
                                        </a>
                                @endauth
                        </div>
                </div>
        </header>

        @if (! $hasHeroBanner)
                <div class="h-[84px]" aria-hidden="true"></div>
        @endif

        @yield('content')

        <script>
                function getCart() {
                        return JSON.parse(localStorage.getItem('pos_cart') || '[]');
                }

                function saveCart(cart) {
                        localStorage.setItem('pos_cart', JSON.stringify(cart));
                        updateCartBadge();
                }

                function updateCartBadge() {
                        const cart = getCart();
                        const count = cart.reduce((total, item) => total + item.qty, 0);
                        const badge = document.getElementById('cart-count');
                        if (badge) {
                                if (count > 0) {
                                        badge.textContent = count;
                                        badge.classList.remove('hidden');
                                } else {
                                        badge.classList.add('hidden');
                                }
                        }
                }

                const navbar = document.getElementById('glass-navbar');
                const locationToggleBtn = document.getElementById('location-toggle-btn');
                const locationDropdown = document.getElementById('location-dropdown');
                const userDropdown = document.getElementById('user-dropdown');
                const userMenuBtn = document.getElementById('user-menu-btn');
                const mobileMenuBtn = document.getElementById('mobile-menu-btn');
                const mobileMenuIcon = document.getElementById('mobile-menu-icon');
                const mobileNavPanel = document.getElementById('mobile-nav-panel');

                function closeAllNavPanels(except = null) {
                        if (except !== 'location' && locationDropdown) {
                                locationDropdown.classList.add('hidden');
                                locationToggleBtn?.setAttribute('aria-expanded', 'false');
                        }
                        if (except !== 'user' && userDropdown) {
                                userDropdown.classList.add('hidden');
                                userMenuBtn?.setAttribute('aria-expanded', 'false');
                        }
                        if (except !== 'mobile' && mobileNavPanel) {
                                mobileNavPanel.classList.add('hidden');
                                mobileMenuBtn?.setAttribute('aria-expanded', 'false');
                                if (mobileMenuIcon) mobileMenuIcon.textContent = 'menu';
                        }
                }

                function hasOpenNavPanel() {
                        return (
                                (locationDropdown && !locationDropdown.classList.contains('hidden')) ||
                                (userDropdown && !userDropdown.classList.contains('hidden')) ||
                                (mobileNavPanel && !mobileNavPanel.classList.contains('hidden'))
                        );
                }

                if (locationToggleBtn && locationDropdown) {
                        locationToggleBtn.addEventListener('click', function(e) {
                                e.stopPropagation();
                                const willOpen = locationDropdown.classList.contains('hidden');
                                closeAllNavPanels('location');
                                locationDropdown.classList.toggle('hidden', !willOpen);
                                locationToggleBtn.setAttribute('aria-expanded', String(willOpen));
                        });
                        locationDropdown.addEventListener('click', function(e) {
                                e.stopPropagation();
                        });
                }

                if (userMenuBtn && userDropdown) {
                        userMenuBtn.addEventListener('click', function(e) {
                                e.stopPropagation();
                                const willOpen = userDropdown.classList.contains('hidden');
                                closeAllNavPanels('user');
                                userDropdown.classList.toggle('hidden', !willOpen);
                                userMenuBtn.setAttribute('aria-expanded', String(willOpen));
                        });
                        userDropdown.addEventListener('click', function(e) {
                                e.stopPropagation();
                        });
                }

                if (mobileMenuBtn && mobileNavPanel) {
                        mobileMenuBtn.addEventListener('click', function(e) {
                                e.stopPropagation();
                                const willOpen = mobileNavPanel.classList.contains('hidden');
                                closeAllNavPanels('mobile');
                                mobileNavPanel.classList.toggle('hidden', !willOpen);
                                mobileMenuBtn.setAttribute('aria-expanded', String(willOpen));
                                if (mobileMenuIcon) mobileMenuIcon.textContent = willOpen ? 'close' : 'menu';
                        });
                        mobileNavPanel.addEventListener('click', function(e) {
                                e.stopPropagation();
                        });
                }

                document.addEventListener('click', function() {
                        closeAllNavPanels();
                });

                document.addEventListener('keydown', function(e) {
                        if (e.key === 'Escape') {
                                closeAllNavPanels();
                        }
                });

                if (navbar && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
                        navbar.addEventListener('pointermove', function(e) {
                                const rect = navbar.getBoundingClientRect();
                                const x = ((e.clientX - rect.left) / rect.width) * 100;
                                const y = ((e.clientY - rect.top) / rect.height) * 100;
                                navbar.style.setProperty('--mx', x.toFixed(1) + '%');
                                navbar.style.setProperty('--my', y.toFixed(1) + '%');
                        }, { passive: true });
                }

                const navTrack = document.getElementById('desktop-nav-track');
                const navHoverPill = document.getElementById('nav-hover-pill');
                const navActiveBar = document.getElementById('nav-active-bar');
                if (navTrack && navHoverPill && navActiveBar) {
                        const navLinks = Array.from(navTrack.querySelectorAll('a.nav-link'));
                        const activeLink = navTrack.querySelector('a.nav-link[aria-current="page"]');
                        const NAV_STORAGE_KEY = 'coffith_nav_bar_from';

                        function getBarMetrics(target) {
                                const trackRect = navTrack.getBoundingClientRect();
                                const linkRect = target.getBoundingClientRect();
                                const left = linkRect.left - trackRect.left;
                                const barInset = 14;
                                return {
                                        linkLeft: left,
                                        linkWidth: linkRect.width,
                                        barLeft: left + barInset,
                                        barWidth: Math.max(16, linkRect.width - barInset * 2),
                                };
                        }

                        function moveIndicators(target, showPill, instant) {
                                if (!target) {
                                        navHoverPill.style.opacity = '0';
                                        navActiveBar.style.opacity = '0';
                                        return;
                                }
                                const m = getBarMetrics(target);

                                if (showPill) {
                                        navHoverPill.style.width = m.linkWidth + 'px';
                                        navHoverPill.style.transform = `translate3d(${m.linkLeft}px, -50%, 0)`;
                                        navHoverPill.style.opacity = '1';
                                } else {
                                        navHoverPill.style.opacity = '0';
                                }

                                if (instant) navActiveBar.style.transition = 'none';
                                navActiveBar.style.width = m.barWidth + 'px';
                                navActiveBar.style.transform = `translate3d(${m.barLeft}px, 0, 0)`;
                                navActiveBar.style.opacity = '1';
                                if (instant) {
                                        navActiveBar.getBoundingClientRect();
                                        navActiveBar.style.transition = '';
                                }
                        }

                        navLinks.forEach(function(link) {
                                link.addEventListener('mouseenter', function() { moveIndicators(link, true, false); });
                                link.addEventListener('focus', function() { moveIndicators(link, true, false); });
                                link.addEventListener('click', function() {
                                        if (activeLink) {
                                                const m = getBarMetrics(activeLink);
                                                sessionStorage.setItem(NAV_STORAGE_KEY, JSON.stringify({
                                                        barLeft: m.barLeft,
                                                        barWidth: m.barWidth,
                                                }));
                                        }
                                });
                        });

                        navTrack.addEventListener('mouseleave', function() {
                                moveIndicators(activeLink, false, false);
                        });

                        navTrack.addEventListener('focusout', function(e) {
                                if (!navTrack.contains(e.relatedTarget)) {
                                        moveIndicators(activeLink, false, false);
                                }
                        });

                        const syncActiveBar = function() { moveIndicators(activeLink, false, true); };
                        window.addEventListener('resize', syncActiveBar, { passive: true });

                        const prevRaw = sessionStorage.getItem(NAV_STORAGE_KEY);
                        sessionStorage.removeItem(NAV_STORAGE_KEY);
                        if (prevRaw && activeLink) {
                                try {
                                        const prev = JSON.parse(prevRaw);
                                        navActiveBar.style.transition = 'none';
                                        navActiveBar.style.width = prev.barWidth + 'px';
                                        navActiveBar.style.transform = `translate3d(${prev.barLeft}px, 0, 0)`;
                                        navActiveBar.style.opacity = '1';
                                        navActiveBar.getBoundingClientRect();
                                        navActiveBar.style.transition = '';
                                        requestAnimationFrame(function() {
                                                moveIndicators(activeLink, false, false);
                                        });
                                } catch (_) {
                                        syncActiveBar();
                                }
                        } else {
                                if (document.fonts && document.fonts.ready) {
                                        document.fonts.ready.then(syncActiveBar);
                                }
                                syncActiveBar();
                        }
                }

                if (navbar) {
                        const hasHero = navbar.dataset.hasHero === 'true';
                        const heroSection = hasHero ? document.querySelector('body > section.relative') : null;
                        let lastScrollY = window.scrollY;
                        let ticking = false;

                        function updateNavbarOnScroll() {
                                const currentY = Math.max(0, window.scrollY);
                                const delta = currentY - lastScrollY;

                                if (hasHero) {
                                        const threshold = heroSection
                                                ? heroSection.getBoundingClientRect().bottom <= 84
                                                : currentY > 360;
                                        navbar.classList.toggle('on-light', threshold);
                                }

                                const isFocusedInside = navbar.contains(document.activeElement);
                                if (currentY <= 96 || hasOpenNavPanel() || isFocusedInside) {
                                        navbar.dataset.tucked = 'false';
                                } else if (delta > 6 && currentY > 140) {
                                        navbar.dataset.tucked = 'true';
                                } else if (delta < -4) {
                                        navbar.dataset.tucked = 'false';
                                }

                                lastScrollY = currentY;
                                ticking = false;
                        }

                        window.addEventListener('scroll', function() {
                                if (!ticking) {
                                        window.requestAnimationFrame(updateNavbarOnScroll);
                                        ticking = true;
                                }
                        }, { passive: true });

                        navbar.addEventListener('focusin', function() {
                                navbar.dataset.tucked = 'false';
                        });

                        updateNavbarOnScroll();
                }

                const savedLocation = localStorage.getItem('coffith_location') || 'depok';
                function selectLocation(loc) {
                        localStorage.setItem('coffith_location', loc);
                        const textSpan = document.getElementById('selected-location-text');
                        if (textSpan) {
                                textSpan.textContent = loc.charAt(0).toUpperCase() + loc.slice(1);
                        }
                        closeAllNavPanels();
                
                        var rsvLocation = document.getElementById('location');
                        if (rsvLocation) {
                                rsvLocation.value = loc;
                        }
                }

                document.addEventListener('DOMContentLoaded', function() {
                        selectLocation(savedLocation);
                        updateCartBadge();

                        const fadeObserver = new IntersectionObserver((entries) => {
                                entries.forEach(entry => {
                                        if (entry.isIntersecting) {
                                                entry.target.classList.add('visible');
                                                fadeObserver.unobserve(entry.target);
                                        }
                                });
                        }, { threshold: 0.05 });

                        document.querySelectorAll('.fade-in').forEach(el => {
                                fadeObserver.observe(el);
                        });

                        function wireLazyImage(img) {
                                if (img.complete && img.naturalWidth > 0) {
                                        img.classList.add('is-loaded');
                                        return;
                                }
                                img.addEventListener('load', function() {
                                        img.classList.add('is-loaded');
                                }, { once: true });
                                img.addEventListener('error', function() {
                                        img.classList.add('is-loaded');
                                }, { once: true });
                        }

                        document.querySelectorAll('img[loading="lazy"]').forEach(wireLazyImage);

                        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                        const parallaxSections = Array.from(document.querySelectorAll('[data-parallax-section]'));
                        if (!prefersReducedMotion && parallaxSections.length > 0) {
                                let parallaxTicking = false;

                                function updateParallax() {
                                        const viewportH = window.innerHeight || 1;
                                        parallaxSections.forEach(function(section) {
                                                const rect = section.getBoundingClientRect();
                                                if (rect.bottom < -80 || rect.top > viewportH + 80) return;

                                                const scrolled = -rect.top;
                                                const bg = section.querySelector('[data-parallax]');
                                                if (bg) {
                                                        const speed = parseFloat(bg.dataset.parallax) || 0.35;
                                                        const baseScale = parseFloat(bg.dataset.parallaxScale) || 1.18;
                                                        const y = Math.max(-140, Math.min(220, scrolled * speed));
                                                        bg.style.transform = `translate3d(0, ${y.toFixed(2)}px, 0) scale(${baseScale})`;
                                                }

                                                const content = section.querySelector('[data-parallax-content]');
                                                if (content) {
                                                        const contentSpeed = parseFloat(content.dataset.parallaxContent) || 0.16;
                                                        const cy = Math.max(-80, Math.min(120, scrolled * contentSpeed));
                                                        const fadeProgress = Math.max(0, Math.min(1, scrolled / (rect.height * 0.85)));
                                                        content.style.transform = `translate3d(0, ${cy.toFixed(2)}px, 0)`;
                                                        content.style.opacity = String((1 - fadeProgress * 0.45).toFixed(3));
                                                }
                                        });
                                        parallaxTicking = false;
                                }

                                window.addEventListener('scroll', function() {
                                        if (!parallaxTicking) {
                                                window.requestAnimationFrame(updateParallax);
                                                parallaxTicking = true;
                                        }
                                }, { passive: true });

                                window.addEventListener('resize', updateParallax, { passive: true });
                                updateParallax();
                        }
                });
        </script>
</body>
</html>
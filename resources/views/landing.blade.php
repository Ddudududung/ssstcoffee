@php
    $iconPaths = [
        'arrow-right' => '<path d="M2.5 8h11M9 3.5 13.5 8 9 12.5"/>',
        'arrow-up-right' => '<path d="M4.5 11.5 11.5 4.5M5.5 4.5h6v6"/>',
        'chev-left' => '<path d="M10 3.5 5.5 8l4.5 4.5"/>',
        'chev-right' => '<path d="M6 3.5 10.5 8 6 12.5"/>',
        'clock' => '<circle cx="8" cy="8" r="5.75"/><path d="M8 5v3.2l2 1.3"/>',
        'image' => '<rect x="2.5" y="2.5" width="11" height="11" rx="2"/><circle cx="6" cy="6.5" r="1.1"/><path d="m3 11 3-2.8 2.2 2 1.8-1.6 3 2.6"/>',
        'bag' => '<path d="M3.5 5.5h9l-.8 8H4.3l-.8-8Z"/><path d="M5.7 5.5V4.2a2.3 2.3 0 0 1 4.6 0v1.3"/>',
        'plus' => '<path d="M8 3.2v9.6M3.2 8h9.6"/>',
        'minus' => '<path d="M3.2 8h9.6"/>',
        'close' => '<path d="M4 4l8 8M12 4l-8 8"/>',
        'trash' => '<path d="M3.5 4.5h9M6.2 4.5V3.2h3.6v1.3M5 4.5l.5 8.3h5l.5-8.3"/>',
        'check' => '<path d="m3.5 8.2 3 3 6-6.2"/>',
        'instagram' => '<rect x="2.5" y="2.5" width="11" height="11" rx="3"/><circle cx="8" cy="8" r="2.6"/><circle cx="11.2" cy="4.8" r="0.6" fill="currentColor" stroke="none"/>',
        'pin' => '<path d="M8 14s4.5-4.2 4.5-7.7a4.5 4.5 0 1 0-9 0C3.5 9.8 8 14 8 14Z"/><circle cx="8" cy="6.3" r="1.5"/>',
    ];
    $icon = fn (string $name) => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . ($iconPaths[$name] ?? '') . '</svg>';
    $scribble = '<svg class="scribble" viewBox="0 0 120 12" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M2 8.5C22 2.5 40 10.5 62 5.5S96 3.5 118 7.5"/></svg>';
    $navItems = ['Home' => '#hero', 'Menu' => '#menu', 'Merch' => '#merch', 'Galeri' => '#gallery', 'Cerita' => '#cerita', 'Lokasi' => '#outlet'];
    $art = fn (string $key) => isset($sectionBgs[$key]) ? "--art:url('{$sectionBgs[$key]}')" : '';
    $heroLine = function (string $name) {
        $path = public_path("images/hero/line/{$name}.png");
        return asset("images/hero/line/{$name}.png") . (file_exists($path) ? '?v=' . filemtime($path) : '');
    };

    $firstCat = $categories->first();
    $defaultItem = $firstCat ? $allItems->firstWhere('cat', $firstCat->slug) : null;
    $logoUrl = asset('images/logo.png') . (file_exists(public_path('images/logo.png')) ? '?v=' . filemtime(public_path('images/logo.png')) : '');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SSST Coffee</title>
    <meta name="description" content="SSST Coffee, coffee companion di Bandung. Titik singgah buat ngopi setelah makan, setelah lari, atau sebelum pulang.">
    <meta name="theme-color" content="#111110">
    <meta property="og:type" content="website">
    <meta property="og:title" content="SSST Coffee - Coffee Companion / Lifestyle Compliment">
    <meta property="og:description" content="Titik singgah buat ngopi di sela aktivitas harian. Menu ringkas, empat kedai di Bandung, dan merch resmi langsung di website.">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('css/landing.css') }}?v={{ filemtime(public_path('css/landing.css')) }}">
</head>
<body>
    <a class="skip-link" href="#main">Lewati ke konten</a>

    {{-- ═══════════ NAVIGATION ═══════════ --}}
    <header id="site-nav" class="site-nav" data-nav>
        <div class="nav-inner wrap">
            <a href="#hero" class="nav-logo" aria-label="SSST Coffee - ke atas">
                <img src="{{ $logoUrl }}" alt="SSST Coffee" width="110" height="38">
            </a>

            <nav class="nav-links" aria-label="Navigasi utama">
                @foreach ($navItems as $label => $href)
                    <a class="nav-link" href="{{ $href }}" data-nav-link>{{ $label }}</a>
                @endforeach
            </nav>

            <span class="nav-tagline">#AlwaySSST</span>

            <button type="button" class="nav-toggle" data-nav-toggle aria-expanded="false" aria-controls="nav-sheet" aria-label="Buka menu">
                <span class="nav-toggle__bar"></span>
                <span class="nav-toggle__bar"></span>
            </button>
        </div>
        <div class="nav-progress" aria-hidden="true"><span data-nav-progress></span></div>
    </header>

    <div id="nav-sheet" class="nav-sheet" data-nav-sheet aria-hidden="true" inert>
        <div class="nav-sheet__inner wrap">
            <div class="nav-sheet__links">
                @foreach ($navItems as $label => $href)
                    <a class="nav-sheet__link" href="{{ $href }}">
                        <span>{{ $label }}</span>
                    </a>
                @endforeach
            </div>
            <div class="nav-sheet__foot">
                <p class="nav-sheet__note">Titik singgah, bukan destinasi.</p>
                <div class="nav-sheet__meta">
                    <a class="chip" href="https://instagram.com/ssstcoffee" target="_blank" rel="noopener">Instagram {!! $icon('arrow-up-right') !!}</a>
                    <a class="chip" href="https://wa.me/6287156178190" target="_blank" rel="noopener">WhatsApp {!! $icon('arrow-up-right') !!}</a>
                </div>
            </div>
        </div>
    </div>

    <div id="smooth-wrapper">
        <div id="smooth-content">
    <main id="main">

        {{-- ═══════════ 01 · HERO ═══════════ --}}
        <section id="hero" class="hero section-bg theme-dark" style="{{ $art('hero') }}">
            <div class="section-art" aria-hidden="true"></div>

            <div class="hero-inner">
                <div class="hero-copy wrap">
                    <div class="hero-head">
                        <p class="eyebrow hero-eyebrow">Coffee Companion / Lifestyle Compliment</p>
                        <h1 class="hero-title">
                            <span class="line"><span class="line__in">Start</span></span>
                            <span class="line"><span class="line__in hero-title__row">with <img class="hero-title__logo" src="{{ $logoUrl }}" alt="SSST" width="220" height="76"></span></span>
                        </h1>
                        {!! $scribble !!}
                    </div>
                </div>

                {{-- Peta kafe: SVG ruang + 6 hotspot doodle --}}
                <div id="illo-stage" class="hero-scene no-scrollbar" role="group" aria-label="Peta ilustrasi kedai SSST">
                    <div class="hero-stage" data-hero-stage>

                        {{-- Ruang kafe versi lanskap (desktop + scrollable mobile) --}}
                        <svg class="hero-room hero-room--land" viewBox="0 0 1440 600" preserveAspectRatio="xMidYMid meet" aria-hidden="true" focusable="false">
                            <defs>
                                <filter id="room-rough-land" x="-4%" y="-4%" width="108%" height="108%">
                                    <feTurbulence type="fractalNoise" baseFrequency="0.012 0.02" numOctaves="2" seed="9" result="noise"/>
                                    <feDisplacementMap in="SourceGraphic" in2="noise" scale="2.6" xChannelSelector="R" yChannelSelector="G"/>
                                </filter>
                            </defs>
                            <g filter="url(#room-rough-land)" fill="none" stroke="#F4F1EA" stroke-linecap="round" stroke-linejoin="round">
                                {{-- COUNTER (full-bleed horizontal extensions) --}}
                                <g stroke-width="7">
                                    <path class="js-draw" d="M -900 440 H 1200"/>
                                    <path d="M -900 560 H 2340"/>
                                    <path d="M 2 440 V 560"/>
                                    <path d="M 1198 440 V 560"/>
                                </g>
                                <g stroke-width="3" opacity="0.5">
                                    <path d="M -900 451 H 1200"/>
                                    <path d="M -600 452 V 555"/>
                                    <path d="M -450 452 V 555"/>
                                    <path d="M -300 452 V 555"/>
                                    <path d="M -150 452 V 555"/>
                                    <path d="M 150 452 V 555"/>
                                    <path d="M 300 452 V 555"/>
                                    <path d="M 450 452 V 555"/>
                                    <path d="M 600 452 V 555"/>
                                    <path d="M 750 452 V 555"/>
                                    <path d="M 900 452 V 555"/>
                                    <path d="M 1050 452 V 555"/>
                                </g>

                                {{-- MEJA KANAN --}}
                                <path d="M 1235 470 H 1432" stroke-width="6"/>
                                <path d="M 1250 470 V 556" stroke-width="5"/>
                                <path d="M 1416 470 V 556" stroke-width="5"/>
                                <path d="M 1250 526 H 1416" stroke-width="3" opacity="0.5"/>
                                <path d="M 1240 548 H 1428 Q 1434 548 1434 554 Q 1434 560 1428 560 H 1240 Q 1234 560 1234 554 Q 1234 548 1240 548 Z" stroke-width="2" opacity="0.3"/>
                                <circle cx="1212" cy="516" r="20" stroke-width="4"/>
                                <path d="M 1197 530 L 1192 560" stroke-width="4"/>
                                <path d="M 1227 530 L 1232 560" stroke-width="4"/>

                                {{-- BINGKAI LOKASI --}}
                                <g opacity="0.42">
                                    <path d="M 170 141 V 165" stroke-width="2"/>
                                    <path d="M 170 165 L 38 170 M 170 165 L 302 170" stroke-width="2"/>
                                    <rect x="22" y="165" width="296" height="292" rx="4" stroke-width="3"/>
                                    <rect x="31" y="174" width="278" height="274" rx="2" stroke-width="2" opacity="0.7"/>
                                    <ellipse cx="170" cy="141" rx="4" ry="3" fill="#F4F1EA" stroke="none"/>
                                </g>

                                {{-- TALI FOTO GALERI --}}
                                <path d="M 318 96 Q 432 116 546 96" stroke-width="2" opacity="0.45"/>
                                <g stroke-width="2.5" opacity="0.6">
                                    <path d="M 366 102 V 122"/>
                                    <path d="M 432 109 V 128"/>
                                    <path d="M 498 102 V 122"/>
                                </g>

                                {{-- LAMPU GANTUNG --}}
                                <g stroke-width="5">
                                    <path class="js-draw" d="M 470 0 V 88"/>
                                    <path d="M 442 88 H 498 L 487 121 H 453 Z"/>
                                    <path d="M 801 0 V 62"/>
                                    <path d="M 773 62 H 829 L 818 95 H 784 Z"/>
                                    <path d="M 1330 0 V 78"/>
                                    <path d="M 1302 78 H 1358 L 1347 111 H 1313 Z"/>
                                </g>
                                <g fill="#F4F1EA" stroke="none" opacity="0.9">
                                    <circle cx="470" cy="129" r="5"/>
                                    <circle cx="801" cy="103" r="5"/>
                                    <circle cx="1330" cy="119" r="5"/>
                                </g>

                                {{-- PAPAN MENU --}}
                                <g>
                                    <rect class="js-draw" x="845" y="68" width="250" height="150" rx="6" stroke-width="5"/>
                                    <rect x="855" y="78" width="230" height="130" rx="3" stroke-width="2" opacity="0.45"/>
                                    <g stroke-width="3" opacity="0.55">
                                        <path d="M 878 138 q 14 -6 28 0 t 28 0 t 28 0 t 28 0 t 28 0 t 28 0"/>
                                        <path d="M 878 158 q 14 -6 28 0 t 28 0 t 28 0 t 28 0 t 28 0"/>
                                        <path d="M 878 178 q 14 -6 28 0 t 28 0 t 28 0 t 28 0 t 28 0 t 28 0"/>
                                        <path d="M 878 198 q 14 -6 28 0 t 28 0 t 28 0 t 28 0"/>
                                    </g>
                                </g>

                                {{-- PAPAN SSST GANTUNG --}}
                                <g>
                                    <path d="M 664 0 V 48" stroke-width="2" opacity="0.5"/>
                                    <path d="M 746 0 V 48" stroke-width="2" opacity="0.5"/>
                                    <rect class="js-draw" x="650" y="48" width="110" height="56" rx="5" stroke-width="4"/>
                                </g>

                                {{-- RAK & KEMASAN KOPI --}}
                                <g>
                                    <path d="M 1040 235 H 1246" stroke-width="5"/>
                                    <path d="M 1056 235 L 1056 254 L 1074 235" stroke-width="3"/>
                                    <path d="M 1230 235 L 1230 254 L 1212 235" stroke-width="3"/>
                                    <g stroke-width="3">
                                        <path d="M 1072 232 V 200 Q 1072 190 1082 190 H 1100 Q 1110 190 1110 200 V 232 Z"/>
                                        <path d="M 1082 206 H 1100" opacity="0.6"/>
                                        <path d="M 1124 232 V 200 Q 1124 190 1134 190 H 1152 Q 1162 190 1162 200 V 232 Z"/>
                                        <path d="M 1134 206 H 1152" opacity="0.6"/>
                                        <path d="M 1176 232 V 200 Q 1176 190 1186 190 H 1204 Q 1214 190 1214 200 V 232 Z"/>
                                        <path d="M 1186 206 H 1204" opacity="0.6"/>
                                    </g>
                                </g>

                                {{-- JAM DINDING --}}
                                <g>
                                    <circle class="js-draw" cx="1180" cy="140" r="31" stroke-width="4"/>
                                    <path d="M 1180 140 V 121" stroke-width="3"/>
                                    <path d="M 1180 140 L 1195 148" stroke-width="3"/>
                                    <path d="M 1180 113 V 117" stroke-width="2" opacity="0.5"/>
                                    <path d="M 1207 140 H 1203" stroke-width="2" opacity="0.5"/>
                                    <path d="M 1180 167 V 163" stroke-width="2" opacity="0.5"/>
                                    <path d="M 1153 140 H 1157" stroke-width="2" opacity="0.5"/>
                                    <circle cx="1180" cy="140" r="3" fill="#F4F1EA" stroke="none"/>
                                </g>

                                {{-- PERABOT KECIL DI COUNTER --}}
                                <g stroke-width="3">
                                    <path d="M 312 421 H 333 V 432 Q 333 438 323 438 Q 312 438 312 432 Z"/>
                                    <path d="M 333 423 Q 341 423 341 429 Q 341 435 333 435"/>
                                    <ellipse cx="325" cy="440" rx="17" ry="3.5" opacity="0.6"/>
                                    <path d="M 318 415 q 3 -5 0 -10 M 326 415 q -3 -5 0 -10" opacity="0.45" stroke-width="2"/>
                                </g>
                                <g stroke-width="3">
                                    <path d="M 806 404 H 832 V 433 H 806 Z"/>
                                    <path d="M 811 410 H 827 V 421 H 811 Z" stroke-width="2" opacity="0.6"/>
                                    <path d="M 819 433 V 440 M 810 440 H 828"/>
                                </g>
                                <g stroke-width="2.5">
                                    <path d="M 1042 412 H 1060 V 419 H 1042 Z"/>
                                    <path d="M 1040 420 H 1062 V 428 H 1040 Z"/>
                                    <path d="M 1042 429 H 1060 V 437 H 1042 Z"/>
                                </g>
                                <g stroke-width="2" opacity="0.7">
                                    <ellipse cx="790" cy="431" rx="5" ry="3" transform="rotate(25 790 431)"/>
                                    <ellipse cx="800" cy="435" rx="5" ry="3" transform="rotate(-20 800 435)"/>
                                    <ellipse cx="1072" cy="433" rx="5" ry="3" transform="rotate(15 1072 433)"/>
                                </g>
                                <g stroke-width="4">
                                    <path d="M 1200 527 H 1228 L 1223 560 H 1205 Z"/>
                                    <path d="M 1214 527 Q 1214 505 1198 492"/>
                                    <path d="M 1214 527 Q 1215 498 1215 484"/>
                                    <path d="M 1214 527 Q 1215 505 1231 494"/>
                                </g>

                                {{-- DOODLE AMBIENT --}}
                                <g stroke-width="2.5" opacity="0.35">
                                    <path d="M 560 72 q 6 -6 12 0 q 6 -6 12 0"/>
                                    <path d="M 380 240 q 5 -5 10 0 q 5 -5 10 0"/>
                                    <path d="M 1016 190 l 4 -10 l 4 10 l 10 4 l -10 4 l -4 10 l -4 -10 l -10 -4 z"/>
                                    <path d="M 1288 200 l 3 -8 l 3 8 l 8 3 l -8 3 l -3 8 l -3 -8 l -8 -3 z"/>
                                </g>
                            </g>
                            <g fill="#F4F1EA" font-family="'SSSTeam Baligo', system-ui, sans-serif" text-anchor="middle">
                                <text x="970" y="114" font-size="25" letter-spacing="6" opacity="0.92">MENU</text>
                                <text x="705" y="87" font-size="26" letter-spacing="3" opacity="0.95">SSST</text>
                            </g>
                        </svg>

                        {{-- Ruang kafe versi potret (mobile) --}}
                        <svg class="hero-room hero-room--port" viewBox="0 0 390 420" preserveAspectRatio="xMidYMid meet" aria-hidden="true" focusable="false">
                            <defs>
                                <filter id="room-rough-port" x="-6%" y="-6%" width="112%" height="112%">
                                    <feTurbulence type="fractalNoise" baseFrequency="0.022 0.03" numOctaves="2" seed="7" result="noise"/>
                                    <feDisplacementMap in="SourceGraphic" in2="noise" scale="1.8" xChannelSelector="R" yChannelSelector="G"/>
                                </filter>
                            </defs>
                            <g filter="url(#room-rough-port)" fill="none" stroke="#F4F1EA" stroke-linecap="round" stroke-linejoin="round">
                                {{-- COUNTER --}}
                                <g stroke-width="4.5">
                                    <path class="js-draw" d="M 0 330 H 390"/>
                                    <path d="M 0 398 H 390"/>
                                    <path d="M 1 330 V 398"/>
                                    <path d="M 389 330 V 398"/>
                                </g>
                                <g stroke-width="2" opacity="0.5">
                                    <path d="M 0 338 H 390"/>
                                    <path d="M 66 338 V 398"/>
                                    <path d="M 132 338 V 398"/>
                                    <path d="M 198 338 V 398"/>
                                    <path d="M 264 338 V 398"/>
                                    <path d="M 330 338 V 398"/>
                                </g>

                                {{-- LAMPU GANTUNG --}}
                                <g stroke-width="3">
                                    <path class="js-draw" d="M 112 0 V 58"/>
                                    <path d="M 94 58 H 130 L 122 80 H 102 Z"/>
                                    <path d="M 320 0 V 84"/>
                                    <path d="M 302 84 H 338 L 330 106 H 310 Z"/>
                                </g>
                                <g fill="#F4F1EA" stroke="none" opacity="0.9">
                                    <circle cx="112" cy="86" r="3.2"/>
                                    <circle cx="320" cy="112" r="3.2"/>
                                </g>

                                {{-- PAPAN MENU --}}
                                <g>
                                    <rect class="js-draw" x="226" y="34" width="140" height="96" rx="5" stroke-width="3.4"/>
                                    <rect x="234" y="42" width="124" height="80" rx="2" stroke-width="1.5" opacity="0.45"/>
                                    <g stroke-width="2.2" opacity="0.6">
                                        <path d="M 250 72 q 8 -4 16 0 t 16 0 t 16 0 t 16 0 t 16 0"/>
                                        <path d="M 250 88 q 8 -4 16 0 t 16 0 t 16 0 t 16 0"/>
                                        <path d="M 250 104 q 8 -4 16 0 t 16 0 t 16 0 t 16 0 t 16 0"/>
                                    </g>
                                </g>

                                {{-- PAPAN SSST GANTUNG --}}
                                <g>
                                    <path d="M 68 0 V 44" stroke-width="1.6" opacity="0.5"/>
                                    <path d="M 118 0 V 44" stroke-width="1.6" opacity="0.5"/>
                                    <rect class="js-draw" x="50" y="44" width="86" height="46" rx="4" stroke-width="3"/>
                                </g>

                                {{-- JAM --}}
                                <g>
                                    <circle class="js-draw" cx="196" cy="156" r="20" stroke-width="3"/>
                                    <path d="M 196 156 V 144" stroke-width="2.2"/>
                                    <path d="M 196 156 L 205 161" stroke-width="2.2"/>
                                    <circle cx="196" cy="156" r="2" fill="#F4F1EA" stroke="none"/>
                                </g>

                                {{-- RAK KEMASAN --}}
                                <g>
                                    <path d="M 292 176 H 380" stroke-width="3"/>
                                    <g stroke-width="2.2">
                                        <path d="M 300 174 V 154 Q 300 148 306 148 H 318 Q 324 148 324 154 V 174 Z"/>
                                        <path d="M 336 174 V 154 Q 336 148 342 148 H 354 Q 360 148 360 154 V 174 Z"/>
                                    </g>
                                </g>

                                {{-- BINGKAI FOTO --}}
                                <g opacity="0.5">
                                    <rect x="24" y="170" width="82" height="104" rx="3" stroke-width="2.4"/>
                                    <path d="M 34 246 L 56 214 L 72 236 L 84 222 L 98 246" stroke-width="2"/>
                                    <circle cx="48" cy="192" r="5" stroke-width="2"/>
                                </g>

                                {{-- PERABOT COUNTER --}}
                                <g stroke-width="2.4">
                                    <path d="M 284 320 H 300 V 300 H 284 Z"/>
                                    <path d="M 282 302 Q 274 302 274 309 Q 274 316 282 316"/>
                                    <path d="M 288 294 q 2.5 -4 0 -8 M 295 294 q -2.5 -4 0 -8" opacity="0.5" stroke-width="1.6"/>
                                </g>
                                <g stroke-width="2.4">
                                    <path d="M 36 318 H 62 V 326 H 36 Z"/>
                                    <path d="M 40 310 H 58 V 318 H 40 Z"/>
                                    <path d="M 44 302 H 54 V 310 H 44 Z"/>
                                </g>
                                <g stroke-width="3">
                                    <path d="M 344 316 H 362 L 358 330 H 348 Z"/>
                                    <path d="M 353 316 Q 353 302 343 296"/>
                                    <path d="M 353 316 Q 354 300 354 292"/>
                                    <path d="M 353 316 Q 354 302 364 297"/>
                                </g>

                                {{-- DOODLE --}}
                                <g stroke-width="1.8" opacity="0.35">
                                    <path d="M 150 206 q 4 -4 8 0 q 4 -4 8 0"/>
                                    <path d="M 140 300 q 4 -4 8 0 q 4 -4 8 0"/>
                                    <path d="M 206 250 l 3 -8 l 3 8 l 8 3 l -8 3 l -3 8 l -3 -8 l -8 -3 z"/>
                                </g>
                            </g>
                            <g fill="#F4F1EA" font-family="'SSSTeam Baligo', system-ui, sans-serif" text-anchor="middle">
                                <text x="296" y="82" font-size="15" letter-spacing="4" opacity="0.92">MENU</text>
                                <text x="93" y="74" font-size="15" letter-spacing="2" opacity="0.95">SSST</text>
                            </g>
                        </svg>

                        {{-- 6 HOTSPOT (doodle line-art) --}}
                        <button type="button" class="scene-zone scene-zone--loc" data-scroll-to="#outlet" aria-label="Lokasi kedai SSST">
                            <img src="{{ $heroLine('loc') }}" alt="" draggable="false" width="486" height="473">
                            <span class="scene-zone-label">Lokasi</span>
                        </button>
                        <button type="button" class="scene-zone scene-zone--gallery" data-scroll-to="#gallery" aria-label="Galeri foto SSST">
                            <img src="{{ $heroLine('gallery') }}" alt="" draggable="false" width="486" height="473">
                            <span class="scene-zone-label">Galeri</span>
                        </button>
                        <button type="button" class="scene-zone scene-zone--story" data-scroll-to="#cerita" aria-label="Cerita SSST">
                            <img src="{{ $heroLine('story') }}" alt="" draggable="false" width="486" height="473">
                            <span class="scene-zone-label">Cerita</span>
                        </button>
                        <button type="button" class="scene-zone scene-zone--menu" data-scroll-to="#menu" aria-label="Menu kopi SSST">
                            <img src="{{ $heroLine('menu') }}" alt="" draggable="false" width="486" height="473">
                            <span class="scene-zone-label">Menu</span>
                        </button>
                        <button type="button" class="scene-zone scene-zone--merch" data-scroll-to="#merch" aria-label="Merchandise SSST">
                            <img src="{{ $heroLine('merch') }}" alt="" draggable="false" width="486" height="473">
                            <span class="scene-zone-label">Merch</span>
                        </button>
                        <button type="button" class="scene-zone scene-zone--about" data-scroll-to="#about" aria-label="Tentang SSST dan sosial media">
                            <img src="{{ $heroLine('about') }}" alt="" draggable="false" width="486" height="473">
                            <span class="scene-zone-label">About</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        {{-- ═══════════ 02 · MENU ═══════════ --}}
        <section id="menu" class="section section-bg theme-light" style="{{ $art('menu') }}">
            <div class="section-art" aria-hidden="true"></div>

            <div class="wrap section-inner menu-grid">
                <div class="menu-head">
                    <div class="section-head__title">
                        <p class="eyebrow">Menu</p>
                        <h2 class="h1 js-lines">
                            <span class="line"><span class="line__in">Ringkas,</span></span>
                            <span class="line"><span class="line__in">familiar.</span></span>
                        </h2>
                        {!! $scribble !!}
                    </div>
                    <p class="menu-meta">{{ $allItems->count() }} pilihan menu</p>
                </div>

                <div class="menu-photo">
                    <div class="menu-photo__frame" data-menu-frame>
                        <img data-menu-img
                             src="{{ $defaultItem['img'] ?? '' }}"
                             alt="{{ $defaultItem['name'] ?? 'Menu SSST Coffee' }}"
                             width="934" height="1400"
                             @if (empty($defaultItem['img'])) hidden @endif>
                        <div class="menu-photo__empty img-placeholder" data-menu-empty @if (! empty($defaultItem['img'])) hidden @endif>
                            {!! $icon('image') !!}
                            <span data-menu-empty-text>{{ empty($defaultItem['img']) ? 'Foto: ' . ($defaultItem['name'] ?? 'Menu SSST') : '' }}</span>
                        </div>
                        <p class="menu-photo__label" data-menu-caption>{{ $defaultItem ? $defaultItem['name'] . '.' : 'Lini produk SSST.' }}</p>
                    </div>
                </div>

                <div class="menu-body">
                    <div class="menu-tabs no-scrollbar" role="tablist" aria-label="Kategori menu">
                        @foreach ($categories as $i => $cat)
                            @php $catId = \Illuminate\Support\Str::slug($cat->slug); @endphp
                            <button type="button"
                                    class="tab {{ $i === 0 ? 'is-active' : '' }}"
                                    role="tab"
                                    id="tab-{{ $catId }}"
                                    aria-controls="panel-{{ $catId }}"
                                    aria-selected="{{ $i === 0 ? 'true' : 'false' }}"
                                    data-menu-tab="{{ $cat->slug }}">{{ str_replace('ssst', 'SSST', $cat->name) }}</button>
                        @endforeach
                    </div>

                    @if ($deliveryPlatforms->isNotEmpty())
                        <div class="menu-delivery">
                            <p class="eyebrow">Pesan antar via</p>
                            <div class="delivery-list">
                                @foreach ($deliveryPlatforms as $platform)
                                    <button type="button" class="chip delivery-btn" data-delivery="{{ $platform['key'] }}">
                                        <span class="dot" style="background:{{ $platform['color'] }}"></span>{{ $platform['label'] }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="menu-panels">
                        @foreach ($categories as $i => $cat)
                            @php
                                $catId = \Illuminate\Support\Str::slug($cat->slug);
                                $catItems = $allItems->where('cat', $cat->slug)->values();
                            @endphp
                            <div class="menu-panel"
                                 id="panel-{{ $catId }}"
                                 role="tabpanel"
                                 aria-labelledby="tab-{{ $catId }}"
                                 data-menu-panel="{{ $cat->slug }}"
                                 @if ($i > 0) hidden @endif>
                                @forelse ($catItems as $j => $it)
                                    <div class="menu-row">
                                        <button type="button"
                                                class="menu-item {{ $i === 0 && $j === 0 ? 'is-active' : '' }}"
                                                data-menu-item
                                                data-name="{{ $it['name'] }}"
                                                data-img="{{ $it['img'] }}"
                                                data-desc="{{ $it['description'] }}">
                                            <span class="menu-item__name">{{ $it['name'] }}</span>
                                            @if ($it['description'])
                                                <span class="menu-item__desc">{{ $it['description'] }}</span>
                                            @endif
                                        </button>
                                        @if ($it['tokopedia_url'] || $it['shopee_url'])
                                            <div class="menu-item__links">
                                                @if ($it['tokopedia_url'])
                                                    <a class="menu-link" href="{{ route('menu.click', [$it['id'], 'tokopedia']) }}" target="_blank" rel="noopener">Tokopedia ↗</a>
                                                @endif
                                                @if ($it['shopee_url'])
                                                    <a class="menu-link" href="{{ route('menu.click', [$it['id'], 'shopee']) }}" target="_blank" rel="noopener">Shopee ↗</a>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                @empty
                                    <p class="menu-empty">Belum ada item di kategori ini.</p>
                                @endforelse
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- ═══════════ 03 · MERCH ═══════════ --}}
        <section id="merch" class="section section-bg theme-dark" style="{{ $art('merch') }}">
            <div class="section-art" aria-hidden="true"></div>

            <div class="wrap section-inner">
                <div class="section-head">
                    <div class="section-head__title">
                        <p class="eyebrow">Merchandise</p>
                        <h2 class="h1 js-lines">
                            <span class="line"><span class="line__in">Bawa pulang</span></span>
                            <span class="line"><span class="line__in">yang lain.</span></span>
                        </h2>
                        {!! $scribble !!}
                    </div>
                    <div class="section-head__aside">
                        @if ($checkoutEnabled)
                            <p class="body-2">Pesan langsung di website ini. Pilih produk favoritmu lalu lanjut ke checkout.</p>
                            <button type="button" class="btn btn--ghost btn--sm merch-cart-trigger" data-cart-open aria-controls="merch-cart-drawer">
                                {!! $icon('bag') !!}
                                <span>Keranjang</span>
                                <span class="cart-badge" data-cart-count>0</span>
                            </button>
                        @else
                            <p class="body-2">Pilih merch favoritmu, lalu beli langsung di Tokopedia.</p>
                        @endif
                    </div>
                </div>

                <div class="merch" data-merch>
                    <div class="merch-track no-scrollbar" data-merch-track>
                        @foreach ($products as $prod)
                            @php
                                $prodSlug = \Illuminate\Support\Str::slug($prod->name);
                                $merchImg = null;
                                if ($prod->image_url && ! str_starts_with($prod->image_url, '/images/merch')) {
                                    $merchImg = asset($prod->image_url);
                                } else {
                                    foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
                                        $candidate = public_path("images/merch/{$prodSlug}.{$ext}");
                                        if (file_exists($candidate)) {
                                            $merchImg = asset("images/merch/{$prodSlug}.{$ext}") . '?v=' . filemtime($candidate);
                                            break;
                                        }
                                    }
                                }
                            @endphp
                            <article class="merch-card" data-merch-card>
                                <div class="merch-card__media">
                                    @if ($merchImg)
                                        <img src="{{ $merchImg }}" alt="{{ $prod->name }}" width="600" height="600" loading="lazy" draggable="false">
                                    @else
                                        <span class="merch-card__empty">{!! $icon('image') !!}<span>Foto menyusul</span></span>
                                    @endif
                                </div>
                                <div class="merch-card__body">
                                    @php
                                        $prodDesc = \Illuminate\Support\Str::of($prod->description ?? '')->squish();
                                    @endphp
                                    <h3 class="merch-card__name">{{ $prod->name }}</h3>
                                    @if ($prodDesc->isNotEmpty())
                                        <p class="merch-card__desc">{{ $prodDesc }}</p>
                                    @endif
                                    <div class="merch-card__foot">
                                        <span class="price">{{ $prod->formatted_price }}</span>
                                        @if ($prod->ecomUrl())
                                            <a href="{{ route('merch.click', $prod) }}"
                                               target="_blank" rel="noopener noreferrer"
                                               class="btn btn--primary btn--sm merch-add-btn"
                                               aria-label="Beli {{ $prod->name }} di Tokopedia">
                                                Beli di Tokopedia <span aria-hidden="true">↗</span>
                                            </a>
                                        @elseif ($checkoutEnabled)
                                            <button type="button"
                                                    class="btn btn--primary btn--sm merch-add-btn"
                                                    data-add-to-cart
                                                    data-product-id="{{ $prod->id }}"
                                                    data-product-name="{{ $prod->name }}"
                                                    data-product-price="{{ $prod->price }}"
                                                    data-product-img="{{ $merchImg ?? '' }}"
                                                    aria-label="Tambah {{ $prod->name }} ke keranjang">
                                                Tambah
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                    <div class="merch-dots" data-merch-dots aria-label="Navigasi produk merch"></div>
                </div>
            </div>
        </section>

        {{-- ═══════════ 04 · GALERI (SCROLL-PINNED LAYERED DECK) ═══════════ --}}
        <section id="gallery" class="section section-bg theme-light gallery" style="{{ $art('gallery') }}">
            <div class="section-art" aria-hidden="true"></div>

            <div class="wrap section-inner gallery-layout">
                <div class="gallery-rail">
                    <div class="section-head__title">
                        <p class="eyebrow">Event IG</p>
                        <h2 class="h1 js-lines">
                            <span class="line"><span class="line__in">Event-event</span></span>
                            <span class="line"><span class="line__in">di SSST.</span></span>
                        </h2>
                        {!! $scribble !!}
                    </div>

                    <p class="body-2 gallery-rail__desc">Event &amp; kolaborasi dari Instagram kami. Geser atau gunakan tombol panah untuk melihat lainnya.</p>

                    <div class="gallery-controls">
                        <p class="gallery-count" aria-live="polite"><span data-car-current>01</span><span class="sep">/</span><span data-car-total>01</span></p>
                        <div class="gallery-progress" aria-hidden="true"><span data-car-progress></span></div>
                        <div class="gallery-arrows">
                            <button type="button" class="icon-btn" data-car-prev aria-label="Slide sebelumnya">{!! $icon('chev-left') !!}</button>
                            <button type="button" class="icon-btn" data-car-next aria-label="Slide berikutnya">{!! $icon('chev-right') !!}</button>
                        </div>
                    </div>

                    <div class="gallery-dots" data-car-dots role="group" aria-label="Pilih halaman galeri"></div>

                    <div class="gallery-rail__foot">
                        <a class="text-link" href="{{ $igUrl }}" target="_blank" rel="noopener">@ssstcoffee {!! $icon('arrow-up-right') !!}</a>
                    </div>
                </div>

                <div class="carousel gallery-deck" data-carousel role="region" aria-roledescription="carousel" aria-label="Galeri momen SSST" tabindex="0">
                    <div class="carousel-track" data-car-track>
                        @forelse ($gallerySlides as $slide)
                            <a class="gallery-slide" href="{{ $slide['href'] }}" target="_blank" rel="noopener" draggable="false" data-car-slide>
                                <img src="{{ $slide['img'] }}" alt="{{ $slide['alt'] }}" loading="lazy" draggable="false" style="object-position: {{ $slide['pos'] }}">
                                <span class="gallery-slide__shade" aria-hidden="true"></span>
                                <span class="gallery-slide__cap">
                                    <span class="gallery-slide__cat">{{ $slide['label'] }}</span>
                                    <span class="gallery-slide__title">{{ $slide['title'] }}</span>
                                </span>
                                <span class="gallery-slide__go" aria-hidden="true">{!! $icon('arrow-up-right') !!}</span>
                            </a>
                        @empty
                            @for ($slot = 1; $slot <= 6; $slot++)
                                <div class="gallery-slide gallery-slide--placeholder" data-car-slide aria-label="Slot event Instagram {{ str_pad($slot, 2, '0', STR_PAD_LEFT) }}">
                                    <span class="gallery-ph__index">{{ str_pad($slot, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="gallery-ph__icon" aria-hidden="true">{!! $icon('instagram') !!}</span>
                                    <span class="gallery-ph__text">
                                        <span class="gallery-ph__label">Event IG</span>
                                        <span class="gallery-ph__title">Event menyusul</span>
                                    </span>
                                </div>
                            @endfor
                        @endforelse

                        <a class="gallery-slide gallery-event" href="{{ $waEvent }}" target="_blank" rel="noopener" draggable="false" data-car-slide>
                            <span class="gallery-event__top">
                                <span class="eyebrow">Event &amp; kolaborasi</span>
                            </span>
                            <span class="gallery-event__title">Mau bikin<br>event bareng<br><span class="f-accent">SSST?</span></span>
                            <span class="gallery-event__foot">
                                <span class="btn btn--primary btn--sm">Chat WhatsApp {!! $icon('arrow-up-right') !!}</span>
                                <span class="gallery-event__note">Langsung ke admin SSST.</span>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- ═══════════ 05 · CERITA ═══════════ --}}
        <section id="cerita" class="section section-bg theme-light" style="{{ $art('cerita') }}">
            <div class="section-art" aria-hidden="true"></div>

            <div class="wrap section-inner grid-2">
                <div class="story">
                    <div class="section-head__title">
                        <p class="eyebrow">Cerita</p>
                        <h2 class="h1 js-lines">
                            <span class="line"><span class="line__in">Titik singgah,</span></span>
                            <span class="line"><span class="line__in">bukan destinasi.</span></span>
                        </h2>
                        {!! $scribble !!}
                    </div>
                    <div class="story__body">
                        <p>SSST hidup di antara momen-momen kecil dalam keseharian. Setelah makan, sebelum pulang, setelah berolahraga, atau saat berpindah dari satu tempat ke tempat lain.</p>
                        <p>Kopi bukan lagi tujuan utama, melainkan pelengkap yang menyatu dalam ritme aktivitas. Servisnya cepat, rasanya mudah diterima, dan menunya familiar.</p>
                        <p>Pilihan yang aman buat dipesan tanpa mikir panjang.</p>
                    </div>
                </div>

                <div class="story__side">
                    <div class="pillars">
                        @foreach ([['Source', 'Starts from the right source'], ['Strategy', 'Developed with a strategy'], ['Service', 'Delivered with great service'], ['Team', 'Crafted by our passionate team']] as $pillar)
                            <div class="pillar">
                                <h3>{{ $pillar[0] }}</h3>
                                <p>{{ $pillar[1] }}</p>
                            </div>
                        @endforeach
                    </div>

                    <p class="eyebrow">Momen singgah</p>
                    <div class="moments">
                        @foreach ([['Setelah makan', '"Abis makan, ngopi dulu yuk."'], ['Setelah olahraga', '"Habis lari, enaknya yang seger."'], ['Di jalan', '"Sekalian beli buat di jalan."']] as $m)
                            <div class="moment">
                                <span class="moment__label">{{ $m[0] }}</span>
                                <p class="moment__quote">{{ $m[1] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- ═══════════ 06 · OUTLET ═══════════ --}}
        <section id="outlet" class="section section-bg theme-dark" style="{{ $art('outlet') }}">
            <div class="section-art" aria-hidden="true"></div>

            <div class="wrap section-inner">
                <div class="section-head">
                    <div class="section-head__title">
                        <p class="eyebrow">Lokasi</p>
                        <h2 class="h1 js-lines">
                            <span class="line"><span class="line__in">{{ $hoursDisplay }}</span></span>
                        </h2>
                        {!! $scribble !!}
                    </div>
                    <div class="section-head__aside">
                        <p class="body-2">Buka dari pagi sampai malam. Mampir sebelum jalan, sesudah makan, atau pas pulang.</p>
                        <div class="inline-links">
                            <button type="button" class="chip" data-nearest-trigger>
                                {!! $icon('pin') !!}<span>Cari outlet terdekat</span>
                            </button>
                            <label class="chip nearest-area">
                                <select data-nearest-area aria-label="Atau pilih area kamu">
                                    <option value="">Atau pilih area kamu…</option>
                                    <option value="dago" data-lat="-6.8850" data-lng="107.6180" data-label="Dago / Cihapit">Dago / Cihapit</option>
                                    <option value="braga" data-lat="-6.9175" data-lng="107.6191" data-label="Braga / Alun-Alun">Braga / Alun-Alun</option>
                                    <option value="cibeunying" data-lat="-6.9030" data-lng="107.6280" data-label="Cibeunying">Cibeunying</option>
                                    <option value="buah-batu" data-lat="-6.9500" data-lng="107.6340" data-label="Buah Batu / Turangga">Buah Batu / Turangga</option>
                                    <option value="margahayu" data-lat="-6.9500" data-lng="107.6620" data-label="Margahayu / Kopo">Margahayu / Kopo</option>
                                    <option value="pajajaran" data-lat="-6.9020" data-lng="107.5980" data-label="Pajajaran / Pasir Kaliki">Pajajaran / Pasir Kaliki</option>
                                    <option value="cikutra" data-lat="-6.9050" data-lng="107.6630" data-label="Cikutra / Cipadung">Cikutra / Cipadung</option>
                                    <option value="cimahi" data-lat="-6.8724" data-lng="107.5420" data-label="Cimahi / Barat Bandung">Cimahi / Barat Bandung</option>
                                </select>
                            </label>
                            <a class="chip" href="https://instagram.com/ssstcoffee" target="_blank" rel="noopener">@ssstcoffee {!! $icon('arrow-up-right') !!}</a>
                            <a class="chip" href="https://wa.me/6287156178190" target="_blank" rel="noopener">(62) 8715 6178 190 {!! $icon('arrow-up-right') !!}</a>
                        </div>
                        <p class="nearest-note" data-nearest-note role="status" aria-live="polite" hidden></p>
                    </div>
                </div>

                <div class="outlet-grid">
                    @foreach ($outlets as $outlet)
                        @php
                            $outletImg = 'images/outlets/' . \Illuminate\Support\Str::slug($outlet->name) . '.jpg';
                            $outletImgPath = public_path($outletImg);
                            $outletLinks = collect([
                                ['url' => $outlet->grabfood_url, 'label' => 'GrabFood', 'color' => '#00B14F'],
                                ['url' => $outlet->gofood_url, 'label' => 'GoFood', 'color' => '#E62129'],
                                ['url' => $outlet->shopeefood_url, 'label' => 'ShopeeFood', 'color' => '#F05123'],
                            ])->filter(fn ($l) => ! empty($l['url']));
                        @endphp
                        <article class="outlet-card" data-outlet data-hours="{{ $outlet->opening_hours }}" data-lat="{{ $outlet->latitude }}" data-lng="{{ $outlet->longitude }}" data-name="{{ $outlet->name }}">
                            @if (file_exists($outletImgPath))
                                <img class="outlet-card__img" src="{{ asset($outletImg) }}?v={{ filemtime($outletImgPath) }}" alt="Suasana {{ $outlet->name }}, SSST Coffee Bandung" width="1600" height="1068" loading="lazy" draggable="false">
                            @endif
                            <div class="outlet-card__overlay">
                                <div class="outlet-card__meta">
                                    <p class="eyebrow">{{ $outlet->city }}</p>
                                    <div class="outlet-card__flags">
                                        <span class="outlet-nearest" data-outlet-nearest hidden></span>
                                        <span class="status" data-outlet-status hidden><span class="status__dot" aria-hidden="true"></span><span data-outlet-status-text></span></span>
                                    </div>
                                </div>
                                <h3 class="outlet-card__name">{{ $outlet->name }}</h3>
                                <p class="outlet-card__address">{{ $outlet->address }}</p>
                                <div class="outlet-card__foot">
                                    <span class="outlet-card__hours">{!! $icon('clock') !!}{{ str_replace(' - ', ' – ', $outlet->opening_hours) }}</span>
                                    @if ($outlet->maps_url)
                                        <a class="btn btn--primary btn--sm" href="{{ $outlet->maps_url }}" target="_blank" rel="noopener">Buka Maps {!! $icon('arrow-up-right') !!}</a>
                                    @endif
                                </div>
                                @if ($outletLinks->isNotEmpty())
                                    <div class="outlet-card__delivery">
                                        @foreach ($outletLinks as $link)
                                            <a class="chip chip--sm" href="{{ $link['url'] }}" target="_blank" rel="noopener">
                                                <span class="dot" style="background:{{ $link['color'] }}"></span>{{ $link['label'] }} {!! $icon('arrow-up-right') !!}
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

    {{-- ═══════════ 07 · FOOTER ═══════════ --}}
    <footer id="about" class="footer section-bg theme-dark" style="{{ $art('about') }}">
        <div class="section-art" aria-hidden="true"></div>

        <div class="wrap footer__inner">
            <div class="footer-grid">
                <div class="footer__brand">
                    <a href="#hero" class="nav-logo" aria-label="SSST Coffee - ke atas">
                        <img src="{{ $logoUrl }}" alt="SSST Coffee" width="138" height="48">
                    </a>
                    <p class="footer__pitch">Coffee Companion / Lifestyle Compliment.<br>Titik singgah buat ngopi di sela aktivitas harian.</p>
                    <div class="footer__social">
                        <a class="chip" href="https://instagram.com/ssstcoffee" target="_blank" rel="noopener">Instagram {!! $icon('arrow-up-right') !!}</a>
                        <a class="chip" href="https://wa.me/6287156178190" target="_blank" rel="noopener">WhatsApp {!! $icon('arrow-up-right') !!}</a>
                    </div>
                </div>

                <nav class="footer__col" aria-label="Navigasi footer">
                    <p class="eyebrow">Navigasi</p>
                    <ul class="footer__links">
                        @foreach (['Menu' => '#menu', 'Merch' => '#merch', 'Galeri' => '#gallery', 'Cerita' => '#cerita', 'Lokasi' => '#outlet'] as $label => $href)
                            <li><a href="{{ $href }}">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </nav>

                <div class="footer__col">
                    <p class="eyebrow">Info</p>
                    <dl class="footer-info">
                        <div>
                            <dt>Jam buka</dt>
                            <dd class="footer-info__big">{{ $hoursDisplay }}</dd>
                            <dd class="footer-info__note">Setiap hari</dd>
                        </div>
                        <div>
                            <dt>Kota</dt>
                            <dd>Bandung, Jawa Barat</dd>
                        </div>
                        <div>
                            <dt>Kontak</dt>
                            <dd><a class="footer-info__ext" href="https://wa.me/6287156178190" target="_blank" rel="noopener">(62) 8715 6178 190 {!! $icon('arrow-up-right') !!}</a></dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="footer__bottom">
                <p>&copy; {{ date('Y') }} SSST Coffee</p>
                <p class="f-display footer__tag">#AlwaySSST</p>
            </div>
        </div>
    </footer>
        </div>
    </div>

    @if ($checkoutEnabled)
    {{-- Floating Cart Pill (muncul saat ada item di keranjang) --}}
    <button type="button" class="cart-fab" data-cart-fab data-cart-open aria-controls="merch-cart-drawer" hidden>
        {!! $icon('bag') !!}
        <span>Keranjang</span>
        <span class="cart-badge" data-cart-count>0</span>
    </button>

    {{-- ═══════════ MERCH CART & CHECKOUT DRAWER ═══════════ --}}
    <div id="merch-cart-drawer" class="cart-drawer" data-cart-drawer aria-hidden="true" inert role="dialog" aria-modal="true" aria-labelledby="cart-drawer-title">
        <div class="cart-drawer__backdrop" data-cart-close></div>
        <aside class="cart-drawer__panel">
            <header class="cart-drawer__head">
                <div>
                    <p class="eyebrow">Merchandise SSST</p>
                    <h2 id="cart-drawer-title" class="cart-drawer__title" data-cart-title>Keranjang</h2>
                </div>
                <button type="button" class="icon-btn cart-drawer__close" data-cart-close aria-label="Tutup keranjang">{!! $icon('close') !!}</button>
            </header>

            {{-- Step 1: Daftar Keranjang --}}
            <div class="cart-drawer__body" data-cart-view="cart">
                <div class="cart-empty" data-cart-empty>
                    <span class="cart-empty__icon" aria-hidden="true">{!! $icon('bag') !!}</span>
                    <p class="cart-empty__title">Keranjang masih kosong.</p>
                    <p class="cart-empty__desc">Pilih merch favoritmu dulu di katalog.</p>
                    <button type="button" class="btn btn--ghost btn--sm" data-cart-close>Kembali ke katalog</button>
                </div>

                <ul class="cart-list" data-cart-list hidden></ul>
            </div>

            {{-- Step 2: Form Checkout --}}
            <form class="cart-drawer__body cart-form" data-cart-view="checkout" data-checkout-form hidden novalidate>
                <div class="cart-summary-mini" data-checkout-summary></div>

                <div class="field">
                    <label for="co-name">Nama lengkap</label>
                    <input id="co-name" name="name" type="text" placeholder="Contoh: Raka Pratama" autocomplete="name" required>
                </div>

                <div class="field">
                    <label for="co-phone">No. WhatsApp</label>
                    <input id="co-phone" name="phone" type="tel" placeholder="08xxxxxxxxxx" autocomplete="tel" required>
                </div>

                <div class="field">
                    <label for="co-address">Alamat pengiriman</label>
                    <textarea id="co-address" name="address" rows="3" placeholder="Jalan, nomor, kecamatan, kota, kode pos" required></textarea>
                </div>

                <div class="field">
                    <label for="co-note">Catatan (opsional)</label>
                    <input id="co-note" name="note" type="text" placeholder="Ukuran, warna, atau catatan lain">
                </div>

                <p class="form-error" data-checkout-error role="alert" hidden></p>
            </form>

            {{-- Step 3: Konfirmasi Pesanan --}}
            <div class="cart-drawer__body cart-done" data-cart-view="done" hidden>
                <span class="cart-done__badge" aria-hidden="true">{!! $icon('check') !!}</span>
                <h3 class="cart-done__title">Pesanan tercatat.</h3>
                <p class="cart-done__code">Kode pesanan: <strong data-order-code>SSST-0000</strong></p>
                <div class="cart-done__summary" data-order-summary></div>
                <p class="cart-done__note">Simpan kode pesanan ini. Admin akan mengonfirmasi ongkir lewat WhatsApp, lalu mengirimkan QRIS pembayaran.</p>
                <button type="button" class="btn btn--primary" data-cart-done-reset>Selesai</button>
            </div>

            <footer class="cart-drawer__foot" data-cart-foot>
                <div class="cart-total">
                    <span>Subtotal</span>
                    <strong data-cart-subtotal>Rp 0</strong>
                </div>
                <div class="cart-drawer__actions" data-cart-actions="cart">
                    <button type="button" class="btn btn--primary cart-full-btn" data-cart-to-checkout>Lanjut checkout</button>
                </div>
                <div class="cart-drawer__actions cart-drawer__actions--split" data-cart-actions="checkout" hidden>
                    <button type="button" class="btn btn--ghost" data-cart-back>Kembali</button>
                    <button type="button" class="btn btn--primary" data-checkout-submit>Buat pesanan</button>
                </div>
            </footer>
        </aside>
    </div>

    <div class="cart-toast" data-cart-toast role="status" aria-live="polite" hidden></div>
    @endif
</body>
</html>

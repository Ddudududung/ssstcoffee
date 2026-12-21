<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SSST Coffee — Coffee Companion / Lifestyle Compliment</title>
    <meta name="description" content="Titik singgah buat ngopi. Menemani momen di sela aktivitas harian di Bandung.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="SSST Coffee">
    <meta property="og:description" content="Coffee Companion / Lifestyle Compliment">

    <!-- Web Font Fallbacks & Polish -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Kalam:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('css/landing.css') }}?v={{ filemtime(public_path('css/landing.css')) }}">
</head>
<body x-data="{
    navScrolled: false,
    init() {
        window.addEventListener('scroll', () => {
            this.navScrolled = window.scrollY > 40;
            const nav = document.getElementById('site-nav');
            if (nav) nav.classList.toggle('scrolled', window.scrollY > 40);
        });
        // Spotlight mengikuti kursor di atas ilustrasi hero
        const stage = document.getElementById('illo-stage');
        if (stage) {
            stage.addEventListener('mousemove', (e) => {
                const r = stage.getBoundingClientRect();
                stage.style.setProperty('--mx', ((e.clientX - r.left) / r.width * 100) + '%');
                stage.style.setProperty('--my', ((e.clientY - r.top) / r.height * 100) + '%');
            });
        }
    },
    scrollTo(selector) {
        const el = document.querySelector(selector);
        if (el) el.scrollIntoView({ behavior: 'smooth' });
    }
}">

@php
    // Helper: background per section (public/images/background/*.png) + gambar hero
    $bgUrl = fn(string $key) => isset($sectionBgs[$key]) ? "--bg-url: url('{$sectionBgs[$key]}');" : '';
    // Versi line-art transparan dari doodle hero (public/images/hero/line/*.png)
    $heroLine = function (string $name) {
        $path = public_path("images/hero/line/{$name}.png");
        return asset("images/hero/line/{$name}.png") . (file_exists($path) ? '?v=' . filemtime($path) : '');
    };
@endphp

{{-- ═══════════════════════════════════════════════
     NAVIGATION — FIXED FLOATING
═══════════════════════════════════════════════ --}}
<nav id="site-nav" class="glass">
    <div class="nav-inner">

        {{-- Logo — ganti file di public/images/logo.png --}}
        <a href="#" class="nav-logo" aria-label="SSST Coffee — ke atas">
            <img src="{{ asset('images/logo.png') }}?v={{ filemtime(public_path('images/logo.png')) }}" alt="SSST Coffee" style="height: 38px; width: auto; display: block;">
        </a>

        {{-- Links --}}
        <ul class="nav-links">
            <li><a href="#hero">Home</a></li>
            <li><a href="#menu">Menu</a></li>
            <li><a href="#merch">Merch</a></li>
            <li><a href="#gallery">Galeri</a></li>
            <li><a href="#cerita">Cerita</a></li>
            <li><a href="#outlet">Lokasi</a></li>
            <li><a href="#about">About</a></li>
        </ul>

        {{-- Tagline pill --}}
        <span class="nav-tagline">#AlwaySSST</span>

    </div>
</nav>


{{-- ═══════════════════════════════════════════════
     01 · HERO — INTERACTIVE HOTSPOT ILLUSTRATION
═══════════════════════════════════════════════ --}}
<section id="hero" class="section-bg" style="padding-top: 68px; background-color: var(--black); border-bottom: 1px solid var(--border); {{ $bgUrl('hero') }}">
    <div class="section-wrap" style="padding-top: 3.5rem; padding-bottom: 3.5rem;">

        {{-- ── BARIS ATAS: Judul di Kiri, Deskripsi di Samping Kanan ── --}}
        <div class="hero-top-split">
            <div class="hero-left">
                <p class="t-label c-mid" style="margin-bottom: 1rem;">Coffee Companion / Lifestyle Compliment</p>
                <h1 class="t-hero c-white" style="margin-bottom: 0;">
                    Start<br>with <span class="f-display">SSST.</span>
                </h1>
            </div>

            <div class="hero-right">
                <p class="t-body c-light" style="margin-bottom: 1.5rem; font-size: 1.05rem; line-height: 1.8;">
                    Titik singgah buat ngopi. Setelah makan, setelah lari, atau sebelum pulang.<br>
                    <span class="c-mid" style="font-size: 0.9rem;">Gambar di bawah ini adalah peta interaktif — arahkan kursor &amp; klik untuk jelajah:</span>
                </p>

            </div>
        </div>

            </div>{{-- /section-wrap --}}

    {{-- ── ILUSTRASI PANORAMA — satu scene kafe, 6 hotspot interaktif ──
         Enam doodle asli (public/images/hero/*.png) diubah jadi line-art
         transparan di public/images/hero/line/ lalu disusun menyatu dengan
         ruang kafe (SVG) di bawah ini. --}}
    <div id="illo-stage" class="hero-scene">
        <div class="hero-scene-scroll no-scrollbar">
            <div class="hero-scene-stage">

                {{-- Ruang kafe (line art, digambar tangan) --}}
                <svg class="hero-scene-room" viewBox="0 0 1440 600" preserveAspectRatio="xMidYMid meet" aria-hidden="true" focusable="false">
                    <defs>
                        <filter id="hero-rough" x="-4%" y="-4%" width="108%" height="108%">
                            <feTurbulence type="fractalNoise" baseFrequency="0.012 0.02" numOctaves="2" seed="9" result="noise"/>
                            <feDisplacementMap in="SourceGraphic" in2="noise" scale="2.6" xChannelSelector="R" yChannelSelector="G"/>
                        </filter>
                        <radialGradient id="hero-glow" cx="50%" cy="50%" r="50%">
                            <stop offset="0%" stop-color="#f5f5f7" stop-opacity="0.055"/>
                            <stop offset="60%" stop-color="#f5f5f7" stop-opacity="0.02"/>
                            <stop offset="100%" stop-color="#f5f5f7" stop-opacity="0"/>
                        </radialGradient>
                    </defs>

                    <ellipse cx="720" cy="310" rx="640" ry="280" fill="url(#hero-glow)"/>

                    <g filter="url(#hero-rough)" fill="none" stroke="#f5f5f7" stroke-linecap="round" stroke-linejoin="round">

                        {{-- COUNTER --}}
                        <g stroke-width="7">
                            <path d="M 0 440 H 1200"/>
                            <path d="M 0 560 H 1200"/>
                            <path d="M 2 440 V 560"/>
                            <path d="M 1198 440 V 560"/>
                        </g>
                        <g stroke-width="3" opacity="0.5">
                            <path d="M 0 451 H 1200"/>
                            <path d="M 150 452 V 555"/>
                            <path d="M 300 452 V 555"/>
                            <path d="M 450 452 V 555"/>
                            <path d="M 600 452 V 555"/>
                            <path d="M 750 452 V 555"/>
                            <path d="M 900 452 V 555"/>
                            <path d="M 1050 452 V 555"/>
                        </g>

                        {{-- LANTAI + POJOK MEJA KANAN --}}
                        <path d="M 1200 560 H 1440" stroke-width="4" opacity="0.5"/>
                        <path d="M 1235 470 H 1432" stroke-width="6"/>
                        <path d="M 1250 470 V 556" stroke-width="5"/>
                        <path d="M 1416 470 V 556" stroke-width="5"/>
                        <path d="M 1250 526 H 1416" stroke-width="3" opacity="0.5"/>
                        <path d="M 1240 548 H 1428 Q 1434 548 1434 554 Q 1434 560 1428 560 H 1240 Q 1234 560 1234 554 Q 1234 548 1240 548 Z" stroke-width="2" opacity="0.3"/>
                        <circle cx="1212" cy="516" r="20" stroke-width="4"/>
                        <path d="M 1197 530 L 1192 560" stroke-width="4"/>
                        <path d="M 1227 530 L 1232 560" stroke-width="4"/>

                        {{-- BINGKAI LOKASI (KIRI) --}}
                        <g opacity="0.42">
                            <path d="M 170 141 V 165" stroke-width="2"/>
                            <path d="M 170 165 L 38 170 M 170 165 L 302 170" stroke-width="2"/>
                            <rect x="22" y="165" width="296" height="292" rx="4" stroke-width="3"/>
                            <rect x="31" y="174" width="278" height="274" rx="2" stroke-width="2" opacity="0.7"/>
                            <ellipse cx="170" cy="141" rx="4" ry="3" fill="#f5f5f7" stroke="none"/>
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
                            <path d="M 470 0 V 88"/>
                            <path d="M 442 88 H 498 L 487 121 H 453 Z"/>
                            <path d="M 801 0 V 62"/>
                            <path d="M 773 62 H 829 L 818 95 H 784 Z"/>
                            <path d="M 1330 0 V 78"/>
                            <path d="M 1302 78 H 1358 L 1347 111 H 1313 Z"/>
                        </g>
                        <g fill="#f5f5f7" stroke="none" opacity="0.85">
                            <circle cx="470" cy="129" r="5"/>
                            <circle cx="801" cy="103" r="5"/>
                            <circle cx="1330" cy="119" r="5"/>
                        </g>
                        <g fill="#f5f5f7" stroke="none" opacity="0.045">
                            <circle cx="470" cy="129" r="34"/>
                            <circle cx="801" cy="103" r="34"/>
                            <circle cx="1330" cy="119" r="34"/>
                        </g>

                        {{-- PAPAN MENU --}}
                        <g>
                            <rect x="845" y="68" width="250" height="150" rx="6" stroke-width="5"/>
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
                            <rect x="650" y="48" width="110" height="56" rx="5" stroke-width="4"/>
                        </g>

                        {{-- RAK & KEMASAN KOPI (ATAS MERCH) --}}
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
                            <circle cx="1180" cy="140" r="31" stroke-width="4"/>
                            <path d="M 1180 140 V 121" stroke-width="3"/>
                            <path d="M 1180 140 L 1195 148" stroke-width="3"/>
                            <path d="M 1180 113 V 117" stroke-width="2" opacity="0.5"/>
                            <path d="M 1207 140 H 1203" stroke-width="2" opacity="0.5"/>
                            <path d="M 1180 167 V 163" stroke-width="2" opacity="0.5"/>
                            <path d="M 1153 140 H 1157" stroke-width="2" opacity="0.5"/>
                            <circle cx="1180" cy="140" r="3" fill="#f5f5f7" stroke="none"/>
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

                    {{-- TEKS (tanpa filter rough biar tajam) --}}
                    <g fill="#f5f5f7" font-family="'SSSTeam Baligo', system-ui, sans-serif" text-anchor="middle">
                        <text x="970" y="114" font-size="25" letter-spacing="6" opacity="0.92">MENU</text>
                        <text x="705" y="87" font-size="26" letter-spacing="3" opacity="0.95">SSST</text>
                        <text x="675" y="522" font-size="24" letter-spacing="8" opacity="0.3">SSST</text>
                    </g>
                </svg>

                {{-- 6 HOTSPOT = doodle asli (line-art) --}}
                <button type="button" class="scene-zone scene-zone--loc" @click="scrollTo('#outlet')" aria-label="Lokasi kedai SSST">
                    <img src="{{ $heroLine('loc') }}" alt="" draggable="false" loading="lazy">
                    <span class="scene-zone-label">Lokasi <span aria-hidden="true">→</span></span>
                </button>

                <button type="button" class="scene-zone scene-zone--gallery" @click="scrollTo('#gallery')" aria-label="Galeri foto SSST">
                    <img src="{{ $heroLine('gallery') }}" alt="" draggable="false" loading="lazy">
                    <span class="scene-zone-label">Galeri <span aria-hidden="true">→</span></span>
                </button>

                <button type="button" class="scene-zone scene-zone--story" @click="scrollTo('#cerita')" aria-label="Cerita SSST">
                    <img src="{{ $heroLine('story') }}" alt="" draggable="false" loading="lazy">
                    <span class="scene-zone-label">Cerita <span aria-hidden="true">→</span></span>
                </button>

                <button type="button" class="scene-zone scene-zone--menu" @click="scrollTo('#menu')" aria-label="Menu kopi SSST">
                    <img src="{{ $heroLine('menu') }}" alt="" draggable="false" loading="lazy">
                    <span class="scene-zone-label">Menu <span aria-hidden="true">→</span></span>
                </button>

                <button type="button" class="scene-zone scene-zone--merch" @click="scrollTo('#merch')" aria-label="Merchandise SSST">
                    <img src="{{ $heroLine('merch') }}" alt="" draggable="false" loading="lazy">
                    <span class="scene-zone-label">Merch <span aria-hidden="true">→</span></span>
                </button>

                <button type="button" class="scene-zone scene-zone--about" @click="scrollTo('#about')" aria-label="Tentang SSST dan sosial media">
                    <img src="{{ $heroLine('about') }}" alt="" draggable="false" loading="lazy">
                    <span class="scene-zone-label">About <span aria-hidden="true">→</span></span>
                </button>

            </div>
        </div>

        {{-- Cursor spotlight — glow mengikuti kursor --}}
        <div class="spotlight" aria-hidden="true"></div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════
     02 · MENU
═══════════════════════════════════════════════ --}}
<section id="menu" class="theme-light section-bg"
    x-data="{
        activeTab: '{{ $categories->first()->slug ?? 'coffee' }}',
        sel: 0,
        imgOk: true,
        items: {{ Js::from($allItems) }},
        get visible() { return this.items.filter(i => i.cat === this.activeTab); },
        get cur() { return this.items[this.sel]; }
    }"
    style="padding: 6rem 0; background-color: var(--black); border-bottom: 1px solid var(--border); {{ $bgUrl('menu') }}">
    <div class="section-wrap">
        <div class="menu-split">

            {{-- KIRI — foto item yang dipilih (klik item di kanan untuk ganti) --}}
            <div class="menu-photo">
                {{-- Foto otomatis dari public/images/menu/{nama-item}.jpg/png/webp --}}
                <img x-show="cur && cur.img && imgOk" :src="cur && cur.img" :alt="cur ? cur.name : 'SSST Coffee'"
                     style="width:100%; height:100%; object-fit:cover; display:block;"
                     @@error="imgOk = false" @load="imgOk = true">
                <div class="img-placeholder" x-show="!cur || !cur.img || !imgOk" style="height:100%;">
                    <svg width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M3 9l4-4 4 4 4-4 4 4"/><circle cx="8" cy="15" r="2"/></svg>
                    <span x-text="cur ? 'Foto: ' + cur.name : 'Foto lini produk SSST'"></span>
                </div>
                <p class="menu-photo-label f-accent" x-text="cur ? cur.name + '.' : 'Lini produk SSST.'"></p>
            </div>

            {{-- KANAN — katalog menu --}}
            <div class="menu-catalog">

                {{-- Header --}}
                <div style="display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 1.5rem; margin-bottom: 2.5rem;">
                    <div>
                        <p class="t-label c-mid" style="margin-bottom: 0.75rem;">Menu</p>
                        <h2 class="t-h1 c-white">Ringkas,<br>familiar.</h2>
                    </div>

                    {{-- Delivery Partners — klik otomatis buka outlet terdekat yang sedang buka --}}
                    <div>
                        <p class="t-label c-mid" style="margin-bottom: 0.75rem;">Pesan antar via</p>
                        @php
                            $outletDelivery = $outlets->map(fn($o) => [
                                'name'          => $o->name,
                                'opening_hours' => $o->opening_hours,
                                'lat'           => $o->latitude,
                                'lng'           => $o->longitude,
                                'grabfood_url'  => $o->grabfood_url,
                                'gofood_url'    => $o->gofood_url,
                                'shopeefood_url'=> $o->shopeefood_url,
                            ])->values();
                        @endphp
                        <div x-data="{
                            outlets: {{ Js::from($outletDelivery) }},
                            isOpen(hours) {
                                // Jam buka format '07.00 - 21.00' (pakai WIB, karena outlet di Bandung)
                                if (!hours) return true;
                                const m = String(hours).match(/(\d{1,2})[.:](\d{2})\s*[-–—]\s*(\d{1,2})[.:](\d{2})/);
                                if (!m) return true;
                                let cur;
                                try {
                                    const parts = new Intl.DateTimeFormat('en-GB', { timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', hourCycle: 'h23' }).formatToParts(new Date());
                                    cur = (+parts.find(p => p.type === 'hour').value) * 60 + (+parts.find(p => p.type === 'minute').value);
                                } catch (e) {
                                    const n = new Date();
                                    cur = n.getHours() * 60 + n.getMinutes();
                                }
                                const start = (+m[1]) * 60 + (+m[2]);
                                const end = (+m[3]) * 60 + (+m[4]);
                                if (start === end) return true; // 24 jam
                                return end > start ? (cur >= start && cur < end) : (cur >= start || cur < end);
                            },
                            openDelivery(platform) {
                                const key = platform + '_url';
                                // Filter outlet yang punya URL platform tersebut
                                const avail = this.outlets.filter(o => o[key]);
                                if (!avail.length) {
                                    alert('URL delivery belum diisi di admin. Hubungi admin SSST.');
                                    return;
                                }
                                // Utamakan outlet yang sedang buka; kalau semuanya tutup, tetap pilih terdekat
                                const openNow = avail.filter(o => this.isOpen(o.opening_hours));
                                const pool = openNow.length ? openNow : avail;
                                const located = pool.filter(o => o.lat && o.lng);

                                // Buka tab dulu (sinkron saat klik) supaya tidak diblokir popup blocker
                                // waktu nunggu izin lokasi.
                                const win = window.open('', '_blank');
                                const go = (outlet) => {
                                    if (win) {
                                        win.opener = null;
                                        win.location.href = outlet[key];
                                    } else {
                                        window.open(outlet[key], '_blank', 'noopener');
                                    }
                                };

                                // Tanpa koordinat / hanya 1 kandidat → langsung buka
                                if (located.length <= 1 || !navigator.geolocation) {
                                    go(located[0] || pool[0]);
                                    return;
                                }
                                navigator.geolocation.getCurrentPosition(
                                    (pos) => {
                                        const { latitude: lat, longitude: lng } = pos.coords;
                                        let nearest = located[0];
                                        let minDist = Infinity;
                                        located.forEach(o => {
                                            const dLat = (o.lat - lat) * 111.32;
                                            const dLng = (o.lng - lng) * 111.32 * Math.cos(lat * Math.PI / 180);
                                            const dist = dLat * dLat + dLng * dLng;
                                            if (dist < minDist) { minDist = dist; nearest = o; }
                                        });
                                        go(nearest);
                                    },
                                    () => go(pool[0]), // izin lokasi ditolak → outlet pertama yang sedang buka
                                    { timeout: 8000, maximumAge: 300000 }
                                );
                            }
                        }" style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                            <button type="button" class="partner-badge"
                                    @click="openDelivery('grabfood')"
                                    title="Buka GrabFood outlet SSST terdekat">
                                <span style="width:8px; height:8px; border-radius:50%; background:#00b14f; flex-shrink:0;"></span>
                                GrabFood
                            </button>
                            <button type="button" class="partner-badge"
                                    @click="openDelivery('gofood')"
                                    title="Buka GoFood outlet SSST terdekat">
                                <span style="width:8px; height:8px; border-radius:50%; background:#e62129; flex-shrink:0;"></span>
                                GoFood
                            </button>
                            <button type="button" class="partner-badge"
                                    @click="openDelivery('shopeefood')"
                                    title="Buka ShopeeFood outlet SSST terdekat">
                                <span style="width:8px; height:8px; border-radius:50%; background:#f05123; flex-shrink:0;"></span>
                                ShopeeFood
                            </button>
                        </div>
                    </div>
                </div>

        {{-- Category Tabs --}}
        <div style="display: flex; gap: 0.5rem; overflow-x: auto; padding-bottom: 1.5rem; margin-bottom: 0.5rem;" class="no-scrollbar">
            @foreach($categories as $cat)
                <button
                    type="button"
                    class="tab-btn"
                    :class="activeTab === '{{ $cat->slug }}' ? 'active' : ''"
                    @click="activeTab = '{{ $cat->slug }}'; sel = items.findIndex(i => i.cat === '{{ $cat->slug }}'); imgOk = true"
                >{{ $cat->name }}</button>
            @endforeach
        </div>

        {{-- Daftar item — klik untuk lihat foto & keterangan di panel kiri --}}
        <div style="display: flex; flex-direction: column; gap: 0.35rem;">
            <template x-for="(it, idx) in visible" :key="it.name + idx">
                <button type="button" class="menu-item-btn"
                        :class="sel === items.indexOf(it) ? 'active' : ''"
                        @click="sel = items.indexOf(it); imgOk = true">
                    <span class="mi-name" x-text="it.name"></span>
                    <span class="mi-desc" x-text="it.description"></span>
                </button>
            </template>
            <p class="c-mid" x-show="visible.length === 0" style="padding: 1.5rem 1rem; font-size: 0.9rem;">Belum ada item.</p>
        </div>

            </div>{{-- /menu-catalog --}}
        </div>{{-- /menu-split --}}
    </div>
</section>


{{-- ═══════════════════════════════════════════════
     03 · MERCH — Tokopedia Integration
═══════════════════════════════════════════════ --}}
<section id="merch" class="section-bg" style="padding: 6rem 0; background-color: var(--dark); border-bottom: 1px solid var(--border); {{ $bgUrl('merch') }}">
    <div class="section-wrap">

        <p class="t-label c-mid" style="margin-bottom: 0.75rem;">Merchandise</p>
        <div style="display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 1.5rem; margin-bottom: 3.5rem;">
            <h2 class="f-display t-h1 c-white">Bawa pulang<br>yang lain.</h2>
            <p class="t-body c-light" style="max-width: 40ch;">Hanya tersedia melalui official store Tokopedia. Tidak ada transaksi di sini.</p>
        </div>

        {{-- Merch Slider (Desktop Grid, Mobile Slide + Dots) --}}
        <div x-data="{
            idx: 0,
            count: {{ $products->count() }},
            go(i) {
                const t = this.$refs.track;
                if (!t || !t.children.length) return;
                const c = t.children[Math.max(0, Math.min(i, t.children.length - 1))];
                t.scrollTo({ left: c.offsetLeft - t.children[0].offsetLeft, behavior: 'smooth' });
                this.idx = i;
            },
            onScroll() {
                const t = this.$refs.track;
                if (!t || !t.children.length) return;
                const base = t.children[0].offsetLeft;
                let best = 0, dist = Infinity;
                [...t.children].forEach((c, i) => {
                    const d = Math.abs(c.offsetLeft - base - t.scrollLeft);
                    if (d < dist) { dist = d; best = i; }
                });
                this.idx = best;
            }
        }">
            <div class="merch-track" x-ref="track" @scroll.debounce.80ms="onScroll()">
                @foreach($products as $prod)
                <div style="background: var(--card); border: 1px solid var(--border); border-radius: 16px; overflow: hidden; transition: border-color 0.2s, transform 0.2s;" onmouseover="this.style.borderColor='var(--mid)'; this.style.transform='translateY(-3px)'" onmouseout="this.style.borderColor='var(--border)'; this.style.transform='translateY(0)'">

                    {{-- Product image --}}
                    <div style="aspect-ratio: 1; background: var(--black); padding: 1.25rem; display: flex; align-items: center; justify-content: center; border-bottom: 1px solid var(--border);">
                        @if($prod->image_url && !str_starts_with($prod->image_url, '/images/merch'))
                            <img src="{{ asset($prod->image_url) }}" alt="{{ $prod->name }}" style="width:100%; height:100%; object-fit:contain;">
                        @else
                            {{-- Cek file gambar lokal di public/images/merch/{slug}.jpg / png --}}
                            @php
                                $merchSlug = Str::slug($prod->name);
                                $localMerchImg = null;
                                foreach(['jpg', 'jpeg', 'png', 'webp'] as $mExt) {
                                    if(file_exists(public_path("images/merch/{$merchSlug}.{$mExt}"))) {
                                        $localMerchImg = asset("images/merch/{$merchSlug}.{$mExt}");
                                        break;
                                    }
                                }
                            @endphp
                            @if($localMerchImg)
                                <img src="{{ $localMerchImg }}" alt="{{ $prod->name }}" style="width:100%; height:100%; object-fit:contain;">
                            @else
                                <div style="width:100%; height:100%; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:0.5rem;">
                                    <svg width="32" height="32" fill="none" stroke="var(--border)" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M3 9l4-4 4 4 4-4 4 4"/><circle cx="8" cy="15" r="2"/></svg>
                                    <span class="t-label" style="color:var(--border);">Foto menyusul</span>
                                </div>
                            @endif
                        @endif
                    </div>

                    {{-- Info --}}
                    <div style="padding: 1.1rem 1.25rem 1.25rem;">
                        <p class="c-white" style="font-weight:700; font-size:0.88rem; margin-bottom:0.25rem;">{{ $prod->name }}</p>
                        <p class="c-mid" style="font-size:0.72rem; line-height:1.5; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">{{ $prod->description }}</p>
                        <div style="display:flex; align-items:center; justify-content:space-between; margin-top:1rem; padding-top:0.75rem; border-top: 1px solid var(--border);">
                            <span class="c-white" style="font-weight:800; font-size:0.9rem;">{{ $prod->formatted_price }}</span>
                            <a href="{{ $prod->tokopedia_url ?: '#' }}" target="_blank" rel="noopener" style="font-size:0.7rem; font-weight:700; letter-spacing:0.08em; color:#03ac0e; text-decoration:none; text-transform:uppercase; transition: opacity 0.2s;" onmouseover="this.style.opacity='0.7'" onmouseout="this.style.opacity='1'">
                                Tokopedia ↗
                            </a>
                        </div>
                    </div>

                </div>
                @endforeach
            </div>

            <div class="merch-dots" role="tablist" aria-label="Navigasi produk merch">
                <template x-for="i in count" :key="i">
                    <button type="button" role="tab" :aria-label="'Produk ' + i" :class="idx === i - 1 ? 'active' : ''" @click="go(i - 1)"></button>
                </template>
            </div>
        </div>

        {{-- Sync badge --}}
        <div style="margin-top: 2rem; display: flex; align-items: center; justify-content: flex-end; gap: 0.5rem;">
            <span style="width:6px; height:6px; border-radius:50%; background:#03ac0e;"></span>
            <span class="t-label c-mid">Tokopedia API Ready</span>
        </div>

    </div>
</section>


{{-- ═══════════════════════════════════════════════
     04 · GALLERY
═══════════════════════════════════════════════ --}}
<section id="gallery" class="theme-light section-bg" style="padding: 6rem 0; background-color: var(--black); border-bottom: 1px solid var(--border); {{ $bgUrl('gallery') }}">
    <div style="max-width: 1320px; margin: 0 auto;">

        {{-- Header (full width) --}}
        <div style="padding: 0 1.5rem; margin-bottom: 3rem;">
            <p class="t-label c-mid" style="margin-bottom: 0.75rem;">Galeri</p>
            <h2 class="f-display t-h1 c-white">Momen-momen<br>di SSST.</h2>
        </div>

        {{-- Horizontal scroll gallery --}}
        @php
            $igUrl = 'https://instagram.com/ssstcoffee';
            $waEvent = 'https://wa.me/6287156178190?text=' . rawurlencode('Halo SSST! Saya mau tanya soal event / kolaborasi di kedai. Bisa dibantu?');
        @endphp
        <div class="gallery-track" style="padding: 0 1.5rem 1.5rem;">
            @foreach($galleryPhotos as $ph)
            <a class="gallery-item" href="{{ $igUrl }}" target="_blank" rel="noopener" title="Lihat di Instagram @ssstcoffee" style="display:block; text-decoration:none; position:relative;">
                @if($ph['img'])
                    <img src="{{ $ph['img'] }}" alt="Momen di SSST Coffee — foto {{ $ph['n'] }}" style="width:100%; height:100%; object-fit:cover; display:block; border-radius:16px;">
                @else
                    <div class="img-placeholder" style="border-radius:16px;">
                        <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M3 9l4-4 4 4 4-4 4 4"/><circle cx="8" cy="15" r="2"/></svg>
                        <span>Taruh: public/images/gallery/{{ $ph['n'] }}.jpg</span>
                    </div>
                @endif
                <div style="position:absolute; bottom:0; left:0; right:0; padding:1.25rem; background:linear-gradient(transparent, rgba(17,17,16,0.88)); border-bottom-left-radius:16px; border-bottom-right-radius:16px;">
                    <p class="t-label" style="color:rgba(245,245,247,0.75); margin-bottom:0.25rem;">{{ $ph['n'] <= 4 ? 'Event SSST' : 'Keseharian' }}</p>
                    <p class="c-white" style="font-weight:600; font-size:0.85rem;">Buka Instagram ↗</p>
                </div>
            </a>
            @endforeach

            {{-- Kartu CTA Event → langsung chat WhatsApp --}}
            <a class="gallery-item gallery-event-cta" href="{{ $waEvent }}" target="_blank" rel="noopener" title="Chat WhatsApp untuk event & kolaborasi">
                <span class="t-label" style="color:var(--mid);">Event &amp; Kolaborasi</span>
                <span class="f-display" style="font-size:2rem; line-height:1.15; color:var(--white);">Mau bikin<br>event bareng<br>SSST?</span>
                <span class="event-wa-btn">Chat WhatsApp ↗</span>
                <span class="c-mid" style="font-size:0.75rem;">Balasan langsung dari admin, bukan bot.</span>
            </a>
        </div>

        {{-- CTA bawah — connect langsung ke Instagram --}}
        <div style="padding: 0 1.5rem; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1rem;">
            <p class="t-body c-mid" style="margin:0;">Semua momen terbaru langsung di Instagram — klik foto di atas buat buka.</p>
            <a href="{{ $igUrl }}" target="_blank" rel="noopener" class="partner-badge">@ssstcoffee ↗</a>
        </div>

    </div>
</section>


{{-- ═══════════════════════════════════════════════
     05 · CERITA SSST COFFEE
═══════════════════════════════════════════════ --}}
<section id="cerita" class="theme-light section-bg" style="padding: 6rem 0; background-color: var(--black); border-bottom: 1px solid var(--border); {{ $bgUrl('cerita') }}">
    <div class="section-wrap">

        <div class="grid-2">

            {{-- Left: Story --}}
            <div>
                <p class="t-label c-mid" style="margin-bottom: 0.75rem;">Cerita</p>
                <h2 class="f-display t-h1 c-white" style="margin-bottom: 2rem;">
                    Titik singgah,<br>bukan destinasi.
                </h2>
                <div style="display: flex; flex-direction: column; gap: 1.25rem;">
                    <p class="t-body c-light">
                        SSST hidup di antara momen-momen kecil dalam keseharian. Setelah makan, sebelum pulang, setelah berolahraga, atau saat berpindah dari satu tempat ke tempat lain.
                    </p>
                    <p class="t-body c-light">
                        Kopi bukan lagi tujuan utama, melainkan pelengkap yang menyatu dalam ritme aktivitas. Servisnya cepat, rasanya mudah diterima, dan menunya familiar.
                    </p>
                    <p class="t-body c-light">
                        Pilihan yang aman buat dipesan tanpa mikir panjang.
                    </p>
                </div>
            </div>

            {{-- Right: 4 Pillars + 3 Moments --}}
            <div>
                {{-- 4S Pillars --}}
                <div style="border-top: 1px solid var(--border); margin-bottom: 3rem;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0;">
                        @foreach([['Source','Starts from the right source'],['Strategy','Developed with a strategy'],['Service','Delivered with great service'],['Team','Crafted by our passionate team']] as $pillar)
                        <div style="padding: 1.5rem 1.25rem 1.5rem 0; border-bottom: 1px solid var(--border); {{ $loop->index % 2 === 1 ? 'padding-left:1.25rem; border-left: 1px solid var(--border);' : '' }}">
                            <h4 class="f-heading c-white" style="font-size:1.3rem; margin-bottom:0.35rem;">{{ $pillar[0] }}</h4>
                            <p class="c-mid" style="font-size:0.78rem; line-height:1.5;">{{ $pillar[1] }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- 3 Moments --}}
                <p class="t-label c-mid" style="margin-bottom: 1rem;">Momen Singgah</p>
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    @foreach([
                        ['SETELAH MAKAN', '"Abis makan, ngopi dulu yuk."'],
                        ['SETELAH OLAHRAGA', '"Habis lari, enaknya yang seger."'],
                        ['DI JALAN', '"Sekalian beli buat di jalan."']
                    ] as $m)
                    <div style="background: var(--card); border: 1px solid var(--border); border-radius: 14px; padding: 1.25rem 1.5rem;">
                        <p class="t-label c-mid" style="margin-bottom:0.5rem;">{{ $m[0] }}</p>
                        <p class="f-accent c-white" style="font-size:1.35rem;">{{ $m[1] }}</p>
                    </div>
                    @endforeach
                </div>

            </div>
        </div>

    </div>
</section>


{{-- ═══════════════════════════════════════════════
     06 · OUTLET / LOKASI
═══════════════════════════════════════════════ --}}
<section id="outlet" class="section-bg" style="padding: 6rem 0; background-color: var(--black); border-bottom: 1px solid var(--border); {{ $bgUrl('outlet') }}">
    <div class="section-wrap">

        {{-- Header --}}
        <div style="display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 2rem; margin-bottom: 4rem;">
            <div>
                <p class="t-label c-mid" style="margin-bottom: 0.75rem;">Lokasi</p>
                <h2 class="f-display t-h1 c-white">
                    07.00<br>21.00
                </h2>
            </div>
            <div>
                <p class="t-body c-light" style="max-width:38ch; margin-bottom:1.5rem;">
                    Buka dari pagi sampai malam. Mampir sebelum jalan, sesudah makan, atau pas pulang.
                </p>
                <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                    <a href="https://instagram.com/ssstcoffee" target="_blank" rel="noopener" class="partner-badge">@ssstcoffee</a>
                    <a href="https://wa.me/6287156178190" target="_blank" rel="noopener" class="partner-badge">(62) 8715 6178 190</a>
                </div>
            </div>
        </div>

        {{-- Outlet Grid --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(360px, 100%), 1fr)); gap: 1rem;">
            @foreach($outlets as $outlet)
            <div class="outlet-card" style="border-radius: 20px; overflow: hidden; min-height: 380px;">

                {{-- Ambience photo --}}
                <div style="width:100%; height:100%; position:absolute; inset:0;">
                    {{--
                        TODO: Ganti div placeholder ini dengan:
                        <img src="/images/outlets/{{ Str::slug($outlet->name) }}.jpg"
                             alt="{{ $outlet->name }}"
                             style="width:100%; height:100%; object-fit:cover;">
                    --}}
                    <img src="/images/outlets/{{ Str::slug($outlet->name) }}.jpg"
     alt="{{ $outlet->name }}"
     style="width:100%; height:100%; object-fit:cover;">
                </div>

                {{-- Overlay gradient + info --}}
                <div class="outlet-overlay" style="position:absolute; bottom:0; left:0; right:0;">
                    {{-- Always visible --}}
                    <p class="t-label c-mid" style="margin-bottom:0.4rem;">{{ strtoupper($outlet->city) }}</p>
                    <h3 class="f-heading c-white" style="font-size:1.6rem; letter-spacing:-0.02em;">{{ $outlet->name }}</h3>

                    {{-- Hover reveals (detail) --}}
                    <div class="outlet-detail">
                        <p class="t-body c-light" style="margin: 0.75rem 0 1rem; font-size:0.85rem;">{{ $outlet->address }}</p>

                        {{-- Hours + Maps CTA --}}
                        <div style="display:flex; align-items:center; justify-content:space-between; gap:1rem;">
                            <div style="display:flex; align-items:center; gap:0.5rem;">
                                <span style="width:7px; height:7px; border-radius:50%; background:#4ade80;"></span>
                                <span class="t-label" style="color:var(--light);">{{ $outlet->opening_hours }} — Setiap Hari</span>
                            </div>

                            {{-- TODO: ganti maps_url dengan URL Google Maps outlet ini --}}
                            @if($outlet->maps_url)
                            <a href="{{ $outlet->maps_url }}" target="_blank" rel="noopener"
                               style="display:inline-flex; align-items:center; gap:0.4rem; padding:0.5rem 1rem; background:var(--white); color:var(--black); border-radius:100px; font-size:0.72rem; font-weight:700; letter-spacing:0.06em; text-decoration:none; text-transform:uppercase; transition:background 0.2s; flex-shrink:0;"
                               onmouseover="this.style.background='var(--cream)'" onmouseout="this.style.background='var(--white)'">
                                Buka Maps ↗
                            </a>
                            @endif
                        </div>

                        {{-- Link delivery per outlet (hanya tampil kalau URL-nya sudah diisi) --}}
                        @php
                            $outletDeliveryLinks = [
                                ['url' => $outlet->grabfood_url,   'label' => 'GrabFood',   'color' => '#00b14f'],
                                ['url' => $outlet->gofood_url,     'label' => 'GoFood',     'color' => '#e62129'],
                                ['url' => $outlet->shopeefood_url, 'label' => 'ShopeeFood', 'color' => '#f05123'],
                            ];
                        @endphp
                        @if(collect($outletDeliveryLinks)->contains(fn($l) => $l['url']))
                        <div style="margin-top:1rem; display:flex; flex-wrap:wrap; gap:0.5rem;">
                            @foreach($outletDeliveryLinks as $link)
                                @if($link['url'])
                                <a href="{{ $link['url'] }}" target="_blank" rel="noopener" class="partner-badge" style="padding:0.35rem 0.75rem; font-size:0.65rem;">
                                    <span style="width:6px;height:6px;border-radius:50%;background:{{ $link['color'] }};flex-shrink:0;"></span>{{ $link['label'] }}
                                </a>
                                @endif
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>

            </div>
            @endforeach
        </div>

    </div>
</section>


{{-- ═══════════════════════════════════════════════
     07 · FOOTER
═══════════════════════════════════════════════ --}}
<footer id="about" class="section-bg" style="background-color: var(--dark); border-top: 1px solid var(--border); padding: 5rem 0 3rem; scroll-margin-top: 80px; {{ $bgUrl('about') }}">
    <div class="section-wrap">

        {{-- Top row: Brand + Social + Nav --}}
        <div class="footer-grid">

            {{-- Brand --}}
            <div>
                <a href="#" class="nav-logo" style="display:block; margin-bottom:1rem;" aria-label="SSST Coffee">
                    <img src="{{ asset('images/logo.png') }}?v={{ filemtime(public_path('images/logo.png')) }}" alt="SSST Coffee" style="height: 48px; width: auto; display: block;">
                </a>
                <p class="t-body c-mid" style="max-width:38ch; margin-bottom:1.75rem;">
                    Coffee Companion / Lifestyle Compliment.<br>
                    Titik singgah buat ngopi di sela aktivitas harian.
                </p>
                {{-- Social --}}
                <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                    {{-- TODO: isi href dengan URL Instagram / TikTok / dll --}}
                    <a href="https://instagram.com/ssstcoffee" target="_blank" rel="noopener" class="partner-badge">Instagram</a>
                    <a href="https://www.tokopedia.com" target="_blank" rel="noopener" class="partner-badge">Tokopedia</a>
                    <a href="https://wa.me/6287156178190" target="_blank" rel="noopener" class="partner-badge">WhatsApp</a>
                    {{-- TODO: tambah TikTok / YouTube jika ada --}}
                </div>
            </div>

            {{-- Navigasi --}}
            <div>
                <p class="t-label c-mid" style="margin-bottom:1.25rem;">Navigasi</p>
                <ul style="list-style:none; display:flex; flex-direction:column; gap:0.85rem;">
                    @foreach(['Menu' => '#menu', 'Merch' => '#merch', 'Galeri' => '#gallery', 'Cerita' => '#cerita', 'Lokasi' => '#outlet'] as $label => $href)
                    <li>
                        <a href="{{ $href }}" style="font-family:var(--font-body); font-size:0.88rem; font-weight:500; color:var(--light); text-decoration:none; transition:color 0.2s;" onmouseover="this.style.color='var(--white)'" onmouseout="this.style.color='var(--light)'">{{ $label }}</a>
                    </li>
                    @endforeach
                </ul>
            </div>

            {{-- Info --}}
            <div>
                <p class="t-label c-mid" style="margin-bottom:1.25rem;">Info</p>
                <div style="display:flex; flex-direction:column; gap:1rem;">
                    <div>
                        <p class="t-label c-mid" style="margin-bottom:0.3rem;">Jam Buka</p>
                        <p class="f-heading c-white" style="font-size:1.1rem;">07.00 — 21.00</p>
                        <p class="c-mid" style="font-size:0.78rem;">Setiap Hari</p>
                    </div>
                    <div>
                        <p class="t-label c-mid" style="margin-bottom:0.3rem;">Kota</p>
                        <p class="c-light" style="font-size:0.88rem; font-weight:500;">Bandung, Jawa Barat</p>
                    </div>
                    <div>
                        <p class="t-label c-mid" style="margin-bottom:0.3rem;">Kontak</p>
                        <a href="https://wa.me/6287156178190" style="font-size:0.85rem; color:var(--light); text-decoration:none; font-weight:500;">(62) 8715 6178 190</a>
                    </div>
                </div>
            </div>

        </div>

        {{-- Bottom row --}}
        <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1rem; padding-top:2rem;">
            <p class="c-mid" style="font-size:0.78rem;">&copy; {{ date('Y') }} SSST Coffee. All rights reserved.</p>
            <p class="f-display c-mid" style="font-size:1rem; letter-spacing:-0.01em;">#AlwaySSST</p>
        </div>

    </div>
</footer>


</body>
</html>

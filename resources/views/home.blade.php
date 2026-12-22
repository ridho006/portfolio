@php
    use App\Support\PortfolioPresenter;

    $brandName = PortfolioPresenter::brandName($profile);
    $projects = $items->get('projects', collect());
    $certificates = $items->get('certificates', collect());
    $achievements = $items->get('achievements', collect());
    $educations = $items->get('educations', collect());
    $experiences = $items->get('experiences', collect());
    $dbSkills = $items->get('skills', collect());
    $skills = $dbSkills->isNotEmpty() ? $dbSkills : ($fallbacks['skills'] ?? collect());

    $spotify = PortfolioPresenter::spotifyLinks($profile->spotify_url);

    $headlineBase = trim((string) ($profile->headline ?: 'Web Developer'));
    $rolePhrases = array_values(array_unique(array_filter([
        $headlineBase,
        'Creative Web Developer',
        'Fullstack Developer',
        'UI & Interactive Enthusiast',
    ])));

    $socials = collect([
        [
            'key' => 'github',
            'label' => 'GitHub',
            'url' => $profile->github,
            'sub' => PortfolioPresenter::socialHandle($profile->github, '@github'),
        ],
        [
            'key' => 'instagram',
            'label' => 'Instagram',
            'url' => $profile->instagram,
            'sub' => PortfolioPresenter::socialHandle($profile->instagram, '@instagram'),
        ],
        [
            'key' => 'tiktok',
            'label' => 'TikTok',
            'url' => $profile->tiktok,
            'sub' => PortfolioPresenter::socialHandle($profile->tiktok, '@tiktok'),
        ],
        [
            'key' => 'linkedin',
            'label' => 'LinkedIn',
            'url' => $profile->linkedin,
            'sub' => PortfolioPresenter::socialHandle($profile->linkedin, 'LinkedIn Profile'),
        ],
    ])->filter(fn (array $s): bool => filled($s['url']));

    $nameParts = preg_split('/\s+/', trim((string) $profile->name), 2) ?: [$profile->name];
    $initials = collect(preg_split('/\s+/', trim((string) $profile->name)) ?: [])
        ->filter()
        ->take(2)
        ->map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('') ?: 'ID';
@endphp

@extends('layout')
@section('title', $profile->name.' | Portofolio')
@section('body')
<div class="home-page-container">
    {{-- Animated Topographic Isobar Background --}}
    <div id="isobar-bg" class="isobar-background" aria-hidden="true"></div>

    {{-- Welcome Preloader Screen --}}
    <div id="welcome-screen" class="welcome-screen-root" aria-hidden="true">
        <div class="welcome-loader">
            <span class="welcome-loader-number"><span class="welcome-loader-number-val">1</span><span>%</span></span>
            <div class="welcome-progress-track"><span></span></div>
            <span class="welcome-loader-count">Memuat portfolio...</span>
        </div>
    </div>

    <div class="home-ui-scale">
        {{-- Floating Liquid Glass Navbar --}}
        <header class="navbar-root">
            <div class="glass-surface glass-surface--fallback navbar-container">
                <span class="glass-surface__sheen" aria-hidden="true"></span>
                <span class="glass-surface__rim" aria-hidden="true"></span>
                <div class="glass-surface__content">
                    <nav class="navbar-links" aria-label="Primary Navigation">
                        @foreach (['Home' => '#Home', 'About' => '#About', 'Portfolio' => '#Portofolio', 'Contact' => '#Contact'] as $label => $href)
                            @php $targetId = ltrim($href, '#'); @endphp
                            <a href="{{ $href }}" class="navbar-link-item {{ $loop->first ? 'is-active' : '' }}" data-nav-target="{{ $targetId }}">
                                <span>{{ $label }}</span>
                                <span class="navbar-active-pill" aria-hidden="true"></span>
                            </a>
                        @endforeach
                    </nav>

                    <span class="navbar-mobile-brand">{{ $brandName }}</span>

                    <div class="navbar-actions">
                        <span class="navbar-actions-divider" aria-hidden="true"></span>
                        <button type="button" id="sound-toggle-btn" class="navbar-icon-btn is-active" title="Matikan Suara SFX" aria-label="Toggle Sound" aria-pressed="true">
                            <svg class="icon-sound-on" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14"/></svg>
                            <svg class="icon-sound-off" style="display:none" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><line x1="23" y1="9" x2="17" y2="15"/><line x1="17" y1="9" x2="23" y2="15"/></svg>
                        </button>
                        <button type="button" id="navbar-mobile-toggle" class="navbar-mobile-toggle" aria-label="Toggle navigation menu">
                            <svg class="icon-menu-open" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
                            <svg class="icon-menu-close" style="display:none" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Mobile Dropdown Drawer --}}
            <div id="navbar-mobile-menu" class="navbar-mobile-menu">
                <div class="glass-surface glass-surface--fallback navbar-mobile-glass">
                    <span class="glass-surface__sheen" aria-hidden="true"></span>
                    <span class="glass-surface__rim" aria-hidden="true"></span>
                    <div class="glass-surface__content">
                        <div class="navbar-mobile-inner">
                            @foreach (['Home' => '#Home', 'About' => '#About', 'Portfolio' => '#Portofolio', 'Contact' => '#Contact'] as $label => $href)
                                @php $targetId = ltrim($href, '#'); @endphp
                                <a href="{{ $href }}" class="navbar-mobile-link {{ $loop->first ? 'is-active' : '' }}" data-nav-target="{{ $targetId }}">
                                    <span>{{ $label }}</span>
                                    <span class="navbar-mobile-indicator" aria-hidden="true"></span>
                                </a>
                            @endforeach
                            <div class="navbar-mobile-footer">
                                <a href="#Contact" class="navbar-mobile-cta">
                                    <span>Hubungi Saya</span>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main>
            {{-- 1. HERO SECTION --}}
            <section id="Home" class="hero-root-section">
                <div class="hero-container-inner">
                    <div class="hero-text-col">
                        <div class="hero-heading-group">
                            <h1 class="hero-h1-gradient">Welcome to</h1>
                            <h1 class="hero-h1-white">My Portfolio</h1>
                        </div>

                        <div class="hero-typewriter-row">
                            <span id="hero-typewriter" class="hero-typewriter-text" data-phrases='@json($rolePhrases)'>{{ $headlineBase }}</span>
                            <span class="hero-typewriter-cursor" aria-hidden="true"></span>
                        </div>

                        <p class="hero-description-copy">
                            {{ $profile->bio ?: 'Aku suka ngulik hal baru, bereksperimen dengan kode, dan melihat ide random berubah jadi sesuatu yang nyata. Dunia web punya banyak hal menarik buat dieksplorasi, mulai dari visual, animasi, sampai interaksi yang bikin pengalaman digital terasa lebih hidup.' }}
                        </p>

                        <div class="hero-action-row">
                            <a href="#Portofolio" class="hero-btn-primary">
                                <span>Lihat Projek</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                            <a href="#Contact" class="hero-btn-secondary">
                                <span>Hubungi Saya</span>
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
                            </a>
                        </div>

                        @if ($socials->isNotEmpty())
                            <div class="hero-find-me-wrap">
                                <span class="hero-find-me-label">FIND ME</span>
                                <div class="hero-social-buttons">
                                    @foreach ($socials as $social)
                                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" class="hero-social-icon-btn" aria-label="{{ $social['label'] }}" title="{{ $social['label'] }}">
                                            @include('partials.social-icon', ['key' => $social['key'], 'size' => 18])
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Interactive 3D Physics Lanyard ID Card --}}
                    <div class="lanyard-stage-col" aria-label="Interactive 3D Lanyard">
                        <div style="display:flex;flex-direction:column;align-items:center;">
                            <div id="lanyard-rig" class="lanyard-rig" title="Tarik untuk mengayun atau klik untuk membalik kartu">
                                <div class="lanyard-strap">
                                    <span class="lanyard-strap-badge">{{ mb_substr($initials, 0, 1) }}</span>
                                    <span class="lanyard-strap-text">{{ $profile->name }}</span>
                                </div>
                                <div class="lanyard-clamp"></div>
                                <div class="lanyard-ring"></div>

                                <div class="lanyard-card-perspective">
                                    <div id="lanyard-card-3d" class="lanyard-card-3d">
                                        {{-- Front ID Card --}}
                                        <div class="lanyard-card-face">
                                            <div class="lanyard-card-slot"></div>
                                            <div class="lanyard-card-sheet">
                                                <div>
                                                    <div class="lanyard-sheet-top">
                                                        <span class="lanyard-pill-role">{{ \Illuminate\Support\Str::limit($profile->headline ?: 'DEVELOPER', 18) }}</span>
                                                        <span class="lanyard-pill-loc">{{ $profile->location ?: $brandName }}</span>
                                                    </div>
                                                    <div class="lanyard-big-word">DEVELOPER</div>
                                                </div>

                                                <div class="lanyard-photo-area">
                                                    <div class="lanyard-backdrop-box"></div>
                                                    @if ($profile->photo)
                                                        <img class="lanyard-portrait-img" src="{{ asset('storage/'.$profile->photo) }}" alt="{{ $profile->name }}">
                                                    @else
                                                        <div class="lanyard-portrait-fallback">{{ $initials }}</div>
                                                    @endif
                                                    <span class="lanyard-vertical-side">WEB ENGINEER</span>
                                                    <span class="lanyard-name-plate">{{ $profile->name }}</span>
                                                </div>

                                                <div class="lanyard-sheet-footer">
                                                    <strong>PORTFOLIO</strong>
                                                    <span>Don't repeat<br>yourself</span>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Back ID Card --}}
                                        <div class="lanyard-card-face lanyard-card-back">
                                            <div class="lanyard-card-slot"></div>
                                            <div class="lanyard-back-header">
                                                <span class="lanyard-back-code">DEV PASS // {{ date('Y') }}</span>
                                                <h3 class="lanyard-back-name">{{ $profile->name }}</h3>
                                                <p class="lanyard-back-role">{{ $profile->headline ?: 'Web Developer' }}</p>
                                            </div>
                                            <div class="lanyard-back-meta">
                                                <div class="lanyard-back-row">
                                                    <span>Brand</span>
                                                    <strong>{{ $brandName }}</strong>
                                                </div>
                                                <div class="lanyard-back-row">
                                                    <span>Domisili</span>
                                                    <strong>{{ $profile->location ?: 'Indonesia' }}</strong>
                                                </div>
                                                <div class="lanyard-back-row">
                                                    <span>Projects</span>
                                                    <strong>{{ $projects->count() }} Karya</strong>
                                                </div>
                                                <div class="lanyard-back-row">
                                                    <span>Status</span>
                                                    <strong style="color:#34d399;">Available</strong>
                                                </div>
                                            </div>
                                            <div class="lanyard-back-footer">
                                                <span>{{ $profile->email ?: $brandName }}</span>
                                                <span>ID-{{ str_pad((string) $profile->id, 4, '0', STR_PAD_LEFT) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="button" id="lanyard-flip-btn" class="lanyard-flip-hint">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/></svg>
                                <span>Tarik atau klik kartu untuk membalik</span>
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            {{-- 2. ABOUT ME SECTION --}}
            <section id="About" class="about-root-section" aria-labelledby="about-section-heading">
                <h2 class="section-display-title" id="about-section-heading">About Me</h2>

                <div class="about-container-inner">
                    <div class="about-intro">
                        <h2 class="about-title">
                            <span class="about-title-greeting">Hi, I'm</span>
                            <span>
                                {{ $nameParts[0] ?? $profile->name }}@if (isset($nameParts[1]))<br>{{ $nameParts[1] }}@endif
                            </span>
                        </h2>
                        <a href="#Contact" class="about-action about-action-primary">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/></svg>
                            <span>Hubungi Saya</span>
                        </a>
                    </div>

                    <div class="about-portrait-stage">
                        <div class="about-portrait-glow" aria-hidden="true"></div>
                        <div class="about-portrait">
                            @if ($profile->photo)
                                <img class="about-person-image" src="{{ asset('storage/'.$profile->photo) }}" alt="{{ $profile->name }}" loading="lazy">
                            @else
                                <div class="about-person-fallback">{{ $initials }}</div>
                            @endif
                        </div>
                        <span class="about-portrait-orbit" aria-hidden="true"></span>
                        <span class="about-portrait-orbit about-portrait-orbit-two" aria-hidden="true"></span>
                        <span class="about-portrait-spark" aria-hidden="true"></span>
                    </div>

                    <div class="about-bio">
                        @if ($profile->about)
                            @foreach (preg_split('/\r?\n\r?\n/', trim($profile->about)) ?: [] as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        @else
                            <p>Saya adalah <strong>{{ $profile->headline ?: 'Web Developer' }}</strong> yang suka menggabungkan kode, desain, dan kreativitas untuk menciptakan pengalaman web modern yang menarik, intuitif, dan berdampak.</p>
                            <p>Mulai dari website interaktif hingga sistem backend yang rapi dan efisien, saya terus belajar teknologi terbaru untuk mengubah ide menjadi produk digital nyata.</p>
                        @endif

                        @if ($profile->location)
                            <div class="about-location-note">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                <span>{{ $profile->location }}</span>
                            </div>
                        @endif

                        <div>
                            <a href="#Portofolio" class="about-action about-action-secondary">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                                <span>Lihat Projek</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            {{-- 3. EDUCATION, EXPERIENCE & INTERACTIVE GLASS FOLDERS --}}
            <section class="experience-section" aria-label="Education and Experience">
                <div class="experience-container">
                    <div class="experience-columns">
                        <div class="experience-group">
                            <h2>Education</h2>
                            @forelse ($educations as $edu)
                                <article class="experience-card">
                                    <div class="experience-logo">
                                        @if ($edu->file)
                                            <img src="{{ asset('storage/'.$edu->file) }}" alt="{{ $edu->title }}" loading="lazy">
                                        @else
                                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                                        @endif
                                    </div>
                                    <div class="experience-card-copy">
                                        <h3>{{ $edu->title }}</h3>
                                        @if ($edu->subtitle)<p>{{ $edu->subtitle }}</p>@endif
                                        @if ($edu->period)<span class="experience-date">{{ $edu->period }}</span>@endif
                                        @if ($edu->description)<div class="experience-desc">{{ $edu->description }}</div>@endif
                                    </div>
                                </article>
                            @empty
                                <article class="experience-card">
                                    <div class="experience-logo">
                                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                                    </div>
                                    <div class="experience-card-copy">
                                        <h3>Belum ada data pendidikan</h3>
                                        <p>Tambahkan riwayat pendidikan Anda melalui halaman Admin.</p>
                                    </div>
                                </article>
                            @endforelse
                        </div>

                        <div class="experience-group">
                            <h2>Experience</h2>
                            @forelse ($experiences as $exp)
                                <article class="experience-card">
                                    <div class="experience-logo">
                                        @if ($exp->file)
                                            <img src="{{ asset('storage/'.$exp->file) }}" alt="{{ $exp->title }}" loading="lazy">
                                        @else
                                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="7" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                                        @endif
                                    </div>
                                    <div class="experience-card-copy">
                                        <h3>{{ $exp->title }}</h3>
                                        @if ($exp->subtitle)<p>{{ $exp->subtitle }}</p>@endif
                                        @if ($exp->period)<span class="experience-date">{{ $exp->period }}</span>@endif
                                        @if ($exp->description)<div class="experience-desc">{{ $exp->description }}</div>@endif
                                    </div>
                                </article>
                            @empty
                                <article class="experience-card">
                                    <div class="experience-logo">
                                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect width="20" height="14" x="2" y="7" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                                    </div>
                                    <div class="experience-card-copy">
                                        <h3>Belum ada data pengalaman</h3>
                                        <p>Tambahkan pengalaman kerja atau magang lewat halaman Admin.</p>
                                    </div>
                                </article>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- 3 Interactive macOS-style Glassmorphism Folders --}}
                @php
                    $folderGroups = [
                        ['label' => 'Projects', 'tab' => 'projects', 'menuLabel' => 'Lihat projects', 'items' => $projects->take(3)],
                        ['label' => 'Certificates', 'tab' => 'certificates', 'menuLabel' => 'Lihat sertifikat', 'items' => $certificates->take(3)],
                        ['label' => 'Awards', 'tab' => 'awards', 'menuLabel' => 'Lihat penghargaan', 'items' => $achievements->take(3)],
                    ];
                @endphp
                <div class="experience-stats" aria-label="Portfolio statistics">
                    @foreach ($folderGroups as $folder)
                        @php
                            $count = match($folder['tab']) {
                                'projects' => $projects->count(),
                                'certificates' => $certificates->count(),
                                'awards' => $achievements->count(),
                            };
                            $sheetItems = $folder['items']->values();
                            $sheetCount = $sheetItems->count();
                        @endphp
                        <div class="gf-root portfolio-stats-folder" data-folder-tab="{{ $folder['tab'] }}" style="--gf-rest-lift: {{ 42 - (4 - max(1, $sheetCount)) * 15 }}px;">
                            <div class="gf-stage">
                                <div class="gf-tilt">
                                    <div class="gf-shadow" aria-hidden="true"></div>
                                    <div class="gf-back" aria-hidden="true">
                                        <div class="gf-back-sheen"></div>
                                    </div>
                                    <svg class="gf-rim gf-back-rim" viewBox="0 0 340 272" aria-hidden="true">
                                        <path d="M0 56A22 22 0 0 1 22 34L146 34C170 34 172 0 198 0L318 0A22 22 0 0 1 340 22L340 250A22 22 0 0 1 318 272L22 272A22 22 0 0 1 0 250Z"/>
                                    </svg>

                                    <div class="gf-files" role="list" aria-label="{{ $folder['label'] }} contents">
                                        @forelse ($sheetItems as $idx => $sheet)
                                            @php
                                                $slot = $sheetCount <= 1 ? 0 : (($idx / ($sheetCount - 1)) * 2 - 1);
                                                $depth = $sheetCount - 1 - $idx;
                                                $hasImg = $sheet->file && ! str_ends_with(strtolower($sheet->file), '.pdf');
                                            @endphp
                                            <button type="button" class="gf-sheet" data-folder-action="goto"
                                                style="--gf-slot: {{ $slot }}; --gf-depth: {{ $depth }}; --gf-jr: {{ ($idx - 1) * 1.4 }}deg; z-index: {{ $idx + 1 }};">
                                                @if ($hasImg)
                                                    <img class="gf-sheet-art" src="{{ asset('storage/'.$sheet->file) }}" alt="{{ $sheet->title }}" loading="lazy">
                                                @else
                                                    <span class="gf-lines" aria-hidden="true">
                                                        <i style="width:86%"></i><i style="width:92%"></i><i style="width:64%"></i><i style="width:88%"></i>
                                                    </span>
                                                    <span class="gf-sheet-head"><span class="gf-sheet-name">{{ $sheet->title }}</span></span>
                                                @endif
                                            </button>
                                        @empty
                                            <button type="button" class="gf-sheet" data-folder-action="goto" style="--gf-slot: 0; --gf-depth: 0; z-index: 1;">
                                                <span class="gf-lines" aria-hidden="true">
                                                    <i style="width:80%"></i><i style="width:90%"></i><i style="width:55%"></i>
                                                </span>
                                            </button>
                                        @endforelse
                                    </div>

                                    <div class="gf-front">
                                        <div class="gf-tint" aria-hidden="true"></div>
                                        <div class="gf-spec" aria-hidden="true"></div>
                                        <svg class="gf-rim gf-front-rim" viewBox="0 0 340 198" aria-hidden="true">
                                            <defs>
                                                <linearGradient id="gf-rim-{{ $folder['tab'] }}" x1="0" y1="0" x2="0" y2="1">
                                                    <stop offset="0" stop-color="#fff" stop-opacity="0.95"/>
                                                    <stop offset="0.35" stop-color="#fff" stop-opacity="0.35"/>
                                                    <stop offset="1" stop-color="#fff" stop-opacity="0.12"/>
                                                </linearGradient>
                                            </defs>
                                            <path d="M0 22A22 22 0 0 1 22 0L118 0C144 0 146 32 172 32L318 32A22 22 0 0 1 340 54L340 176A22 22 0 0 1 318 198L22 198A22 22 0 0 1 0 176Z" stroke="url(#gf-rim-{{ $folder['tab'] }})"/>
                                        </svg>
                                        <button type="button" class="gf-hit" aria-label="Buka folder {{ $folder['label'] }}"></button>
                                        <div class="gf-label">
                                            <span class="gf-title">{{ $folder['label'] }}</span>
                                            <span class="gf-meta">{{ $count }}</span>
                                        </div>
                                    </div>

                                    <button type="button" class="gf-key gf-key--more" aria-label="More options for {{ $folder['label'] }}">
                                        <svg class="gf-glyph gf-glyph--more" viewBox="0 0 30 12" aria-hidden="true">
                                            <rect x="1" y="1.5" width="8" height="9" rx="3.4"/>
                                            <rect x="11" y="1.5" width="8" height="9" rx="3.4"/>
                                            <rect x="21" y="1.5" width="8" height="9" rx="3.4"/>
                                        </svg>
                                    </button>

                                    <div class="gf-menu" role="menu">
                                        <button type="button" class="gf-menu-item" data-folder-action="toggle" data-folder-toggle-label>Open folder</button>
                                        <button type="button" class="gf-menu-item" data-folder-action="goto">{{ $folder['menuLabel'] }}</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- 4. SPOTIFY MUSIC INSPIRATION SECTION --}}
            <section class="spotify-section" aria-label="Spotify Playlist">
                <div class="spotify-card">
                    <div class="spotify-copy">
                        <h2>A little music.<br><span>A lot of ideas.</span></h2>
                        <p class="spotify-description">
                            Musik yang menemani proses saya mengubah ide menjadi sesuatu yang nyata. Intip playlist yang sedang sering saya putar.
                        </p>
                        <a class="spotify-open-link" href="{{ $spotify['openUrl'] }}" target="_blank" rel="noopener noreferrer">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>
                            <span>Daily Rotation di Spotify</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
                        </a>
                    </div>
                    <div class="spotify-player-frame">
                        <iframe class="spotify-embed" title="Spotify playlist" src="{{ $spotify['embedUrl'] }}" allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" loading="lazy"></iframe>
                    </div>
                </div>
            </section>

            {{-- 5. PORTFOLIO SECTION (4 TABS) --}}
            <section id="Portofolio" class="portfolio-root-section" aria-labelledby="portfolio-section-heading">
                <div class="portfolio-container-inner">
                    <h2 class="section-display-title" id="portfolio-section-heading">Portfolio</h2>

                    <div class="portfolio-tab-bar" role="tablist" aria-label="Portfolio categories">
                        <span class="portfolio-tab-indicator" aria-hidden="true"></span>
                        <button type="button" class="portfolio-tab-btn is-active" data-tab="projects" role="tab" aria-selected="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                            <span>Projects</span>
                        </button>
                        <button type="button" class="portfolio-tab-btn" data-tab="certificates" role="tab" aria-selected="false">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                            <span>Certificates</span>
                        </button>
                        <button type="button" class="portfolio-tab-btn" data-tab="awards" role="tab" aria-selected="false">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
                            <span>Achievements</span>
                        </button>
                        <button type="button" class="portfolio-tab-btn" data-tab="skills" role="tab" aria-selected="false">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="16" height="16" x="4" y="4" rx="2"/><rect width="6" height="6" x="9" y="9" rx="1"/><path d="M15 2v2"/><path d="M15 20v2"/><path d="M2 15h2"/><path d="M2 9h2"/><path d="M20 15h2"/><path d="M20 9h2"/><path d="M9 2v2"/><path d="M9 20v2"/></svg>
                            <span>Tech Stack</span>
                        </button>
                    </div>

                    {{-- Tab 1: Projects --}}
                    <div class="portfolio-tab-panel is-active" data-tab-panel="projects">
                        @if ($projects->isNotEmpty())
                            <div class="portfolio-cards-grid">
                                @foreach ($projects as $proj)
                                    <article class="portfolio-project-card">
                                        <div class="portfolio-project-card-content">
                                            <div class="portfolio-card-thumbnail">
                                                @if ($proj->file)
                                                    <img class="portfolio-card-thumbnail-image" src="{{ asset('storage/'.$proj->file) }}" alt="Thumbnail {{ $proj->title }}" loading="lazy">
                                                @else
                                                    <div style="width:100%;height:100%;display:grid;place-items:center;color:#93c5fd;font-family:var(--font-display);font-weight:700;">
                                                        {{ $proj->title }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="portfolio-card-body">
                                                <h3 class="portfolio-card-title">{{ $proj->title }}</h3>
                                                <p class="portfolio-card-desc">{{ \Illuminate\Support\Str::limit($proj->description ?: $proj->subtitle, 175) }}</p>
                                                <a href="{{ route('projects.show', $proj) }}" class="portfolio-details-btn">
                                                    <span>Details</span>
                                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                                </a>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @else
                            <p class="contact-comments-empty">Belum ada proyek. Tambahkan proyek melalui halaman Admin.</p>
                        @endif
                    </div>

                    {{-- Tab 2: Certificates --}}
                    <div class="portfolio-tab-panel" data-tab-panel="certificates">
                        @if ($certificates->isNotEmpty())
                            <div class="portfolio-certificates-grid">
                                @foreach ($certificates as $cert)
                                    @php $isPdf = $cert->file && str_ends_with(strtolower($cert->file), '.pdf'); @endphp
                                    <article class="portfolio-cert-card" role="button" tabindex="0"
                                        data-cert-src="{{ $cert->file ? asset('storage/'.$cert->file) : '' }}"
                                        data-cert-title="{{ $cert->title }}"
                                        data-cert-url="{{ $cert->link }}"
                                        data-cert-pdf="{{ $isPdf ? '1' : '0' }}">
                                        <div class="portfolio-cert-preview {{ $cert->file && ! $isPdf ? '' : 'portfolio-cert-preview--dark' }}">
                                            @if ($cert->file && ! $isPdf)
                                                <img class="portfolio-cert-preview-image" src="{{ asset('storage/'.$cert->file) }}" alt="{{ $cert->title }}" loading="lazy">
                                            @else
                                                <span style="font-size:.75rem;color:#60a5fa;font-weight:700;text-transform:uppercase;">{{ $cert->period ?: 'Sertifikat' }}</span>
                                                <div>
                                                    <h3 style="margin:0 0 6px;font-size:1.15rem;">{{ $cert->title }}</h3>
                                                    <p style="margin:0;color:#94a3b8;font-size:.88rem;">{{ $cert->subtitle }}</p>
                                                </div>
                                                <span style="font-size:.8rem;color:#38bdf8;">{{ $isPdf ? 'PDF Terlampir' : 'Sertifikat' }}</span>
                                            @endif
                                            <span class="portfolio-cert-preview-overlay">
                                                <span>Lihat sertifikat</span>
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/><line x1="11" x2="11" y1="8" y2="14"/><line x1="8" x2="14" y1="11" y2="11"/></svg>
                                            </span>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @else
                            <p class="contact-comments-empty">Belum ada sertifikat. Tambahkan sertifikat melalui halaman Admin.</p>
                        @endif
                    </div>

                    {{-- Tab 3: Achievements --}}
                    <div class="portfolio-tab-panel" data-tab-panel="awards">
                        @if ($achievements->isNotEmpty())
                            <div class="portfolio-certificates-grid">
                                @foreach ($achievements as $award)
                                    @php $isPdf = $award->file && str_ends_with(strtolower($award->file), '.pdf'); @endphp
                                    <article class="portfolio-cert-card" role="button" tabindex="0"
                                        data-cert-src="{{ $award->file ? asset('storage/'.$award->file) : '' }}"
                                        data-cert-title="{{ $award->title }}"
                                        data-cert-url="{{ $award->link }}"
                                        data-cert-pdf="{{ $isPdf ? '1' : '0' }}">
                                        <div class="portfolio-cert-preview {{ $award->file && ! $isPdf ? '' : 'portfolio-cert-preview--dark' }}">
                                            @if ($award->file && ! $isPdf)
                                                <img class="portfolio-cert-preview-image" src="{{ asset('storage/'.$award->file) }}" alt="{{ $award->title }}" loading="lazy">
                                            @else
                                                <span style="font-size:.75rem;color:#fbbf24;font-weight:700;text-transform:uppercase;">{{ $award->period ?: 'Achievement' }}</span>
                                                <div>
                                                    <h3 style="margin:0 0 6px;font-size:1.15rem;">{{ $award->title }}</h3>
                                                    <p style="margin:0;color:#94a3b8;font-size:.88rem;">{{ $award->subtitle }}</p>
                                                </div>
                                                <span style="font-size:.8rem;color:#93c5fd;">{{ $award->description }}</span>
                                            @endif
                                            <span class="portfolio-cert-preview-overlay">
                                                <span>Lihat piagam</span>
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/><line x1="11" x2="11" y1="8" y2="14"/><line x1="8" x2="14" y1="11" y2="11"/></svg>
                                            </span>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @else
                            <p class="contact-comments-empty">Belum ada penghargaan. Tambahkan penghargaan di menu Admin.</p>
                        @endif
                    </div>

                    {{-- Tab 4: Tech Stack --}}
                    <div class="portfolio-tab-panel" data-tab-panel="skills">
                        <div class="portfolio-skills-grid">
                            @foreach ($skills as $skill)
                                @php $icon = PortfolioPresenter::techIcon($skill->title); @endphp
                                <article class="border-glow-card portfolio-skill-card">
                                    <span class="edge-light" aria-hidden="true"></span>
                                    <div class="border-glow-inner">
                                        <div class="portfolio-skill-card-content">
                                            <div class="portfolio-skill-mark">
                                                @if ($skill->file)
                                                    <img class="portfolio-skill-logo" src="{{ asset('storage/'.$skill->file) }}" alt="{{ $skill->title }}" loading="lazy">
                                                @elseif ($icon['src'])
                                                    <img class="portfolio-skill-logo {{ $icon['isLight'] ? 'is-light' : '' }}" src="{{ $icon['src'] }}" alt="" loading="lazy">
                                                @else
                                                    <span class="portfolio-skill-fallback-badge">{{ mb_strtoupper(mb_substr($skill->title, 0, 2)) }}</span>
                                                @endif
                                            </div>
                                            <h3 class="portfolio-skill-name">{{ $skill->title }}</h3>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            {{-- 6. CONTACT & PUBLIC COMMENTS SECTION --}}
            <section id="Contact" class="contact-root-section" aria-labelledby="contact-section-heading">
                <div class="contact-container-inner">
                    <h2 class="section-display-title" id="contact-section-heading">Hubungi saya</h2>

                    <div class="contact-layout">
                        {{-- Left Panel: Contact Form + Find Me --}}
                        <div class="contact-panel contact-message-panel">
                            <h2 class="contact-section-title">Hubungi</h2>
                            <p class="contact-panel-intro">Punya pertanyaan atau ide menarik? Saya terbuka untuk berdiskusi!</p>

                            <form method="post" action="{{ route('contact.store') }}#Contact" class="contact-actual-form">
                                @csrf
                                <div class="contact-form-field">
                                    <label for="user-name">Nama</label>
                                    <div class="contact-input-wrap">
                                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                        <input id="user-name" name="name" type="text" required maxlength="100" placeholder="Nama Anda" value="{{ old('name') }}">
                                    </div>
                                </div>

                                <div class="contact-form-field">
                                    <label for="user-email">Email</label>
                                    <div class="contact-input-wrap">
                                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                                        <input id="user-email" name="email" type="email" required maxlength="255" placeholder="Email Anda" value="{{ old('email') }}">
                                    </div>
                                </div>

                                <div class="contact-form-field">
                                    <label for="user-msg">Pesan</label>
                                    <div class="contact-input-wrap contact-textarea-wrap">
                                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                        <textarea id="user-msg" name="message" rows="4" required maxlength="5000" placeholder="Pesan Anda">{{ old('message') }}</textarea>
                                    </div>
                                </div>

                                <button type="submit" class="contact-submit-btn">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
                                    <span>Kirim Pesan</span>
                                </button>

                                @if (session('contact_ok'))
                                    <div class="contact-success-toast" role="status">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                        <span>{{ session('contact_ok') }}</span>
                                    </div>
                                @endif
                            </form>

                            @if ($socials->isNotEmpty() || $profile->email)
                                <div class="contact-find-me">
                                    <h3>FIND ME</h3>
                                    <div class="contact-social-grid">
                                        @foreach ($socials as $social)
                                            <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" class="contact-social-card contact-social-card--{{ $social['key'] }}">
                                                <span class="contact-social-icon-box">
                                                    @include('partials.social-icon', ['key' => $social['key'], 'size' => 30, 'colored' => true])
                                                </span>
                                                <span class="contact-social-text">
                                                    <span class="contact-social-label">{{ $social['label'] }}</span>
                                                    <span class="contact-social-sub">{{ $social['sub'] }}</span>
                                                </span>
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="contact-social-arrow"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
                                            </a>
                                        @endforeach
                                    </div>

                                    @if ($profile->email)
                                        <div class="contact-email-card">
                                            <div class="contact-email-info">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                                                <a href="mailto:{{ $profile->email }}" class="contact-email-address">{{ $profile->email }}</a>
                                            </div>
                                            <button type="button" id="copy-email-btn" class="contact-copy-btn" data-email="{{ $profile->email }}">
                                                <span>Salin</span>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>

                        {{-- Right Panel: Live Guestbook / Comments --}}
                        <div class="contact-comments-panel">
                            <div class="contact-comments-header">
                                <span class="contact-comments-icon">
                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                </span>
                                <h2>Komentar <span>({{ number_format($comments->count(), 0, ',', '.') }})</span></h2>
                            </div>

                            <form method="post" action="{{ route('comments.store') }}#Contact" enctype="multipart/form-data" class="contact-comment-form">
                                @csrf
                                <div class="contact-form-field">
                                    <label for="comment-name">Nama</label>
                                    <input id="comment-name" name="comment_name" type="text" required maxlength="50" placeholder="Masukkan nama kamu" value="{{ old('comment_name') }}">
                                </div>

                                <div class="contact-form-field">
                                    <label for="comment-message">Komentar</label>
                                    <textarea id="comment-message" name="comment_message" required maxlength="500" rows="4" placeholder="Tulis komentar kamu di sini...">{{ old('comment_message') }}</textarea>
                                </div>

                                <div class="contact-form-field">
                                    <label for="comment-photo">Foto Profil (opsional)</label>
                                    <label class="contact-photo-picker" for="comment-photo">
                                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>
                                        <span id="comment-photo-label">Pilih Foto Profil</span>
                                    </label>
                                    <input class="contact-photo-input" id="comment-photo" name="avatar" type="file" accept="image/png,image/jpeg,image/webp">
                                    <span class="contact-photo-hint">Ukuran file maksimal 2 MB</span>
                                </div>

                                @if ($errors->has('comment_name') || $errors->has('comment_message') || $errors->has('avatar'))
                                    <p class="contact-comment-error" role="alert">{{ $errors->first() }}</p>
                                @endif

                                @if (session('comment_ok'))
                                    <div class="contact-success-toast" role="status">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                        <span>{{ session('comment_ok') }}</span>
                                    </div>
                                @endif

                                <button type="submit" class="contact-submit-btn">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
                                    <span>Kirim Komentar</span>
                                </button>
                            </form>

                            <div class="contact-comments-list" aria-live="polite">
                                @forelse ($comments as $comment)
                                    @php $isLiked = in_array($comment->id, $likedCommentIds, true); @endphp
                                    <article class="contact-comment-item">
                                        @if ($comment->avatar)
                                            <img class="contact-comment-avatar" src="{{ asset('storage/'.$comment->avatar) }}" alt="{{ $comment->name }}" loading="lazy">
                                        @else
                                            <span class="contact-comment-avatar contact-comment-avatar-fallback">
                                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                            </span>
                                        @endif

                                        <div class="contact-comment-content">
                                            <div class="contact-comment-meta">
                                                <strong>{{ $comment->name }}</strong>
                                            </div>
                                            <p>{{ $comment->message }}</p>
                                            <div class="contact-comment-actions">
                                                <time datetime="{{ $comment->created_at->toIso8601String() }}">{{ $comment->created_at->diffForHumans() }}</time>
                                                @if ($comment->admin_liked)
                                                    <span class="contact-comment-admin-badge" title="Disukai oleh {{ $profile->name }}">❤ Disukai Pemilik</span>
                                                @endif
                                            </div>
                                        </div>

                                        <button type="button" class="contact-comment-like {{ $isLiked ? 'is-liked' : '' }}" data-like-url="{{ route('comments.like', $comment) }}" aria-label="Sukai komentar {{ $comment->name }}">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="{{ $isLiked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                                            <span class="like-count">{{ $comment->likes_count }}</span>
                                        </button>
                                    </article>
                                @empty
                                    <p class="contact-comments-empty">Belum ada komentar. Jadilah yang pertama!</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        {{-- FOOTER --}}
        <footer class="footer-root">
            <div class="footer-container">
                <div class="footer-top-row">
                    <div class="footer-brand-wrap">
                        <div class="footer-logo">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#60a5fa" stroke-width="2.2"><polyline points="4 17 10 11 4 5"/><line x1="12" x2="20" y1="19" y2="19"/></svg>
                            <span class="footer-brand-title">{{ $brandName }}</span>
                        </div>
                        <p class="footer-tagline">
                            Membangun pengalaman web modern dengan presisi kode, tipografi tajam, dan dimensi interaktif.
                        </p>
                    </div>

                    <div class="footer-nav-col">
                        <span class="footer-col-heading">NAVIGASI</span>
                        <div class="footer-links-list">
                            <a href="#Home">Beranda</a>
                            <a href="#About">Tentang Saya</a>
                            <a href="#Portofolio">Portofolio</a>
                            <a href="#Contact">Kontak</a>
                        </div>
                    </div>

                    <div class="footer-nav-col">
                        <span class="footer-col-heading">TERHUBUNG</span>
                        <div class="footer-social-row">
                            @foreach ($socials as $social)
                                <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" title="{{ $social['label'] }}" aria-label="{{ $social['label'] }}">
                                    @include('partials.social-icon', ['key' => $social['key'], 'size' => 16])
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="footer-bottom-row">
                    <p class="footer-copyright">© {{ date('Y') }} {{ $profile->name }}. All rights reserved.</p>
                    <button type="button" id="footer-back-to-top" class="footer-back-to-top">
                        <span>Kembali ke Atas</span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m18 15-6-6-6 6"/></svg>
                    </button>
                </div>
            </div>
        </footer>
    </div>

    {{-- Fullscreen Lightbox Modal for Certificates & Achievements --}}
    <div id="cert-lightbox" class="portfolio-cert-viewer-backdrop" role="dialog" aria-modal="true" aria-label="Pratinjau Sertifikat">
        <button type="button" id="cert-lightbox-close" class="portfolio-cert-viewer-close" aria-label="Tutup">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
        </button>
        <div class="portfolio-cert-viewer">
            <img id="cert-lightbox-img" class="portfolio-cert-viewer-image" src="" alt="">
            <div class="portfolio-cert-viewer-meta">
                <strong id="cert-lightbox-title"></strong>
                <a id="cert-lightbox-link" href="#" target="_blank" rel="noopener noreferrer" class="portfolio-cert-viewer-link" style="display:none;">
                    <span>Verifikasi / Buka Link</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

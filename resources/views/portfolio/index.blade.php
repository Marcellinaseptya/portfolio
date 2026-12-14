<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $settings['site_description'] ?? 'Portofolio pribadi' }}">
    <meta name="theme-color" content="#f7f8f3">
    <title>{{ $settings['site_title'] ?? 'Portofolio' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
    <div class="scroll-progress" aria-hidden="true"><span></span></div>
    <header class="site-header">
        <nav class="container nav-shell" aria-label="Navigasi utama">
            <a class="logo" href="#home" aria-label="Kembali ke beranda">
                <span class="logo-mark">MS</span>
                <span class="logo-name">{{ $profile->name ?? 'Portfolio' }}</span>
            </a>
            <button class="nav-toggle" type="button" aria-label="Buka navigasi" aria-expanded="false" aria-controls="site-navigation">
                <span></span><span></span>
            </button>
            <ul class="nav-links" id="site-navigation">
                <li><a href="#home">Beranda</a></li>
                <li><a href="#about">Tentang</a></li>
                <li><a href="#projects">Projek</a></li>
                <li><a href="#prestasi">Prestasi</a></li>
                <li><a class="nav-contact" href="#contact">Kontak <span aria-hidden="true">↗</span></a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section id="home" class="hero">
            <div class="container hero-layout">
                <div class="hero-copy">
                    <p class="hero-kicker"><span class="status-dot"></span> PORTFOLIO · BACKEND &amp; BUSINESS</p>
                    <h1>Halo, saya <span>{{ $profile->name ?? 'Portfolio' }}</span></h1>
                    <p class="tagline">{{ $profile->hero_description ?? '' }}</p>
                    <div class="hero-actions">
                        <a href="#projects" class="btn btn-primary">Jelajahi projek <span class="btn-arrow" aria-hidden="true">↗</span></a>
                        <a href="#contact" class="btn btn-secondary">Mari terhubung</a>
                    </div>
                    <div class="hero-socials">
                        <span>Temukan saya</span>
                        @foreach ($contacts->take(3) as $contact)
                            <a href="{{ $contact->url }}" aria-label="{{ $contact->label }}" @if (str_starts_with(strtolower($contact->url), 'https://') || str_starts_with(strtolower($contact->url), 'http://')) target="_blank" rel="noopener noreferrer" @endif><i class="{{ $contact->icon_class }}" aria-hidden="true"></i></a>
                        @endforeach
                    </div>
                </div>
                <div class="hero-visual" aria-label="Foto {{ $profile->name ?? 'pemilik portfolio' }}">
                    <div class="portrait-orbit" aria-hidden="true"></div>
                    <div class="portrait-frame">
                        <div class="profile-image">
                            <img src="{{ \App\Support\PortfolioImage::url($profile->hero_image ?? null) }}" alt="Foto profil {{ $profile->name ?? 'Portfolio' }}">
                        </div>
                    </div>
                    <div class="portrait-tag"><i class="fas fa-code" aria-hidden="true"></i><span><strong>{{ $profile->hero_description ?? 'Backend Developer' }}</strong><small>Building thoughtful solutions</small></span></div>
                    <span class="hero-coordinate">SIDOARJO · INDONESIA</span>
                </div>
            </div>
            <a class="scroll-cue" href="#about"><span></span> Scroll untuk explore</a>
        </section>

        <section id="about" class="section about">
            <div class="container">
                <div class="section-heading reveal">
                    <div><p class="section-kicker">01 / TENTANG SAYA</p><h2 class="section-title">Selalu ingin tahu.<br><em>Senang membangun.</em></h2></div>
                    <p class="section-aside">Perpaduan teknologi, kolaborasi, dan rasa ingin terus berkembang.</p>
                </div>
                <div class="about-content">
                    <div class="about-text reveal"><p>{{ $profile->about_description ?? '' }}</p></div>
                    <div class="skills">
                        @foreach ($skills as $skill)
                            <div class="skill-item reveal">
                                <i class="{{ $skill->icon_class }}" aria-hidden="true"></i>
                                <span>{{ $skill->name }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section id="projects" class="section projects">
            <div class="container">
                <div class="section-heading reveal">
                    <div><p class="section-kicker">02 / SELECTED WORK</p><h2 class="section-title">Projek yang<br><em>pernah saya bangun.</em></h2></div>
                    <p class="section-aside">Ide, proses, dan kerja bersama yang berubah menjadi sesuatu yang nyata.</p>
                </div>
                <div class="projects-grid">
                    @foreach ($projects as $project)
                        <article class="project-card reveal" data-tilt>
                            <div class="project-image">
                                @if ($project->image_path)
                                    <img src="{{ \App\Support\PortfolioImage::url($project->image_path) }}" alt="{{ $project->title }}" loading="lazy">
                                @endif
                            </div>
                            <div class="project-content">
                                <h3 class="project-title">{{ $project->title }}</h3>
                                <p class="project-description">{{ $project->description }}</p>
                                <div class="project-tech">
                                    @foreach ($project->technologies as $technology)
                                        <span class="tech-tag">{{ $technology->name }}</span>
                                    @endforeach
                                </div>
                                @if ($project->demo_url || $project->github_url)
                                    <div class="project-links">
                                        @if ($project->demo_url)<a href="{{ $project->demo_url }}" class="project-link link-demo" target="_blank" rel="noopener noreferrer">Live demo</a>@endif
                                        @if ($project->github_url)<a href="{{ $project->github_url }}" class="project-link" target="_blank" rel="noopener noreferrer">GitHub</a>@endif
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="prestasi" class="section projects">
            <div class="container">
                <div class="section-heading reveal">
                    <div><p class="section-kicker">03 / MILESTONES</p><h2 class="section-title">Prestasi &amp;<br><em>penghargaan.</em></h2></div>
                    <p class="section-aside">Setiap pencapaian menyimpan pelajaran, kerja keras, dan cerita di baliknya.</p>
                </div>
                <div class="projects-grid">
                    @foreach ($achievements as $achievement)
                        <article class="project-card reveal" data-tilt>
                            <div class="project-image">
                                @if ($achievement->image_path)
                                    <img src="{{ \App\Support\PortfolioImage::url($achievement->image_path) }}" alt="{{ $achievement->title }}" loading="lazy">
                                @endif
                            </div>
                            <div class="project-content">
                                <h3 class="project-title">{{ $achievement->title }}</h3>
                                <p class="project-description">{{ $achievement->description }}</p>
                                <div class="project-tech">
                                    @if ($achievement->organizer)<span class="tech-tag">{{ $achievement->organizer }}</span>@endif
                                    @if ($achievement->date_label)<span class="tech-tag">{{ $achievement->date_label }}</span>@endif
                                </div>
                                @if ($achievement->url)
                                    <div class="project-links"><a href="{{ $achievement->url }}" class="project-link" target="_blank" rel="noopener noreferrer">Baca selengkapnya</a></div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="contact" class="section contact">
            <div class="container">
                <div class="contact-panel reveal">
                    <div class="section-heading">
                        <div><p class="section-kicker">04 / SAY HELLO</p><h2 class="section-title">Ada ide menarik?<br><em>Saya siap mendengar.</em></h2></div>
                        <p class="section-aside">Punya projek, kesempatan, atau sekadar ingin menyapa? Silakan hubungi saya.</p>
                    </div>
                    <div class="contact-grid">
                        @foreach ($contacts as $contact)
                            <article class="contact-item">
                                <i class="{{ $contact->icon_class }}" aria-hidden="true"></i>
                                <h3>{{ $contact->label }}</h3>
                                <a href="{{ $contact->url }}" @if (str_starts_with(strtolower($contact->url), 'https://') || str_starts_with(strtolower($contact->url), 'http://')) target="_blank" rel="noopener noreferrer" @endif>{{ $contact->value }}</a>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer><div class="container"><p>{{ $settings['footer_text'] ?? (date('Y').' Portfolio '.($profile->name ?? '')) }}</p><p class="footer-note">Dibuat dengan rasa ingin tahu <span aria-hidden="true">✳</span></p></div></footer>
    <script src="{{ asset('assets/js/script.js') }}" defer></script>
</body>
</html>

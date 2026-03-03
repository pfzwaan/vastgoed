<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Newstone Vastgoed - Professioneel Vastgoedbeheer</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800" rel="stylesheet" />
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; color: #1a1a2e; line-height: 1.6; background: #fff; }
        a { text-decoration: none; color: inherit; }
        .hidden { display: none; }

        /* Navigation */
        .nav { position: fixed; top: 0; left: 0; right: 0; z-index: 100; background: rgba(255,255,255,0.95); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(0,0,0,0.06); }
        .nav-inner { max-width: 1200px; margin: 0 auto; padding: 0 2rem; display: flex; align-items: center; justify-content: space-between; height: 4.5rem; }
        .nav-brand { display: flex; align-items: center; gap: 0.75rem; }
        .nav-logo { width: 2.25rem; height: 2.25rem; background: #1e3a5f; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; }
        .nav-logo svg { width: 1.25rem; height: 1.25rem; color: white; }
        .nav-name { font-size: 1.25rem; font-weight: 700; color: #1e3a5f; }
        .nav-links { display: flex; align-items: center; gap: 2rem; }
        .nav-link { font-size: 0.9rem; font-weight: 500; color: #4a5568; transition: color 0.2s; }
        .nav-link:hover { color: #1e3a5f; }
        .nav-cta { background: #1e3a5f; color: white; padding: 0.6rem 1.5rem; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 600; transition: background 0.2s; }
        .nav-cta:hover { background: #2a4d7a; }
        .nav-hamburger { display: none; background: none; border: none; cursor: pointer; padding: 0.5rem; color: #1e3a5f; }
        .nav-hamburger svg { width: 1.5rem; height: 1.5rem; }
        .nav-mobile { display: none; background: white; border-top: 1px solid #e5e7eb; padding: 1rem 2rem 1.5rem; position: absolute; top: 4.5rem; left: 0; right: 0; box-shadow: 0 8px 24px rgba(0,0,0,0.08); }
        .nav-mobile.open { display: flex; flex-direction: column; gap: 0.75rem; }
        .nav-mobile a { font-size: 0.9375rem; font-weight: 500; color: #4a5568; padding: 0.5rem 0; border-bottom: 1px solid #f3f4f6; }
        .nav-mobile a:last-child { border-bottom: none; }
        .nav-mobile .nav-cta { display: block; text-align: center; margin-top: 0.5rem; padding: 0.75rem; border-radius: 0.5rem; color: white; }

        /* Hero */
        .hero { padding: 8rem 2rem 5rem; background: linear-gradient(135deg, #f8fafc 0%, #eef2f7 50%, #e8edf4 100%); position: relative; overflow: hidden; }
        .hero::before { content: ''; position: absolute; top: -50%; right: -20%; width: 60%; height: 200%; background: radial-gradient(circle, rgba(30,58,95,0.04) 0%, transparent 70%); }
        .hero-inner { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center; position: relative; }
        .hero-badge { display: inline-flex; align-items: center; gap: 0.5rem; background: rgba(30,58,95,0.08); color: #1e3a5f; padding: 0.4rem 1rem; border-radius: 2rem; font-size: 0.8rem; font-weight: 600; margin-bottom: 1.5rem; }
        .hero-badge-dot { width: 0.5rem; height: 0.5rem; background: #22c55e; border-radius: 50%; }
        .hero h1 { font-size: 3.25rem; font-weight: 800; line-height: 1.1; color: #0f172a; margin-bottom: 1.5rem; letter-spacing: -0.02em; }
        .hero h1 span { color: #1e3a5f; }
        .hero-sub { font-size: 1.125rem; color: #64748b; line-height: 1.7; margin-bottom: 2.5rem; max-width: 520px; }
        .hero-actions { display: flex; gap: 1rem; }
        .btn-primary { background: #1e3a5f; color: white; padding: 0.875rem 2rem; border-radius: 0.625rem; font-size: 0.9375rem; font-weight: 600; transition: all 0.2s; display: inline-flex; align-items: center; gap: 0.5rem; border: none; cursor: pointer; }
        .btn-primary:hover { background: #2a4d7a; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(30,58,95,0.3); }
        .btn-secondary { background: white; color: #1e3a5f; padding: 0.875rem 2rem; border-radius: 0.625rem; font-size: 0.9375rem; font-weight: 600; transition: all 0.2s; border: 1.5px solid #d1dbe6; display: inline-flex; align-items: center; gap: 0.5rem; }
        .btn-secondary:hover { border-color: #1e3a5f; background: #f8fafc; }

        /* Hero visual */
        .hero-visual { position: relative; }
        .hero-card { background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 20px 60px rgba(0,0,0,0.08), 0 1px 3px rgba(0,0,0,0.06); }
        .hero-stats { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
        .hero-stat { background: #f8fafc; border-radius: 0.75rem; padding: 1.25rem; }
        .hero-stat-label { font-size: 0.75rem; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.375rem; }
        .hero-stat-value { font-size: 1.75rem; font-weight: 800; color: #0f172a; }
        .hero-stat-sub { font-size: 0.75rem; color: #64748b; margin-top: 0.125rem; }
        .hero-card-accent { position: absolute; top: -1rem; right: -1rem; width: 4rem; height: 4rem; background: #1e3a5f; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 24px rgba(30,58,95,0.3); }
        .hero-card-accent svg { width: 1.5rem; height: 1.5rem; color: white; }

        /* Stats bar */
        .stats-bar { background: #1e3a5f; padding: 3rem 2rem; }
        .stats-bar-inner { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(4, 1fr); gap: 2rem; text-align: center; }
        .stat-item-value { font-size: 2.5rem; font-weight: 800; color: white; }
        .stat-item-label { font-size: 0.875rem; color: rgba(255,255,255,0.7); margin-top: 0.25rem; font-weight: 500; }

        /* Services */
        .services { padding: 6rem 2rem; background: white; }
        .services-inner { max-width: 1200px; margin: 0 auto; }
        .section-label { font-size: 0.8rem; font-weight: 700; color: #1e3a5f; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.75rem; }
        .section-title { font-size: 2.25rem; font-weight: 800; color: #0f172a; margin-bottom: 1rem; letter-spacing: -0.01em; }
        .section-sub { font-size: 1.0625rem; color: #64748b; max-width: 600px; margin-bottom: 3.5rem; }
        .services-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
        .service-card { background: #f8fafc; border-radius: 1rem; padding: 2rem; border: 1px solid #e2e8f0; transition: all 0.3s; }
        .service-card:hover { background: white; box-shadow: 0 12px 40px rgba(0,0,0,0.08); border-color: #cbd5e1; transform: translateY(-4px); }
        .service-icon { width: 3rem; height: 3rem; background: #1e3a5f; border-radius: 0.625rem; display: flex; align-items: center; justify-content: center; margin-bottom: 1.25rem; }
        .service-icon svg { width: 1.5rem; height: 1.5rem; color: white; }
        .service-card h3 { font-size: 1.125rem; font-weight: 700; color: #0f172a; margin-bottom: 0.5rem; }
        .service-card p { font-size: 0.9rem; color: #64748b; line-height: 1.6; }

        /* CTA */
        .cta { padding: 6rem 2rem; background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #1e3a5f 100%); position: relative; overflow: hidden; }
        .cta::before { content: ''; position: absolute; top: -50%; right: -10%; width: 50%; height: 200%; background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%); }
        .cta-inner { max-width: 800px; margin: 0 auto; text-align: center; position: relative; }
        .cta h2 { font-size: 2.5rem; font-weight: 800; color: white; margin-bottom: 1rem; letter-spacing: -0.01em; }
        .cta p { font-size: 1.125rem; color: rgba(255,255,255,0.7); margin-bottom: 2.5rem; max-width: 500px; margin-left: auto; margin-right: auto; }
        .btn-white { background: white; color: #1e3a5f; padding: 0.875rem 2.5rem; border-radius: 0.625rem; font-size: 0.9375rem; font-weight: 700; transition: all 0.2s; display: inline-flex; align-items: center; gap: 0.5rem; }
        .btn-white:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.2); }

        /* Footer */
        .footer { background: #0f172a; padding: 4rem 2rem 2rem; }
        .footer-inner { max-width: 1200px; margin: 0 auto; }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 3rem; margin-bottom: 3rem; }
        .footer-brand { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem; }
        .footer-brand-name { font-size: 1.25rem; font-weight: 700; color: white; }
        .footer-desc { font-size: 0.875rem; color: rgba(255,255,255,0.5); line-height: 1.7; max-width: 280px; }
        .footer-col h4 { font-size: 0.8rem; font-weight: 700; color: rgba(255,255,255,0.4); text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 1rem; }
        .footer-col a { display: block; font-size: 0.875rem; color: rgba(255,255,255,0.65); margin-bottom: 0.625rem; transition: color 0.2s; }
        .footer-col a:hover { color: white; }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,0.08); padding-top: 2rem; display: flex; justify-content: space-between; align-items: center; }
        .footer-copy { font-size: 0.8rem; color: rgba(255,255,255,0.35); }

        @media (max-width: 768px) {
            .hero-inner { grid-template-columns: 1fr; }
            .hero h1 { font-size: 2.25rem; }
            .hero-visual { display: none; }
            .stats-bar-inner { grid-template-columns: repeat(2, 1fr); }
            .services-grid { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
            .nav-links { display: none; }
            .nav-hamburger { display: block; }
            .hero-actions { flex-direction: column; }
        }
    </style>
</head>
<body>
    @php
        $content = \App\Models\HomepageContent::instance();
        $totalProperties = \App\Models\Property::count();
        $totalLocations = \App\Models\Location::count();
        $totalTenants = \App\Models\Tenant::count();
        $inBeheer = \App\Models\Property::where('status', 'in_beheer')->count();
    @endphp

    <!-- Navigation -->
    <nav class="nav">
        <div class="nav-inner">
            <a href="/" class="nav-brand">
                <div class="nav-logo">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" /></svg>
                </div>
                <span class="nav-name">{{ $content->company_name }}</span>
            </a>
            <div class="nav-links">
                <a href="#diensten" class="nav-link">Diensten</a>
                <a href="#over-ons" class="nav-link">Over ons</a>
                <a href="#contact" class="nav-link">Contact</a>
                <a href="/admin" class="nav-cta">Inloggen</a>
            </div>
            <button class="nav-hamburger" onclick="document.getElementById('mobile-menu').classList.toggle('open'); this.querySelector('.icon-open').classList.toggle('hidden'); this.querySelector('.icon-close').classList.toggle('hidden');" aria-label="Menu">
                <svg class="icon-open" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
                <svg class="icon-close hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
            </button>
        </div>
        <div id="mobile-menu" class="nav-mobile">
            <a href="#diensten" onclick="document.getElementById('mobile-menu').classList.remove('open')">Diensten</a>
            <a href="#over-ons" onclick="document.getElementById('mobile-menu').classList.remove('open')">Over ons</a>
            <a href="#contact" onclick="document.getElementById('mobile-menu').classList.remove('open')">Contact</a>
            <a href="/admin" class="nav-cta">Inloggen</a>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-inner">
            <div>
                <div class="hero-badge">
                    <span class="hero-badge-dot"></span>
                    {{ $content->hero_badge }}
                </div>
                <h1>{!! $content->hero_headline !!}</h1>
                <p class="hero-sub">{{ $content->hero_subtitle }}</p>
                <div class="hero-actions">
                    <a href="#contact" class="btn-primary">
                        {{ $content->hero_button_primary }}
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:1rem;height:1rem;"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                    </a>
                    <a href="#diensten" class="btn-secondary">
                        {{ $content->hero_button_secondary }}
                    </a>
                </div>
            </div>
            <div class="hero-visual">
                <div class="hero-card">
                    <div class="hero-card-accent">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>
                    </div>
                    <div class="hero-stats">
                        <div class="hero-stat">
                            <div class="hero-stat-label">Panden</div>
                            <div class="hero-stat-value">{{ $totalProperties }}</div>
                            <div class="hero-stat-sub">In beheer</div>
                        </div>
                        <div class="hero-stat">
                            <div class="hero-stat-label">Locaties</div>
                            <div class="hero-stat-value">{{ $totalLocations }}</div>
                            <div class="hero-stat-sub">Steden</div>
                        </div>
                        <div class="hero-stat">
                            <div class="hero-stat-label">Huurders</div>
                            <div class="hero-stat-value">{{ $totalTenants }}</div>
                            <div class="hero-stat-sub">Actief</div>
                        </div>
                        <div class="hero-stat">
                            <div class="hero-stat-label">Bezetting</div>
                            <div class="hero-stat-value">{{ $totalProperties > 0 ? round(($inBeheer / $totalProperties) * 100) : 0 }}%</div>
                            <div class="hero-stat-sub">Beheergraad</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Bar -->
    <section class="stats-bar">
        <div class="stats-bar-inner">
            <div>
                <div class="stat-item-value">{{ $totalProperties }}+</div>
                <div class="stat-item-label">Panden in beheer</div>
            </div>
            <div>
                <div class="stat-item-value">{{ $totalLocations }}</div>
                <div class="stat-item-label">Locaties</div>
            </div>
            <div>
                <div class="stat-item-value">100%</div>
                <div class="stat-item-label">Persoonlijke aanpak</div>
            </div>
            <div>
                <div class="stat-item-value">24/7</div>
                <div class="stat-item-label">Bereikbaar</div>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section class="services" id="diensten">
        <div class="services-inner">
            <div class="section-label">{{ $content->services_label }}</div>
            <h2 class="section-title">{{ $content->services_title }}</h2>
            <p class="section-sub">{{ $content->services_subtitle }}</p>

            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" /></svg>
                    </div>
                    <h3>{{ $content->service_1_title }}</h3>
                    <p>{{ $content->service_1_description }}</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                    </div>
                    <h3>{{ $content->service_2_title }}</h3>
                    <p>{{ $content->service_2_description }}</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" /></svg>
                    </div>
                    <h3>{{ $content->service_3_title }}</h3>
                    <p>{{ $content->service_3_description }}</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
                    </div>
                    <h3>{{ $content->service_4_title }}</h3>
                    <p>{{ $content->service_4_description }}</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437 1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008Z" /></svg>
                    </div>
                    <h3>{{ $content->service_5_title }}</h3>
                    <p>{{ $content->service_5_description }}</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>
                    </div>
                    <h3>{{ $content->service_6_title }}</h3>
                    <p>{{ $content->service_6_description }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta" id="contact">
        <div class="cta-inner">
            <h2>{{ $content->cta_heading }}</h2>
            <p>{{ $content->cta_subtitle }}</p>
            <a href="mailto:{{ $content->contact_email }}" class="btn-white">
                {{ $content->cta_button_text }}
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:1rem;height:1rem;"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" /></svg>
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer" id="over-ons">
        <div class="footer-inner">
            <div class="footer-grid">
                <div>
                    <div class="footer-brand">
                        <div class="nav-logo">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:1.25rem;height:1.25rem;color:white;"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" /></svg>
                        </div>
                        <span class="footer-brand-name">{{ $content->company_name }}</span>
                    </div>
                    <p class="footer-desc">{{ $content->footer_description }}</p>
                </div>
                <div class="footer-col">
                    <h4>Diensten</h4>
                    <a href="#diensten">Technisch beheer</a>
                    <a href="#diensten">Huurdersbegeleiding</a>
                    <a href="#diensten">Financieel beheer</a>
                    <a href="#diensten">Documentbeheer</a>
                </div>
                <div class="footer-col">
                    <h4>Bedrijf</h4>
                    <a href="#over-ons">Over ons</a>
                    <a href="#contact">Contact</a>
                    <a href="/admin">Inloggen</a>
                </div>
                <div class="footer-col">
                    <h4>Contact</h4>
                    <a href="mailto:{{ $content->contact_email }}">{{ $content->contact_email }}</a>
                    <a href="tel:{{ preg_replace('/[^+0-9]/', '', $content->contact_phone) }}">{{ $content->contact_phone }}</a>
                    <a>{{ $content->contact_address }}</a>
                </div>
            </div>
            <div class="footer-bottom">
                <span class="footer-copy">&copy; {{ date('Y') }} {{ $content->company_name }}. Alle rechten voorbehouden.</span>
            </div>
        </div>
    </footer>
</body>
</html>

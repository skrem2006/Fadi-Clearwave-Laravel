<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Clearwave</title>
  <!--
  TemplateMo 622 Clearwave
  https://templatemo.com/tm-622-clearwave
  Free for personal and commercial use
  -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,300&family=Playfair+Display:ital,wght@0,700;1,600&display=swap" rel="stylesheet" />

  <link rel="stylesheet" href="{{ asset('css/clearwave.css') }}" />
  <style>
    .language-link { padding: 8px 13px; border: 1px solid var(--border); border-radius: 20px; font-weight: 700; }
    [dir="rtl"] body { font-family: Tahoma, Arial, sans-serif; }
    [dir="rtl"] .hero-content, [dir="rtl"] .section-title, [dir="rtl"] .section-sub,
    [dir="rtl"] .feature-content, [dir="rtl"] .faq-sidebar, [dir="rtl"] .footer { text-align: right; }
  </style>
</head>
<body>

  <!-- ── MOBILE MENU ── -->
  <div class="mobile-menu" id="mobileMenu" role="dialog" aria-modal="true" aria-label="Navigation">
    <a href="#screens">{{ $contents['nav_app'] }}</a>
    <a href="#features">{{ $contents['nav_features'] }}</a>
    <a href="#pricing">{{ $contents['nav_pricing'] }}</a>
    <a href="#testimonials">{{ $contents['nav_reviews'] }}</a>
    <a href="#integrations">{{ $contents['nav_integrations'] }}</a>
    <a href="#faq">{{ $contents['nav_faq'] }}</a>
    <a href="#" class="mobile-cta btn-primary">{{ $contents['start_trial'] }}</a>
  </div>

  <!-- ── 1. NAV ── -->
  <nav class="nav" id="mainNav" role="navigation" aria-label="Main navigation">
    <div class="nav-inner">
      <a href="#" class="nav-logo">clear<span>wave</span></a>
      <ul class="nav-links" role="list">
        <li><a href="#screens">{{ $contents['nav_app'] }}</a></li>
        <li><a href="#features">{{ $contents['nav_features'] }}</a></li>
        <li><a href="#pricing">{{ $contents['nav_pricing'] }}</a></li>
        <li><a href="#testimonials">{{ $contents['nav_reviews'] }}</a></li>
        <li><a href="#faq">{{ $contents['nav_faq'] }}</a></li>
      </ul>
      <div class="nav-cta">
        <a href="{{ LaravelLocalization::getLocalizedURL($locale === 'ar' ? 'en' : 'ar', null, [], true) }}" class="language-link">{{ $locale === 'ar' ? 'EN' : 'عربي' }}</a>
        <a href="#" class="btn-ghost">{{ $contents['sign_in'] }}</a>
        <a href="#" class="btn-primary">{{ $contents['start_trial'] }}</a>
      </div>
      <button class="nav-hamburger" id="hamburger" aria-label="Toggle menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </nav>

  <!-- ── 2. HERO ── -->
  <section class="hero">
    <div class="container">
      <div class="hero-inner">
        <div class="hero-content">
          <div class="hero-badge reveal">
            <div class="hero-badge-dot">✦</div>
            <span>{{ $contents['hero_badge'] }}</span>
          </div>
          <h1 class="hero-title reveal reveal-delay-1">
            {{ $contents['hero_title'] }}
          </h1>
          <p class="hero-sub reveal reveal-delay-2">
            {{ $contents['hero_description'] }}
          </p>
          <div class="hero-actions reveal reveal-delay-3">
            <a href="#" class="btn-primary-lg">
              {{ $contents['hero_primary_button'] }}
              <span class="btn-arrow">→</span>
            </a>
            <a href="#screens" class="btn-outline-lg">
              <span>▶</span> {{ $contents['hero_secondary_button'] }}
            </a>
          </div>
          <div class="hero-trust reveal reveal-delay-4">
            <div class="trust-item">
              <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
              {{ $contents['trust_security'] }}
            </div>
            <div class="trust-divider"></div>
            <div class="trust-item">
              <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
              {{ $contents['trust_uptime'] }}
            </div>
            <div class="trust-divider"></div>
            <div class="trust-item">
              <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
              {{ $contents['trust_teams'] }}
            </div>
          </div>
        </div>
        <div class="hero-visual reveal reveal-delay-2">
          <div class="hero-dashboard">
            <div class="dashboard-bar">
              <div class="db-dot"></div><div class="db-dot"></div><div class="db-dot"></div>
            </div>
            <div class="dashboard-body">
              <div class="db-header">
                <div class="db-title">{{ $contents['dashboard_title'] }}</div>
                <div class="db-tag">Live</div>
              </div>
              <div class="db-chart">
                <div class="db-bar" style="height:35%"></div>
                <div class="db-bar" style="height:55%"></div>
                <div class="db-bar" style="height:42%"></div>
                <div class="db-bar active" style="height:75%"></div>
                <div class="db-bar" style="height:60%"></div>
                <div class="db-bar active" style="height:88%"></div>
                <div class="db-bar" style="height:70%"></div>
                <div class="db-bar active" style="height:92%"></div>
              </div>
              <div class="db-stats">
                <div class="db-stat">
                  <div class="db-stat-val">94<span style="font-size:.9rem;color:var(--accent)">%</span></div>
                  <div class="db-stat-label">{{ $contents['task_rate'] }}</div>
                  <div class="db-stat-change">+12%</div>
                </div>
                <div class="db-stat">
                  <div class="db-stat-val">2.4<span style="font-size:.9rem;color:var(--accent)">k</span></div>
                  <div class="db-stat-label">{{ $contents['active_users'] }}</div>
                  <div class="db-stat-change">+8%</div>
                </div>
                <div class="db-stat">
                  <div class="db-stat-val">18<span style="font-size:.9rem;color:var(--accent)">h</span></div>
                  <div class="db-stat-label">{{ $contents['saved_week'] }}</div>
                  <div class="db-stat-change">+24%</div>
                </div>
              </div>
            </div>
          </div>
          <div class="hero-float-badge">
            <div class="float-badge-icon">✦</div>
            <div class="float-badge-text">
              <strong>{{ $contents['new_integration'] }}</strong>
              <span>Slack connected · just now</span>
            </div>
          </div>
          <div class="hero-float-badge-2">
            <div class="float-badge-2-val">↑ 34%</div>
            <div class="float-badge-2-label">{{ $contents['output_week'] }}</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ── 3. LOGO TICKER ── -->
  <div class="ticker-section">
    <div class="ticker-label">{{ $contents['ticker_title'] }}</div>
    <div class="ticker-track-wrap">
      <div class="ticker-track">
        <!-- Set 1 -->
        <div class="ticker-item"><div class="ticker-item-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="var(--accent)"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg></div>Nexaflow</div>
        <div class="ticker-dot"></div>
        <div class="ticker-item"><div class="ticker-item-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="var(--accent)"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3" stroke="#fff" stroke-width="2" stroke-linecap="round"/></svg></div>Meridian</div>
        <div class="ticker-dot"></div>
        <div class="ticker-item"><div class="ticker-item-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="var(--accent)"><polygon points="12,2 22,20 2,20"/></svg></div>Vanta Labs</div>
        <div class="ticker-dot"></div>
        <div class="ticker-item"><div class="ticker-item-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="var(--accent)"><path d="M4 4h16v12H4z M8 20h8"/></svg></div>Pulsar HQ</div>
        <div class="ticker-dot"></div>
        <div class="ticker-item"><div class="ticker-item-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="var(--accent)"><circle cx="12" cy="7" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/></svg></div>Arclight</div>
        <div class="ticker-dot"></div>
        <div class="ticker-item"><div class="ticker-item-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="var(--accent)"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/></svg></div>Korova Co.</div>
        <div class="ticker-dot"></div>
        <div class="ticker-item"><div class="ticker-item-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="var(--accent)"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg></div>Stratum IO</div>
        <div class="ticker-dot"></div>
        <div class="ticker-item"><div class="ticker-item-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="var(--accent)"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg></div>Lumiq</div>
        <div class="ticker-dot"></div>
        <!-- Set 2 (duplicate for seamless loop) -->
        <div class="ticker-item"><div class="ticker-item-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="var(--accent)"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg></div>Nexaflow</div>
        <div class="ticker-dot"></div>
        <div class="ticker-item"><div class="ticker-item-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="var(--accent)"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3" stroke="#fff" stroke-width="2" stroke-linecap="round"/></svg></div>Meridian</div>
        <div class="ticker-dot"></div>
        <div class="ticker-item"><div class="ticker-item-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="var(--accent)"><polygon points="12,2 22,20 2,20"/></svg></div>Vanta Labs</div>
        <div class="ticker-dot"></div>
        <div class="ticker-item"><div class="ticker-item-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="var(--accent)"><path d="M4 4h16v12H4z M8 20h8"/></svg></div>Pulsar HQ</div>
        <div class="ticker-dot"></div>
        <div class="ticker-item"><div class="ticker-item-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="var(--accent)"><circle cx="12" cy="7" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/></svg></div>Arclight</div>
        <div class="ticker-dot"></div>
        <div class="ticker-item"><div class="ticker-item-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="var(--accent)"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/></svg></div>Korova Co.</div>
        <div class="ticker-dot"></div>
        <div class="ticker-item"><div class="ticker-item-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="var(--accent)"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg></div>Stratum IO</div>
        <div class="ticker-dot"></div>
        <div class="ticker-item"><div class="ticker-item-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="var(--accent)"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg></div>Lumiq</div>
        <div class="ticker-dot"></div>
      </div>
    </div>
  </div>

  <!-- ── 5. 3D PHONE CAROUSEL ── -->
  <section class="carousel-section" id="screens">
    <div class="container">
      <div class="carousel-header">
        <div class="section-label reveal">{{ $contents['mobile_label'] }}</div>
        <h2 class="section-title reveal reveal-delay-1">{{ $contents['mobile_title'] }}</h2>
        <p class="section-sub reveal reveal-delay-2">{{ $contents['mobile_description'] }}</p>
      </div>
    </div>
    <div class="carousel-zoom">
      <button class="zoom-btn" id="zoomOut" aria-label="Zoom out">−</button>
      <div class="zoom-pips" id="zoomPips"></div>
      <button class="zoom-btn" id="zoomIn" aria-label="Zoom in">+</button>
    </div>

    <div class="carousel-stage" id="carouselStage">
      <div class="carousel-track" id="carouselTrack">

        <!-- Phone screens: 5 different screen designs + extras for looping -->
        <!-- We will render 7 cards and cycle positions -->

        <div class="phone-card" data-pos="left2" data-index="0">
          <div class="phone-shell">
            <div class="phone-screen">
              <img src="{{ asset('images/tm-622-screen-01.jpg') }}" alt="App screen 1" style="width:100%;height:100%;object-fit:cover;display:block;" loading="lazy" />
            </div>
          </div>

        </div>

        <div class="phone-card" data-pos="left1" data-index="1">
          <div class="phone-shell">
            <div class="phone-screen">
              <img src="{{ asset('images/tm-622-screen-02.jpg') }}" alt="App screen 2" style="width:100%;height:100%;object-fit:cover;display:block;" loading="lazy" />
            </div>
          </div>

        </div>

        <div class="phone-card" data-pos="center" data-index="2">
          <div class="phone-shell">
            <div class="phone-screen">
              <img src="{{ asset('images/tm-622-screen-03.jpg') }}" alt="App screen 3" style="width:100%;height:100%;object-fit:cover;display:block;" loading="lazy" />
            </div>
          </div>

        </div>

        <div class="phone-card" data-pos="right1" data-index="3">
          <div class="phone-shell">
            <div class="phone-screen">
              <img src="{{ asset('images/tm-622-screen-04.jpg') }}" alt="App screen 4" style="width:100%;height:100%;object-fit:cover;display:block;" loading="lazy" />
            </div>
          </div>

        </div>

        <div class="phone-card" data-pos="right2" data-index="4">
          <div class="phone-shell">
            <div class="phone-screen">
              <img src="{{ asset('images/tm-622-screen-05.jpg') }}" alt="App screen 5" style="width:100%;height:100%;object-fit:cover;display:block;" loading="lazy" />
            </div>
          </div>

        </div>

      </div>
    </div>

    <div style="display:flex;align-items:center;justify-content:center;gap:24px;width:100%;margin-top:48px;">
      <button class="carousel-btn" id="carouselPrev" aria-label="Previous screen">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
      </button>
      <div class="carousel-dots" id="carouselDots"></div>
      <button class="carousel-btn" id="carouselNext" aria-label="Next screen">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </button>
    </div>
  </section>

  <!-- ── 4. FEATURES ── -->
  <section class="features-section" id="features">
    <div class="container">
      <div class="features-header">
        <div class="section-label reveal">{{ $contents['features_label'] }}</div>
        <h2 class="section-title reveal reveal-delay-1">{{ $contents['features_title'] }}</h2>
        <p class="section-sub reveal reveal-delay-2">{{ $contents['features_description'] }}</p>
      </div>

      <!-- Feature 1 -->
      <div class="feature-row">
        <div class="feature-content reveal">
          <div class="feature-number">{{ $contents['feature_1_number'] }}</div>
          <h3 class="feature-title">{{ $contents['feature_1_title'] }}</h3>
          <p class="feature-desc">{{ $contents['feature_1_description'] }}</p>
          <div class="feature-checklist">
            <div class="feature-check"><div class="check-icon">✓</div><span>{{ $contents['feature_1_item_1'] }}</span></div>
            <div class="feature-check"><div class="check-icon">✓</div><span>{{ $contents['feature_1_item_2'] }}</span></div>
            <div class="feature-check"><div class="check-icon">✓</div><span>{{ $contents['feature_1_item_3'] }}</span></div>
          </div>
        </div>
        <div class="feature-visual reveal reveal-delay-1">
          <div class="feature-visual-inner">
            <div class="fv-row">
              <div class="fv-card">
                <div class="fv-card-label">{{ $contents['monthly_revenue'] }}</div>
                <div class="fv-card-val">$84.2k</div>
                <div class="fv-card-bar"><div class="fv-card-bar-fill" style="width:72%"></div></div>
              </div>
              <div class="fv-card">
                <div class="fv-card-label">{{ $contents['active_users'] }}</div>
                <div class="fv-card-val">12,481</div>
                <div class="fv-card-bar"><div class="fv-card-bar-fill" style="width:88%"></div></div>
              </div>
            </div>
            <div class="fv-card">
              <div class="fv-card-label">{{ $contents['recent_activity'] }}</div>
              <div class="fv-list" style="margin-top:8px">
                <div class="fv-list-item"><span class="fv-list-name">Q3 Report synced</span><span class="fv-pill green">Done</span></div>
                <div class="fv-list-item"><span class="fv-list-name">Team review pending</span><span class="fv-pill blue">Active</span></div>
                <div class="fv-list-item"><span class="fv-list-name">Analytics export</span><span class="fv-pill dim">Queued</span></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Feature 2 -->
      <div class="feature-row reverse">
        <div class="feature-content reveal">
          <div class="feature-number">{{ $contents['feature_2_number'] }}</div>
          <h3 class="feature-title">{{ $contents['feature_2_title'] }}</h3>
          <p class="feature-desc">{{ $contents['feature_2_description'] }}</p>
          <div class="feature-checklist">
            <div class="feature-check"><div class="check-icon">✓</div><span>{{ $contents['feature_2_item_1'] }}</span></div>
            <div class="feature-check"><div class="check-icon">✓</div><span>{{ $contents['feature_2_item_2'] }}</span></div>
            <div class="feature-check"><div class="check-icon">✓</div><span>{{ $contents['feature_2_item_3'] }}</span></div>
          </div>
        </div>
        <div class="feature-visual reveal reveal-delay-1">
          <div class="feature-visual-inner">
            <div class="fv-card">
              <div class="fv-card-label">{{ $contents['active_automations'] }}</div>
              <div class="fv-list" style="margin-top:8px">
                <div class="fv-list-item"><span class="fv-list-name">Weekly digest → Slack</span><span class="fv-pill green">Running</span></div>
                <div class="fv-list-item"><span class="fv-list-name">Lead scored → Notify sales</span><span class="fv-pill green">Running</span></div>
                <div class="fv-list-item"><span class="fv-list-name">Invoice due → Alert CFO</span><span class="fv-pill blue">Active</span></div>
                <div class="fv-list-item"><span class="fv-list-name">Report sync → Drive</span><span class="fv-pill dim">Paused</span></div>
              </div>
            </div>
            <div class="fv-row">
              <div class="fv-card fv-wide">
                <div class="fv-card-label">{{ $contents['hours_saved_month'] }}</div>
                <div class="fv-card-val">148h</div>
                <div class="fv-card-bar"><div class="fv-card-bar-fill" style="width:91%"></div></div>
              </div>
              <div class="fv-card">
                <div class="fv-card-label">{{ $contents['flows'] }}</div>
                <div class="fv-card-val">24</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Feature 3 -->
      <div class="feature-row">
        <div class="feature-content reveal">
          <div class="feature-number">{{ $contents['feature_3_number'] }}</div>
          <h3 class="feature-title">{{ $contents['feature_3_title'] }}</h3>
          <p class="feature-desc">{{ $contents['feature_3_description'] }}</p>
          <div class="feature-checklist">
            <div class="feature-check"><div class="check-icon">✓</div><span>{{ $contents['feature_3_item_1'] }}</span></div>
            <div class="feature-check"><div class="check-icon">✓</div><span>{{ $contents['feature_3_item_2'] }}</span></div>
            <div class="feature-check"><div class="check-icon">✓</div><span>{{ $contents['feature_3_item_3'] }}</span></div>
          </div>
        </div>
        <div class="feature-visual reveal reveal-delay-1">
          <div class="feature-visual-inner">
            <div class="fv-row">
              <div class="fv-card fv-wide">
                <div class="fv-card-label">{{ $contents['online_now'] }}</div>
                <div style="display:flex;gap:-4px;margin-top:6px">
                  <div style="width:28px;height:28px;border-radius:50%;background:var(--accent);border:2px solid var(--surface);display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#fff">A</div>
                  <div style="width:28px;height:28px;border-radius:50%;background:var(--accent-mid);border:2px solid var(--surface);display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#fff;margin-left:-6px">K</div>
                  <div style="width:28px;height:28px;border-radius:50%;background:#5A6B66;border:2px solid var(--surface);display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#fff;margin-left:-6px">M</div>
                  <div style="width:28px;height:28px;border-radius:50%;background:var(--bg-alt);border:2px solid var(--surface);display:flex;align-items:center;justify-content:center;font-size:9px;color:var(--text-2);margin-left:-6px">+5</div>
                </div>
              </div>
              <div class="fv-card">
                <div class="fv-card-label">{{ $contents['open_tasks'] }}</div>
                <div class="fv-card-val">37</div>
              </div>
            </div>
            <div class="fv-card">
              <div class="fv-card-label">{{ $contents['recent_comments'] }}</div>
              <div class="fv-list" style="margin-top:8px">
                <div class="fv-list-item"><span class="fv-list-name">Alex → Q3 chart updated</span><span class="fv-pill green">Resolved</span></div>
                <div class="fv-list-item"><span class="fv-list-name">Kim → Review needed</span><span class="fv-pill blue">Open</span></div>
                <div class="fv-list-item"><span class="fv-list-name">Maya → Approved & shipped</span><span class="fv-pill green">Done</span></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ── 6. STATS ── -->
  <section class="stats-section">
    <div class="container">
      <div class="stats-grid">
        <div class="stat-card reveal">
          <div class="stat-rule"></div>
          <div class="stat-value"><span class="stat-num" data-target="50">0</span><span class="stat-suffix">k+</span></div>
          <div class="stat-label">{{ $contents['stat_teams'] }}</div>
          <div class="stat-sublabel">{{ $contents['stat_teams_sub'] }}</div>
        </div>
        <div class="stat-card reveal reveal-delay-1">
          <div class="stat-rule"></div>
          <div class="stat-value"><span class="stat-num" data-target="34">0</span><span class="stat-suffix">%</span></div>
          <div class="stat-label">{{ $contents['stat_gain'] }}</div>
          <div class="stat-sublabel">{{ $contents['stat_gain_sub'] }}</div>
        </div>
        <div class="stat-card reveal reveal-delay-2">
          <div class="stat-rule"></div>
          <div class="stat-value"><span class="stat-num" data-target="99" data-decimal="9">0</span><span class="stat-suffix">%</span></div>
          <div class="stat-label">{{ $contents['stat_uptime'] }}</div>
          <div class="stat-sublabel">{{ $contents['stat_uptime_sub'] }}</div>
        </div>
        <div class="stat-card reveal reveal-delay-3">
          <div class="stat-rule"></div>
          <div class="stat-value"><span class="stat-num" data-target="18">0</span><span class="stat-suffix">h</span></div>
          <div class="stat-label">{{ $contents['stat_saved'] }}</div>
          <div class="stat-sublabel">{{ $contents['stat_saved_sub'] }}</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ── 7. PRICING ── -->
  <section class="pricing-section" id="pricing">
    <div class="container">
      <div class="pricing-header">
        <div class="section-label reveal">{{ $contents['pricing_label'] }}</div>
        <h2 class="section-title reveal reveal-delay-1">{{ $contents['pricing_title'] }}</h2>
        <p class="section-sub reveal reveal-delay-2">{{ $contents['pricing_description'] }}</p>
      </div>
      <div class="pricing-toggle reveal">
        <span class="toggle-label active" id="monthlyLabel">{{ $contents['monthly'] }}</span>
        <div class="toggle-switch" id="pricingToggle" role="switch" aria-checked="false" tabindex="0" aria-label="Toggle annual billing"></div>
        <span class="toggle-label" id="annualLabel">{{ $contents['annual'] }}</span>
        <div class="toggle-badge">{{ $contents['save_35'] }}</div>
      </div>
      <div class="pricing-grid">
        <div class="pricing-card reveal">
          <div class="pricing-tier">{{ $contents['starter'] }}</div>
          <div class="pricing-price">
            <span class="price-currency">$</span>
            <span class="price-amount" id="price-starter">20</span>
            <span class="price-period">&nbsp;/ mo</span>
          </div>
          <div class="price-annual-note" id="annual-note-starter">&nbsp;</div>
          <p class="pricing-desc">{{ $contents['starter_description'] }}</p>
          <div class="pricing-divider"></div>
          <div class="pricing-features">
            <div class="pricing-feature"><div class="pricing-check">✓</div><span>{{ $contents['starter_item_1'] }}</span></div>
            <div class="pricing-feature"><div class="pricing-check">✓</div><span>{{ $contents['starter_item_2'] }}</span></div>
            <div class="pricing-feature"><div class="pricing-check">✓</div><span>{{ $contents['starter_item_3'] }}</span></div>
            <div class="pricing-feature"><div class="pricing-check">✓</div><span>{{ $contents['starter_item_4'] }}</span></div>
            <div class="pricing-feature"><div class="pricing-check">✓</div><span>{{ $contents['starter_item_5'] }}</span></div>
          </div>
          <a href="#" class="pricing-cta">{{ $contents['start_trial'] }}</a>
        </div>
        <div class="pricing-card featured reveal reveal-delay-1">
          <div class="pricing-badge">{{ $contents['most_popular'] }}</div>
          <div class="pricing-tier">{{ $contents['professional'] }}</div>
          <div class="pricing-price">
            <span class="price-currency">$</span>
            <span class="price-amount" id="price-pro">60</span>
            <span class="price-period">&nbsp;/ mo</span>
          </div>
          <div class="price-annual-note" id="annual-note-pro">&nbsp;</div>
          <p class="pricing-desc">{{ $contents['professional_description'] }}</p>
          <div class="pricing-divider"></div>
          <div class="pricing-features">
            <div class="pricing-feature"><div class="pricing-check">✓</div><span>{{ $contents['professional_item_1'] }}</span></div>
            <div class="pricing-feature"><div class="pricing-check">✓</div><span>{{ $contents['professional_item_2'] }}</span></div>
            <div class="pricing-feature"><div class="pricing-check">✓</div><span>{{ $contents['professional_item_3'] }}</span></div>
            <div class="pricing-feature"><div class="pricing-check">✓</div><span>{{ $contents['professional_item_4'] }}</span></div>
            <div class="pricing-feature"><div class="pricing-check">✓</div><span>{{ $contents['professional_item_5'] }}</span></div>
            <div class="pricing-feature"><div class="pricing-check">✓</div><span>{{ $contents['professional_item_6'] }}</span></div>
          </div>
          <a href="#" class="pricing-cta">{{ $contents['start_trial'] }}</a>
        </div>
        <div class="pricing-card reveal reveal-delay-2">
          <div class="pricing-tier">{{ $contents['enterprise'] }}</div>
          <div class="pricing-price">
            <span class="price-currency">$</span>
            <span class="price-amount" id="price-ent">150</span>
            <span class="price-period">&nbsp;/ mo</span>
          </div>
          <div class="price-annual-note" id="annual-note-ent">&nbsp;</div>
          <p class="pricing-desc">{{ $contents['enterprise_description'] }}</p>
          <div class="pricing-divider"></div>
          <div class="pricing-features">
            <div class="pricing-feature"><div class="pricing-check">✓</div><span>{{ $contents['enterprise_item_1'] }}</span></div>
            <div class="pricing-feature"><div class="pricing-check">✓</div><span>{{ $contents['enterprise_item_2'] }}</span></div>
            <div class="pricing-feature"><div class="pricing-check">✓</div><span>{{ $contents['enterprise_item_3'] }}</span></div>
            <div class="pricing-feature"><div class="pricing-check">✓</div><span>{{ $contents['enterprise_item_4'] }}</span></div>
            <div class="pricing-feature"><div class="pricing-check">✓</div><span>{{ $contents['enterprise_item_5'] }}</span></div>
            <div class="pricing-feature"><div class="pricing-check">✓</div><span>{{ $contents['enterprise_item_6'] }}</span></div>
          </div>
          <a href="#" class="pricing-cta">{{ $contents['contact_sales'] }}</a>
        </div>
      </div>
    </div>
  </section>

  <!-- ── 8. TESTIMONIALS ── -->
  <section class="testimonials-section" id="testimonials">
    <div class="container">
      <div class="testimonials-header">
        <div class="section-label reveal">{{ $contents['testimonials_label'] }}</div>
        <h2 class="section-title reveal reveal-delay-1">{{ $contents['testimonials_title'] }}</h2>
        <p class="section-sub reveal reveal-delay-2">{{ $contents['testimonials_description'] }}</p>
      </div>
      <div class="testimonials-grid">
        <div class="testimonial-card tall reveal">
          <div class="testimonial-stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div>
          <p class="testimonial-quote">"{{ $contents['quote_1'] }}"</p>
          <div class="testimonial-author">
            <div class="author-avatar">SL</div>
            <div>
              <div class="author-name">Sarah Lindqvist</div>
              <div class="author-role">Head of Operations · Stratum IO</div>
            </div>
          </div>
        </div>
        <div class="testimonial-card reveal reveal-delay-1">
          <div class="testimonial-stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div>
          <p class="testimonial-quote">"{{ $contents['quote_2'] }}"</p>
          <div class="testimonial-author">
            <div class="author-avatar">MR</div>
            <div>
              <div class="author-name">Marcus Reyes</div>
              <div class="author-role">Product Director · Meridian</div>
            </div>
          </div>
        </div>
        <div class="testimonial-card reveal reveal-delay-2">
          <div class="testimonial-stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div>
          <p class="testimonial-quote">"{{ $contents['quote_3'] }}"</p>
          <div class="testimonial-author">
            <div class="author-avatar">PK</div>
            <div>
              <div class="author-name">Priya Kapoor</div>
              <div class="author-role">Engineering Lead · Vanta Labs</div>
            </div>
          </div>
        </div>
        <div class="testimonial-card reveal reveal-delay-1">
          <div class="testimonial-stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div>
          <p class="testimonial-quote">"{{ $contents['quote_4'] }}"</p>
          <div class="testimonial-author">
            <div class="author-avatar">TW</div>
            <div>
              <div class="author-name">Tom Wainwright</div>
              <div class="author-role">CFO · Pulsar HQ</div>
            </div>
          </div>
        </div>
        <div class="testimonial-card reveal reveal-delay-2">
          <div class="testimonial-stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div>
          <p class="testimonial-quote">"{{ $contents['quote_5'] }}"</p>
          <div class="testimonial-author">
            <div class="author-avatar">AN</div>
            <div>
              <div class="author-name">Aiko Nakamura</div>
              <div class="author-role">CTO · Nexaflow</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ── 9. INTEGRATIONS ── -->
  <section class="integrations-section" id="integrations">
    <div class="container">
      <div class="integrations-header">
        <div class="section-label reveal">{{ $contents['integrations_label'] }}</div>
        <h2 class="section-title reveal reveal-delay-1">{{ $contents['integrations_title'] }}</h2>
        <p class="section-sub reveal reveal-delay-2">{{ $contents['integrations_description'] }}</p>
      </div>
      <div class="integrations-grid">
        <div class="integration-tile reveal"><div class="integration-name">Slack</div></div>
        <div class="integration-tile reveal reveal-delay-1"><div class="integration-name">Google Sheets</div></div>
        <div class="integration-tile reveal reveal-delay-2"><div class="integration-name">Google Drive</div></div>
        <div class="integration-tile reveal reveal-delay-3"><div class="integration-name">Zapier</div></div>
        <div class="integration-tile reveal"><div class="integration-name">Stripe</div></div>
        <div class="integration-tile reveal reveal-delay-1"><div class="integration-name">GitHub</div></div>
        <div class="integration-tile reveal reveal-delay-2"><div class="integration-name">Notion</div></div>
        <div class="integration-tile reveal reveal-delay-3"><div class="integration-name">Mailchimp</div></div>
        <div class="integration-tile reveal"><div class="integration-name">HubSpot</div></div>
        <div class="integration-tile reveal reveal-delay-1"><div class="integration-name">Airtable</div></div>
        <div class="integration-tile reveal reveal-delay-2"><div class="integration-name">Intercom</div></div>
        <div class="integration-tile reveal reveal-delay-3"><div class="integration-name">Salesforce</div></div>
        <div class="integration-tile reveal"><div class="integration-name">Figma</div></div>
        <div class="integration-tile reveal reveal-delay-1"><div class="integration-name">Linear</div></div>
        <div class="integration-tile reveal reveal-delay-2"><div class="integration-name">Jira</div></div>
        <div class="integration-tile reveal reveal-delay-3"><div class="integration-name">Webflow</div></div>
      </div>
    </div>
  </section>

  <!-- ── 10. FAQ ── -->
  <section class="faq-section" id="faq">
    <div class="container">
      <div class="faq-inner">
        <div class="faq-sidebar reveal">
          <div class="section-label">{{ $contents['faq_label'] }}</div>
          <h2 class="section-title">{{ $contents['faq_title'] }}</h2>
          <p class="section-sub">{{ $contents['faq_description'] }}</p>
          <button class="faq-toggle-all" id="faqToggleAll">
            <span id="faqToggleIcon">+</span> {{ $contents['expand_all'] }}</button>
        </div>
        <div class="faq-list reveal reveal-delay-1" id="faqList">
          <div class="faq-item">
            <div class="faq-question" tabindex="0" role="button" aria-expanded="false">
              {{ $contents['faq_1_q'] }}
              <div class="faq-icon">+</div>
            </div>
            <div class="faq-answer"><div class="faq-answer-inner">{{ $contents['faq_1_a'] }}</div></div>
          </div>
          <div class="faq-item">
            <div class="faq-question" tabindex="0" role="button" aria-expanded="false">
              {{ $contents['faq_2_q'] }}
              <div class="faq-icon">+</div>
            </div>
            <div class="faq-answer"><div class="faq-answer-inner">{{ $contents['faq_2_a'] }}</div></div>
          </div>
          <div class="faq-item">
            <div class="faq-question" tabindex="0" role="button" aria-expanded="false">
              {{ $contents['faq_3_q'] }}
              <div class="faq-icon">+</div>
            </div>
            <div class="faq-answer"><div class="faq-answer-inner">{{ $contents['faq_3_a'] }}</div></div>
          </div>
          <div class="faq-item">
            <div class="faq-question" tabindex="0" role="button" aria-expanded="false">
              {{ $contents['faq_4_q'] }}
              <div class="faq-icon">+</div>
            </div>
            <div class="faq-answer"><div class="faq-answer-inner">{{ $contents['faq_4_a'] }}</div></div>
          </div>
          <div class="faq-item">
            <div class="faq-question" tabindex="0" role="button" aria-expanded="false">
              {{ $contents['faq_5_q'] }}
              <div class="faq-icon">+</div>
            </div>
            <div class="faq-answer"><div class="faq-answer-inner">{{ $contents['faq_5_a'] }}</div></div>
          </div>
          <div class="faq-item">
            <div class="faq-question" tabindex="0" role="button" aria-expanded="false">
              {{ $contents['faq_6_q'] }}
              <div class="faq-icon">+</div>
            </div>
            <div class="faq-answer"><div class="faq-answer-inner">{{ $contents['faq_6_a'] }}</div></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ── 11. CTA BANNER ── -->
  <section class="cta-section">
    <div class="container">
      <div class="cta-inner reveal">
        <div class="cta-content">
          <div class="cta-label">✦ {{ $contents['cta_label'] }}</div>
          <h2 class="cta-title">{{ $contents['cta_title'] }}</h2>
          <p class="cta-sub">{{ $contents['cta_description'] }}</p>
        </div>
        <div class="cta-actions">
          <a href="#" class="btn-cta-primary">
            {{ $contents['start_trial'] }}
            <span>→</span>
          </a>
          <a href="#" class="btn-cta-ghost">{{ $contents['schedule_demo'] }}</a>
        </div>
      </div>
    </div>
  </section>

  <!-- ── 12. FOOTER ── -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <a href="#" class="nav-logo">clear<span style="color:var(--accent-light)">wave</span></a>
          <p class="footer-brand-desc">{{ $contents['footer_description'] }}</p>
          <div class="footer-socials">
            <a href="#" class="social-btn" aria-label="Twitter / X">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.744l7.73-8.835L1.254 2.25H8.08l4.253 5.622zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
            </a>
            <a href="#" class="social-btn" aria-label="LinkedIn">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
            </a>
            <a href="#" class="social-btn" aria-label="YouTube">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
            </a>
            <a href="#" class="social-btn" aria-label="TikTok">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
            </a>
          </div>
        </div>
        <div>
          <div class="footer-col-label">{{ $contents['footer_product'] }}</div>
          <div class="footer-links">
            <a href="#features">{{ $contents['nav_features'] }}</a>
            <a href="#screens">{{ $contents['mobile_label'] }}</a>
            <a href="#pricing">{{ $contents['nav_pricing'] }}</a>
            <a href="#integrations">{{ $contents['nav_integrations'] }}</a>
            <a href="#">{{ $contents['footer_changelog'] }}</a>
          </div>
        </div>
        <div>
          <div class="footer-col-label">{{ $contents['footer_company'] }}</div>
          <div class="footer-links">
            <a href="#">{{ $contents['footer_about'] }}</a>
            <a href="#">{{ $contents['footer_blog'] }}</a>
            <a href="#">{{ $contents['footer_careers'] }}</a>
            <a href="#">{{ $contents['footer_press'] }}</a>
            <a href="#">{{ $contents['footer_status'] }}</a>
          </div>
        </div>
        <div>
          <div class="footer-col-label">{{ $contents['footer_support'] }}</div>
          <div class="footer-links">
            <a href="#">{{ $contents['footer_help'] }}</a>
            <a href="#">{{ $contents['footer_docs'] }}</a>
            <a href="#">{{ $contents['footer_security'] }}</a>
            <a href="#">{{ $contents['footer_contact'] }}</a>
            <a href="#">{{ $contents['footer_community'] }}</a>
          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <div class="footer-copy">
          © 2026 Clearwave. Design by <a rel="nofollow" href="https://templatemo.com" target="_blank">TemplateMo</a>
        </div>
        <div class="footer-legal">
          <a href="#">{{ $contents['footer_privacy'] }}</a>
          <a href="#">{{ $contents['footer_terms'] }}</a>
          <a href="#">{{ $contents['footer_cookies'] }}</a>
        </div>
      </div>
    </div>
  </footer>

  <script src="{{ asset('js/clearwave.js') }}"></script>
</body>
</html>

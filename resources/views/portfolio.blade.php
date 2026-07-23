@extends('layouts.app')

@section('title', __('messages.nav_brand') . ' | Software Developer & Backend Engineer')

@section('content')
  <!-- Header & Navigation -->
  <header class="navbar">
    <div class="container">
      <a href="#hero" class="nav-brand">
        <div class="nav-brand-icon">A</div>
        <span>{{ __('messages.nav_brand') }}</span>
      </a>

      <ul class="nav-links" id="nav-links">
        <li><a href="#about" class="nav-link">{{ __('messages.nav_about') }}</a></li>
        <li><a href="#skills" class="nav-link">{{ __('messages.nav_skills') }}</a></li>
        <li><a href="#projects" class="nav-link">{{ __('messages.nav_projects') }}</a></li>
        <li><a href="#timeline" class="nav-link">{{ __('messages.nav_experience') }}</a></li>
        <li><a href="#certificates" class="nav-link">{{ __('messages.nav_certificates') }}</a></li>
        <li><a href="#services" class="nav-link">{{ __('messages.nav_services') }}</a></li>
        <li><a href="#blog" class="nav-link">{{ __('messages.nav_blog') }}</a></li>
        <li><a href="#contact" class="nav-link">{{ __('messages.nav_contact') }}</a></li>
      </ul>

      <div class="nav-actions">
        <!-- Language Switcher -->
        <div style="display: flex; gap: 0.35rem; align-items: center; margin-right: 0.5rem; margin-left: 0.5rem;">
          <a href="{{ route('lang.switch', 'en') }}" class="tag {{ app()->getLocale() == 'en' ? 'tag-cyan' : '' }}" style="text-decoration: none; padding: 0.25rem 0.5rem;">EN</a>
          <a href="{{ route('lang.switch', 'ar') }}" class="tag {{ app()->getLocale() == 'ar' ? 'tag-cyan' : '' }}" style="text-decoration: none; padding: 0.25rem 0.5rem;">عربي</a>
        </div>

        <button class="theme-toggle-btn" id="theme-toggle" title="Toggle Dark/Light Mode">🌙</button>

        @auth
          <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm" style="color: var(--primary-light);">{{ __('messages.dashboard') }}</a>
        @endauth

        <a href="#contact" class="btn btn-primary btn-sm">{{ __('messages.hire_me') }}</a>
        <button class="nav-toggle" id="nav-toggle" aria-label="Toggle Menu">☰</button>
      </div>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="hero-section" id="hero">
    <div class="hero-bg-glow"></div>
    <div class="container hero-grid">
      <div class="reveal">
        <div class="hero-badge">
          <span class="hero-badge-dot"></span>
          <span>{{ __('messages.hero_available') }}</span>
        </div>
        <h1 class="hero-title">
          {{ __('messages.hero_greeting') }} <br>
          <span class="gradient-text" id="hero-name">{{ __('messages.hero_name') }}</span>
        </h1>
        <div class="hero-subtitle">
          <span id="hero-typing-title">Software Developer</span><span class="typing-cursor"></span>
        </div>
        <p class="hero-description" id="hero-bio">
          {{ __('messages.hero_description') }}
        </p>
        <div class="hero-buttons">
          <a href="#projects" class="btn btn-primary btn-lg">{{ __('messages.view_projects') }} →</a>
          <a href="#resume" class="btn btn-secondary btn-lg">{{ __('messages.download_cv') }} 📥</a>
          <a href="#contact" class="btn btn-ghost btn-lg">{{ __('messages.contact_me') }}</a>
        </div>
      </div>

      <div class="hero-profile-container reveal">
        <div class="hero-profile-frame">
          <img src="{{ asset('assets/images/profile.png') }}" alt="Ahmed Mahmoud Ali Al-Faqih" class="hero-profile-img">
        </div>
      </div>
    </div>

    <a href="#about" class="scroll-indicator">
      <span>{{ __('messages.scroll_down') }}</span>
      <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
    </a>
  </section>

  <!-- About Section -->
  <section class="section" id="about">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-badge">{{ __('messages.about_badge') }}</span>
        <h2 class="section-title">{{ __('messages.about_title') }} <span class="gradient-text">{{ __('messages.about_title_accent') }}</span></h2>
        <p class="section-description">{{ __('messages.about_subtitle') }}</p>
      </div>

      <div class="about-grid">
        <div class="glass-card reveal">
          <h3 style="font-size: 1.6rem; margin-bottom: 1rem;">{{ __('messages.about_journey_title') }}</h3>
          <p style="color: var(--text-muted); line-height: 1.7; margin-bottom: 1rem;">
            {{ __('messages.about_p1') }}
          </p>
          <p style="color: var(--text-muted); line-height: 1.7;">
            {{ __('messages.about_p2') }}
          </p>
        </div>

        <div class="about-highlights reveal">
          <div class="highlight-card">
            <div class="highlight-icon">💻</div>
            <div>
              <h4 style="font-size: 1.05rem;">{{ __('messages.backend_dev') }}</h4>
              <p style="font-size: 0.85rem; color: var(--text-muted);">{{ __('messages.backend_dev_desc') }}</p>
            </div>
          </div>
          <div class="highlight-card">
            <div class="highlight-icon">🛡️</div>
            <div>
              <h4 style="font-size: 1.05rem;">{{ __('messages.secure_coding') }}</h4>
              <p style="font-size: 0.85rem; color: var(--text-muted);">{{ __('messages.secure_coding_desc') }}</p>
            </div>
          </div>
          <div class="highlight-card">
            <div class="highlight-icon">✨</div>
            <div>
              <h4 style="font-size: 1.05rem;">{{ __('messages.clean_arch') }}</h4>
              <p style="font-size: 0.85rem; color: var(--text-muted);">{{ __('messages.clean_arch_desc') }}</p>
            </div>
          </div>
          <div class="highlight-card">
            <div class="highlight-icon">🚀</div>
            <div>
              <h4 style="font-size: 1.05rem;">{{ __('messages.cont_learning') }}</h4>
              <p style="font-size: 0.85rem; color: var(--text-muted);">{{ __('messages.cont_learning_desc') }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Skills Section -->
  <section class="section" id="skills" style="background: var(--bg-secondary);">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-badge">{{ __('messages.skills_badge') }}</span>
        <h2 class="section-title">{{ __('messages.skills_title') }} <span class="gradient-text">{{ __('messages.skills_title_accent') }}</span></h2>
      </div>
      <div class="skills-grid" id="skills-container"></div>
    </div>
  </section>

  <!-- Projects Section -->
  <section class="section" id="projects">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-badge">{{ __('messages.projects_badge') }}</span>
        <h2 class="section-title">{{ __('messages.projects_title') }} <span class="gradient-text">{{ __('messages.projects_title_accent') }}</span></h2>
      </div>
      <div class="projects-filter" id="projects-filter-container"></div>
      <div class="projects-grid" id="projects-grid"></div>
    </div>
  </section>

  <!-- Experience Timeline -->
  <section class="section" id="timeline" style="background: var(--bg-secondary);">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-badge">{{ __('messages.timeline_badge') }}</span>
        <h2 class="section-title">{{ __('messages.timeline_title') }} <span class="gradient-text">{{ __('messages.timeline_title_accent') }}</span></h2>
      </div>
      <div class="timeline" id="timeline-container"></div>
    </div>
  </section>

  <!-- Certificates Section -->
  <section class="section" id="certificates">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-badge">{{ __('messages.certificates_badge') }}</span>
        <h2 class="section-title">{{ __('messages.certificates_title') }} <span class="gradient-text">{{ __('messages.certificates_title_accent') }}</span></h2>
      </div>
      <div class="skills-grid" id="certificates-container"></div>
    </div>
  </section>

  <!-- Services Section -->
  <section class="section" id="services" style="background: var(--bg-secondary);">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-badge">{{ __('messages.services_badge') }}</span>
        <h2 class="section-title">{{ __('messages.services_title') }} <span class="gradient-text">{{ __('messages.services_title_accent') }}</span></h2>
      </div>
      <div class="skills-grid" id="services-container"></div>
    </div>
  </section>

  <!-- Achievements Section -->
  <section class="section" id="achievements">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-badge">{{ __('messages.achievements_badge') }}</span>
        <h2 class="section-title">{{ __('messages.achievements_title') }} <span class="gradient-text">{{ __('messages.achievements_title_accent') }}</span></h2>
      </div>
      <div class="achievements-grid" id="achievements-container"></div>
    </div>
  </section>

  <!-- GitHub Integration Section -->
  <section class="section" id="github" style="background: var(--bg-secondary);">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-badge">{{ __('messages.github_badge') }}</span>
        <h2 class="section-title">{{ __('messages.github_title') }} <span class="gradient-text">{{ __('messages.github_title_accent') }}</span></h2>
      </div>
      <div class="projects-grid" id="github-grid"></div>
    </div>
  </section>

  <!-- Technical Blog Section -->
  <section class="section" id="blog">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-badge">{{ __('messages.blog_badge') }}</span>
        <h2 class="section-title">{{ __('messages.blog_title') }} <span class="gradient-text">{{ __('messages.blog_title_accent') }}</span></h2>
      </div>
      <div class="blog-toolbar reveal">
        <div class="blog-search-box">
          <span class="blog-search-icon">🔍</span>
          <input type="text" id="blog-search-input" class="form-control" placeholder="{{ __('messages.search_articles') }}">
        </div>
      </div>
      <div class="blog-grid" id="blog-grid"></div>
    </div>
  </section>

  <!-- Resume Section -->
  <section class="section" id="resume" style="background: var(--bg-secondary);">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-badge">{{ __('messages.resume_badge') }}</span>
        <h2 class="section-title">{{ __('messages.resume_title') }} <span class="gradient-text">{{ __('messages.resume_title_accent') }}</span></h2>
      </div>
      <div id="resume-container"></div>
    </div>
  </section>

  <!-- Contact Section -->
  <section class="section" id="contact">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-badge">{{ __('messages.contact_badge') }}</span>
        <h2 class="section-title">{{ __('messages.contact_title') }} <span class="gradient-text">{{ __('messages.contact_title_accent') }}</span></h2>
      </div>

      <div class="contact-grid">
        <div class="glass-card reveal">
          <h3 style="font-size: 1.5rem; margin-bottom: 1rem;">{{ __('messages.contact_info') }}</h3>
          <p style="color: var(--text-muted); line-height: 1.6;">
            {{ __('messages.contact_desc') }}
          </p>

          <div class="contact-info-list">
            <div class="contact-info-item">
              <div class="contact-info-icon">✉️</div>
              <div>
                <span style="font-size: 0.85rem; color: var(--text-dim);">{{ __('messages.email_address') }}</span>
                <strong style="display: block; color: var(--text-main);">ahmed.alfaqih.dev@gmail.com</strong>
              </div>
            </div>
            <div class="contact-info-item">
              <div class="contact-info-icon">📞</div>
              <div>
                <span style="font-size: 0.85rem; color: var(--text-dim);">{{ __('messages.phone_number') }}</span>
                <strong style="display: block; color: var(--text-main);">+967 770 000 000</strong>
              </div>
            </div>
            <div class="contact-info-item">
              <div class="contact-info-icon">📍</div>
              <div>
                <span style="font-size: 0.85rem; color: var(--text-dim);">{{ __('messages.location') }}</span>
                <strong style="display: block; color: var(--text-main);">Sana'a, Yemen</strong>
              </div>
            </div>
          </div>
          <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color); display: flex; gap: 1rem;">
            <button class="btn btn-secondary btn-sm" id="copy-email-btn">📋 {{ __('messages.copy_email') }}</button>
            <a href="https://github.com/ahmed-alfaqih" target="_blank" class="btn btn-ghost btn-sm">GitHub ↗</a>
            <a href="https://linkedin.com/in/ahmed-alfaqih" target="_blank" class="btn btn-ghost btn-sm">LinkedIn ↗</a>
          </div>
        </div>

        <div class="glass-card reveal">
          <form id="contact-form">
            <div class="form-group">
              <label class="form-label">{{ __('messages.full_name') }}</label>
              <input type="text" id="contact-name" class="form-control" placeholder="John Doe" required>
              <div class="form-error">Please enter your name.</div>
            </div>

            <div class="form-group">
              <label class="form-label">{{ __('messages.email_address') }}</label>
              <input type="email" id="contact-email" class="form-control" placeholder="john@example.com" required>
              <div class="form-error">Please enter a valid email address.</div>
            </div>

            <div class="form-group">
              <label class="form-label">{{ __('messages.subject') }}</label>
              <input type="text" id="contact-subject" class="form-control" placeholder="Project Inquiry" required>
              <div class="form-error">Please enter a subject line.</div>
            </div>

            <div class="form-group">
              <label class="form-label">{{ __('messages.message') }}</label>
              <textarea id="contact-message" class="form-control" placeholder="Describe your project..." required></textarea>
              <div class="form-error">Message must be at least 10 characters.</div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
              {{ __('messages.send_message') }} →
            </button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <div class="nav-brand" style="margin-bottom: 1rem;">
            <div class="nav-brand-icon">A</div>
            <span>{{ __('messages.nav_brand') }}</span>
          </div>
          <p style="color: var(--text-muted); max-width: 400px; font-size: 0.95rem; line-height: 1.6;">
            Software Developer & Cybersecurity Bachelor's Student. Dedicated to building secure, high-performance web applications.
          </p>
        </div>

        <div>
          <h4 style="color: var(--text-main); font-size: 1.1rem; margin-bottom: 1rem;">Quick Links</h4>
          <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.95rem;">
            <li><a href="#about" style="color: var(--text-muted);">{{ __('messages.nav_about') }}</a></li>
            <li><a href="#projects" style="color: var(--text-muted);">{{ __('messages.nav_projects') }}</a></li>
            <li><a href="#services" style="color: var(--text-muted);">{{ __('messages.nav_services') }}</a></li>
            <li><a href="#blog" style="color: var(--text-muted);">{{ __('messages.nav_blog') }}</a></li>
          </ul>
        </div>

        <div>
          <h4 style="color: var(--text-main); font-size: 1.1rem; margin-bottom: 1rem;">System Control</h4>
          <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.95rem;">
            @auth
              <li><a href="{{ route('dashboard') }}" style="color: var(--primary-light); font-weight: 600;">⚡ {{ __('messages.admin_portal') }}</a></li>
            @endauth
            <li><a href="https://github.com/ahmed-alfaqih" target="_blank" style="color: var(--text-muted);">GitHub Profile</a></li>
            <li><a href="https://linkedin.com/in/ahmed-alfaqih" target="_blank" style="color: var(--text-muted);">LinkedIn Connect</a></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <div>
          © 2026 <strong>Ahmed Mahmoud Ali Al-Faqih</strong>. All rights reserved. Built with clean code & security.
        </div>
        @auth
          <div>
            <a href="{{ route('dashboard') }}" style="color: var(--primary-light);">{{ __('messages.admin_portal') }}</a>
          </div>
        @endauth
      </div>
    </div>
  </footer>

  <div class="modal-overlay" id="project-modal-overlay">
    <div class="modal-container" id="project-modal-content"></div>
  </div>

  <div id="toast-container"></div>
  <button class="back-to-top" id="back-to-top" title="Back to Top">↑</button>

  <script type="module" src="{{ asset('src/js/app.js') }}"></script>
@endsection

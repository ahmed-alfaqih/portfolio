/* ==========================================================================
   PURE PUBLIC PORTFOLIO APPLICATION BOOTSTRAPPER
   (100% Clean Public Code - Zero Admin Hooks or Hotkeys)
   ========================================================================== */

import { store } from './store.js';
import { translations } from './data.js';
import { initTheme } from './theme.js';
import { initTypingEffect, initScrollReveal, initCounterAnimations } from './animations.js';
import { renderProjects } from './components/projects.js';
import { renderBlog } from './components/blog.js';
import { renderGitHub } from './components/github.js';
import { initContactForm } from './components/contact.js';
import { renderResume } from './components/resume.js';
import { showToast } from './toast.js';

document.addEventListener('DOMContentLoaded', () => {
  // Initialize Theme
  initTheme();

  // Initial State Load
  const state = store.getState();
  const currentLocale = state.settings.locale || 'en';

  // Apply Language & Direction
  applyLanguage(currentLocale);

  // Render All Sections
  renderAll(state);

  // Subscribe to state updates
  store.subscribe((newState) => {
    applyLanguage(newState.settings.locale || 'en');
    renderAll(newState);
  });

  // Language Switcher Buttons Listener
  document.querySelectorAll('.lang-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const targetLang = btn.getAttribute('data-lang');
      store.setLocale(targetLang);
      applyLanguage(targetLang);
      showToast(targetLang === 'ar' ? 'تم تغيير اللغة إلى العربية' : 'Switched language to English', 'success');
    });
  });

  // Personal Info Dynamic Elements
  const heroName = document.getElementById('hero-name');
  if (heroName) heroName.textContent = state.personalInfo.name;

  const heroBio = document.getElementById('hero-bio');
  if (heroBio) heroBio.textContent = state.personalInfo.objective;

  const heroImg = document.querySelector('.hero-profile-img');
  if (heroImg && state.personalInfo.avatarUrl) {
    heroImg.src = state.personalInfo.avatarUrl;
  }

  // Navigation Mobile Menu Toggle
  const navToggle = document.getElementById('nav-toggle');
  const navLinks = document.getElementById('nav-links');
  if (navToggle && navLinks) {
    navToggle.addEventListener('click', () => {
      navLinks.classList.toggle('active');
    });

    document.querySelectorAll('.nav-link').forEach(link => {
      link.addEventListener('click', () => navLinks.classList.remove('active'));
    });
  }

  // Active Navigation Link Highlighting on Scroll
  window.addEventListener('scroll', () => {
    const sections = document.querySelectorAll('section[id]');
    const scrollY = window.pageYOffset;

    sections.forEach(current => {
      const sectionHeight = current.offsetHeight;
      const sectionTop = current.offsetTop - 100;
      const sectionId = current.getAttribute('id');
      const navLink = document.querySelector(`.nav-link[href*="${sectionId}"]`);

      if (navLink) {
        if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
          navLink.classList.add('active');
        } else {
          navLink.classList.remove('active');
        }
      }
    });

    // Back to Top Visibility
    const backToTopBtn = document.getElementById('back-to-top');
    if (backToTopBtn) {
      if (window.scrollY > 400) {
        backToTopBtn.classList.add('visible');
      } else {
        backToTopBtn.classList.remove('visible');
      }
    }
  });

  // Back to Top Button Click
  const backToTopBtn = document.getElementById('back-to-top');
  if (backToTopBtn) {
    backToTopBtn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // Copy Email Button Listener
  const copyEmailBtn = document.getElementById('copy-email-btn');
  if (copyEmailBtn) {
    copyEmailBtn.addEventListener('click', () => {
      navigator.clipboard.writeText(state.personalInfo.email);
      showToast(`Copied email (${state.personalInfo.email}) to clipboard!`, 'success');
    });
  }

  // Initialize Contact Form Validation
  initContactForm();

  // Initialize Interactive Project Estimator Calculator
  initProjectEstimator();
});

function applyLanguage(locale) {
  const isRTL = locale === 'ar';
  document.documentElement.setAttribute('lang', locale);
  document.documentElement.setAttribute('dir', isRTL ? 'rtl' : 'ltr');

  let rtlCssLink = document.getElementById('rtl-css-link');
  if (isRTL) {
    if (!rtlCssLink) {
      rtlCssLink = document.createElement('link');
      rtlCssLink.id = 'rtl-css-link';
      rtlCssLink.rel = 'stylesheet';
      rtlCssLink.href = './src/css/rtl.css';
      document.head.appendChild(rtlCssLink);
    }
  } else {
    if (rtlCssLink) {
      rtlCssLink.remove();
    }
  }

  const dict = translations[locale] || translations.en;
  document.querySelectorAll('[data-i18n]').forEach(el => {
    const key = el.getAttribute('data-i18n');
    if (dict[key]) {
      el.textContent = dict[key];
    }
  });

  document.querySelectorAll('.lang-btn').forEach(btn => {
    const lang = btn.getAttribute('data-lang');
    if (lang === locale) {
      btn.classList.add('tag-cyan');
    } else {
      btn.classList.remove('tag-cyan');
    }
  });
}

function renderAll(state) {
  const locale = state.settings.locale || 'en';

  const typingElement = document.getElementById('hero-typing-title');
  if (typingElement && !typingElement.hasAttribute('data-initialized')) {
    typingElement.setAttribute('data-initialized', 'true');
    initTypingEffect(typingElement, state.heroTitles);
  }

  renderSkillsSection(state.skills);
  renderProjectsSection(state.projects);
  renderTimelineSection(state.experience);
  renderCertificatesSection(state.certificates);
  renderBlogSection(state.blogPosts);
  renderServicesSection(state.services);
  renderAchievementsSection(state.achievements);
  renderGitHubSection(state.githubRepos);
  renderResumeSection(state.personalInfo, state.skills, state.experience, state.certificates);

  applyLanguage(locale);
  initScrollReveal();
  initCounterAnimations();
}

function renderSkillsSection(skillsCategoryList) {
  const container = document.getElementById('skills-container');
  if (!container) return;

  container.innerHTML = skillsCategoryList.map(cat => `
    <div class="glass-card reveal">
      <h3 class="skill-category-title">⚡ ${cat.category}</h3>
      <div>
        ${cat.items.map(skill => `
          <div class="skill-item">
            <div class="skill-info">
              <span>${skill.name}</span>
              <span style="color: var(--primary-light); font-family: var(--font-mono);">${skill.level}%</span>
            </div>
            <div class="skill-bar">
              <div class="skill-progress" style="width: ${skill.level}%;"></div>
            </div>
          </div>
        `).join('')}
      </div>
    </div>
  `).join('');
}

function renderProjectsSection(projects) {
  const grid = document.getElementById('projects-grid');
  const filterContainer = document.getElementById('projects-filter-container');
  if (!grid || !filterContainer) return;

  renderProjects(grid, projects, 'All');

  const categories = ['All', 'Laravel/PHP', 'Backend/Python', 'Security'];
  filterContainer.innerHTML = categories.map((cat, idx) => `
    <button class="btn ${idx === 0 ? 'btn-primary' : 'btn-secondary'} btn-sm proj-filter-btn" data-cat="${cat}">
      ${cat}
    </button>
  `).join('');

  filterContainer.querySelectorAll('.proj-filter-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      filterContainer.querySelectorAll('.proj-filter-btn').forEach(b => {
        b.classList.remove('btn-primary');
        b.classList.add('btn-secondary');
      });
      btn.classList.remove('btn-secondary');
      btn.classList.add('btn-primary');
      renderProjects(grid, projects, btn.getAttribute('data-cat'));
    });
  });
}

function renderTimelineSection(experienceList) {
  const container = document.getElementById('timeline-container');
  if (!container) return;

  container.innerHTML = experienceList.map(item => `
    <div class="timeline-item reveal">
      <div class="timeline-dot"></div>
      <div class="glass-card" style="padding: 1.5rem;">
        <span class="timeline-date">${item.period}</span>
        <h3 style="font-size: 1.2rem; margin-bottom: 0.25rem;">${item.title}</h3>
        <span style="color: var(--text-dim); font-size: 0.85rem; font-weight: 600; display: block; margin-bottom: 0.75rem;">${item.organization}</span>
        <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6;">${item.description}</p>
      </div>
    </div>
  `).join('');
}

function renderCertificatesSection(certificatesList) {
  const container = document.getElementById('certificates-container');
  if (!container) return;

  container.innerHTML = certificatesList.map(cert => `
    <div class="glass-card reveal" style="display: flex; flex-direction: column;">
      <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
        <span class="tag tag-${cert.badgeColor || 'cyan'}">${cert.issuer}</span>
        <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600;">${cert.date}</span>
      </div>
      <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem; color: var(--text-main);">${cert.title}</h3>
      <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.6; margin-bottom: 1.25rem; flex-grow: 1;">
        ${cert.description}
      </p>
      <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border-color); padding-top: 0.75rem;">
        <span style="font-family: var(--font-mono); font-size: 0.8rem; color: var(--text-dim);">ID: ${cert.credentialId}</span>
        <span style="font-size: 0.85rem; color: var(--accent-emerald); font-weight: 600;">✓ Verified</span>
      </div>
    </div>
  `).join('');
}

function renderBlogSection(blogPosts) {
  const grid = document.getElementById('blog-grid');
  if (!grid) return;
  renderBlog(grid, blogPosts, '', 'All');
}

function renderServicesSection(servicesList) {
  const container = document.getElementById('services-container');
  if (!container) return;

  container.innerHTML = servicesList.map(serv => `
    <div class="glass-card reveal" style="padding: 2rem;">
      <div class="highlight-icon" style="font-size: 1.6rem; margin-bottom: 1.25rem; width: 56px; height: 56px;">
        ${serv.icon}
      </div>
      <h3 style="font-size: 1.3rem; margin-bottom: 0.75rem;">${serv.title}</h3>
      <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6;">${serv.description}</p>
    </div>
  `).join('');
}

function renderAchievementsSection(achievementsList) {
  const container = document.getElementById('achievements-container');
  if (!container) return;

  container.innerHTML = achievementsList.map(item => `
    <div class="glass-card achievement-card reveal">
      <div class="achievement-number" data-target="${item.number}" data-suffix="${item.suffix}">
        0${item.suffix}
      </div>
      <div class="achievement-label">${item.label}</div>
    </div>
  `).join('');
}

function renderGitHubSection(repos) {
  const container = document.getElementById('github-grid');
  if (!container) return;
  renderGitHub(container, repos);
}

function renderResumeSection(personalInfo, skills, experience, certificates) {
  const container = document.getElementById('resume-container');
  if (!container) return;
  renderResume(container, personalInfo, skills, experience, certificates);
}

function initProjectEstimator() {
  const form = document.getElementById('estimator-form');
  if (!form) return;

  const basePrices = {
    'laravel-erp': { min: 400, max: 800, weeks: '2 - 3 Weeks', name: 'Enterprise ERP / Web System' },
    'rest-api': { min: 250, max: 500, weeks: '1 - 2 Weeks', name: 'REST API & Backend Service' },
    'custom-app': { min: 350, max: 700, weeks: '2 - 3 Weeks', name: 'Custom Software Application' },
    'db-audit': { min: 200, max: 400, weeks: '1 Week', name: 'Database Design & Security Audit' }
  };

  const modulePrices = {
    'auth': { min: 80, max: 150 },
    'multilang': { min: 70, max: 120 },
    'reports': { min: 100, max: 200 },
    'audit': { min: 120, max: 250 }
  };

  function updateEstimate() {
    const selectedType = form.querySelector('input[name="est-type"]:checked')?.value || 'laravel-erp';
    const base = basePrices[selectedType];
    let totalMin = base.min;
    let totalMax = base.max;

    form.querySelectorAll('.est-module:checked').forEach(m => {
      const mod = modulePrices[m.value];
      if (mod) {
        totalMin += mod.min;
        totalMax += mod.max;
      }
    });

    const priceEl = document.getElementById('est-result-price');
    const timeEl = document.getElementById('est-result-time');

    if (priceEl) priceEl.textContent = `Estimated: $${totalMin} - $${totalMax}`;
    if (timeEl) timeEl.textContent = `⏱️ Estimated Timeline: ${base.weeks}`;
  }

  form.addEventListener('change', updateEstimate);

  const applyBtn = document.getElementById('apply-est-btn');
  if (applyBtn) {
    applyBtn.addEventListener('click', () => {
      const selectedType = form.querySelector('input[name="est-type"]:checked')?.value || 'laravel-erp';
      const baseName = basePrices[selectedType].name;
      const priceText = document.getElementById('est-result-price')?.textContent || '';

      const subjInput = document.getElementById('contact-subject');
      const msgInput = document.getElementById('contact-message');

      if (subjInput) subjInput.value = `Order Inquiry: ${baseName}`;
      if (msgInput) msgInput.value = `Hello Ahmed,\n\nI calculated a project estimate for a ${baseName} (${priceText}). I would like to discuss my detailed requirements...`;

      const contactSec = document.getElementById('contact');
      if (contactSec) contactSec.scrollIntoView({ behavior: 'smooth' });
    });
  }

  updateEstimate();
}

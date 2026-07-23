/* ==========================================================================
   PROJECTS SHOWCASE & DETAIL MODAL COMPONENT
   ========================================================================== */

import { showToast } from '../toast.js';

export function renderProjects(container, projects = [], activeCategory = 'All') {
  if (!container) return;

  const filteredProjects = activeCategory === 'All' 
    ? projects 
    : projects.filter(p => p.category === activeCategory || (p.technologies && p.technologies.some(t => t.toLowerCase().includes(activeCategory.toLowerCase()))));

  if (filteredProjects.length === 0) {
    container.innerHTML = `
      <div style="grid-column: 1/-1; text-align: center; padding: 4rem 1rem; color: var(--text-muted);">
        <p style="font-size: 1.2rem;">No projects found in category "${activeCategory}".</p>
      </div>
    `;
    return;
  }

  container.innerHTML = filteredProjects.map(project => `
    <div class="glass-card project-card reveal">
      <div class="project-image-wrapper">
        <img src="${project.image}" alt="${project.name}" class="project-image" loading="lazy">
      </div>
      <div class="project-content">
        <div class="project-tags">
          ${(project.technologies || []).slice(0, 3).map(tech => `<span class="tag">${tech}</span>`).join('')}
        </div>
        <h3 class="project-title">${project.name}</h3>
        <p class="project-description">${project.shortDescription || project.description || ''}</p>
        <div class="project-actions">
          <button class="btn btn-secondary btn-sm open-project-modal-btn" data-project-id="${project.id}">
            View Details & Schemas →
          </button>
          <div style="display: flex; gap: 0.5rem;">
            ${project.githubUrl ? `
              <a href="${project.githubUrl}" target="_blank" class="btn btn-ghost btn-sm" title="View Source on GitHub">
                <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/></svg>
              </a>
            ` : ''}
            ${project.liveDemoUrl ? `
              <a href="${project.liveDemoUrl}" target="_blank" class="btn btn-ghost btn-sm" title="Live Demo">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
              </a>
            ` : ''}
          </div>
        </div>
      </div>
    </div>
  `).join('');

  // Attach event listeners for opening modal
  container.querySelectorAll('.open-project-modal-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const projectId = btn.getAttribute('data-project-id');
      const project = projects.find(p => p.id === projectId);
      if (project) {
        openProjectModal(project);
      }
    });
  });
}

export function openProjectModal(project) {
  const modalOverlay = document.getElementById('project-modal-overlay');
  const modalContainer = document.getElementById('project-modal-content');
  if (!modalOverlay || !modalContainer) return;

  modalContainer.innerHTML = `
    <button class="modal-close" id="close-project-modal">✕</button>
    <div style="margin-bottom: 1.5rem;">
      <span class="tag tag-cyan" style="margin-bottom: 0.5rem;">${project.category || 'Software Project'}</span>
      <h2 style="font-size: 2rem; margin-top: 0.25rem;">${project.name}</h2>
    </div>

    <img src="${project.image}" alt="${project.name}" style="width: 100%; max-height: 380px; object-fit: cover; border-radius: var(--radius-md); margin-bottom: 2rem; border: var(--glass-border);">

    <div class="tabs-header">
      <button class="tab-btn active" data-tab="overview">Overview</button>
      <button class="tab-btn" data-tab="problem">Problem & Solution</button>
      <button class="tab-btn" data-tab="database">Database Design</button>
      <button class="tab-btn" data-tab="architecture">Architecture</button>
    </div>

    <div class="tab-content" id="tab-overview" style="display: block;">
      <h4 style="color: var(--primary-light); margin-bottom: 0.5rem;">Project Overview</h4>
      <p style="color: var(--text-muted); font-size: 1.05rem; line-height: 1.7; margin-bottom: 1.5rem;">
        ${project.overview || project.shortDescription}
      </p>

      <h4 style="color: var(--primary-light); margin-bottom: 0.5rem;">Key Features</h4>
      <ul style="color: var(--text-muted); line-height: 1.8; margin-left: 1.25rem; margin-bottom: 1.5rem;">
        ${(project.keyFeatures || ['Scalable backend architecture', 'Secure API authentication', 'Optimized database queries']).map(f => `<li>${f}</li>`).join('')}
      </ul>

      <h4 style="color: var(--primary-light); margin-bottom: 0.5rem;">Technologies Used</h4>
      <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 1.5rem;">
        ${(project.technologies || []).map(t => `<span class="tag">${t}</span>`).join('')}
      </div>
    </div>

    <div class="tab-content" id="tab-problem" style="display: none;">
      <div style="background: var(--bg-tertiary); padding: 1.5rem; border-radius: var(--radius-md); margin-bottom: 1.5rem; border-left: 4px solid #ef4444;">
        <h4 style="color: #ef4444; margin-bottom: 0.5rem;">Problem Statement</h4>
        <p style="color: var(--text-muted); line-height: 1.6;">${project.problemStatement || 'Enterprise workflows were hindered by unoptimized legacy systems and security bottlenecks.'}</p>
      </div>
      <div style="background: var(--bg-tertiary); padding: 1.5rem; border-radius: var(--radius-md); margin-bottom: 1.5rem; border-left: 4px solid var(--accent-emerald);">
        <h4 style="color: var(--accent-emerald); margin-bottom: 0.5rem;">Engineered Solution</h4>
        <p style="color: var(--text-muted); line-height: 1.6;">${project.solution || 'Implemented clean MVC architecture with strict parameter validation and automated performance caching.'}</p>
      </div>
    </div>

    <div class="tab-content" id="tab-database" style="display: none;">
      <h4 style="color: var(--primary-light); margin-bottom: 0.5rem;">Relational Database Schema</h4>
      <pre style="background: #070b14; color: #60a5fa; padding: 1.25rem; border-radius: var(--radius-md); font-family: var(--font-mono); font-size: 0.85rem; overflow-x: auto; border: 1px solid var(--border-color); margin-bottom: 1.5rem;">
${project.databaseDesign || 'Database schema details configured in production MySQL migrations.'}
      </pre>
    </div>

    <div class="tab-content" id="tab-architecture" style="display: none;">
      <h4 style="color: var(--primary-light); margin-bottom: 0.5rem;">System Architecture</h4>
      <p style="color: var(--text-muted); line-height: 1.7; margin-bottom: 1.5rem;">${project.architecture || 'Layered MVC architecture with strict separation of concerns.'}</p>
      
      <h4 style="color: var(--primary-light); margin-bottom: 0.5rem;">Engineering Challenges & Lessons Learned</h4>
      <p style="color: var(--text-muted); line-height: 1.7;"><strong>Challenge:</strong> ${project.challenges || 'Optimizing execution speed under concurrent request loads.'}</p>
      <p style="color: var(--text-muted); line-height: 1.7; margin-top: 0.5rem;"><strong>Lesson:</strong> ${project.lessonsLearned || 'Leveraging strict database indexing and caching layers eliminates latency bottlenecks.'}</p>
    </div>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color);">
      <button class="btn btn-secondary btn-sm" id="share-project-btn">
        🔗 Share Project
      </button>
      <div style="display: flex; gap: 1rem;">
        ${project.githubUrl ? `<a href="${project.githubUrl}" target="_blank" class="btn btn-secondary">GitHub Repository</a>` : ''}
        ${project.liveDemoUrl ? `<a href="${project.liveDemoUrl}" target="_blank" class="btn btn-primary">Live Demo ↗</a>` : ''}
      </div>
    </div>
  `;

  // Attach tab switching events
  const tabBtns = modalContainer.querySelectorAll('.tab-btn');
  const tabContents = modalContainer.querySelectorAll('.tab-content');
  tabBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const tabName = btn.getAttribute('data-tab');
      tabBtns.forEach(b => b.classList.remove('active'));
      tabContents.forEach(c => c.style.display = 'none');
      btn.classList.add('active');
      modalContainer.querySelector(`#tab-${tabName}`).style.display = 'block';
    });
  });

  // Attach share button
  const shareBtn = modalContainer.querySelector('#share-project-btn');
  if (shareBtn) {
    shareBtn.addEventListener('click', () => {
      navigator.clipboard.writeText(window.location.href);
      showToast('Project link copied to clipboard!', 'success');
    });
  }

  // Attach close button
  const closeBtn = modalContainer.querySelector('#close-project-modal');
  if (closeBtn) {
    closeBtn.addEventListener('click', () => {
      modalOverlay.classList.remove('active');
    });
  }

  modalOverlay.classList.add('active');
}

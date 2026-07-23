/* ==========================================================================
   RESUME VIEW & PRINT PDF HANDLER
   ========================================================================== */

import { showToast } from '../toast.js';

export function renderResume(container, personalInfo, skills = [], experience = [], certificates = []) {
  if (!container) return;

  container.innerHTML = `
    <div class="glass-card" style="padding: 2.5rem; max-width: 900px; margin: 0 auto; background: var(--bg-secondary);">
      <div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid var(--border-color); padding-bottom: 1.5rem; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <div>
          <h2 style="font-size: 2.2rem; color: var(--text-main); margin-bottom: 0.25rem;">${personalInfo.name}</h2>
          <p style="font-size: 1.1rem; color: var(--primary-light); font-weight: 600;">${personalInfo.title} • ${personalInfo.academic}</p>
        </div>
        <button class="btn btn-primary" id="download-cv-btn">
          📥 Download PDF CV
        </button>
      </div>

      <div style="margin-bottom: 2rem;">
        <h3 style="color: var(--primary-light); font-size: 1.2rem; margin-bottom: 0.75rem;">Professional Summary</h3>
        <p style="color: var(--text-muted); line-height: 1.7;">${personalInfo.bio}</p>
      </div>

      <div style="margin-bottom: 2rem;">
        <h3 style="color: var(--primary-light); font-size: 1.2rem; margin-bottom: 0.75rem;">Technical Core Competencies</h3>
        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
          ${skills.flatMap(cat => cat.items).map(s => `<span class="tag">${s.name}</span>`).join('')}
        </div>
      </div>

      <div style="margin-bottom: 2rem;">
        <h3 style="color: var(--primary-light); font-size: 1.2rem; margin-bottom: 1rem;">Professional & Academic Timeline</h3>
        <div style="display: flex; flex-direction: column; gap: 1.25rem;">
          ${experience.map(exp => `
            <div style="border-left: 3px solid var(--primary); padding-left: 1rem;">
              <div style="display: flex; justify-content: space-between;">
                <strong style="color: var(--text-main); font-size: 1.05rem;">${exp.title}</strong>
                <span style="color: var(--primary-light); font-size: 0.85rem; font-weight: 600;">${exp.period}</span>
              </div>
              <p style="color: var(--text-dim); font-size: 0.9rem;">${exp.organization}</p>
              <p style="color: var(--text-muted); font-size: 0.95rem; margin-top: 0.35rem;">${exp.description}</p>
            </div>
          `).join('')}
        </div>
      </div>

      <div>
        <h3 style="color: var(--primary-light); font-size: 1.2rem; margin-bottom: 1rem;">Certifications</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1rem;">
          ${certificates.map(cert => `
            <div style="background: var(--bg-tertiary); padding: 1rem; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
              <strong style="color: var(--text-main); display: block;">${cert.title}</strong>
              <span style="font-size: 0.85rem; color: var(--text-muted);">${cert.issuer} (${cert.date})</span>
            </div>
          `).join('')}
        </div>
      </div>
    </div>
  `;

  const downloadBtn = container.querySelector('#download-cv-btn');
  if (downloadBtn) {
    downloadBtn.addEventListener('click', () => {
      showToast('Opening print dialog to save CV as PDF...', 'info');
      window.print();
    });
  }
}

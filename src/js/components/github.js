/* ==========================================================================
   GITHUB REPOSITORIES & PROFILE INTEGRATION COMPONENT
   ========================================================================== */

export function renderGitHub(container, repos = []) {
  if (!container) return;

  const langColors = {
    PHP: '#4F5D95',
    Python: '#3572A5',
    'C++': '#f34b7d',
    JavaScript: '#f1e05a',
    HTML: '#e34c26'
  };

  container.innerHTML = repos.map(repo => `
    <div class="glass-card reveal" style="padding: 1.5rem; display: flex; flex-direction: column;">
      <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.75rem;">
        <h4 style="font-size: 1.15rem;">
          <a href="${repo.url}" target="_blank" style="color: var(--primary-light); text-decoration: none;">
            📦 ${repo.name}
          </a>
        </h4>
        <span class="tag tag-cyan" style="font-size: 0.75rem;">Public</span>
      </div>
      <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.25rem; flex-grow: 1;">
        ${repo.description}
      </p>
      <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.85rem; color: var(--text-muted);">
        <div style="display: flex; align-items: center; gap: 0.5rem;">
          <span style="width: 10px; height: 10px; border-radius: 50%; background-color: ${langColors[repo.language] || '#3b82f6'}; display: inline-block;"></span>
          <span>${repo.language}</span>
        </div>
        <div style="display: flex; gap: 1rem;">
          <span>⭐ ${repo.stars}</span>
          <span>🍴 ${repo.forks}</span>
        </div>
      </div>
    </div>
  `).join('');
}

/* ==========================================================================
   TECHNICAL BLOG COMPONENT WITH SEARCH & READER MODAL
   ========================================================================== */

export function renderBlog(container, posts = [], searchQuery = '', activeCategory = 'All') {
  if (!container) return;

  let filtered = posts;

  if (activeCategory !== 'All') {
    filtered = filtered.filter(p => p.category === activeCategory || (p.tags && p.tags.includes(activeCategory)));
  }

  if (searchQuery.trim() !== '') {
    const q = searchQuery.toLowerCase();
    filtered = filtered.filter(p => 
      p.title.toLowerCase().includes(q) || 
      p.summary.toLowerCase().includes(q) || 
      (p.tags && p.tags.some(t => t.toLowerCase().includes(q)))
    );
  }

  if (filtered.length === 0) {
    container.innerHTML = `
      <div style="grid-column: 1/-1; text-align: center; padding: 4rem 1rem; color: var(--text-muted);">
        <p style="font-size: 1.2rem;">No blog articles found matching your query.</p>
      </div>
    `;
    return;
  }

  container.innerHTML = filtered.map(post => `
    <div class="glass-card blog-card reveal" style="display:flex; flex-direction:column;">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <span class="tag tag-cyan">${post.category || 'Article'}</span>
        <span style="font-size: 0.85rem; color: var(--text-muted);">${post.readTime || '5 min read'}</span>
      </div>
      <h3 style="font-size: 1.3rem; margin-bottom: 0.75rem; line-height: 1.3;">${post.title}</h3>
      <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; margin-bottom: 1.5rem; flex-grow: 1;">
        ${post.summary}
      </p>
      <div style="display: flex; justify-content: space-between; align-items: center; margin-top: auto; padding-top: 1rem; border-top: 1px solid var(--border-color);">
        <span style="font-size: 0.85rem; color: var(--text-dim);">${post.date}</span>
        <button class="btn btn-ghost btn-sm read-article-btn" data-post-id="${post.id}" style="color: var(--primary-light);">
          Read Article →
        </button>
      </div>
    </div>
  `).join('');

  container.querySelectorAll('.read-article-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const postId = btn.getAttribute('data-post-id');
      const post = posts.find(p => p.id === postId);
      if (post) {
        openBlogModal(post);
      }
    });
  });
}

export function openBlogModal(post) {
  const modalOverlay = document.getElementById('project-modal-overlay');
  const modalContainer = document.getElementById('project-modal-content');
  if (!modalOverlay || !modalContainer) return;

  // Simple markdown to HTML parser for blog content
  const formattedContent = (post.content || '')
    .replace(/### (.*)/g, '<h3 style="color: var(--primary-light); margin-top: 1.5rem; margin-bottom: 0.75rem;">$1</h3>')
    .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
    .replace(/```(php|sql|bash|python|cpp)?\n([\s\S]*?)```/g, '<pre style="background: #070b14; color: #60a5fa; padding: 1rem; border-radius: 8px; overflow-x: auto; font-family: var(--font-mono); font-size: 0.85rem; margin: 1rem 0;"><code>$2</code></pre>')
    .replace(/`([^`]+)`/g, '<code style="background: var(--primary-subtle); color: var(--primary-light); padding: 0.2rem 0.4rem; border-radius: 4px; font-family: var(--font-mono); font-size: 0.85rem;">$1</code>')
    .replace(/\n\n/g, '<p style="margin-bottom: 1rem; color: var(--text-muted); line-height: 1.7;"></p>');

  modalContainer.innerHTML = `
    <button class="modal-close" id="close-blog-modal">✕</button>
    <div style="margin-bottom: 2rem;">
      <div style="display: flex; gap: 0.75rem; align-items: center; margin-bottom: 0.75rem;">
        <span class="tag tag-cyan">${post.category}</span>
        <span style="font-size: 0.85rem; color: var(--text-muted);">${post.date} • ${post.readTime}</span>
      </div>
      <h1 style="font-size: 2.2rem; line-height: 1.25;">${post.title}</h1>
    </div>

    <div class="blog-post-body" style="font-size: 1.05rem; line-height: 1.8; border-top: 1px solid var(--border-color); padding-top: 1.5rem;">
      ${formattedContent}
    </div>

    <div style="margin-top: 2.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color); display: flex; gap: 0.5rem; flex-wrap: wrap;">
      ${(post.tags || []).map(tag => `<span class="tag">#${tag}</span>`).join('')}
    </div>
  `;

  const closeBtn = modalContainer.querySelector('#close-blog-modal');
  if (closeBtn) {
    closeBtn.addEventListener('click', () => {
      modalOverlay.classList.remove('active');
    });
  }

  modalOverlay.classList.add('active');
}

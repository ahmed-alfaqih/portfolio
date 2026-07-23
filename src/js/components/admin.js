/* ==========================================================================
   PROTECTED ADMIN LOGIN MODAL & AUTHENTICATION HANDLER
   ========================================================================== */

import { showToast } from '../toast.js';

export function showAdminLoginModal() {
  let modalOverlay = document.getElementById('project-modal-overlay');
  let modalContainer = document.getElementById('project-modal-content');

  if (!modalOverlay || !modalContainer) return;

  modalContainer.innerHTML = `
    <button class="modal-close" id="close-admin-modal">✕</button>
    <div style="text-align: center; max-width: 420px; margin: 1.5rem auto;">
      <div class="nav-brand-icon" style="width: 54px; height: 54px; font-size: 1.5rem; margin: 0 auto 1.5rem auto;">⚡</div>
      <h2 style="font-size: 1.8rem; margin-bottom: 0.5rem;">Secret Admin Authentication</h2>
      <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 2rem;">Enter your administrator username and password to open the Control Panel.</p>

      <form id="admin-login-modal-form">
        <div class="form-group" style="text-align: left;">
          <label class="form-label">Username / Email</label>
          <input type="text" id="modal-admin-user" class="form-control" value="admin" required autofocus>
        </div>
        <div class="form-group" style="text-align: left;">
          <label class="form-label">Password</label>
          <input type="password" id="modal-admin-pass" class="form-control" value="password123" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 0.5rem;">
          Authenticate & Access Control Panel →
        </button>
      </form>
    </div>
  `;

  modalContainer.querySelector('#close-admin-modal').onclick = () => {
    modalOverlay.classList.remove('active');
  };

  modalContainer.querySelector('#admin-login-modal-form').onsubmit = (e) => {
    e.preventDefault();
    const user = modalContainer.querySelector('#modal-admin-user').value.trim();
    const pass = modalContainer.querySelector('#modal-admin-pass').value.trim();

    if (user === 'admin' && pass === 'password123') {
      showToast('Authenticated as Administrator!', 'success');
      modalOverlay.classList.remove('active');
      setTimeout(() => {
        window.location.href = './admin.html?key=ahmed770';
      }, 600);
    } else {
      showToast('Invalid credentials provided.', 'error');
    }
  };

  modalOverlay.classList.add('active');
}

export function initAdminPortal() {
  // Handled via single Ctrl+Shift+A hotkey
}

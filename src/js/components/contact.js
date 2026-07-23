/* ==========================================================================
   CONTACT FORM & INPUT VALIDATION COMPONENT
   ========================================================================== */

import { store } from '../store.js';
import { showToast } from '../toast.js';

let lastSubmissionTime = 0;

export function initContactForm() {
  const form = document.getElementById('contact-form');
  if (!form) return;

  const nameInput = document.getElementById('contact-name');
  const emailInput = document.getElementById('contact-email');
  const subjectInput = document.getElementById('contact-subject');
  const messageInput = document.getElementById('contact-message');

  form.addEventListener('submit', (e) => {
    e.preventDefault();

    // Anti-Spam Rate Limiting Simulation (Max 1 submission every 15 seconds)
    const now = Date.now();
    if (now - lastSubmissionTime < 15000) {
      const waitSec = Math.ceil((15000 - (now - lastSubmissionTime)) / 1000);
      showToast(`Rate limit active. Please wait ${waitSec}s before sending another message.`, 'error');
      return;
    }

    // Reset validation errors
    document.querySelectorAll('.form-group').forEach(group => group.classList.remove('has-error'));

    let isValid = true;

    // Validate Name
    if (!nameInput.value.trim() || nameInput.value.trim().length < 2) {
      showError(nameInput, 'Please enter a valid name (at least 2 characters).');
      isValid = false;
    }

    // Validate Email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailInput.value.trim() || !emailRegex.test(emailInput.value.trim())) {
      showError(emailInput, 'Please enter a valid email address.');
      isValid = false;
    }

    // Validate Subject
    if (!subjectInput.value.trim()) {
      showError(subjectInput, 'Please enter a subject line.');
      isValid = false;
    }

    // Validate Message
    if (!messageInput.value.trim() || messageInput.value.trim().length < 10) {
      showError(messageInput, 'Message must be at least 10 characters long.');
      isValid = false;
    }

    if (!isValid) return;

    // XSS Sanitization helper
    const sanitize = (str) => str.replace(/</g, "&lt;").replace(/>/g, "&gt;");

    const messageData = {
      name: sanitize(nameInput.value.trim()),
      email: sanitize(emailInput.value.trim()),
      subject: sanitize(subjectInput.value.trim()),
      message: sanitize(messageInput.value.trim())
    };

    // Save message to state store (simulating MySQL database persist)
    store.addMessage(messageData);
    lastSubmissionTime = Date.now();

    showToast('Message sent successfully! Ahmed will get back to you soon.', 'success');
    form.reset();
  });
}

function showError(inputElement, errorMessage) {
  const group = inputElement.closest('.form-group');
  if (group) {
    group.classList.add('has-error');
    const errorText = group.querySelector('.form-error');
    if (errorText) {
      errorText.textContent = errorMessage;
    }
  }
}

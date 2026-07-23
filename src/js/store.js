/* ==========================================================================
   REACTIVE STATE STORE & LOCALSTORAGE PERSISTENCE WITH LOCALIZATION
   ========================================================================== */

import { initialData } from './data.js';

const STORAGE_KEY = 'ahmed_portfolio_data_v1';

class Store {
  constructor() {
    this.listeners = [];
    this.state = this.loadState();
  }

  loadState() {
    try {
      const saved = localStorage.getItem(STORAGE_KEY);
      if (saved) {
        return JSON.parse(saved);
      }
    } catch (e) {
      console.warn('Failed to load stored portfolio state, using initialData', e);
    }
    return JSON.parse(JSON.stringify(initialData));
  }

  saveState() {
    try {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(this.state));
      this.notify();
    } catch (e) {
      console.error('Failed to save state to localStorage', e);
    }
  }

  subscribe(listener) {
    this.listeners.push(listener);
    return () => {
      this.listeners = this.listeners.filter(l => l !== listener);
    };
  }

  notify() {
    this.listeners.forEach(listener => listener(this.state));
  }

  getState() {
    return this.state;
  }

  setLocale(locale) {
    if (['en', 'ar'].includes(locale)) {
      this.state.settings.locale = locale;
      this.saveState();
    }
  }

  updateAdminCredentials(newUsername, newPassword) {
    if (!this.state.adminCredentials) {
      this.state.adminCredentials = { username: 'admin', password: 'password123' };
    }
    if (newUsername) this.state.adminCredentials.username = newUsername;
    if (newPassword) this.state.adminCredentials.password = newPassword;
    this.saveState();
  }

  // --- CRUD METHODS ---
  addSkill(skill) {
    if (!this.state.skills) this.state.skills = [];
    const cat = this.state.skills.find(c => c.category === skill.category);
    if (cat) {
      cat.items.push({ name: skill.name, level: parseInt(skill.level), icon: 'ph-code-icon' });
    } else {
      this.state.skills.push({
        category: skill.category,
        items: [{ name: skill.name, level: parseInt(skill.level), icon: 'ph-code-icon' }]
      });
    }
    this.saveState();
  }

  deleteSkill(categoryName, skillName) {
    const cat = this.state.skills.find(c => c.category === categoryName);
    if (cat) {
      cat.items = cat.items.filter(s => s.name !== skillName);
      this.saveState();
    }
  }

  addExperience(exp) {
    if (!this.state.experience) this.state.experience = [];
    this.state.experience.unshift(exp);
    this.saveState();
  }

  deleteExperience(index) {
    if (this.state.experience) {
      this.state.experience.splice(index, 1);
      this.saveState();
    }
  }

  addService(service) {
    if (!this.state.services) this.state.services = [];
    service.id = 'serv-' + Date.now();
    this.state.services.push(service);
    this.saveState();
  }

  deleteService(id) {
    if (this.state.services) {
      this.state.services = this.state.services.filter(s => s.id !== id);
      this.saveState();
    }
  }
  addProject(project) {
    project.id = 'proj-' + Date.now();
    this.state.projects.unshift(project);
    this.saveState();
  }

  deleteProject(id) {
    this.state.projects = this.state.projects.filter(p => p.id !== id);
    this.saveState();
  }

  addBlogPost(post) {
    post.id = 'post-' + Date.now();
    post.date = new Date().toISOString().split('T')[0];
    this.state.blogPosts.unshift(post);
    this.saveState();
  }

  deleteBlogPost(id) {
    this.state.blogPosts = this.state.blogPosts.filter(p => p.id !== id);
    this.saveState();
  }

  addMessage(msg) {
    msg.id = 'msg-' + Date.now();
    msg.date = new Date().toLocaleString();
    msg.read = false;
    this.state.messages.unshift(msg);
    this.saveState();
  }

  deleteMessage(id) {
    this.state.messages = this.state.messages.filter(m => m.id !== id);
    this.saveState();
  }

  resetToDefault() {
    this.state = JSON.parse(JSON.stringify(initialData));
    this.saveState();
  }
}

export const store = new Store();

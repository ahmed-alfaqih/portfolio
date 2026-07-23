@extends('layouts.app')

@section('title', __('messages.admin_dashboard') . ' | ' . config('app.name'))

@section('content')
<div style="min-height: 100vh; padding: 2rem 0;">
  <div class="container">
    <!-- Admin Top Navbar -->
    <div class="glass-card" style="display: flex; justify-content: space-between; align-items: center; padding: 1.25rem 2rem; margin-bottom: 2.5rem; background: var(--bg-secondary);">
      <div style="display: flex; align-items: center; gap: 1rem;">
        <a href="{{ route('home') }}" class="nav-brand">
          <div class="nav-brand-icon">A</div>
          <span>{{ __('messages.nav_brand') }}</span>
        </a>
        <span class="tag tag-emerald">● {{ __('messages.system_online') }}</span>
      </div>

      <div style="display: flex; align-items: center; gap: 1rem;">
        <!-- Language Switcher -->
        <div style="display: flex; gap: 0.5rem;">
          <a href="{{ route('lang.switch', 'en') }}" class="tag {{ app()->getLocale() == 'en' ? 'tag-cyan' : '' }}" style="text-decoration: none;">EN</a>
          <a href="{{ route('lang.switch', 'ar') }}" class="tag {{ app()->getLocale() == 'ar' ? 'tag-cyan' : '' }}" style="text-decoration: none;">عربي</a>
        </div>

        <a href="{{ route('home') }}" class="btn btn-secondary btn-sm" target="_blank">View Site ↗</a>

        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
          @csrf
          <button type="submit" class="btn btn-secondary btn-sm" style="color: #ef4444;">
            {{ __('messages.logout') }} 🚪
          </button>
        </form>
      </div>
    </div>

    <!-- Admin Welcome Header -->
    <div style="margin-bottom: 2rem;">
      <h1 style="font-size: 2.2rem; margin-bottom: 0.5rem;">{{ __('messages.admin_dashboard') }}</h1>
      <p style="color: var(--text-muted);">Welcome back, <strong>Ahmed Mahmoud Ali Al-Faqih</strong>. Manage your projects, content, and security settings.</p>
    </div>

    <!-- Dashboard Metrics Row -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
      <div class="glass-card" style="padding: 1.5rem; text-align: center;">
        <div style="font-size: 2.5rem; font-weight: 800; color: var(--primary-light);">{{ $projectsCount ?? 3 }}</div>
        <div style="color: var(--text-muted); font-size: 0.9rem; font-weight: 600;">Total Projects</div>
      </div>
      <div class="glass-card" style="padding: 1.5rem; text-align: center;">
        <div style="font-size: 2.5rem; font-weight: 800; color: var(--accent-cyan);">{{ $blogPostsCount ?? 3 }}</div>
        <div style="color: var(--text-muted); font-size: 0.9rem; font-weight: 600;">Published Articles</div>
      </div>
      <div class="glass-card" style="padding: 1.5rem; text-align: center;">
        <div style="font-size: 2.5rem; font-weight: 800; color: var(--accent-emerald);">{{ $certificatesCount ?? 2 }}</div>
        <div style="color: var(--text-muted); font-size: 0.9rem; font-weight: 600;">Certificates</div>
      </div>
      <div class="glass-card" style="padding: 1.5rem; text-align: center;">
        <div style="font-size: 2.5rem; font-weight: 800; color: #f59e0b;">{{ $unreadMessagesCount ?? 1 }}</div>
        <div style="color: var(--text-muted); font-size: 0.9rem; font-weight: 600;">Inbox Messages</div>
      </div>
    </div>

    <!-- Main Admin Content Area -->
    <div class="glass-card" style="padding: 2.5rem; background: var(--bg-secondary);">
      <div class="tabs-header">
        <button class="tab-btn active" data-atab="projects">Projects CMS</button>
        <button class="tab-btn" data-atab="blog">Technical Blog CMS</button>
        <button class="tab-btn" data-atab="messages">Inbox Messages</button>
        <button class="tab-btn" data-atab="profile">Profile & Password</button>
      </div>

      <!-- Tab: Projects -->
      <div class="admin-tab-content" id="atab-projects" style="display: block;">
        <h3 style="margin-bottom: 1.25rem; color: var(--primary-light);">Add New Portfolio Project</h3>
        <form method="POST" action="/admin/projects" style="background: var(--bg-tertiary); padding: 1.75rem; border-radius: var(--radius-md); margin-bottom: 2.5rem;">
          @csrf
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
            <div class="form-group">
              <label class="form-label">Project Name</label>
              <input type="text" name="name" class="form-control" placeholder="e.g. Microservice Router" required>
            </div>
            <div class="form-group">
              <label class="form-label">Category</label>
              <input type="text" name="category" class="form-control" placeholder="Laravel/PHP or Security" required>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Short Description</label>
            <input type="text" name="short_description" class="form-control" placeholder="Brief summary for project card" required>
          </div>
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
            <div class="form-group">
              <label class="form-label">GitHub Repository URL</label>
              <input type="url" name="github_url" class="form-control" placeholder="https://github.com/..." >
            </div>
            <div class="form-group">
              <label class="form-label">Live Demo URL</label>
              <input type="url" name="live_demo_url" class="form-control" placeholder="https://demo.ahmedalfaqih.dev" >
            </div>
          </div>
          <button type="submit" class="btn btn-primary">+ Publish New Project</button>
        </form>
      </div>

      <!-- Tab: Profile & Security Settings -->
      <div class="admin-tab-content" id="atab-profile" style="display: none;">
        <h3 style="margin-bottom: 1.25rem; color: var(--primary-light);">Profile & Security Settings</h3>
        <form method="POST" action="#" style="background: var(--bg-tertiary); padding: 1.75rem; border-radius: var(--radius-md);">
          @csrf
          <div class="form-group">
            <label class="form-label">Administrator Name</label>
            <input type="text" name="name" class="form-control" value="Ahmed Mahmoud Ali Al-Faqih" required>
          </div>
          <div class="form-group">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" value="ahmed.alfaqih.dev@gmail.com" required>
          </div>
          <div style="border-top: 1px solid var(--border-color); margin: 1.5rem 0; padding-top: 1.5rem;">
            <h4 style="margin-bottom: 1rem; color: var(--text-main);">Change Password</h4>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
              <div class="form-group">
                <label class="form-label">New Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••">
              </div>
              <div class="form-group">
                <label class="form-label">Confirm New Password</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••">
              </div>
            </div>
          </div>
          <button type="submit" class="btn btn-primary">Update Profile Settings</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.admin-tab-content');
    tabBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        const tabName = btn.getAttribute('data-atab');
        tabBtns.forEach(b => b.classList.remove('active'));
        tabContents.forEach(c => c.style.display = 'none');
        btn.classList.add('active');
        const target = document.getElementById(`atab-${tabName}`);
        if (target) target.style.display = 'block';
      });
    });
  });
</script>
@endsection

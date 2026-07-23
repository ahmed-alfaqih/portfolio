@extends('layouts.app')

@section('title', __('messages.login_title') . ' | ' . config('app.name'))

@section('content')
<div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem;">
  <div class="glass-card" style="max-width: 440px; width: 100%; padding: 2.5rem; background: var(--bg-secondary);">
    <div style="text-align: center; margin-bottom: 2rem;">
      <a href="{{ route('home') }}" class="nav-brand" style="justify-content: center; margin-bottom: 1rem;">
        <div class="nav-brand-icon" style="width: 48px; height: 48px; font-size: 1.25rem;">A</div>
      </a>
      <h2 style="font-size: 1.8rem; margin-bottom: 0.5rem;">{{ __('messages.login_title') }}</h2>
      <p style="color: var(--text-muted); font-size: 0.95rem;">{{ __('messages.login_subtitle') }}</p>
    </div>

    @if ($errors->any())
      <div style="background: rgba(239, 68, 68, 0.15); border: 1px solid #ef4444; color: #fca5a5; padding: 0.75rem 1rem; border-radius: 8px; font-size: 0.9rem; margin-bottom: 1.5rem;">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf
      <div class="form-group">
        <label class="form-label">{{ __('messages.username_email') }}</label>
        <input type="text" name="email" class="form-control" value="admin" required autofocus>
      </div>

      <div class="form-group">
        <label class="form-label">{{ __('messages.password') }}</label>
        <input type="password" name="password" class="form-control" value="password123" required>
      </div>

      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; font-size: 0.85rem;">
        <label style="display: flex; align-items: center; gap: 0.5rem; color: var(--text-muted); cursor: pointer;">
          <input type="checkbox" name="remember" checked style="accent-color: var(--primary);"> {{ __('messages.remember_me') }}
        </label>
        <a href="{{ route('password.request') }}" style="color: var(--primary-light);">{{ __('messages.forgot_password') }}</a>
      </div>

      <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
        {{ __('messages.login_btn') }} →
      </button>
    </form>

    <div style="text-align: center; margin-top: 2rem; border-top: 1px solid var(--border-color); padding-top: 1.25rem;">
      <a href="{{ route('home') }}" style="color: var(--text-muted); font-size: 0.9rem;">← Back to Main Portfolio</a>
    </div>
  </div>
</div>
@endsection

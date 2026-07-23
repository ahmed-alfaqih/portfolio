@extends('layouts.app')

@section('title', 'Reset Password | ' . config('app.name'))

@section('content')
<div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem;">
  <div class="glass-card" style="max-width: 440px; width: 100%; padding: 2.5rem; background: var(--bg-secondary);">
    <div style="text-align: center; margin-bottom: 2rem;">
      <h2 style="font-size: 1.8rem; margin-bottom: 0.5rem;">Reset Password</h2>
      <p style="color: var(--text-muted); font-size: 0.95rem;">Enter your email to receive a password reset link.</p>
    </div>

    <form method="POST" action="#">
      @csrf
      <div class="form-group">
        <label class="form-label">Email Address</label>
        <input type="email" name="email" class="form-control" placeholder="ahmed.alfaqih.dev@gmail.com" required>
      </div>

      <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
        Send Reset Link →
      </button>
    </form>

    <div style="text-align: center; margin-top: 2rem; border-top: 1px solid var(--border-color); padding-top: 1.25rem;">
      <a href="{{ route('login') }}" style="color: var(--text-muted); font-size: 0.9rem;">← Return to Login</a>
    </div>
  </div>
</div>
@endsection

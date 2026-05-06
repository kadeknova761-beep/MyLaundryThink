@extends('layouts.app')
@section('title','Daftar Akun')
@section('content')
<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;padding:6rem 1rem 2rem;background:linear-gradient(135deg,#f0f7ff,#fff,#f0fdf4)">
  <div style="width:100%;max-width:440px">
    <div style="text-align:center;margin-bottom:2rem">
      <div style="width:64px;height:64px;background:var(--primary);border-radius:18px;display:flex;align-items:center;justify-content:center;font-size:1.75rem;color:#fff;margin:0 auto 1rem">
        <i class="fas fa-user-plus"></i>
      </div>
      <h1 style="font-size:1.75rem;font-weight:800;color:var(--dark)">Buat Akun Baru</h1>
      <p style="color:var(--muted);margin-top:.375rem">Daftar gratis dan mulai laundry dengan mudah</p>
    </div>
    <div class="card">
      <div class="card-body" style="padding:2rem">
        @if($errors->any())
          <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
          </div>
        @endif
        <form method="POST" action="{{ route('register') }}">
          @csrf
          <div class="form-group">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" placeholder="John Doe" value="{{ old('name') }}" required autofocus>
          </div>
          <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" placeholder="email@contoh.com" value="{{ old('email') }}" required>
            @error('email')<div class="form-error"><i class="fas fa-exclamation-circle"></i>{{ $message }}</div>@enderror
          </div>
          <div class="form-group">
            <label class="form-label">No. WhatsApp</label>
            <div style="position:relative">
              <span style="position:absolute;left:1rem;top:50%;transform:translateY(-50%);font-size:.875rem;color:var(--muted);font-weight:500">+62</span>
              <input type="tel" name="phone" class="form-control {{ $errors->has('phone') ? 'is-invalid' : '' }}" placeholder="8123456789" value="{{ old('phone') }}" required style="padding-left:3rem">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
          </div>
          <div class="form-group">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
          </div>
          <div style="background:var(--bg);border-radius:var(--radius);padding:.875rem 1rem;margin-bottom:1.5rem;font-size:.8rem;color:var(--muted)">
            <i class="fas fa-shield-alt" style="color:var(--success);margin-right:.375rem"></i>
            Data Anda aman dan tidak akan dibagikan kepada pihak ketiga.
          </div>
          <button type="submit" class="btn btn-primary w-full btn-lg" style="font-size:1rem">
            <i class="fas fa-user-plus"></i> Daftar Sekarang
          </button>
        </form>
        <div class="separator"></div>
        <p style="text-align:center;font-size:.875rem;color:var(--muted)">
          Sudah punya akun? <a href="{{ route('login') }}" style="color:var(--primary);font-weight:600">Masuk di sini</a>
        </p>
      </div>
    </div>
  </div>
</div>
@endsection

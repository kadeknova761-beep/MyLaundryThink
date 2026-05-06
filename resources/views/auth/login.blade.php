{{-- resources/views/auth/login.blade.php --}}
@extends('layouts.app')
@section('title','Login')
@section('content')
<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;padding:6rem 1rem 2rem;background:linear-gradient(135deg,#f0f7ff,#fff,#f0fdf4)">
  <div style="width:100%;max-width:420px">
    <div style="text-align:center;margin-bottom:2rem">
      <div style="width:64px;height:64px;background:var(--primary);border-radius:18px;display:flex;align-items:center;justify-content:center;font-size:1.75rem;color:#fff;margin:0 auto 1rem">
        <i class="fas fa-tshirt"></i>
      </div>
      <h1 style="font-size:1.75rem;font-weight:800;color:var(--dark)">Selamat Datang!</h1>
      <p style="color:var(--muted);margin-top:.375rem">Masuk ke akun MyLaundryThink Anda</p>
    </div>
    <div class="card">
      <div class="card-body" style="padding:2rem">
        @if($errors->any())
          <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <div>
              @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
          </div>
        @endif
        <form method="POST" action="{{ route('login') }}" id="loginForm">
          @csrf
          <div class="form-group">
            <label class="form-label"><i class="fas fa-envelope" style="color:var(--muted);margin-right:.375rem"></i>Email</label>
            <input type="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" placeholder="email@contoh.com" value="{{ old('email') }}" required autofocus>
          </div>
          <div class="form-group">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.5rem">
              <label class="form-label" style="margin:0"><i class="fas fa-lock" style="color:var(--muted);margin-right:.375rem"></i>Password</label>
            </div>
            <div style="position:relative">
              <input type="password" name="password" id="pwd" class="form-control" placeholder="••••••••" required style="padding-right:3rem">
              <button type="button" onclick="togglePwd()" style="position:absolute;right:.875rem;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--muted);cursor:pointer;font-size:.9rem">
                <i class="fas fa-eye" id="pwdIcon"></i>
              </button>
            </div>
          </div>
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem">
            <label style="display:flex;align-items:center;gap:.5rem;font-size:.875rem;cursor:pointer">
              <input type="checkbox" name="remember" style="width:16px;height:16px;accent-color:var(--primary)"> Ingat saya
            </label>
          </div>
          <button type="submit" class="btn btn-primary w-full btn-lg" style="font-size:1rem">
            <i class="fas fa-sign-in-alt"></i> Masuk
          </button>
        </form>
        <div class="separator"></div>
        <p style="text-align:center;font-size:.875rem;color:var(--muted)">
          Belum punya akun? <a href="{{ route('register') }}" style="color:var(--primary);font-weight:600">Daftar sekarang</a>
        </p>
        <div class="separator" style="margin:1rem 0"></div>
        <div style="background:var(--bg);border-radius:var(--radius);padding:1rem;font-size:.8rem;color:var(--muted)">
          <div style="font-weight:700;color:var(--dark);margin-bottom:.5rem"><i class="fas fa-info-circle" style="color:var(--primary)"></i> Demo Akun</div>
          <div>Owner: owner@mylaundry.com</div>
          <div>Staff: budi@mylaundry.com</div>
          <div>Customer: rina@example.com</div>
          <div style="margin-top:.375rem;font-style:italic">Password semua: <strong>password</strong></div>
        </div>
      </div>
    </div>
    <p style="text-align:center;margin-top:1.5rem;font-size:.875rem;color:var(--muted)">
      <a href="{{ route('home') }}" style="color:var(--primary)"><i class="fas fa-arrow-left"></i> Kembali ke beranda</a>
    </p>
  </div>
</div>
<script>
function togglePwd(){const p=document.getElementById('pwd'),i=document.getElementById('pwdIcon');p.type=p.type==='password'?'text':'password';i.className=p.type==='password'?'fas fa-eye':'fas fa-eye-slash'}
</script>
@endsection

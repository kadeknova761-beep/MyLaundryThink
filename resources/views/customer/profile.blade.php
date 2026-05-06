{{-- resources/views/customer/profile.blade.php --}}
@extends('layouts.app')
@section('title','Profil Saya')
@section('content')
<div style="min-height:100vh;padding:5rem 2rem 4rem;background:var(--bg)">
  <div style="max-width:600px;margin:0 auto">
    <div style="margin-bottom:1.25rem">
      <a href="{{ route('customer.dashboard') }}" style="font-size:.875rem;color:var(--muted);display:inline-flex;align-items:center;gap:.375rem">
        <i class="fas fa-arrow-left"></i> Dasbor
      </a>
    </div>
    <h1 style="font-size:1.5rem;font-weight:800;color:var(--dark);margin-bottom:2rem">Profil Saya</h1>

    {{-- AVATAR --}}
    <div class="card mb-5">
      <div class="card-body" style="display:flex;align-items:center;gap:1.5rem">
        <div style="position:relative">
          <img src="{{ $user->avatar_url }}" class="avatar" width="80" height="80" style="border:3px solid var(--primary)">
          <div style="position:absolute;bottom:0;right:0;width:24px;height:24px;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-size:.625rem;border:2px solid #fff;cursor:pointer">
            <i class="fas fa-camera"></i>
          </div>
        </div>
        <div>
          <div style="font-weight:800;font-size:1.125rem">{{ $user->name }}</div>
          <div style="font-size:.875rem;color:var(--muted)">{{ $user->email }}</div>
          <div style="margin-top:.375rem"><span class="badge badge-primary"><i class="fas fa-user"></i> Pelanggan</span></div>
        </div>
      </div>
    </div>

    @if(session('success'))
      <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif
    @if($errors->any())
      <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i><div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div></div>
    @endif

    <form method="POST" action="{{ route('customer.profile.update') }}">
      @csrf @method('PATCH')

      <div class="card mb-5">
        <div class="card-header"><div class="card-title"><i class="fas fa-user" style="color:var(--primary)"></i> Informasi Pribadi</div></div>
        <div class="card-body">
          <div class="form-group">
            <label class="form-label">Nama Lengkap *</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">Email *</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">No. WhatsApp *</label>
            <input type="tel" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">Alamat</label>
            <textarea name="address" class="form-control" rows="2">{{ old('address', $user->address) }}</textarea>
          </div>
        </div>
      </div>

      <div class="card mb-5">
        <div class="card-header"><div class="card-title"><i class="fas fa-lock" style="color:var(--primary)"></i> Ubah Password</div></div>
        <div class="card-body">
          <p style="font-size:.8rem;color:var(--muted);margin-bottom:1.25rem">Kosongkan jika tidak ingin mengganti password.</p>
          <div class="form-group">
            <label class="form-label">Password Baru</label>
            <input type="password" name="password" class="form-control" placeholder="Min. 8 karakter">
          </div>
          <div class="form-group">
            <label class="form-label">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
          </div>
        </div>
      </div>

      <button type="submit" class="btn btn-primary btn-lg w-full"><i class="fas fa-save"></i> Simpan Perubahan</button>
    </form>
  </div>
</div>
@endsection

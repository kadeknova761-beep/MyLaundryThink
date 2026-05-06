@extends('layouts.admin')
@section('title', 'Kelola Staff')

@section('content')
<div class="page-header">
  <div>
    <div class="breadcrumb"><a href="{{ route('owner.dashboard') }}">Dashboard</a> <i class="fas fa-chevron-right" style="font-size:.6rem"></i> Staff</div>
    <h1 class="page-title">Kelola Staff</h1>
    <p class="page-desc">Manajemen tim staff laundry Anda</p>
  </div>
  <button class="btn btn-primary" onclick="document.getElementById('addStaffModal').style.display='flex'">
    <i class="fas fa-plus"></i> Tambah Staff
  </button>
</div>

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1.25rem">
  @forelse($staff as $s)
  <div class="card">
    <div class="card-body">
      <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:1.25rem">
        <div style="display:flex;align-items:center;gap:.875rem">
          <div style="position:relative">
            <img src="{{ $s->avatar_url }}" class="avatar" width="52" height="52">
            <div style="position:absolute;bottom:0;right:0;width:14px;height:14px;border-radius:50%;border:2px solid #fff;background:{{ $s->is_active ? 'var(--success)' : 'var(--muted)' }}"></div>
          </div>
          <div>
            <div style="font-weight:700;font-size:.9375rem">{{ $s->name }}</div>
            <div style="font-size:.8rem;color:var(--muted)">{{ $s->email }}</div>
            <div style="font-size:.8rem;color:var(--muted)">{{ $s->phone }}</div>
          </div>
        </div>
        <span class="badge {{ $s->is_active ? 'badge-success' : 'badge-secondary' }}">
          {{ $s->is_active ? 'Aktif' : 'Nonaktif' }}
        </span>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-bottom:1.25rem">
        <div style="background:var(--bg);border-radius:var(--radius);padding:.875rem;text-align:center">
          <div style="font-size:1.375rem;font-weight:800;color:var(--primary)">{{ $s->total_orders }}</div>
          <div style="font-size:.75rem;color:var(--muted)">Total Pesanan</div>
        </div>
        <div style="background:var(--bg);border-radius:var(--radius);padding:.875rem;text-align:center">
          <div style="font-size:1.375rem;font-weight:800;color:var(--success)">{{ $s->completed_orders }}</div>
          <div style="font-size:.75rem;color:var(--muted)">Selesai</div>
        </div>
      </div>

      @php $rate = $s->total_orders > 0 ? round($s->completed_orders/$s->total_orders*100) : 0; @endphp
      <div style="margin-bottom:1.25rem">
        <div style="display:flex;justify-content:space-between;font-size:.8rem;margin-bottom:.375rem">
          <span style="color:var(--muted)">Tingkat Penyelesaian</span>
          <span style="font-weight:700;color:{{ $rate>=80?'var(--success)':($rate>=60?'var(--warning)':'var(--danger)') }}">{{ $rate }}%</span>
        </div>
        <div style="height:6px;background:var(--border);border-radius:100px;overflow:hidden">
          <div style="height:100%;width:{{ $rate }}%;background:{{ $rate>=80?'var(--success)':($rate>=60?'var(--warning)':'var(--danger)') }};border-radius:100px;transition:width .5s"></div>
        </div>
      </div>

      <div style="display:flex;gap:.5rem">
        <form method="POST" action="{{ route('owner.staff.toggle', $s) }}" style="flex:1">
          @csrf @method('PATCH')
          <button type="submit" class="btn {{ $s->is_active ? 'btn-light' : 'btn-success' }} w-full btn-sm">
            <i class="fas fa-{{ $s->is_active ? 'ban' : 'check' }}"></i>
            {{ $s->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
          </button>
        </form>
        <a href="{{ route('owner.orders') }}?staff_id={{ $s->id }}" class="btn btn-light btn-sm">
          <i class="fas fa-list"></i>
        </a>
      </div>
    </div>
  </div>
  @empty
  <div style="grid-column:1/-1;text-align:center;padding:4rem;color:var(--muted)">
    <i class="fas fa-user-tie" style="font-size:2.5rem;display:block;margin-bottom:1rem;opacity:.3"></i>
    Belum ada staff. Tambahkan staff baru.
  </div>
  @endforelse
</div>

{{-- ADD STAFF MODAL --}}
<div class="modal-overlay" id="addStaffModal" style="display:none" onclick="if(event.target===this)this.style.display='none'">
  <div class="modal-box">
    <div class="modal-header">
      <div class="modal-title"><i class="fas fa-user-plus" style="color:var(--primary)"></i> Tambah Staff Baru</div>
      <button class="modal-close" onclick="document.getElementById('addStaffModal').style.display='none'"><i class="fas fa-times"></i></button>
    </div>
    <form method="POST" action="{{ route('owner.staff.store') }}">
      @csrf
      <div class="modal-body">
        @if($errors->any())
          <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i><div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div></div>
        @endif
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label">Nama Lengkap *</label>
            <input type="text" name="name" class="form-control" placeholder="Nama staff" value="{{ old('name') }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">No. HP *</label>
            <input type="tel" name="phone" class="form-control" placeholder="08xxxxxxxxxx" value="{{ old('phone') }}" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Email *</label>
          <input type="email" name="email" class="form-control" placeholder="email@contoh.com" value="{{ old('email') }}" required>
        </div>
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label">Password *</label>
            <input type="password" name="password" class="form-control" placeholder="Min. 8 karakter" required>
          </div>
          <div class="form-group">
            <label class="form-label">Konfirmasi Password *</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" onclick="document.getElementById('addStaffModal').style.display='none'">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Staff</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
@if($errors->any())
document.getElementById('addStaffModal').style.display = 'flex';
@endif
</script>
@endpush
@endsection

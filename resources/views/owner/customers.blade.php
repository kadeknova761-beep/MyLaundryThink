@extends('layouts.admin')
@section('title','Data Pelanggan')
@section('content')
<div class="page-header">
  <div>
    <div class="breadcrumb"><a href="{{ route('owner.dashboard') }}">Dashboard</a> <i class="fas fa-chevron-right" style="font-size:.6rem"></i> Pelanggan</div>
    <h1 class="page-title">Data Pelanggan</h1>
    <p class="page-desc">Kelola dan pantau aktivitas pelanggan</p>
  </div>
</div>

{{-- SEARCH --}}
<div class="card mb-5">
  <div class="card-body" style="padding:1.25rem">
    <form method="GET" style="display:flex;gap:.875rem;align-items:flex-end">
      <div style="flex:1">
        <label class="form-label">Cari Pelanggan</label>
        <div style="position:relative">
          <i class="fas fa-search" style="position:absolute;left:.875rem;top:50%;transform:translateY(-50%);color:var(--muted);font-size:.8rem"></i>
          <input type="text" name="search" class="form-control" style="padding-left:2.5rem" placeholder="Nama, email, nomor HP..." value="{{ request('search') }}">
        </div>
      </div>
      <button type="submit" class="btn btn-primary">Filter</button>
      <a href="{{ route('owner.customers') }}" class="btn btn-light">Reset</a>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-users" style="color:var(--primary)"></i> Daftar Pelanggan ({{ $customers->total() }})</div>
    <div style="font-size:.8rem;color:var(--muted)">Total: {{ $customers->total() }} pelanggan terdaftar</div>
  </div>
  <div class="table-wrap" style="border:none;border-radius:0">
    <table>
      <thead>
        <tr>
          <th>Pelanggan</th>
          <th>No. HP</th>
          <th>Total Pesanan</th>
          <th>Total Pengeluaran</th>
          <th>Bergabung</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($customers as $c)
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:.75rem">
              <img src="{{ $c->avatar_url }}" class="avatar" width="38" height="38">
              <div>
                <div style="font-weight:700;font-size:.875rem">{{ $c->name }}</div>
                <div style="font-size:.75rem;color:var(--muted)">{{ $c->email }}</div>
              </div>
            </div>
          </td>
          <td style="font-size:.875rem">{{ $c->phone ?? '—' }}</td>
          <td>
            <span style="font-weight:700;font-size:.9rem;color:var(--primary)">{{ $c->orders_count }}</span>
            <span style="font-size:.75rem;color:var(--muted)"> pesanan</span>
          </td>
          <td style="font-weight:700;font-size:.875rem;color:var(--success)">
            Rp{{ number_format($c->total_spent ?? 0, 0, ',', '.') }}
          </td>
          <td style="font-size:.8125rem;color:var(--muted)">{{ $c->created_at->format('d M Y') }}</td>
          <td>
            <span class="badge {{ $c->is_active ? 'badge-success' : 'badge-secondary' }}">
              {{ $c->is_active ? 'Aktif' : 'Nonaktif' }}
            </span>
          </td>
          <td>
            <div style="display:flex;gap:.375rem">
              <a href="{{ route('owner.orders') }}?search={{ urlencode($c->name) }}" class="btn btn-light btn-sm btn-icon" title="Lihat pesanan">
                <i class="fas fa-list" style="font-size:.75rem"></i>
              </a>
              <a href="https://wa.me/{{ preg_replace('/[^0-9]/','',$c->phone ?? '') }}" target="_blank" class="btn btn-sm btn-icon" style="background:#d1fae5;color:#065f46;border:none" title="WhatsApp">
                <i class="fab fa-whatsapp" style="font-size:.875rem"></i>
              </a>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:3rem">
          <i class="fas fa-users" style="font-size:2rem;display:block;margin-bottom:.75rem;opacity:.3"></i>
          Tidak ada pelanggan ditemukan
        </td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($customers->hasPages())
  <div style="padding:1rem 1.5rem;border-top:1px solid var(--border)">{{ $customers->links() }}</div>
  @endif
</div>
@endsection

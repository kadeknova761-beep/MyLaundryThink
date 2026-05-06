{{-- resources/views/customer/dashboard.blade.php --}}
@extends('layouts.app')
@section('title','Dasbor Saya')
@section('content')
<div style="min-height:100vh;padding:5rem 2rem 4rem;background:var(--bg)">
  <div style="max-width:1000px;margin:0 auto">

    {{-- HEADER --}}
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:2rem;flex-wrap:wrap;gap:1rem">
      <div style="display:flex;align-items:center;gap:1rem">
        <img src="{{ auth()->user()->avatar_url }}" class="avatar" width="56" height="56" style="border:3px solid var(--primary)">
        <div>
          <div style="font-size:.8rem;color:var(--muted)">Selamat datang kembali 👋</div>
          <h1 style="font-size:1.5rem;font-weight:800;color:var(--dark)">{{ auth()->user()->name }}</h1>
        </div>
      </div>
      <a href="{{ route('customer.orders.create') }}" class="btn btn-primary btn-lg">
        <i class="fas fa-plus"></i> Pesan Laundry
      </a>
    </div>

    {{-- STATS --}}
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1.25rem;margin-bottom:2rem">
      <div class="card">
        <div class="card-body" style="text-align:center;padding:1.5rem">
          <div style="width:48px;height:48px;border-radius:14px;background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-size:1.25rem;margin:0 auto .875rem">🧺</div>
          <div style="font-size:2rem;font-weight:800;color:var(--dark)">{{ $stats['total_orders'] }}</div>
          <div style="font-size:.8rem;color:var(--muted);margin-top:.25rem">Total Pesanan</div>
        </div>
      </div>
      <div class="card">
        <div class="card-body" style="text-align:center;padding:1.5rem">
          <div style="width:48px;height:48px;border-radius:14px;background:#fef9c3;display:flex;align-items:center;justify-content:center;font-size:1.25rem;margin:0 auto .875rem">⏳</div>
          <div style="font-size:2rem;font-weight:800;color:var(--dark)">{{ $stats['active_orders'] }}</div>
          <div style="font-size:.8rem;color:var(--muted);margin-top:.25rem">Pesanan Aktif</div>
        </div>
      </div>
      <div class="card">
        <div class="card-body" style="text-align:center;padding:1.5rem">
          <div style="width:48px;height:48px;border-radius:14px;background:#d1fae5;display:flex;align-items:center;justify-content:center;font-size:1.25rem;margin:0 auto .875rem">💰</div>
          <div style="font-size:1.5rem;font-weight:800;color:var(--dark)">Rp{{ number_format($stats['total_spent'],0,',','.') }}</div>
          <div style="font-size:.8rem;color:var(--muted);margin-top:.25rem">Total Pengeluaran</div>
        </div>
      </div>
    </div>

    {{-- RECENT ORDERS --}}
    <div class="card" style="margin-bottom:1.5rem">
      <div class="card-header">
        <div class="card-title"><i class="fas fa-clock" style="color:var(--primary)"></i> Pesanan Terbaru</div>
        <a href="{{ route('customer.orders') }}" class="btn btn-light btn-sm">Lihat Semua</a>
      </div>
      <div>
        @forelse($orders as $order)
        <a href="{{ route('customer.orders.show', $order) }}" style="display:flex;align-items:center;gap:1rem;padding:1rem 1.5rem;border-bottom:1px solid var(--border);transition:background .15s" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
          <div style="width:44px;height:44px;border-radius:12px;background:var(--primary-light);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1.125rem">
            {{ $order->service->icon ?? '🧺' }}
          </div>
          <div style="flex:1">
            <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.25rem">
              <span style="font-weight:700;font-size:.875rem;color:var(--primary)">{{ $order->order_number }}</span>
              <span class="badge {{ $order->status_badge['class'] }}" style="font-size:.7rem">{{ $order->status_badge['label'] }}</span>
            </div>
            <div style="font-size:.8rem;color:var(--muted)">{{ $order->service->name }} · {{ $order->created_at->format('d M Y') }}</div>
          </div>
          <div style="text-align:right;flex-shrink:0">
            @if($order->total_price > 0)
              <div style="font-weight:700;font-size:.875rem">Rp{{ number_format($order->total_price,0,',','.') }}</div>
            @endif
            <i class="fas fa-chevron-right" style="font-size:.75rem;color:var(--muted)"></i>
          </div>
        </a>
        @empty
        <div style="text-align:center;padding:3rem;color:var(--muted)">
          <div style="font-size:2.5rem;margin-bottom:.75rem">🧺</div>
          <div style="font-weight:600;margin-bottom:.5rem">Belum Ada Pesanan</div>
          <div style="font-size:.875rem;margin-bottom:1.25rem">Yuk, pesan laundry pertama Anda!</div>
          <a href="{{ route('customer.orders.create') }}" class="btn btn-primary">Pesan Sekarang</a>
        </div>
        @endforelse
      </div>
    </div>

    {{-- QUICK ACTIONS --}}
    <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:1rem">
      <a href="{{ route('customer.orders.create') }}" class="card" style="display:block;padding:1.5rem;text-decoration:none;border:2px solid transparent;transition:all .2s" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='transparent'">
        <div style="display:flex;align-items:center;gap:1rem">
          <div style="width:48px;height:48px;border-radius:14px;background:var(--primary);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.25rem;flex-shrink:0">
            <i class="fas fa-plus"></i>
          </div>
          <div>
            <div style="font-weight:700;color:var(--dark)">Pesan Sekarang</div>
            <div style="font-size:.8rem;color:var(--muted)">Buat pesanan laundry baru</div>
          </div>
        </div>
      </a>
      <a href="{{ route('customer.profile') }}" class="card" style="display:block;padding:1.5rem;text-decoration:none;border:2px solid transparent;transition:all .2s" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='transparent'">
        <div style="display:flex;align-items:center;gap:1rem">
          <div style="width:48px;height:48px;border-radius:14px;background:#ede9fe;display:flex;align-items:center;justify-content:center;color:#7c3aed;font-size:1.25rem;flex-shrink:0">
            <i class="fas fa-user-edit"></i>
          </div>
          <div>
            <div style="font-weight:700;color:var(--dark)">Edit Profil</div>
            <div style="font-size:.8rem;color:var(--muted)">Perbarui data & password</div>
          </div>
        </div>
      </a>
    </div>
  </div>
</div>
@endsection

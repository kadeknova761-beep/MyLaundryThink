{{-- resources/views/staff/dashboard.blade.php --}}
@extends('layouts.admin')
@section('title','Dashboard Staff')
@section('content')
<div class="page-header">
  <div>
    <h1 class="page-title">Dashboard Staff</h1>
    <p class="page-desc">Halo, {{ auth()->user()->name }}! Berikut tugas Anda hari ini.</p>
  </div>
  <span style="font-size:.8rem;color:var(--muted)"><i class="fas fa-calendar"></i> {{ now()->isoFormat('dddd, D MMMM Y') }}</span>
</div>

<div class="stats-grid">
  <div class="stat-card blue">
    <div class="stat-icon blue"><i class="fas fa-calendar-day"></i></div>
    <div class="stat-value">{{ $stats['my_orders_today'] }}</div>
    <div class="stat-label">Pesanan Hari Ini</div>
  </div>
  <div class="stat-card amber">
    <div class="stat-icon amber"><i class="fas fa-tasks"></i></div>
    <div class="stat-value">{{ $stats['my_orders_active'] }}</div>
    <div class="stat-label">Tugas Aktif</div>
  </div>
  <div class="stat-card green">
    <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
    <div class="stat-value">{{ $stats['my_completed_today'] }}</div>
    <div class="stat-label">Selesai Hari Ini</div>
  </div>
  <div class="stat-card purple">
    <div class="stat-icon purple"><i class="fas fa-inbox"></i></div>
    <div class="stat-value">{{ $stats['pending_unassigned'] }}</div>
    <div class="stat-label">Pesanan Belum Diambil</div>
  </div>
</div>

<div style="display:grid;grid-template-columns:3fr 2fr;gap:1.5rem">
  {{-- MY ACTIVE ORDERS --}}
  <div class="card">
    <div class="card-header">
      <div class="card-title"><i class="fas fa-tasks" style="color:var(--primary)"></i> Tugas Aktif Saya</div>
      <a href="{{ route('staff.orders') }}?mine=1" class="btn btn-light btn-sm">Lihat Semua</a>
    </div>
    <div style="overflow:hidden">
      @forelse($myOrders as $order)
      <div style="padding:1rem 1.5rem;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:1rem">
        <div style="width:44px;height:44px;border-radius:12px;background:var(--primary-light);display:flex;align-items:center;justify-content:center;flex-shrink:0">
          <i class="fas fa-tshirt" style="color:var(--primary)"></i>
        </div>
        <div style="flex:1;min-width:0">
          <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.25rem">
            <span style="font-weight:700;font-size:.875rem;color:var(--primary)">{{ $order->order_number }}</span>
            <span class="badge {{ $order->status_badge['class'] }}" style="font-size:.7rem">{{ $order->status_badge['label'] }}</span>
          </div>
          <div style="font-size:.8125rem;color:var(--muted)">{{ $order->customer->name }} · {{ $order->service->name }}</div>
          @if($order->weight_kg)
          <div style="font-size:.8125rem;font-weight:600">{{ $order->weight_kg }} kg · Rp{{ number_format($order->total_price,0,',','.') }}</div>
          @endif
        </div>
        <a href="{{ route('staff.orders.show', $order) }}" class="btn btn-primary btn-sm">
          <i class="fas fa-arrow-right"></i>
        </a>
      </div>
      @empty
      <div style="text-align:center;padding:3rem;color:var(--muted)">
        <i class="fas fa-check-circle" style="font-size:2rem;display:block;margin-bottom:.75rem;color:var(--success);opacity:.5"></i>
        Tidak ada tugas aktif. Ambil pesanan baru!
      </div>
      @endforelse
    </div>
  </div>

  {{-- UNASSIGNED ORDERS --}}
  <div class="card">
    <div class="card-header">
      <div class="card-title"><i class="fas fa-inbox" style="color:var(--warning)"></i> Pesanan Baru</div>
      <a href="{{ route('staff.orders') }}?status=pending" class="btn btn-light btn-sm">Semua</a>
    </div>
    <div>
      @forelse($unassigned as $order)
      <div style="padding:1rem 1.25rem;border-bottom:1px solid var(--border)">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:.5rem">
          <span style="font-weight:700;font-size:.8125rem;color:var(--primary)">{{ $order->order_number }}</span>
          <span style="font-size:.75rem;color:var(--muted)">{{ $order->created_at->diffForHumans() }}</span>
        </div>
        <div style="font-size:.8125rem;margin-bottom:.375rem">
          <i class="fas fa-user" style="color:var(--muted);width:14px"></i> {{ $order->customer->name }}
        </div>
        <div style="font-size:.8125rem;margin-bottom:.375rem">
          <i class="fas fa-map-marker-alt" style="color:var(--muted);width:14px"></i> {{ $order->pickup_area }}
        </div>
        <div style="font-size:.8125rem;margin-bottom:.875rem">
          <i class="fas fa-box" style="color:var(--muted);width:14px"></i> {{ $order->service->name }}
        </div>
        <form method="POST" action="{{ route('staff.orders.take', $order) }}">
          @csrf @method('PATCH')
          <button type="submit" class="btn btn-primary btn-sm w-full">
            <i class="fas fa-hand-pointer"></i> Ambil Pesanan
          </button>
        </form>
      </div>
      @empty
      <div style="text-align:center;padding:2.5rem;color:var(--muted);font-size:.875rem">
        Tidak ada pesanan baru
      </div>
      @endforelse
    </div>
  </div>
</div>
@endsection

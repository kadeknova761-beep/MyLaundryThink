{{-- resources/views/services.blade.php --}}
@extends('layouts.app')
@section('title','Layanan Kami')
@section('content')
<div style="padding:6rem 2rem 5rem">
  <div style="max-width:1100px;margin:0 auto">
    <div class="section-header">
      <div class="section-label"><i class="fas fa-th-large"></i> Layanan</div>
      <h1 class="section-title">Layanan Laundry Kami</h1>
      <p class="section-desc">Pilih layanan yang sesuai kebutuhan Anda. Semua layanan tersedia dengan antar jemput gratis.</p>
    </div>
    <div class="services-grid">
      @foreach($services as $svc)
      <div class="service-card">
        @if($svc->badge)<div class="service-badge {{ $svc->is_express ? 'featured' : '' }}">{{ $svc->badge }}</div>@endif
        <div class="service-icon">{{ $svc->icon ?? '🧺' }}</div>
        <div class="service-name">{{ $svc->name }}</div>
        <div class="service-desc" style="margin-bottom:1rem">{{ $svc->description }}</div>
        <div style="font-size:1.375rem;font-weight:800;color:var(--primary);margin-bottom:.875rem">{{ $svc->price_display }}</div>
        <div style="display:flex;flex-direction:column;gap:.375rem;font-size:.8125rem;color:var(--muted);margin-bottom:1.25rem">
          <div><i class="fas fa-clock" style="width:14px;color:var(--primary)"></i> Estimasi {{ $svc->estimated_days }} hari</div>
          <div><i class="fas fa-weight" style="width:14px;color:var(--primary)"></i> Minimum {{ $svc->min_weight_kg }} kg</div>
          @if($svc->free_pickup)<div><i class="fas fa-truck" style="width:14px;color:var(--success)"></i> Gratis antar jemput</div>@endif
          @if($svc->is_express)<div><i class="fas fa-bolt" style="width:14px;color:var(--warning)"></i> Layanan Express</div>@endif
        </div>
        @guest
        <a href="{{ route('register') }}" class="btn btn-primary w-full">Pesan Sekarang</a>
        @else
        <a href="{{ route('customer.orders.create') }}?service={{ $svc->id }}" class="btn btn-primary w-full">Pesan Sekarang</a>
        @endguest
      </div>
      @endforeach
    </div>
  </div>
</div>
@endsection

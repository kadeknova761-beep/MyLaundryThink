@extends('layouts.app')
@section('title','Daftar Harga')
@section('content')
<div style="padding:6rem 2rem 5rem;background:linear-gradient(180deg,#f0f7ff 0%,#fff 100%)">
  <div style="max-width:1000px;margin:0 auto">
    <div class="section-header">
      <div class="section-label"><i class="fas fa-tags"></i> Harga</div>
      <h1 class="section-title">Harga Jelas & Transparan</h1>
      <p class="section-desc">Tidak ada biaya tersembunyi. Harga yang Anda lihat adalah harga yang Anda bayar.</p>
    </div>

    <div class="pricing-grid" style="margin-bottom:3rem">
      @foreach($services->take(3) as $svc)
      <div class="price-card {{ $svc->is_express ? 'featured' : '' }}">
        @if($svc->badge)
        <div class="price-badge"><span><i class="fas fa-fire"></i> {{ $svc->badge }}</span></div>
        @endif
        <div style="font-size:2rem;margin-bottom:.875rem">{{ $svc->icon ?? '🧺' }}</div>
        <div class="price-name">{{ $svc->name }}</div>
        <div class="price-tagline">{{ $svc->description }}</div>
        <div class="price-amount">{{ $svc->price_display }}</div>
        <div class="price-features">
          @if($svc->min_weight_kg > 1)<div class="price-feature"><i class="fas fa-check"></i> Minimal {{ $svc->min_weight_kg }} kg</div>@endif
          <div class="price-feature"><i class="fas fa-check"></i> Cuci + setrika</div>
          <div class="price-feature"><i class="fas fa-check"></i> Wangi tahan lama</div>
          <div class="price-feature"><i class="fas fa-check"></i> Estimasi {{ $svc->estimated_days }} hari</div>
          @if($svc->free_pickup)<div class="price-feature"><i class="fas fa-check"></i> Gratis antar jemput</div>@endif
          @if($svc->is_express)<div class="price-feature"><i class="fas fa-check"></i> Prioritas pengerjaan</div>@endif
        </div>
        @guest
        <a href="{{ route('register') }}" class="btn {{ $svc->is_express ? 'btn-primary' : 'btn-outline' }} w-full btn-lg">Pesan Sekarang</a>
        @else
        <a href="{{ route('customer.orders.create') }}?service={{ $svc->id }}" class="btn {{ $svc->is_express ? 'btn-primary' : 'btn-outline' }} w-full btn-lg">Pesan Sekarang</a>
        @endguest
      </div>
      @endforeach
    </div>

    {{-- OTHER SERVICES --}}
    @if($services->count() > 3)
    <div style="margin-bottom:3rem">
      <h3 style="font-size:1.25rem;font-weight:700;color:var(--dark);margin-bottom:1.25rem">Layanan Lainnya</h3>
      <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:1rem">
        @foreach($services->skip(3) as $svc)
        <div style="display:flex;align-items:center;gap:1rem;padding:1.25rem;background:#fff;border:1.5px solid var(--border);border-radius:var(--radius-lg)">
          <div style="width:48px;height:48px;border-radius:12px;background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-size:1.25rem;flex-shrink:0">{{ $svc->icon ?? '🧺' }}</div>
          <div style="flex:1">
            <div style="font-weight:700">{{ $svc->name }}</div>
            <div style="font-size:.8rem;color:var(--muted)">{{ $svc->description }}</div>
          </div>
          <div style="text-align:right;flex-shrink:0">
            <div style="font-weight:800;color:var(--primary)">{{ $svc->price_display }}</div>
            <div style="font-size:.75rem;color:var(--muted)">{{ $svc->estimated_days }} hari</div>
          </div>
        </div>
        @endforeach
      </div>
    </div>
    @endif

    {{-- FAQ --}}
    <div style="background:var(--card);border-radius:var(--radius-xl);border:1px solid var(--border);padding:2.5rem">
      <h3 style="font-size:1.25rem;font-weight:800;color:var(--dark);margin-bottom:1.75rem;text-align:center">❓ Pertanyaan Umum</h3>
      @foreach([
        ['Apakah ada biaya antar jemput?','Gratis antar jemput untuk radius ±3 km dari lokasi kami. Untuk jarak lebih jauh, hubungi kami.'],
        ['Berapa minimal order laundry kiloan?','Minimal 2-3 kg tergantung layanan yang dipilih. Lihat detail di setiap paket.'],
        ['Bagaimana cara pembayaran?','Pembayaran dilakukan saat cucian diantar kembali. Bisa tunai atau transfer.'],
        ['Apakah ada garansi?','Ya! Jika ada pakaian yang tidak bersih atau rusak, kami akan bertanggung jawab.'],
      ] as [$q,$a])
      <details style="border-bottom:1px solid var(--border);padding:1rem 0" class="faq-item">
        <summary style="font-weight:700;font-size:.9375rem;cursor:pointer;list-style:none;display:flex;justify-content:space-between;align-items:center">
          {{ $q }} <i class="fas fa-plus" style="color:var(--muted);font-size:.875rem;flex-shrink:0"></i>
        </summary>
        <p style="color:var(--muted);font-size:.875rem;margin-top:.75rem;line-height:1.7">{{ $a }}</p>
      </details>
      @endforeach
    </div>
  </div>
</div>
@endsection

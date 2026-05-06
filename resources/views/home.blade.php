@extends('layouts.app')
@section('title', 'Laundry Bersih, Wangi, Antar Jemput')

@section('content')
{{-- HERO --}}
<section class="hero">
  <div class="hero-content">
    <div>
      <div class="hero-badge"><i class="fas fa-star"></i> #1 Laundry Kilat di Sekitarmu</div>
      <h1 class="hero-title">Laundry Bersih,<br>Wangi, <span>Antar Jemput</span></h1>
      <p class="hero-desc">Solusi laundry kiloan & satuan dengan proses cepat, higienis, dan harga transparan. Cocok untuk rumah, kos, dan kantor.</p>
      <div class="hero-features">
        <div class="hero-feature"><i class="fas fa-check-circle"></i> Cucian bersih & wangi tahan lama</div>
        <div class="hero-feature"><i class="fas fa-clock"></i> Express 1 hari jadi</div>
        <div class="hero-feature"><i class="fas fa-truck"></i> Gratis antar jemput area sekitar</div>
        <div class="hero-feature"><i class="fas fa-shield-alt"></i> Harga transparan, tanpa biaya tersembunyi</div>
      </div>
      <div class="hero-btns">
        <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp','6281234567890') }}" target="_blank" class="btn btn-whatsapp btn-lg">
          <i class="fab fa-whatsapp"></i> Pesan via WhatsApp
        </a>
        <a href="{{ route('pricing') }}" class="btn btn-light btn-lg">
          <i class="fas fa-tag"></i> Lihat Harga
        </a>
      </div>
    </div>
    <div class="hero-image">
      <img src="https://images.unsplash.com/photo-1558769132-cb1aea458c5e?w=700&q=80" alt="Mesin Laundry Professional">
    </div>
  </div>
</section>

{{-- STATS BANNER --}}
<div style="background:var(--primary);padding:2.5rem 2rem">
  <div style="max-width:1100px;margin:0 auto;display:grid;grid-template-columns:repeat(4,1fr);gap:2rem;text-align:center">
    @foreach([['500+','Pelanggan Aktif'],['2.000+','Kg Cucian/Bulan'],['98%','Kepuasan Pelanggan'],['1 Hari','Layanan Express']] as [$val,$lbl])
    <div>
      <div style="font-size:2rem;font-weight:800;color:#fff">{{ $val }}</div>
      <div style="font-size:.875rem;color:rgba(255,255,255,.75);margin-top:.25rem">{{ $lbl }}</div>
    </div>
    @endforeach
  </div>
</div>

{{-- SERVICES --}}
<section class="section" style="background:#fff">
  <div class="section-inner">
    <div class="section-header">
      <div class="section-label"><i class="fas fa-th-large"></i> Layanan Kami</div>
      <h2 class="section-title">Layanan Laundry Kami</h2>
      <p class="section-desc">Kami menyediakan berbagai layanan laundry sesuai kebutuhan rumah, kos, dan kantor.</p>
    </div>
    <div class="services-grid">
      @foreach($services as $svc)
      <div class="service-card">
        @if($svc->badge)
          <div class="service-badge {{ $svc->is_express ? 'featured' : '' }}">{{ $svc->badge }}</div>
        @endif
        <div class="service-icon">{{ $svc->icon ?? '👕' }}</div>
        <div class="service-name">{{ $svc->name }}</div>
        <div class="service-desc">{{ $svc->description }}</div>
        <div style="margin-top:1rem;font-size:1.125rem;font-weight:800;color:var(--primary)">{{ $svc->price_display }}</div>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- HOW IT WORKS --}}
<section class="section">
  <div class="section-inner">
    <div class="section-header">
      <div class="section-label"><i class="fas fa-list-ol"></i> Cara Kerja</div>
      <h2 class="section-title">Mudah Hanya 4 Langkah</h2>
    </div>
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:2rem;position:relative">
      <div style="position:absolute;top:32px;left:12.5%;right:12.5%;height:2px;background:var(--border);z-index:0"></div>
      @foreach([['1','fas fa-mobile-alt','Pesan via WA / App','Pilih layanan, isi alamat penjemputan dan waktu'],['2','fas fa-truck','Kami Jemput','Tim kami datang menjemput cucian Anda tepat waktu'],['3','fas fa-soap','Proses Cuci','Dicuci bersih, dikeringkan, dan disetrika dengan rapi'],['4','fas fa-box-open','Diantar Kembali','Cucian bersih diantar langsung ke pintu rumah Anda']] as [$n,$ico,$title,$desc])
      <div style="text-align:center;position:relative;z-index:1">
        <div style="width:64px;height:64px;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.375rem;margin:0 auto 1.25rem;box-shadow:0 4px 12px rgba(37,99,235,.3)">
          <i class="{{ $ico }}"></i>
        </div>
        <div style="font-weight:800;font-size:1rem;color:var(--dark);margin-bottom:.5rem">{{ $title }}</div>
        <div style="font-size:.875rem;color:var(--muted)">{{ $desc }}</div>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- PRICING --}}
<section class="section" style="background:#fff" id="harga">
  <div class="section-inner">
    <div class="section-header">
      <div class="section-label"><i class="fas fa-tags"></i> Harga</div>
      <h2 class="section-title">Harga Jelas, Transparan</h2>
      <p class="section-desc">Tidak ada biaya tersembunyi. Harga yang kami tampilkan adalah harga yang Anda bayar.</p>
    </div>
    <div class="pricing-grid">
      @foreach($services->take(3) as $svc)
      <div class="price-card {{ $svc->is_express ? 'featured' : '' }}">
        @if($svc->badge)
          <div class="price-badge"><span><i class="fas fa-star"></i> {{ $svc->badge }}</span></div>
        @endif
        <div class="price-name">{{ $svc->name }}</div>
        <div class="price-tagline">{{ $svc->description }}</div>
        <div class="price-amount">{{ $svc->price_display }}<span>{{ $svc->price_per_kg ? '' : '' }}</span></div>
        <div class="price-features">
          @if($svc->min_weight_kg > 1)
          <div class="price-feature"><i class="fas fa-check"></i> Minimal {{ $svc->min_weight_kg }} kg</div>
          @endif
          <div class="price-feature"><i class="fas fa-check"></i> Cuci + setrika</div>
          <div class="price-feature"><i class="fas fa-check"></i> Wangi tahan lama</div>
          <div class="price-feature"><i class="fas fa-check"></i> Estimasi {{ $svc->estimated_days }} hari</div>
          @if($svc->free_pickup)
          <div class="price-feature"><i class="fas fa-check"></i> Gratis antar jemput</div>
          @endif
        </div>
        @guest
          <a href="{{ route('register') }}" class="btn {{ $svc->is_express ? 'btn-primary' : 'btn-outline' }} w-full btn-lg">Pesan Sekarang</a>
        @else
          <a href="{{ route('customer.orders.create') }}?service={{ $svc->id }}" class="btn {{ $svc->is_express ? 'btn-primary' : 'btn-outline' }} w-full btn-lg">Pesan Sekarang</a>
        @endguest
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- TESTIMONIALS --}}
<section class="section">
  <div class="section-inner">
    <div class="section-header">
      <div class="section-label"><i class="fas fa-heart"></i> Testimoni</div>
      <h2 class="section-title">Apa Kata Pelanggan Kami</h2>
      <p class="section-desc">Kepuasan pelanggan adalah prioritas utama kami.</p>
    </div>
    <div class="testimonials-grid">
      @foreach($testimonials as $t)
      <div class="testimonial-card">
        <div class="stars">
          @for($i=1;$i<=5;$i++)<i class="fas fa-star star" style="{{ $i > $t->rating ? 'color:#e2e8f0' : '' }}"></i>@endfor
        </div>
        <p class="testimonial-text">"{{ $t->comment }}"</p>
        <div class="reviewer-name">{{ $t->user->name }}</div>
        <div class="reviewer-role">Pelanggan MyLaundryThink</div>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- SERVICE AREA --}}
<section class="section" style="background:#fff">
  <div class="section-inner">
    <div class="area-grid">
      <div>
        <div class="section-label" style="display:inline-flex;margin-bottom:1rem"><i class="fas fa-map-marker-alt"></i> Area Layanan</div>
        <h2 class="section-title" style="text-align:left">Area Layanan Kami</h2>
        <p style="color:var(--muted);margin-bottom:1.5rem">Kami melayani antar jemput laundry untuk area berikut. Jika lokasi kamu belum tercantum, silakan hubungi kami.</p>
        <div class="area-list">
          @foreach($areas as $area)
          <div class="area-item"><i class="fas fa-map-pin"></i> {{ $area->name }}</div>
          @endforeach
        </div>
        <div style="margin-top:1.25rem;display:flex;align-items:center;gap:.625rem;font-size:.875rem;color:var(--primary);font-weight:600">
          <i class="fas fa-truck"></i> Gratis antar jemput untuk radius ±3 km
        </div>
      </div>
      <div class="map-frame">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126915.1778679459!2d106.7588374!3d-6.2297465!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x5371bf0fdad786a2!2sJakarta%20Selatan!5e0!3m2!1sid!2sid!4v1700000000000" allowfullscreen loading="lazy"></iframe>
      </div>
    </div>
  </div>
</section>

{{-- CTA --}}
<section style="background:linear-gradient(135deg,var(--primary) 0%,#1d4ed8 100%);padding:5rem 2rem;text-align:center">
  <div style="max-width:600px;margin:0 auto">
    <h2 style="font-size:2.25rem;font-weight:800;color:#fff;margin-bottom:1rem">Siap Laundry Hari Ini?</h2>
    <p style="color:rgba(255,255,255,.8);font-size:1.05rem;margin-bottom:2rem">Pesan sekarang dan nikmati layanan laundry terbaik. Kami jemput, Anda santai!</p>
    <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap">
      <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp','6281234567890') }}" target="_blank" class="btn btn-whatsapp btn-lg">
        <i class="fab fa-whatsapp"></i> Pesan via WhatsApp
      </a>
      @guest
      <a href="{{ route('register') }}" class="btn btn-lg" style="background:rgba(255,255,255,.15);color:#fff;border:2px solid rgba(255,255,255,.3)">
        <i class="fas fa-user-plus"></i> Daftar Sekarang
      </a>
      @endguest
    </div>
  </div>
</section>
@endsection

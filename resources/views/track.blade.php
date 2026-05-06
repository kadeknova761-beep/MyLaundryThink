@extends('layouts.app')
@section('title','Cek Status Pesanan')
@section('content')
<div style="min-height:100vh;padding:6rem 2rem 4rem;background:linear-gradient(135deg,#f0f7ff,#fff,#f0fdf4)">
  <div style="max-width:680px;margin:0 auto">
    <div style="text-align:center;margin-bottom:3rem">
      <div style="width:72px;height:72px;background:var(--primary);border-radius:20px;display:flex;align-items:center;justify-content:center;font-size:2rem;color:#fff;margin:0 auto 1.25rem;box-shadow:0 8px 24px rgba(37,99,235,.3)">
        <i class="fas fa-search"></i>
      </div>
      <h1 style="font-size:2rem;font-weight:800;color:var(--dark);margin-bottom:.5rem">Cek Status Pesanan</h1>
      <p style="color:var(--muted)">Masukkan nomor pesanan untuk melihat status cucian Anda</p>
    </div>

    <div class="card mb-5" style="box-shadow:var(--shadow-lg)">
      <div class="card-body" style="padding:2rem">
        <form method="POST" action="{{ route('track.check') }}">
          @csrf
          <div class="form-group">
            <label class="form-label" style="font-size:.9rem">Nomor Pesanan</label>
            <div style="display:flex;gap:.75rem">
              <input type="text" name="order_number" class="form-control" placeholder="cth. MLT-20260501-001" value="{{ old('order_number', isset($order) ? $order->order_number : '') }}" style="font-size:1rem;font-weight:600;letter-spacing:.05em;text-transform:uppercase" required>
              <button type="submit" class="btn btn-primary btn-lg" style="flex-shrink:0;padding:.75rem 1.5rem">
                <i class="fas fa-search"></i> Cek
              </button>
            </div>
          </div>
          @if($errors->any())
            <div class="alert alert-error" style="margin-top:.75rem">
              <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
            </div>
          @endif
        </form>
      </div>
    </div>

    @if(isset($order) && $order)
    <div style="animation:slideUp .4s ease">
      {{-- ORDER HEADER --}}
      <div class="card mb-4" style="border:2px solid var(--primary)">
        <div class="card-body" style="padding:1.5rem">
          <div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:1rem">
            <div>
              <div style="font-size:.8rem;color:var(--muted);margin-bottom:.375rem">Nomor Pesanan</div>
              <div style="font-size:1.25rem;font-weight:800;color:var(--primary)">{{ $order->order_number }}</div>
              <div style="margin-top:.5rem;display:flex;gap:.5rem;flex-wrap:wrap">
                <span class="badge {{ $order->status_badge['class'] }}">{{ $order->status_badge['label'] }}</span>
                @if($order->payment_status=='paid')<span class="badge badge-success"><i class="fas fa-check"></i> Lunas</span>@endif
              </div>
            </div>
            <div style="text-align:right">
              <div style="font-size:.8rem;color:var(--muted)">Layanan</div>
              <div style="font-weight:700">{{ $order->service->name }}</div>
              @if($order->total_price > 0)
              <div style="font-size:1.125rem;font-weight:800;color:var(--dark);margin-top:.25rem">Rp{{ number_format($order->total_price,0,',','.') }}</div>
              @endif
            </div>
          </div>
        </div>
      </div>

      {{-- PROGRESS --}}
      @if($order->status !== 'cancelled')
      <div class="card mb-4">
        <div class="card-header"><div class="card-title"><i class="fas fa-route" style="color:var(--primary)"></i> Progress Pesanan</div></div>
        <div class="card-body">
          {{-- Progress Bar --}}
          <div style="height:10px;background:var(--border);border-radius:100px;overflow:hidden;margin-bottom:2rem">
            <div style="height:100%;width:{{ $order->status_progress }}%;background:{{ $order->status=='delivered'?'linear-gradient(90deg,var(--success),#059669)':'linear-gradient(90deg,var(--primary),var(--secondary))' }};border-radius:100px;transition:width 1s ease"></div>
          </div>
          {{-- Timeline --}}
          <div style="display:flex;flex-direction:column;gap:0">
            @php
            $allSteps = [
              'pending'    => ['Pesanan Diterima',    'fas fa-shopping-bag'],
              'confirmed'  => ['Dikonfirmasi',        'fas fa-check'],
              'picked_up'  => ['Cucian Dijemput',     'fas fa-truck'],
              'processing' => ['Sedang Diproses',     'fas fa-cogs'],
              'washing'    => ['Sedang Dicuci',        'fas fa-soap'],
              'drying'     => ['Sedang Dikeringkan',  'fas fa-wind'],
              'ironing'    => ['Sedang Disetrika',    'fas fa-burn'],
              'ready'      => ['Siap Diantar',         'fas fa-box-open'],
              'delivering' => ['Sedang Diantar',      'fas fa-motorcycle'],
              'delivered'  => ['Selesai!',            'fas fa-home'],
            ];
            $statusKeys  = array_keys($allSteps);
            $currentIdx  = array_search($order->status, $statusKeys);
            $shownSteps  = $order->statusLogs->sortBy('created_at')->keyBy('status');
            @endphp
            @foreach($allSteps as $key => [$label, $icon])
            @php
              $idx  = array_search($key, $statusKeys);
              $done = $idx !== false && $currentIdx !== false && $idx <= $currentIdx;
              $curr = $order->status === $key;
              $log  = $shownSteps->get($key);
            @endphp
            <div style="display:flex;gap:1.25rem;padding-bottom:{{ $loop->last?'0':'1.25rem' }};position:relative">
              @if(!$loop->last)
                <div style="position:absolute;left:19px;top:42px;bottom:0;width:2px;background:{{ $done?'var(--primary)':'var(--border)' }}"></div>
              @endif
              <div style="width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.875rem;flex-shrink:0;z-index:1;
                {{ $curr ? 'background:var(--primary);color:#fff;box-shadow:0 0 0 5px rgba(37,99,235,.15)' : ($done ? 'background:var(--success);color:#fff' : 'background:var(--border);color:var(--muted)') }}">
                <i class="{{ $icon }}"></i>
              </div>
              <div style="padding-top:.5rem">
                <div style="font-weight:{{ $done?'700':'400' }};font-size:.9rem;color:{{ $done?'var(--dark)':'var(--muted)' }}">{{ $label }}</div>
                @if($log)
                  <div style="font-size:.75rem;color:var(--muted);margin-top:.2rem">{{ $log->created_at->isoFormat('D MMM Y, HH:mm') }}</div>
                  @if($log->notes)<div style="font-size:.8rem;color:var(--primary);margin-top:.2rem;font-style:italic">{{ $log->notes }}</div>@endif
                @elseif($curr)
                  <div style="font-size:.75rem;color:var(--primary);margin-top:.2rem;font-weight:600">Sedang berlangsung...</div>
                @endif
              </div>
            </div>
            @endforeach
          </div>
        </div>
      </div>
      @else
      <div class="card mb-4" style="border:2px solid var(--danger)">
        <div class="card-body" style="text-align:center;padding:2rem">
          <div style="font-size:3rem;margin-bottom:.75rem">❌</div>
          <div style="font-weight:700;font-size:1.125rem;color:var(--danger)">Pesanan Dibatalkan</div>
          <p style="font-size:.875rem;color:var(--muted);margin-top:.5rem">Pesanan ini telah dibatalkan. Hubungi kami jika ada pertanyaan.</p>
        </div>
      </div>
      @endif

      {{-- INFO --}}
      <div class="card mb-4">
        <div class="card-header"><div class="card-title"><i class="fas fa-info-circle" style="color:var(--primary)"></i> Info Pesanan</div></div>
        <div class="card-body">
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:.875rem;font-size:.875rem">
            <div><div style="color:var(--muted);font-size:.75rem;margin-bottom:.25rem">Layanan</div><div style="font-weight:600">{{ $order->service->name }}</div></div>
            <div><div style="color:var(--muted);font-size:.75rem;margin-bottom:.25rem">Area Jemput</div><div style="font-weight:600">{{ $order->pickup_area ?? '—' }}</div></div>
            @if($order->weight_kg)<div><div style="color:var(--muted);font-size:.75rem;margin-bottom:.25rem">Berat</div><div style="font-weight:600">{{ $order->weight_kg }} kg</div></div>@endif
            @if($order->estimated_done_at)<div><div style="color:var(--muted);font-size:.75rem;margin-bottom:.25rem">Est. Selesai</div><div style="font-weight:600">{{ $order->estimated_done_at->isoFormat('D MMMM Y') }}</div></div>@endif
            <div><div style="color:var(--muted);font-size:.75rem;margin-bottom:.25rem">Tanggal Pesan</div><div style="font-weight:600">{{ $order->created_at->isoFormat('D MMMM Y') }}</div></div>
          </div>
        </div>
      </div>

      <div style="text-align:center">
        <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp','6281234567890') }}?text=Halo,%20saya%20ingin%20menanyakan%20pesanan%20{{ $order->order_number }}" target="_blank" class="btn btn-whatsapp btn-lg">
          <i class="fab fa-whatsapp"></i> Tanya via WhatsApp
        </a>
      </div>
    </div>
    @elseif(isset($order) && !$order)
    <div class="card" style="border:2px solid var(--danger)">
      <div class="card-body" style="text-align:center;padding:3rem">
        <div style="font-size:3rem;margin-bottom:.875rem">🔍</div>
        <div style="font-weight:700;font-size:1.125rem;color:var(--dark);margin-bottom:.5rem">Pesanan Tidak Ditemukan</div>
        <p style="font-size:.875rem;color:var(--muted)">Nomor pesanan tidak ditemukan. Pastikan Anda memasukkan nomor yang benar.</p>
      </div>
    </div>
    @endif

    {{-- GUIDE --}}
    <div style="text-align:center;margin-top:2.5rem;padding:1.5rem;background:var(--card);border-radius:var(--radius-lg);border:1px solid var(--border)">
      <div style="font-size:.875rem;color:var(--muted);margin-bottom.5rem">Nomor pesanan dikirimkan via WhatsApp setelah Anda memesan.</div>
      <div style="display:flex;justify-content:center;gap:1.5rem;font-size:.8rem;margin-top:.875rem;flex-wrap:wrap">
        <a href="{{ route('home') }}" style="color:var(--primary);font-weight:600"><i class="fas fa-home"></i> Beranda</a>
        @guest
        <a href="{{ route('register') }}" style="color:var(--primary);font-weight:600"><i class="fas fa-user-plus"></i> Daftar Akun</a>
        @else
        <a href="{{ route('customer.orders') }}" style="color:var(--primary);font-weight:600"><i class="fas fa-list"></i> Semua Pesanan Saya</a>
        @endguest
      </div>
    </div>
  </div>
</div>
<style>
@keyframes slideUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
</style>
@endsection

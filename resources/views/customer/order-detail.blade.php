{{-- resources/views/customer/order-detail.blade.php --}}
@extends('layouts.app')
@section('title', 'Detail Pesanan')
@section('content')
<div style="min-height:100vh;padding:5rem 2rem 4rem;background:var(--bg)">
  <div style="max-width:700px;margin:0 auto">
    <div style="margin-bottom:1.25rem">
      <a href="{{ route('customer.orders') }}" style="font-size:.875rem;color:var(--muted);display:inline-flex;align-items:center;gap:.375rem">
        <i class="fas fa-arrow-left"></i> Kembali ke Riwayat
      </a>
    </div>
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;flex-wrap:wrap;gap:.75rem">
      <div>
        <h1 style="font-size:1.375rem;font-weight:800;color:var(--dark)">{{ $order->order_number }}</h1>
        <div style="margin-top:.375rem;display:flex;align-items:center;gap:.5rem">
          <span class="badge {{ $order->status_badge['class'] }}">{{ $order->status_badge['label'] }}</span>
          @if($order->payment_status=='paid')<span class="badge badge-success"><i class="fas fa-check"></i> Lunas</span>@endif
          <span style="font-size:.8rem;color:var(--muted)">{{ $order->created_at->isoFormat('D MMMM Y, HH:mm') }}</span>
        </div>
      </div>
      @if($order->status === 'delivered' && !$order->reviewed_at)
      <button class="btn btn-primary btn-sm" onclick="document.getElementById('reviewBox').style.display='block'">
        <i class="fas fa-star"></i> Beri Ulasan
      </button>
      @endif
    </div>

    {{-- PROGRESS --}}
    @if($order->status !== 'cancelled')
    <div class="card mb-5">
      <div class="card-body">
        <div style="display:flex;justify-content:space-between;font-size:.8rem;margin-bottom:.75rem">
          <span style="color:var(--muted)">Progress Pesanan</span>
          <span style="font-weight:700;color:var(--primary)">{{ $order->status_progress }}%</span>
        </div>
        <div style="height:8px;background:var(--border);border-radius:100px;overflow:hidden;margin-bottom:1.5rem">
          <div style="height:100%;width:{{ $order->status_progress }}%;background:{{ $order->status=='delivered'?'var(--success)':'var(--primary)' }};border-radius:100px;transition:width 1s"></div>
        </div>
        {{-- STEPS --}}
        <div style="display:flex;flex-direction:column;gap:0">
          @foreach($order->statusLogs->sortBy('created_at') as $log)
          <div style="display:flex;gap:1rem;padding-bottom:1.25rem;position:relative">
            @if(!$loop->last)<div style="position:absolute;left:15px;top:34px;bottom:0;width:2px;background:var(--primary)"></div>@endif
            <div style="width:32px;height:32px;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-size:.8rem;flex-shrink:0;z-index:1">
              <i class="fas fa-check"></i>
            </div>
            <div style="padding-top:.375rem">
              <div style="font-weight:700;font-size:.875rem">
                @php $statusLabels = ['pending'=>'Pesanan Diterima','confirmed'=>'Pesanan Dikonfirmasi','picked_up'=>'Cucian Dijemput','processing'=>'Sedang Diproses','washing'=>'Sedang Dicuci','drying'=>'Sedang Dikeringkan','ironing'=>'Sedang Disetrika','ready'=>'Siap Diantar','delivering'=>'Sedang Diantar','delivered'=>'Cucian Diterima','cancelled'=>'Pesanan Dibatalkan']; @endphp
                {{ $statusLabels[$log->status] ?? ucfirst($log->status) }}
              </div>
              @if($log->notes)<div style="font-size:.8rem;color:var(--muted);margin-top:.2rem">{{ $log->notes }}</div>@endif
              <div style="font-size:.75rem;color:var(--muted);margin-top:.2rem">{{ $log->created_at->isoFormat('D MMM Y, HH:mm') }}</div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
    @endif

    {{-- ORDER DETAIL --}}
    <div class="card mb-5">
      <div class="card-header"><div class="card-title"><i class="fas fa-receipt" style="color:var(--primary)"></i> Detail Pesanan</div></div>
      <div class="card-body">
        <div style="display:flex;flex-direction:column;gap:.75rem;font-size:.875rem">
          <div style="display:flex;justify-content:space-between">
            <span class="text-muted">Layanan</span><span style="font-weight:600">{{ $order->service->name }}</span>
          </div>
          <div style="display:flex;justify-content:space-between">
            <span class="text-muted">Penjemputan</span>
            <span style="font-weight:600;text-align:right;max-width:280px">{{ $order->pickup_address }}</span>
          </div>
          @if($order->pickup_area)<div style="display:flex;justify-content:space-between"><span class="text-muted">Area</span><span style="font-weight:600">{{ $order->pickup_area }}</span></div>@endif
          @if($order->pickup_time)<div style="display:flex;justify-content:space-between"><span class="text-muted">Waktu Jemput</span><span style="font-weight:600">{{ $order->pickup_time->isoFormat('D MMM Y, HH:mm') }}</span></div>@endif
          @if($order->estimated_done_at)<div style="display:flex;justify-content:space-between"><span class="text-muted">Est. Selesai</span><span style="font-weight:600">{{ $order->estimated_done_at->isoFormat('D MMMM Y') }}</span></div>@endif
          @if($order->notes)<div style="display:flex;justify-content:space-between"><span class="text-muted">Catatan</span><span style="font-weight:600">{{ $order->notes }}</span></div>@endif
        </div>
        @if($order->total_price > 0)
        <div class="separator"></div>
        <div style="display:flex;flex-direction:column;gap:.625rem;font-size:.875rem">
          <div style="display:flex;justify-content:space-between">
            <span class="text-muted">{{ $order->weight_kg ? $order->weight_kg.' kg × Rp'.number_format($order->service->price_per_kg,0,',','.') : 'Subtotal' }}</span>
            <span>Rp{{ number_format($order->subtotal,0,',','.') }}</span>
          </div>
          @if($order->discount > 0)<div style="display:flex;justify-content:space-between"><span class="text-muted">Diskon</span><span style="color:var(--success)">-Rp{{ number_format($order->discount,0,',','.') }}</span></div>@endif
          <div style="display:flex;justify-content:space-between">
            <span class="text-muted">Antar Jemput</span><span style="color:var(--success)">Gratis</span>
          </div>
          <div style="display:flex;justify-content:space-between;border-top:1px solid var(--border);padding-top:.625rem">
            <span style="font-weight:700;font-size:1rem">Total</span>
            <span style="font-weight:800;font-size:1.125rem;color:var(--primary)">Rp{{ number_format($order->total_price,0,',','.') }}</span>
          </div>
        </div>
        @endif
      </div>
    </div>

    {{-- REVIEW FORM --}}
    @if($order->status === 'delivered' && !$order->reviewed_at)
    <div class="card mb-5" id="reviewBox" style="display:none;border:2px solid var(--primary)">
      <div class="card-header" style="background:var(--primary-light)">
        <div class="card-title" style="color:var(--primary)"><i class="fas fa-star"></i> Beri Ulasan</div>
      </div>
      <div class="card-body">
        <form method="POST" action="{{ route('customer.orders.review', $order) }}">
          @csrf
          <div class="form-group" style="text-align:center">
            <div style="font-size:.875rem;color:var(--muted);margin-bottom:.875rem">Bagaimana pengalaman Anda?</div>
            <div style="display:flex;justify-content:center;gap:.5rem;font-size:2.5rem;margin-bottom:.5rem" id="stars">
              @for($i=1;$i<=5;$i++)<span onclick="setR({{ $i }})" style="cursor:pointer;color:#e2e8f0;transition:color .1s">★</span>@endfor
            </div>
            <input type="hidden" name="rating" id="ratingVal" required>
          </div>
          <div class="form-group">
            <label class="form-label">Ceritakan pengalaman Anda</label>
            <textarea name="review" class="form-control" rows="3" placeholder="Apakah cucian bersih? Pelayanan memuaskan?..."></textarea>
          </div>
          <button type="submit" class="btn btn-primary w-full"><i class="fas fa-paper-plane"></i> Kirim Ulasan</button>
        </form>
      </div>
    </div>
    @elseif($order->rating)
    <div class="card" style="border:1px solid #fde68a;background:#fef9c3">
      <div class="card-body">
        <div style="display:flex;gap:.25rem;font-size:1.25rem;margin-bottom:.5rem">
          @for($i=1;$i<=5;$i++)<span style="color:{{ $i<=$order->rating?'#f59e0b':'#e2e8f0' }}">★</span>@endfor
        </div>
        <p style="font-size:.875rem;font-style:italic;color:var(--text)">"{{ $order->review }}"</p>
        <div style="font-size:.75rem;color:var(--muted);margin-top:.5rem">Ulasan dikirim {{ $order->reviewed_at->isoFormat('D MMMM Y') }}</div>
      </div>
    </div>
    @endif

    {{-- CANCEL --}}
    @if(in_array($order->status, ['pending','confirmed']))
    <div style="text-align:center;margin-top:1.5rem">
      <form method="POST" action="{{ route('customer.orders.cancel', $order) }}" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
        @csrf @method('PATCH')
        <button type="submit" style="background:none;border:none;color:var(--danger);font-size:.875rem;cursor:pointer;font-family:inherit;text-decoration:underline">
          Batalkan Pesanan Ini
        </button>
      </form>
    </div>
    @endif
  </div>
</div>
@push('scripts')
<script>
function setR(v){
  document.getElementById('ratingVal').value=v;
  document.querySelectorAll('#stars span').forEach((s,i)=>s.style.color=i<v?'#f59e0b':'#e2e8f0');
}
</script>
@endpush
@endsection

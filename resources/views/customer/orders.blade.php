{{-- resources/views/customer/orders.blade.php --}}
@extends('layouts.app')
@section('title','Riwayat Pesanan')
@section('content')
<div style="min-height:100vh;padding:5rem 2rem 4rem;background:var(--bg)">
  <div style="max-width:800px;margin:0 auto">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.75rem;flex-wrap:wrap;gap:1rem">
      <div>
        <a href="{{ route('customer.dashboard') }}" style="font-size:.8rem;color:var(--muted);display:flex;align-items:center;gap:.375rem;margin-bottom:.5rem">
          <i class="fas fa-arrow-left"></i> Dasbor
        </a>
        <h1 style="font-size:1.5rem;font-weight:800;color:var(--dark)">Riwayat Pesanan</h1>
      </div>
      <a href="{{ route('customer.orders.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Pesan Lagi</a>
    </div>

    {{-- FILTER STATUS --}}
    <div style="display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:1.5rem">
      @foreach([''=> 'Semua','pending'=>'Menunggu','processing'=>'Diproses','ready'=>'Siap','delivered'=>'Selesai','cancelled'=>'Dibatalkan'] as $val=>$label)
      <a href="{{ route('customer.orders') }}?status={{ $val }}" class="btn btn-sm {{ request('status')==$val ? 'btn-primary' : 'btn-light' }}">{{ $label }}</a>
      @endforeach
    </div>

    {{-- ORDER LIST --}}
    <div style="display:flex;flex-direction:column;gap:1rem">
      @forelse($orders as $order)
      <div class="card" style="transition:box-shadow .2s" onmouseover="this.style.boxShadow='var(--shadow)'" onmouseout="this.style.boxShadow=''">
        <div style="padding:1.25rem 1.5rem">
          <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:1rem;flex-wrap:wrap;gap:.5rem">
            <div>
              <div style="display:flex;align-items:center;gap:.625rem;margin-bottom:.375rem">
                <span style="font-weight:800;color:var(--primary)">{{ $order->order_number }}</span>
                <span class="badge {{ $order->status_badge['class'] }}">{{ $order->status_badge['label'] }}</span>
                @if($order->payment_status=='paid')<span class="badge badge-success"><i class="fas fa-check"></i> Lunas</span>@endif
              </div>
              <div style="font-size:.8125rem;color:var(--muted)">{{ $order->created_at->isoFormat('D MMMM Y') }}</div>
            </div>
            @if($order->total_price > 0)
            <div style="text-align:right">
              <div style="font-weight:800;font-size:1.0625rem;color:var(--dark)">Rp{{ number_format($order->total_price,0,',','.') }}</div>
              <div style="font-size:.75rem;color:var(--muted)">{{ $order->weight_kg ? $order->weight_kg.' kg' : '' }}</div>
            </div>
            @endif
          </div>
          <div style="display:flex;align-items:center;gap:1.5rem;padding:.875rem;background:var(--bg);border-radius:var(--radius);margin-bottom:1rem;font-size:.8125rem;flex-wrap:wrap">
            <div><i class="fas fa-box" style="color:var(--muted);margin-right:.375rem"></i>{{ $order->service->name }}</div>
            @if($order->pickup_area)<div><i class="fas fa-map-pin" style="color:var(--muted);margin-right:.375rem"></i>{{ $order->pickup_area }}</div>@endif
            @if($order->estimated_done_at)<div><i class="fas fa-calendar-check" style="color:var(--muted);margin-right:.375rem"></i>Est. {{ $order->estimated_done_at->format('d M') }}</div>@endif
          </div>
          {{-- PROGRESS BAR --}}
          @if(!in_array($order->status, ['cancelled']))
          <div style="margin-bottom:1rem">
            <div style="height:5px;background:var(--border);border-radius:100px;overflow:hidden">
              <div style="height:100%;width:{{ $order->status_progress }}%;background:{{ $order->status=='delivered'?'var(--success)':'var(--primary)' }};border-radius:100px;transition:width .5s"></div>
            </div>
          </div>
          @endif
          <div style="display:flex;gap:.625rem;flex-wrap:wrap">
            <a href="{{ route('customer.orders.show', $order) }}" class="btn btn-light btn-sm">
              <i class="fas fa-eye"></i> Lihat Detail
            </a>
            @if(in_array($order->status, ['pending','confirmed']))
            <form method="POST" action="{{ route('customer.orders.cancel', $order) }}" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
              @csrf @method('PATCH')
              <button type="submit" class="btn btn-sm" style="background:#fee2e2;color:var(--danger);border:1px solid #fca5a5">
                <i class="fas fa-times"></i> Batalkan
              </button>
            </form>
            @endif
            @if($order->status == 'delivered' && !$order->reviewed_at)
            <button class="btn btn-primary btn-sm" onclick="showReviewModal({{ $order->id }}, '{{ $order->order_number }}')">
              <i class="fas fa-star"></i> Beri Ulasan
            </button>
            @endif
          </div>
        </div>
      </div>
      @empty
      <div style="text-align:center;padding:5rem 2rem;color:var(--muted)">
        <div style="font-size:3rem;margin-bottom:1rem">📭</div>
        <div style="font-weight:700;font-size:1.125rem;margin-bottom:.5rem;color:var(--dark)">Belum Ada Pesanan</div>
        <div style="margin-bottom:1.5rem">Yuk, mulai pesanan laundry pertama Anda!</div>
        <a href="{{ route('customer.orders.create') }}" class="btn btn-primary">Pesan Sekarang</a>
      </div>
      @endforelse
    </div>
    @if($orders->hasPages())
    <div style="margin-top:1.5rem">{{ $orders->links() }}</div>
    @endif
  </div>
</div>

{{-- REVIEW MODAL --}}
<div class="modal-overlay" id="reviewModal" style="display:none" onclick="if(event.target===this)this.style.display='none'">
  <div class="modal-box" style="max-width:440px">
    <div class="modal-header">
      <div class="modal-title"><i class="fas fa-star" style="color:var(--warning)"></i> Beri Ulasan</div>
      <button class="modal-close" onclick="document.getElementById('reviewModal').style.display='none'"><i class="fas fa-times"></i></button>
    </div>
    <form id="reviewForm" method="POST">
      @csrf
      <div class="modal-body">
        <div style="text-align:center;margin-bottom:1.5rem">
          <div style="font-size:.875rem;color:var(--muted);margin-bottom.75rem">Pesanan <strong id="reviewOrderNum">—</strong></div>
          <div style="display:flex;justify-content:center;gap:.375rem;font-size:2rem;margin-top:.75rem" id="starContainer">
            @for($i=1;$i<=5;$i++)
            <span class="star-btn" data-val="{{ $i }}" onclick="setRating({{ $i }})" style="cursor:pointer;color:#e2e8f0;transition:color .1s">★</span>
            @endfor
          </div>
          <input type="hidden" name="rating" id="ratingInput" required>
          <div style="font-size:.8rem;color:var(--muted);margin-top:.5rem" id="ratingLabel">Klik bintang untuk memberi nilai</div>
        </div>
        <div class="form-group">
          <label class="form-label">Tulis Ulasan (opsional)</label>
          <textarea name="review" class="form-control" rows="3" placeholder="Ceritakan pengalaman Anda..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" onclick="document.getElementById('reviewModal').style.display='none'">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Kirim Ulasan</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function showReviewModal(orderId, orderNum) {
  document.getElementById('reviewOrderNum').textContent = orderNum;
  document.getElementById('reviewForm').action = '/customer/orders/' + orderId + '/review';
  setRating(0);
  document.getElementById('reviewModal').style.display = 'flex';
}
function setRating(val) {
  document.getElementById('ratingInput').value = val;
  const labels = ['','Sangat Buruk','Buruk','Cukup','Bagus','Sangat Bagus!'];
  document.getElementById('ratingLabel').textContent = val ? labels[val] : 'Klik bintang untuk memberi nilai';
  document.querySelectorAll('.star-btn').forEach((s,i) => {
    s.style.color = i < val ? '#f59e0b' : '#e2e8f0';
  });
}
</script>
@endpush
@endsection

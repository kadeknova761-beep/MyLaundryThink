@extends('layouts.admin')
@section('title', 'Detail Pesanan')
@section('content')
<div class="page-header">
  <div>
    <div class="breadcrumb">
      <a href="{{ route('staff.dashboard') }}">Dashboard</a>
      <i class="fas fa-chevron-right" style="font-size:.6rem"></i>
      <a href="{{ route('staff.orders') }}">Pesanan</a>
      <i class="fas fa-chevron-right" style="font-size:.6rem"></i>
      {{ $order->order_number }}
    </div>
    <h1 class="page-title">{{ $order->order_number }}</h1>
    <p class="page-desc">
      <span class="badge {{ $order->status_badge['class'] }}">{{ $order->status_badge['label'] }}</span>
      &nbsp;Dibuat {{ $order->created_at->isoFormat('D MMMM Y, HH:mm') }}
    </p>
  </div>
  <a href="{{ route('staff.orders') }}" class="btn btn-light"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem">
  {{-- LEFT COLUMN --}}
  <div style="display:flex;flex-direction:column;gap:1.5rem">

    {{-- ORDER PROGRESS --}}
    <div class="card">
      <div class="card-header">
        <div class="card-title"><i class="fas fa-route" style="color:var(--primary)"></i> Progress Pesanan</div>
        <span style="font-size:.8rem;color:var(--muted)">{{ $order->status_progress }}% selesai</span>
      </div>
      <div class="card-body">
        <div style="height:8px;background:var(--border);border-radius:100px;overflow:hidden;margin-bottom:1.5rem">
          <div style="height:100%;width:{{ $order->status_progress }}%;background:linear-gradient(90deg,var(--primary),var(--success));border-radius:100px;transition:width .5s"></div>
        </div>
        <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:.5rem;text-align:center;font-size:.7rem">
          @foreach(['pending'=>'Menunggu','picked_up'=>'Dijemput','processing'=>'Diproses','ready'=>'Siap','delivered'=>'Selesai'] as $s=>$l)
          @php $active = in_array($order->status, array_slice(array_keys(['pending'=>'','confirmed'=>'','picked_up'=>'','processing'=>'','washing'=>'','drying'=>'','ironing'=>'','ready'=>'','delivering'=>'','delivered'=>'']), 0, array_search($s, array_keys(['pending'=>'','confirmed'=>'','picked_up'=>'','processing'=>'','washing'=>'','drying'=>'','ironing'=>'','ready'=>'','delivering'=>'','delivered'=>'']))+1)); @endphp
          <div>
            <div style="width:32px;height:32px;border-radius:50%;margin:0 auto .375rem;display:flex;align-items:center;justify-content:center;font-size:.75rem;
              {{ $order->status === $s ? 'background:var(--primary);color:#fff;box-shadow:0 0 0 4px rgba(37,99,235,.2)' : ($active ? 'background:var(--success);color:#fff' : 'background:var(--border);color:var(--muted)') }}">
              <i class="fas fa-check"></i>
            </div>
            <span style="color:{{ $active ? 'var(--dark)' : 'var(--muted)' }};font-weight:{{ $active ? '600':'400' }}">{{ $l }}</span>
          </div>
          @endforeach
        </div>
      </div>
    </div>

    {{-- UPDATE STATUS --}}
    @if(!in_array($order->status, ['delivered','cancelled']))
    <div class="card">
      <div class="card-header"><div class="card-title"><i class="fas fa-edit" style="color:var(--primary)"></i> Perbarui Status</div></div>
      <div class="card-body">
        <form method="POST" action="{{ route('staff.orders.status', $order) }}">
          @csrf @method('PATCH')
          <div class="form-row cols-2">
            <div class="form-group">
              <label class="form-label">Status Baru *</label>
              <select name="status" class="form-control" required>
                @if($order->is_walkin)
                  {{-- Status khusus WALK-IN --}}
                  <option value="processing"     {{ $order->status=='processing'?'selected':'' }}>⚙️ Diproses</option>
                  <option value="washing"        {{ $order->status=='washing'?'selected':'' }}>🫧 Sedang Dicuci</option>
                  <option value="drying"         {{ $order->status=='drying'?'selected':'' }}>💨 Sedang Dikeringkan</option>
                  <option value="ironing"        {{ $order->status=='ironing'?'selected':'' }}>👔 Sedang Disetrika</option>
                  <option value="ready_pickup"   {{ $order->status=='ready_pickup'?'selected':'' }}>📦 Siap Diambil Customer</option>
                  <option value="picked_by_cust" {{ $order->status=='picked_by_cust'?'selected':'' }}>✅ Sudah Diambil Customer</option>
                  <option value="cancelled"      {{ $order->status=='cancelled'?'selected':'' }}>❌ Dibatalkan</option>
                @else
                  {{-- Status untuk ANTAR JEMPUT --}}
                  <option value="confirmed"  {{ $order->status=='confirmed'?'selected':'' }}>✅ Dikonfirmasi</option>
                  <option value="picked_up"  {{ $order->status=='picked_up'?'selected':'' }}>🚗 Sudah Dijemput</option>
                  <option value="processing" {{ $order->status=='processing'?'selected':'' }}>⚙️ Diproses</option>
                  <option value="washing"    {{ $order->status=='washing'?'selected':'' }}>🫧 Sedang Dicuci</option>
                  <option value="drying"     {{ $order->status=='drying'?'selected':'' }}>💨 Sedang Dikeringkan</option>
                  <option value="ironing"    {{ $order->status=='ironing'?'selected':'' }}>👔 Sedang Disetrika</option>
                  <option value="ready"      {{ $order->status=='ready'?'selected':'' }}>📦 Siap Diantar</option>
                  <option value="delivering" {{ $order->status=='delivering'?'selected':'' }}>🛵 Sedang Diantar</option>
                  <option value="delivered"  {{ $order->status=='delivered'?'selected':'' }}>🎉 Sudah Diterima</option>
                  <option value="cancelled"  {{ $order->status=='cancelled'?'selected':'' }}>❌ Dibatalkan</option>
                @endif
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Catatan untuk Pelanggan</label>
              <input type="text" name="notes" class="form-control" placeholder="Opsional..." value="{{ $order->staff_notes }}">
            </div>
          </div>
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Status</button>
        </form>
      </div>
    </div>

    {{-- UPDATE WEIGHT --}}
    @if(!$order->weight_kg && $order->service->price_per_kg)
    <div class="card" style="border:2px solid var(--warning)">
      <div class="card-header" style="background:#fef9c3">
        <div class="card-title" style="color:#92400e"><i class="fas fa-weight"></i> Input Berat Cucian</div>
      </div>
      <div class="card-body">
        <p style="font-size:.875rem;color:var(--muted);margin-bottom:1rem">Masukkan berat actual cucian untuk menghitung harga final.</p>
        <form method="POST" action="{{ route('staff.orders.weight', $order) }}">
          @csrf @method('PATCH')
          <div style="display:flex;gap:.75rem;align-items:flex-end">
            <div style="flex:1">
              <label class="form-label">Berat (kg) *</label>
              <input type="number" name="weight_kg" class="form-control" step="0.1" min="0.1" placeholder="0.0" required>
            </div>
            <button type="submit" class="btn btn-warning" style="color:#fff">
              <i class="fas fa-calculator"></i> Hitung Harga
            </button>
          </div>
        </form>
      </div>
    </div>
    @endif
    @endif

    {{-- STATUS LOG --}}
    <div class="card">
      <div class="card-header"><div class="card-title"><i class="fas fa-history" style="color:var(--primary)"></i> Riwayat Status</div></div>
      <div class="card-body" style="padding:1.25rem">
        <div style="display:flex;flex-direction:column;gap:0">
          @foreach($order->statusLogs->sortByDesc('created_at') as $log)
          <div style="display:flex;gap:1rem;padding-bottom:1.25rem;position:relative">
            @if(!$loop->last)
            <div style="position:absolute;left:15px;top:34px;bottom:0;width:2px;background:var(--border)"></div>
            @endif
            <div style="width:32px;height:32px;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-size:.75rem;flex-shrink:0;z-index:1">
              <i class="fas fa-check"></i>
            </div>
            <div style="padding-top:.25rem">
              <div style="font-weight:700;font-size:.875rem">{{ ucfirst($log->status) }}</div>
              @if($log->notes)<div style="font-size:.8rem;color:var(--muted);margin-top:.2rem">{{ $log->notes }}</div>@endif
              <div style="font-size:.75rem;color:var(--muted);margin-top:.2rem">
                {{ $log->user->name ?? 'Sistem' }} · {{ $log->created_at->isoFormat('D MMM Y, HH:mm') }}
              </div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>

  {{-- RIGHT COLUMN --}}
  <div style="display:flex;flex-direction:column;gap:1.5rem">

    {{-- CUSTOMER INFO --}}
    <div class="card">
      <div class="card-header"><div class="card-title"><i class="fas fa-user" style="color:var(--primary)"></i> Info Pelanggan</div></div>
      <div class="card-body">
        <div style="display:flex;align-items:center;gap:.875rem;margin-bottom:1.25rem">
          <img src="{{ $order->customer->avatar_url }}" class="avatar" width="48" height="48">
          <div>
            <div style="font-weight:700">{{ $order->customer->name }}</div>
            <div style="font-size:.8rem;color:var(--muted)">{{ $order->customer->email }}</div>
          </div>
        </div>
        <div style="display:flex;flex-direction:column;gap:.5rem;font-size:.875rem">
          <div style="display:flex;gap:.625rem"><i class="fas fa-phone" style="color:var(--muted);width:16px;margin-top:.2rem"></i><span>{{ $order->customer->phone }}</span></div>
          <div style="display:flex;gap:.625rem"><i class="fas fa-map-marker-alt" style="color:var(--muted);width:16px;margin-top:.2rem"></i><span>{{ $order->pickup_address }}</span></div>
          @if($order->pickup_time)<div style="display:flex;gap:.625rem"><i class="fas fa-clock" style="color:var(--muted);width:16px;margin-top:.2rem"></i><span>Jemput: {{ $order->pickup_time->isoFormat('D MMM Y, HH:mm') }}</span></div>@endif
        </div>
        <div class="separator"></div>
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/','',$order->customer->phone) }}" target="_blank" class="btn btn-sm w-full" style="background:#25D366;color:#fff">
          <i class="fab fa-whatsapp"></i> Chat WhatsApp
        </a>
      </div>
    </div>

    {{-- ORDER SUMMARY --}}
    <div class="card">
      <div class="card-header"><div class="card-title"><i class="fas fa-receipt" style="color:var(--primary)"></i> Ringkasan Pesanan</div></div>
      <div class="card-body">
        <div style="display:flex;flex-direction:column;gap:.625rem;font-size:.875rem">
          <div style="display:flex;justify-content:space-between"><span class="text-muted">Layanan</span><span style="font-weight:600">{{ $order->service->name }}</span></div>
          @if($order->weight_kg)<div style="display:flex;justify-content:space-between"><span class="text-muted">Berat</span><span style="font-weight:600">{{ $order->weight_kg }} kg</span></div>@endif
          <div style="display:flex;justify-content:space-between"><span class="text-muted">Antar Jemput</span><span style="font-weight:600;color:var(--success)">{{ $order->is_pickup && $order->is_delivery ? 'Ya, Gratis' : 'Tidak' }}</span></div>
          @if($order->estimated_done_at)<div style="display:flex;justify-content:space-between"><span class="text-muted">Est. Selesai</span><span style="font-weight:600">{{ $order->estimated_done_at->isoFormat('D MMM Y') }}</span></div>@endif
        </div>
        @if($order->subtotal > 0)
        <div class="separator"></div>
        <div style="display:flex;flex-direction:column;gap:.5rem;font-size:.875rem">
          <div style="display:flex;justify-content:space-between"><span class="text-muted">Subtotal</span><span>Rp{{ number_format($order->subtotal,0,',','.') }}</span></div>
          @if($order->discount > 0)<div style="display:flex;justify-content:space-between"><span class="text-muted">Diskon</span><span style="color:var(--success)">-Rp{{ number_format($order->discount,0,',','.') }}</span></div>@endif
          <div style="display:flex;justify-content:space-between;padding-top:.5rem;border-top:1px solid var(--border)">
            <span style="font-weight:700">Total</span>
            <span style="font-weight:800;font-size:1rem;color:var(--primary)">Rp{{ number_format($order->total_price,0,',','.') }}</span>
          </div>
        </div>
        <div style="margin-top:.875rem">
          <span class="badge {{ $order->payment_status=='paid'?'badge-success':($order->payment_status=='refunded'?'badge-info':'badge-warning') }}">
            <i class="fas fa-{{ $order->payment_status=='paid'?'check':'clock' }}"></i>
            {{ $order->payment_status=='paid'?'Lunas':($order->payment_status=='refunded'?'Refund':'Belum Dibayar') }}
          </span>
        </div>
        @endif
        @if($order->notes)
        <div class="separator"></div>
        <div style="font-size:.8rem"><span class="text-muted">Catatan:</span> {{ $order->notes }}</div>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection

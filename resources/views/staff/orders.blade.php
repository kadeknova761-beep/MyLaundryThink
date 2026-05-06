@extends('layouts.admin')
@section('title','Daftar Pesanan')
@section('content')
<div class="page-header">
  <div>
    <div class="breadcrumb"><a href="{{ route('staff.dashboard') }}">Dashboard</a> <i class="fas fa-chevron-right" style="font-size:.6rem"></i> Pesanan</div>
    <h1 class="page-title">{{ request('mine') ? 'Tugas Saya' : 'Daftar Pesanan' }}</h1>
  </div>
  <div style="display:flex;gap:.5rem">
    <a href="{{ route('staff.orders') }}?mine=1&tab={{ $tab }}" class="btn {{ request('mine') ? 'btn-primary' : 'btn-light' }} btn-sm">
      <i class="fas fa-user"></i> Tugas Saya
    </a>
    <a href="{{ route('staff.orders') }}?tab={{ $tab }}" class="btn {{ !request('mine') ? 'btn-primary' : 'btn-light' }} btn-sm">
      <i class="fas fa-list"></i> Semua
    </a>
  </div>
</div>

{{-- TAB AKTIF / HISTORI --}}
<div style="display:flex;gap:0;margin-bottom:1.5rem;background:#fff;border:1px solid var(--border);border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow-sm)">
  <a href="{{ route('staff.orders') }}?tab=active{{ request('mine')?'&mine=1':'' }}"
     style="flex:1;display:flex;align-items:center;justify-content:center;gap:.625rem;padding:.875rem 1rem;font-size:.875rem;font-weight:600;border-right:1px solid var(--border);transition:all .15s;
     {{ $tab==='active' ? 'background:var(--primary);color:#fff' : 'color:var(--muted)' }}">
    <i class="fas fa-clock"></i> Pesanan Aktif
    <span style="padding:.15rem .5rem;border-radius:100px;font-size:.7rem;font-weight:700;
      {{ $tab==='active' ? 'background:rgba(255,255,255,.25);color:#fff' : 'background:var(--primary-light);color:var(--primary)' }}">
      {{ $activeCount }}
    </span>
  </a>
  <a href="{{ route('staff.orders') }}?tab=ready{{ request('mine')?'&mine=1':'' }}"
    style="flex:1;display:flex;align-items:center;justify-content:center;gap:.625rem;padding:.875rem 1rem;font-size:.875rem;font-weight:600;border-right:1px solid var(--border);transition:all .15s;
    {{ $tab==='ready' ? 'background:#f59e0b;color:#fff' : 'color:var(--muted)' }}">
    <i class="fas fa-box-open"></i> Siap Diambil
    @if($readyCount > 0)
    <span style="padding:.15rem .5rem;border-radius:100px;font-size:.7rem;font-weight:700;background:#fef9c3;color:#92400e">
      {{ $readyCount }}
    </span>
    @endif
  </a>
  <a href="{{ route('staff.orders') }}?tab=history{{ request('mine')?'&mine=1':'' }}"
     style="flex:1;display:flex;align-items:center;justify-content:center;gap:.625rem;padding:.875rem 1rem;font-size:.875rem;font-weight:600;transition:all .15s;
     {{ $tab==='history' ? 'background:#10b981;color:#fff' : 'color:var(--muted)' }}">
    <i class="fas fa-history"></i> Histori Selesai
    <span style="padding:.15rem .5rem;border-radius:100px;font-size:.7rem;font-weight:700;
      {{ $tab==='history' ? 'background:rgba(255,255,255,.25);color:#fff' : 'background:#d1fae5;color:#065f46' }}">
      {{ $historyCount }}
    </span>
  </a>
</div>

{{-- SEARCH & FILTER --}}
<div class="card mb-5">
  <div class="card-body" style="padding:1.25rem">
    <form method="GET" action="{{ route('staff.orders') }}" style="display:flex;gap:.875rem;align-items:flex-end;flex-wrap:wrap">
      <input type="hidden" name="tab" value="{{ $tab }}">
      @if(request('mine'))<input type="hidden" name="mine" value="1">@endif
      <div style="flex:2;min-width:200px">
        <label class="form-label">Cari</label>
        <div style="position:relative">
          <i class="fas fa-search" style="position:absolute;left:.875rem;top:50%;transform:translateY(-50%);color:var(--muted);font-size:.8rem"></i>
          <input type="text" name="search" class="form-control" style="padding-left:2.5rem" placeholder="No. pesanan, nama, HP..." value="{{ request('search') }}">
        </div>
      </div>
      @if($tab === 'active')
      <div>
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
          <option value="">Semua Aktif</option>
          <option value="pending"      {{ request('status')=='pending'?'selected':'' }}>⏳ Menunggu</option>
          <option value="confirmed"    {{ request('status')=='confirmed'?'selected':'' }}>✅ Dikonfirmasi</option>
          <option value="picked_up"    {{ request('status')=='picked_up'?'selected':'' }}>🚗 Dijemput</option>
          <option value="processing"   {{ request('status')=='processing'?'selected':'' }}>⚙️ Diproses</option>
          <option value="washing"      {{ request('status')=='washing'?'selected':'' }}>🫧 Dicuci</option>
          <option value="ironing"      {{ request('status')=='ironing'?'selected':'' }}>👔 Disetrika</option>
          <option value="ready"        {{ request('status')=='ready'?'selected':'' }}>📦 Siap Diantar</option>
          <option value="ready_pickup" {{ request('status')=='ready_pickup'?'selected':'' }}>📦 Siap Diambil</option>
          <option value="delivering"   {{ request('status')=='delivering'?'selected':'' }}>🛵 Diantar</option>
        </select>
      </div>
      @else
      <div>
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
          <option value="">Semua Selesai</option>
          <option value="delivered"      {{ request('status')=='delivered'?'selected':'' }}>🎉 Diterima</option>
          <option value="picked_by_cust" {{ request('status')=='picked_by_cust'?'selected':'' }}>✅ Diambil Customer</option>
          <option value="cancelled"      {{ request('status')=='cancelled'?'selected':'' }}>❌ Dibatalkan</option>
        </select>
      </div>
      @endif
      <div>
        <label class="form-label">Dari</label>
        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
      </div>
      <div>
        <label class="form-label">Sampai</label>
        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
      </div>
      <div style="display:flex;gap:.5rem">
        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Cari</button>
        <a href="{{ route('staff.orders') }}?tab={{ $tab }}" class="btn btn-light btn-sm"><i class="fas fa-times"></i></a>
      </div>
    </form>
  </div>
</div>

{{-- TABLE --}}
<div class="card">
  <div class="card-header">
    <div class="card-title">
      @if($tab === 'history')
        <i class="fas fa-history" style="color:var(--success)"></i> Histori Pesanan Selesai
      @else
        <i class="fas fa-clock" style="color:var(--primary)"></i> Pesanan Aktif
      @endif
      <span style="font-size:.8rem;color:var(--muted);font-weight:400">({{ $orders->total() }} pesanan)</span>
    </div>
    @if($tab === 'history')
    <span style="font-size:.75rem;color:var(--muted)"><i class="fas fa-info-circle"></i> Data histori tersimpan permanen</span>
    @endif
  </div>
  <div class="table-wrap" style="border:none;border-radius:0">
    <table>
      <thead>
        <tr>
          <th>No. Pesanan</th>
          <th>Pelanggan</th>
          <th>Layanan</th>
          <th>Tipe</th>
          <th>Berat</th>
          <th>Total</th>
          <th>Status</th>
          <th>{{ $tab === 'history' ? 'Selesai' : 'Dibuat' }}</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($orders as $order)
        <tr style="{{ $tab === 'history' ? 'opacity:.85' : '' }}">
          <td>
            <div style="font-weight:700;font-size:.8125rem;color:var(--primary)">{{ $order->order_number }}</div>
            @if($order->is_walkin)
              <span style="font-size:.7rem;background:#ede9fe;color:#6d28d9;padding:.125rem .5rem;border-radius:100px;font-weight:700">🏪 Walk-in</span>
            @else
              <span style="font-size:.7rem;background:#dbeafe;color:#1e40af;padding:.125rem .5rem;border-radius:100px;font-weight:700">🚗 Antar Jemput</span>
            @endif
          </td>
          <td>
            <div style="display:flex;align-items:center;gap:.5rem">
              <img src="{{ $order->customer->avatar_url }}" class="avatar" width="28" height="28">
              <div>
                <div style="font-weight:600;font-size:.8125rem">
                  {{ $order->walkin_name ?? $order->customer->name }}
                </div>
                <div style="font-size:.75rem;color:var(--muted)">
                  {{ $order->walkin_phone ?? $order->customer->phone }}
                </div>
              </div>
            </div>
          </td>
          <td style="font-size:.8125rem;font-weight:500">{{ $order->service->name }}</td>
          <td style="font-size:.8125rem;color:var(--muted)">{{ $order->pickup_area ?? 'Toko' }}</td>
          <td style="font-size:.8125rem">{{ $order->weight_kg ? $order->weight_kg.' kg' : '—' }}</td>
          <td style="font-weight:700;font-size:.8125rem">
            {{ $order->total_price > 0 ? 'Rp'.number_format($order->total_price,0,',','.') : '—' }}
          </td>
          <td>
            <span class="badge {{ $order->status_badge['class'] }}">{{ $order->status_badge['label'] }}</span>
          </td>
          <td style="font-size:.75rem;color:var(--muted)">
            @if($tab === 'history')
              {{ $order->done_at ? $order->done_at->format('d M Y') : $order->updated_at->format('d M Y') }}
            @else
              {{ $order->created_at->diffForHumans() }}
            @endif
          </td>
          <td>
            <div style="display:flex;gap:.375rem">
              <a href="{{ route('staff.orders.show', $order) }}" class="btn btn-primary btn-sm btn-icon" title="Detail">
                <i class="fas fa-arrow-right" style="font-size:.75rem"></i>
              </a>
              @if(!$order->staff_id && $tab === 'active')
              <form method="POST" action="{{ route('staff.orders.take', $order) }}">
                @csrf @method('PATCH')
                <button type="submit" class="btn btn-success btn-sm btn-icon" title="Ambil pesanan">
                  <i class="fas fa-hand-pointer" style="font-size:.75rem"></i>
                </button>
              </form>
              @endif
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="9" style="text-align:center;padding:4rem;color:var(--muted)">
            @if($tab === 'history')
              <i class="fas fa-history" style="font-size:2.5rem;display:block;margin-bottom:.875rem;opacity:.2"></i>
              <div style="font-weight:700;font-size:1rem;margin-bottom:.375rem">Belum Ada Histori</div>
              <div style="font-size:.875rem">Pesanan yang sudah selesai akan muncul di sini</div>
            @else
              <i class="fas fa-check-circle" style="font-size:2.5rem;display:block;margin-bottom:.875rem;color:var(--success);opacity:.4"></i>
              <div style="font-weight:700;font-size:1rem;margin-bottom:.375rem">Semua Beres!</div>
              <div style="font-size:.875rem">Tidak ada pesanan aktif saat ini</div>
            @endif
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($orders->hasPages())
  <div style="padding:1rem 1.5rem;border-top:1px solid var(--border)">
    {{ $orders->links() }}
  </div>
  @endif
</div>
@endsection
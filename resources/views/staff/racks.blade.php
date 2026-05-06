@extends('layouts.admin')
@section('title','Manajemen Rak')
@section('content')
<div class="page-header">
  <div>
    <h1 class="page-title">Manajemen Rak</h1>
    <p class="page-desc">Kelola tempat penyimpanan cucian di toko</p>
  </div>
  <button class="btn btn-primary" onclick="document.getElementById('addRackModal').style.display='flex'">
    <i class="fas fa-plus"></i> Tambah Rak
  </button>
</div>

{{-- STATS --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1.25rem;margin-bottom:1.75rem">
  <div class="stat-card green">
    <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
    <div class="stat-value">{{ $racks->where('status','available')->count() }}</div>
    <div class="stat-label">Rak Tersedia</div>
  </div>
  <div class="stat-card amber">
    <div class="stat-icon amber"><i class="fas fa-box"></i></div>
    <div class="stat-value">{{ $racks->where('status','occupied')->count() }}</div>
    <div class="stat-label">Rak Terisi</div>
  </div>
  <div class="stat-card blue">
    <div class="stat-icon blue"><i class="fas fa-th"></i></div>
    <div class="stat-value">{{ $racks->count() }}</div>
    <div class="stat-label">Total Rak</div>
  </div>
</div>

{{-- VISUAL RAK MAP --}}
<div class="card mb-5">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-map" style="color:var(--primary)"></i> Peta Rak</div>
    <div style="display:flex;gap:1rem;font-size:.8rem">
      <span style="display:flex;align-items:center;gap:.375rem"><span style="width:14px;height:14px;border-radius:4px;background:#d1fae5;border:1.5px solid #10b981;display:inline-block"></span>Tersedia</span>
      <span style="display:flex;align-items:center;gap:.375rem"><span style="width:14px;height:14px;border-radius:4px;background:#fef9c3;border:1.5px solid #f59e0b;display:inline-block"></span>Terisi</span>
      <span style="display:flex;align-items:center;gap:.375rem"><span style="width:14px;height:14px;border-radius:4px;background:#fee2e2;border:1.5px solid #ef4444;display:inline-block"></span>Maintenance</span>
    </div>
  </div>
  <div class="card-body">
    @foreach($racks->groupBy('location') as $location => $locationRacks)
    <div style="margin-bottom:1.5rem">
      <div style="font-size:.8rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);margin-bottom:.75rem">
        📍 {{ $location }}
      </div>
      <div style="display:flex;flex-wrap:wrap;gap:.625rem">
        @foreach($locationRacks as $rack)
        <div style="position:relative" class="rack-item">
          <div onclick="showRackDetail('{{ $rack->id }}')"
            style="width:72px;height:72px;border-radius:12px;display:flex;flex-direction:column;align-items:center;justify-content:center;cursor:pointer;border:2px solid {{ $rack->status==='available'?'#10b981':($rack->status==='occupied'?'#f59e0b':'#ef4444') }};background:{{ $rack->status==='available'?'#d1fae5':($rack->status==='occupied'?'#fef9c3':'#fee2e2') }};transition:all .2s"
            onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'">
            <div style="font-size:1.125rem;font-weight:800;color:{{ $rack->status==='available'?'#065f46':($rack->status==='occupied'?'#92400e':'#991b1b') }}">
              {{ $rack->code }}
            </div>
            @if($rack->status === 'occupied' && $rack->currentOrder)
            <div style="font-size:.6rem;color:#92400e;text-align:center;padding:0 4px;line-height:1.2">
              {{ Str::limit($rack->currentOrder->customer->name ?? $rack->currentOrder->walkin_name, 8) }}
            </div>
            @elseif($rack->status === 'available')
            <div style="font-size:.65rem;color:#065f46">Kosong</div>
            @endif
          </div>
        </div>
        @endforeach
      </div>
    </div>
    @endforeach
  </div>
</div>

{{-- TABEL PESANAN DI RAK --}}
<div class="card">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-list" style="color:var(--primary)"></i> Pesanan di Rak</div>
  </div>
  <div class="table-wrap" style="border:none;border-radius:0">
    <table>
      <thead>
        <tr><th>Rak</th><th>No. Pesanan</th><th>Pelanggan</th><th>Layanan</th><th>Status</th><th>Est. Selesai</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        @forelse($orders as $order)
        <tr>
          <td>
            <span style="display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:10px;background:var(--primary);color:#fff;font-weight:800;font-size:.875rem">
              {{ $order->rack_code }}
            </span>
          </td>
          <td style="font-weight:700;color:var(--primary);font-size:.8125rem">{{ $order->order_number }}</td>
          <td>
            <div style="font-weight:600;font-size:.8125rem">{{ $order->customer->name ?? $order->walkin_name }}</div>
            <div style="font-size:.75rem;color:var(--muted)">{{ $order->customer->phone ?? $order->walkin_phone }}</div>
          </td>
          <td style="font-size:.8125rem">{{ $order->service->name }}</td>
          <td><span class="badge {{ $order->status_badge['class'] }}">{{ $order->status_badge['label'] }}</span></td>
          <td style="font-size:.8125rem;color:var(--muted)">{{ $order->estimated_done_at?->format('d M Y') }}</td>
          <td>
            <div style="display:flex;gap:.375rem">
              <a href="{{ route('staff.orders.show', $order) }}" class="btn btn-light btn-sm btn-icon">
                <i class="fas fa-eye" style="font-size:.75rem"></i>
              </a>
              @php $rack = \App\Models\Rack::find($order->rack_id); @endphp
              @if($rack)
              <form method="POST" action="{{ route('staff.racks.clear', $rack) }}" onsubmit="return confirm('Kosongkan rak {{ $rack->code }}?')">
                @csrf
                <button type="submit" class="btn btn-sm btn-icon" style="background:#fef9c3;color:#92400e;border:none" title="Kosongkan rak">
                  <i class="fas fa-times" style="font-size:.75rem"></i>
                </button>
              </form>
              @endif
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" style="text-align:center;padding:3rem;color:var(--muted)">
          <i class="fas fa-box-open" style="font-size:2rem;display:block;margin-bottom:.75rem;opacity:.3"></i>
          Semua rak kosong
        </td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- RACK DETAIL MODAL --}}
<div class="modal-overlay" id="rackDetailModal" style="display:none" onclick="if(event.target===this)this.style.display='none'">
  <div class="modal-box" style="max-width:420px">
    <div class="modal-header">
      <div class="modal-title" id="rackModalTitle">Detail Rak</div>
      <button class="modal-close" onclick="document.getElementById('rackDetailModal').style.display='none'"><i class="fas fa-times"></i></button>
    </div>
    <div class="modal-body" id="rackModalBody">Loading...</div>
  </div>
</div>

{{-- ADD RACK MODAL --}}
<div class="modal-overlay" id="addRackModal" style="display:none" onclick="if(event.target===this)this.style.display='none'">
  <div class="modal-box">
    <div class="modal-header">
      <div class="modal-title"><i class="fas fa-plus" style="color:var(--primary)"></i> Tambah Rak Baru</div>
      <button class="modal-close" onclick="document.getElementById('addRackModal').style.display='none'"><i class="fas fa-times"></i></button>
    </div>
    <form method="POST" action="{{ route('staff.racks.store') }}">
      @csrf
      <div class="modal-body">
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label">Kode Rak *</label>
            <input type="text" name="code" class="form-control" placeholder="cth. A1, B3" style="text-transform:uppercase" required>
          </div>
          <div class="form-group">
            <label class="form-label">Kapasitas</label>
            <input type="number" name="capacity" class="form-control" value="3" min="1">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Label / Nama</label>
          <input type="text" name="label" class="form-control" placeholder="cth. Rak Baris A-1">
        </div>
        <div class="form-group">
          <label class="form-label">Lokasi di Toko</label>
          <input type="text" name="location" class="form-control" placeholder="cth. Baris A, Sudut Kiri">
        </div>
        <div class="form-group">
          <label class="form-label">Warna</label>
          <input type="color" name="color" class="form-control" value="#2563EB" style="height:42px;cursor:pointer">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" onclick="document.getElementById('addRackModal').style.display='none'">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
const racksData = @json($racks->keyBy('id'));
const ordersData = @json($orders->keyBy('rack_id'));

function showRackDetail(rackId) {
  const rack  = racksData[rackId];
  const order = Object.values(ordersData).find(o => o.rack_id == rackId);

  document.getElementById('rackModalTitle').innerHTML =
    `<i class="fas fa-th" style="color:var(--primary)"></i> Rak ${rack.code}`;

  let body = `
    <div style="text-align:center;margin-bottom:1.25rem">
      <div style="width:72px;height:72px;border-radius:16px;display:inline-flex;align-items:center;justify-content:center;font-size:1.75rem;font-weight:800;
        background:${rack.status==='available'?'#d1fae5':rack.status==='occupied'?'#fef9c3':'#fee2e2'};
        color:${rack.status==='available'?'#065f46':rack.status==='occupied'?'#92400e':'#991b1b'};
        border:3px solid ${rack.status==='available'?'#10b981':rack.status==='occupied'?'#f59e0b':'#ef4444'}">
        ${rack.code}
      </div>
      <div style="margin-top:.625rem;font-weight:700">${rack.label || rack.code}</div>
      <div style="font-size:.8rem;color:var(--muted)">${rack.location || ''}</div>
    </div>`;

  if (rack.status === 'occupied' && order) {
    body += `
    <div style="background:var(--bg);border-radius:var(--radius);padding:1rem;font-size:.875rem">
      <div style="font-weight:700;margin-bottom:.75rem;color:var(--dark)">Pesanan di Rak Ini:</div>
      <div style="display:flex;justify-content:space-between;margin-bottom:.375rem">
        <span style="color:var(--muted)">No. Pesanan</span>
        <span style="font-weight:700;color:var(--primary)">${order.order_number}</span>
      </div>
      <div style="display:flex;justify-content:space-between;margin-bottom:.375rem">
        <span style="color:var(--muted)">Pelanggan</span>
        <span style="font-weight:600">${order.walkin_name || (order.customer ? order.customer.name : '-')}</span>
      </div>
      <div style="margin-top:.875rem">
        <a href="/staff/orders/${order.id}" class="btn btn-primary btn-sm w-full">
          <i class="fas fa-eye"></i> Lihat Detail Pesanan
        </a>
      </div>
    </div>`;
  } else {
    body += `<div style="text-align:center;padding:1rem;color:var(--success);font-weight:600">
      <i class="fas fa-check-circle" style="font-size:1.5rem;display:block;margin-bottom:.5rem"></i>
      Rak kosong dan siap digunakan
    </div>`;
  }

  document.getElementById('rackModalBody').innerHTML = body;
  document.getElementById('rackDetailModal').style.display = 'flex';
}
</script>
@endpush
@endsection
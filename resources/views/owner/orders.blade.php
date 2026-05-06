@extends('layouts.admin')
@section('title', 'Manajemen Pesanan')

@section('content')
<div class="page-header">
  <div>
    <div class="breadcrumb"><a href="{{ route('owner.dashboard') }}">Dashboard</a> <i class="fas fa-chevron-right" style="font-size:.6rem"></i> Pesanan</div>
    <h1 class="page-title">Manajemen Pesanan</h1>
    <p class="page-desc">Kelola semua pesanan laundry masuk</p>
  </div>
</div>

{{-- FILTER --}}
<div class="card mb-5">
  <div class="card-body" style="padding:1.25rem">
    <form method="GET" action="{{ route('owner.orders') }}">
      <div style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr 1fr auto;gap:.875rem;align-items:end">
        <div>
          <label class="form-label">Cari</label>
          <div style="position:relative">
            <i class="fas fa-search" style="position:absolute;left:.875rem;top:50%;transform:translateY(-50%);color:var(--muted);font-size:.8rem"></i>
            <input type="text" name="search" class="form-control" style="padding-left:2.5rem" placeholder="No. pesanan, nama pelanggan..." value="{{ request('search') }}">
          </div>
        </div>
        <div>
          <label class="form-label">Status</label>
          <select name="status" class="form-control">
            <option value="">Semua Status</option>
            @foreach(['pending'=>'Menunggu','confirmed'=>'Dikonfirmasi','picked_up'=>'Dijemput','processing'=>'Diproses','washing'=>'Dicuci','drying'=>'Dikeringkan','ironing'=>'Disetrika','ready'=>'Siap','delivering'=>'Diantar','delivered'=>'Selesai','cancelled'=>'Dibatalkan'] as $val=>$lbl)
              <option value="{{ $val }}" {{ request('status')==$val?'selected':'' }}>{{ $lbl }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="form-label">Layanan</label>
          <select name="service_id" class="form-control">
            <option value="">Semua Layanan</option>
            @foreach($services as $s)
              <option value="{{ $s->id }}" {{ request('service_id')==$s->id?'selected':'' }}>{{ $s->name }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="form-label">Dari</label>
          <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
        </div>
        <div>
          <label class="form-label">Sampai</label>
          <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
        </div>
        <div style="display:flex;gap:.5rem">
          <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
          <a href="{{ route('owner.orders') }}" class="btn btn-light"><i class="fas fa-times"></i></a>
        </div>
      </div>
    </form>
  </div>
</div>

{{-- TABLE --}}
<div class="card">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-list" style="color:var(--primary)"></i> Daftar Pesanan ({{ $orders->total() }})</div>
  </div>
  <div class="table-wrap" style="border-radius:0;border:none">
    <table>
      <thead>
        <tr>
          <th>No. Pesanan</th>
          <th>Pelanggan</th>
          <th>Layanan</th>
          <th>Berat/Qty</th>
          <th>Total</th>
          <th>Pembayaran</th>
          <th>Staff</th>
          <th>Status</th>
          <th>Tanggal</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($orders as $order)
        <tr>
          <td>
            <div style="font-weight:700;font-size:.8125rem;color:var(--primary)">{{ $order->order_number }}</div>
            @if($order->is_pickup)<span style="font-size:.7rem;color:var(--success)"><i class="fas fa-truck"></i> Antar Jemput</span>@endif
          </td>
          <td>
            <div style="display:flex;align-items:center;gap:.5rem">
              <img src="{{ $order->customer->avatar_url }}" class="avatar" width="30" height="30">
              <div>
                <div style="font-weight:600;font-size:.8125rem">{{ $order->customer->name }}</div>
                <div style="font-size:.75rem;color:var(--muted)">{{ $order->customer->phone }}</div>
              </div>
            </div>
          </td>
          <td style="font-size:.8125rem;font-weight:500">{{ $order->service->name }}</td>
          <td style="font-size:.8125rem">
            @if($order->weight_kg){{ $order->weight_kg }} kg
            @elseif($order->quantity){{ $order->quantity }} item
            @else<span class="text-muted">—</span>@endif
          </td>
          <td>
            @if($order->total_price > 0)
              <span style="font-weight:700;font-size:.8125rem">Rp{{ number_format($order->total_price,0,',','.') }}</span>
            @else<span class="text-muted fs-sm">Belum ditimbang</span>@endif
          </td>
          <td>
            <span class="badge {{ $order->payment_status=='paid' ? 'badge-success' : ($order->payment_status=='refunded' ? 'badge-info' : 'badge-warning') }}">
              {{ $order->payment_status=='paid' ? 'Lunas' : ($order->payment_status=='refunded' ? 'Refund' : 'Belum Bayar') }}
            </span>
          </td>
          <td style="font-size:.8125rem">
            {{ $order->staff ? $order->staff->name : '—' }}
          </td>
          <td>
            <span class="badge {{ $order->status_badge['class'] }}">{{ $order->status_badge['label'] }}</span>
          </td>
          <td style="font-size:.8125rem;color:var(--muted)">{{ $order->created_at->format('d M Y') }}</td>
          <td>
            <div style="display:flex;gap:.375rem">
              <button class="btn btn-light btn-sm btn-icon" title="Detail" onclick="showOrderDetail({{ $order->id }})">
                <i class="fas fa-eye" style="font-size:.75rem"></i>
              </button>
              <button class="btn btn-primary btn-sm btn-icon" title="Ubah Status" onclick="showStatusModal({{ $order->id }}, '{{ $order->order_number }}', '{{ $order->status }}')">
                <i class="fas fa-edit" style="font-size:.75rem"></i>
              </button>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="10" style="text-align:center;color:var(--muted);padding:3rem">
          <i class="fas fa-inbox" style="font-size:2rem;display:block;margin-bottom:.75rem;opacity:.3"></i>
          Tidak ada pesanan ditemukan
        </td></tr>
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

{{-- STATUS MODAL --}}
<div class="modal-overlay" id="statusModal" style="display:none" onclick="if(event.target===this)this.style.display='none'">
  <div class="modal-box">
    <div class="modal-header">
      <div class="modal-title"><i class="fas fa-edit" style="color:var(--primary)"></i> Ubah Status Pesanan</div>
      <button class="modal-close" onclick="document.getElementById('statusModal').style.display='none'"><i class="fas fa-times"></i></button>
    </div>
    <form id="statusForm" method="POST">
      @csrf @method('PATCH')
      <div class="modal-body">
        <div style="background:var(--bg);border-radius:var(--radius);padding:.875rem;margin-bottom:1.25rem">
          <div style="font-size:.75rem;color:var(--muted)">Pesanan</div>
          <div style="font-weight:700;color:var(--dark)" id="modalOrderNum">—</div>
        </div>
        <div class="form-group">
          <label class="form-label">Status Baru</label>
          <select name="status" id="modalStatus" class="form-control" required>
            @foreach(['pending'=>'Menunggu','confirmed'=>'Dikonfirmasi','picked_up'=>'Dijemput','processing'=>'Diproses','washing'=>'Dicuci','drying'=>'Dikeringkan','ironing'=>'Disetrika','ready'=>'Siap Diambil','delivering'=>'Sedang Diantar','delivered'=>'Selesai/Diterima','cancelled'=>'Dibatalkan'] as $val=>$lbl)
              <option value="{{ $val }}">{{ $lbl }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Catatan (opsional)</label>
          <textarea name="notes" class="form-control" placeholder="Tambah catatan untuk pelanggan..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" onclick="document.getElementById('statusModal').style.display='none'">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function showStatusModal(id, num, currentStatus) {
  document.getElementById('modalOrderNum').textContent = num;
  document.getElementById('modalStatus').value = currentStatus;
  document.getElementById('statusForm').action = '/owner/orders/' + id + '/status';
  document.getElementById('statusModal').style.display = 'flex';
}
</script>
@endpush
@endsection

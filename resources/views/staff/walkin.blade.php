@extends('layouts.admin')
@section('title','Input Pesanan Walk-in')
@section('content')
<div class="page-header">
  <div>
    <div class="breadcrumb">
      <a href="{{ route('staff.dashboard') }}">Dashboard</a>
      <i class="fas fa-chevron-right" style="font-size:.6rem"></i> Walk-in
    </div>
    <h1 class="page-title">Input Pesanan Walk-in</h1>
    <p class="page-desc">Untuk pelanggan yang datang langsung ke toko</p>
  </div>
</div>

@if($errors->any())
<div class="alert alert-error">
  <i class="fas fa-exclamation-circle"></i>
  <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
</div>
@endif

<form method="POST" action="{{ route('staff.walkin.store') }}">
@csrf
<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem">

  {{-- KIRI --}}
  <div style="display:flex;flex-direction:column;gap:1.5rem">

    {{-- INFO PELANGGAN --}}
    <div class="card">
      <div class="card-header">
        <div class="card-title"><i class="fas fa-user" style="color:var(--primary)"></i> Info Pelanggan</div>
      </div>
      <div class="card-body">
        <div class="form-group">
          <label class="form-label">Nama Pelanggan *</label>
          <input type="text" name="walkin_name" class="form-control" placeholder="cth. Budi Santoso" value="{{ old('walkin_name') }}" required autofocus>
        </div>
        <div class="form-group">
          <label class="form-label">No. WhatsApp *</label>
          <div style="position:relative">
            <span style="position:absolute;left:1rem;top:50%;transform:translateY(-50%);font-size:.875rem;color:var(--muted)">+62</span>
            <input type="tel" name="walkin_phone" class="form-control" style="padding-left:3rem" placeholder="81234567890" value="{{ old('walkin_phone') }}" required>
          </div>
          <div style="font-size:.75rem;color:var(--muted);margin-top:.375rem">
            <i class="fas fa-info-circle"></i> Notifikasi WA akan dikirim ke nomor ini
          </div>
        </div>
        <div class="form-group" style="margin-bottom:0">
          <label style="display:flex;align-items:center;gap:.625rem;cursor:pointer;padding:.875rem;background:var(--bg);border-radius:var(--radius);border:1.5px solid var(--border)">
            <input type="checkbox" name="is_delivery" value="1" style="width:16px;height:16px;accent-color:var(--primary)">
            <div>
              <div style="font-weight:600;font-size:.875rem">Antar ke Rumah</div>
              <div style="font-size:.75rem;color:var(--muted)">Centang jika cucian mau diantar pulang</div>
            </div>
          </label>
        </div>
      </div>
    </div>

    {{-- LAYANAN --}}
    <div class="card">
      <div class="card-header">
        <div class="card-title"><i class="fas fa-concierge-bell" style="color:var(--primary)"></i> Pilih Layanan</div>
      </div>
      <div class="card-body">
        <div style="display:flex;flex-direction:column;gap:.625rem">
          @foreach($services as $svc)
          <label style="cursor:pointer">
            <input type="radio" name="service_id" value="{{ $svc->id }}" style="display:none" onchange="updatePrice({{ $svc->price_per_kg ?? 0 }}, {{ $svc->price_flat ?? 0 }}, '{{ $svc->type }}')">
            <div class="svc-opt" style="display:flex;align-items:center;justify-content:space-between;padding:.875rem 1rem;border:2px solid var(--border);border-radius:var(--radius);transition:all .15s">
              <div style="display:flex;align-items:center;gap:.75rem">
                <span style="font-size:1.25rem">{{ $svc->icon ?? '🧺' }}</span>
                <div>
                  <div style="font-weight:700;font-size:.875rem">{{ $svc->name }}</div>
                  <div style="font-size:.75rem;color:var(--muted)">Est. {{ $svc->estimated_days }} hari</div>
                </div>
              </div>
              <div style="font-weight:800;color:var(--primary);font-size:.9375rem">{{ $svc->price_display }}</div>
            </div>
          </label>
          @endforeach
        </div>
      </div>
    </div>
  </div>

  {{-- KANAN --}}
  <div style="display:flex;flex-direction:column;gap:1.5rem">

    {{-- DETAIL CUCIAN --}}
    <div class="card">
      <div class="card-header">
        <div class="card-title"><i class="fas fa-weight" style="color:var(--primary)"></i> Detail Cucian</div>
      </div>
      <div class="card-body">
        <div class="form-group">
          <label class="form-label">Berat Cucian (kg)</label>
          <div style="position:relative">
            <input type="number" name="weight_kg" id="weightInput" class="form-control" step="0.1" min="0.1" placeholder="0.0" value="{{ old('weight_kg') }}" oninput="calcTotal()">
            <span style="position:absolute;right:1rem;top:50%;transform:translateY(-50%);font-size:.8rem;color:var(--muted)">kg</span>
          </div>
          <div style="font-size:.75rem;color:var(--muted);margin-top:.375rem">Kosongkan jika belum ditimbang</div>
        </div>

        {{-- ESTIMASI HARGA --}}
        <div id="priceEstimate" style="display:none;background:var(--primary-light);border-radius:var(--radius);padding:1rem;margin-bottom:1.25rem">
          <div style="font-size:.75rem;color:var(--muted);margin-bottom:.25rem">Estimasi Total</div>
          <div id="priceDisplay" style="font-size:1.75rem;font-weight:800;color:var(--primary)">Rp0</div>
        </div>

        <div class="form-group">
          <label class="form-label">Catatan</label>
          <textarea name="notes" class="form-control" rows="2" placeholder="cth. Ada noda membandel, tolong pisahkan baju putih...">{{ old('notes') }}</textarea>
        </div>

        <div class="form-group" style="margin-bottom:0">
          <label class="form-label">Pembayaran Langsung</label>
          <select name="payment_method" class="form-control">
            <option value="">Bayar nanti saat selesai</option>
            <option value="tunai" {{ old('payment_method')=='tunai'?'selected':'' }}>💵 Tunai (Bayar Sekarang)</option>
            <option value="transfer" {{ old('payment_method')=='transfer'?'selected':'' }}>🏦 Transfer (Bayar Sekarang)</option>
            <option value="qris" {{ old('payment_method')=='qris'?'selected':'' }}>📱 QRIS (Bayar Sekarang)</option>
          </select>
        </div>
      </div>
    </div>

    {{-- PILIH RAK --}}
    <div class="card">
      <div class="card-header">
        <div class="card-title"><i class="fas fa-th" style="color:var(--primary)"></i> Assign ke Rak</div>
        <a href="{{ route('staff.racks') }}" class="btn btn-light btn-sm" target="_blank">Lihat Semua Rak</a>
      </div>
      <div class="card-body">
        <div class="form-group" style="margin-bottom:.875rem">
          <label class="form-label">Pilih Rak Penyimpanan</label>
          <select name="rack_id" class="form-control">
            <option value="">-- Pilih rak (opsional) --</option>
            @foreach($racks->groupBy('location') as $location => $locationRacks)
              <optgroup label="{{ $location }}">
                @foreach($locationRacks as $rack)
                  <option value="{{ $rack->id }}"
                    {{ $rack->status === 'occupied' ? 'disabled' : '' }}
                    {{ old('rack_id') == $rack->id ? 'selected' : '' }}>
                    {{ $rack->code }} - {{ $rack->label }}
                    {{ $rack->status === 'occupied' ? '(Terisi)' : '(Tersedia)' }}
                  </option>
                @endforeach
              </optgroup>
            @endforeach
          </select>
        </div>

        {{-- VISUAL RAK --}}
        <div style="font-size:.75rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:.625rem">
          Status Rak Saat Ini
        </div>
        <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:.375rem">
          @foreach($racks as $rack)
          <div style="aspect-ratio:1;border-radius:8px;display:flex;flex-direction:column;align-items:center;justify-content:center;font-size:.7rem;font-weight:700;cursor:pointer;border:2px solid {{ $rack->status==='available'?'#10b981':($rack->status==='occupied'?'#f59e0b':'#ef4444') }};background:{{ $rack->status==='available'?'#d1fae5':($rack->status==='occupied'?'#fef9c3':'#fee2e2') }};color:{{ $rack->status==='available'?'#065f46':($rack->status==='occupied'?'#92400e':'#991b1b') }}"
            title="{{ $rack->label }} - {{ $rack->status }}">
            {{ $rack->code }}
          </div>
          @endforeach
        </div>
        <div style="display:flex;gap:1rem;margin-top:.875rem;font-size:.75rem">
          <span style="display:flex;align-items:center;gap:.375rem"><span style="width:12px;height:12px;border-radius:3px;background:#d1fae5;border:1.5px solid #10b981;display:inline-block"></span>Tersedia</span>
          <span style="display:flex;align-items:center;gap:.375rem"><span style="width:12px;height:12px;border-radius:3px;background:#fef9c3;border:1.5px solid #f59e0b;display:inline-block"></span>Terisi</span>
          <span style="display:flex;align-items:center;gap:.375rem"><span style="width:12px;height:12px;border-radius:3px;background:#fee2e2;border:1.5px solid #ef4444;display:inline-block"></span>Maintenance</span>
        </div>
      </div>
    </div>

    <button type="submit" class="btn btn-primary btn-lg w-full" style="font-size:1rem">
      <i class="fas fa-check-circle"></i> Buat Pesanan Walk-in
    </button>
  </div>
</div>
</form>

@push('scripts')
<script>
let pricePerKg = 0;
let priceFlat  = 0;
let serviceType = '';

document.querySelectorAll('input[name="service_id"]').forEach(radio => {
  radio.addEventListener('change', () => {
    document.querySelectorAll('.svc-opt').forEach(o => {
      o.style.borderColor = 'var(--border)';
      o.style.background  = '';
    });
    radio.nextElementSibling.style.borderColor = 'var(--primary)';
    radio.nextElementSibling.style.background  = 'var(--primary-light)';
  });
});

function updatePrice(perKg, flat, type) {
  pricePerKg  = perKg;
  priceFlat   = flat;
  serviceType = type;
  calcTotal();
}

function calcTotal() {
  const weight = parseFloat(document.getElementById('weightInput').value) || 0;
  let total    = 0;

  if (pricePerKg > 0 && weight > 0) {
    total = pricePerKg * weight;
  } else if (priceFlat > 0) {
    total = priceFlat;
  }

  const el = document.getElementById('priceEstimate');
  if (total > 0) {
    el.style.display = 'block';
    document.getElementById('priceDisplay').textContent =
      'Rp' + total.toLocaleString('id-ID');
  } else {
    el.style.display = 'none';
  }
}
</script>
@endpush
@endsection
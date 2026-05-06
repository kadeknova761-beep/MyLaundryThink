@extends('layouts.app')
@section('title','Pesan Laundry')
@section('content')
<div style="min-height:100vh;padding:5rem 2rem 4rem;background:var(--bg)">
  <div style="max-width:700px;margin:0 auto">
    <div style="margin-bottom:1.5rem">
      <a href="{{ route('customer.dashboard') }}" style="display:inline-flex;align-items:center;gap:.5rem;font-size:.875rem;color:var(--muted);font-weight:500">
        <i class="fas fa-arrow-left"></i> Kembali ke Dasbor
      </a>
    </div>
    <h1 style="font-size:1.75rem;font-weight:800;color:var(--dark);margin-bottom:.375rem">Buat Pesanan Baru</h1>
    <p style="color:var(--muted);margin-bottom:2rem">Pilih layanan dan jadwalkan penjemputan cucian Anda</p>

    @if($errors->any())
      <div class="alert alert-error mb-5">
        <i class="fas fa-exclamation-circle"></i>
        <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
      </div>
    @endif

    <form method="POST" action="{{ route('customer.orders.store') }}" id="orderForm">
      @csrf

      {{-- STEP 1: SERVICE --}}
      <div class="card mb-5">
        <div class="card-header">
          <div class="card-title"><span style="width:26px;height:26px;border-radius:50%;background:var(--primary);color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:700;margin-right:.5rem">1</span> Pilih Layanan</div>
        </div>
        <div class="card-body">
          <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:.875rem">
            @foreach($services as $svc)
            <label style="cursor:pointer">
              <input type="radio" name="service_id" value="{{ $svc->id }}" {{ old('service_id', request('service'))==$svc->id?'checked':'' }} style="display:none" onchange="updateServiceInfo(this)">
              <div class="svc-option {{ old('service_id', request('service'))==$svc->id?'selected':'' }}" data-price="{{ $svc->price_per_kg ?? $svc->price_flat }}" data-type="{{ $svc->price_per_kg ? 'kg' : 'flat' }}" data-name="{{ $svc->name }}" style="border:2px solid var(--border);border-radius:var(--radius-lg);padding:1rem;transition:all .15s;position:relative">
                @if($svc->badge)<div style="position:absolute;top:.625rem;right:.625rem;background:var(--primary);color:#fff;font-size:.65rem;font-weight:700;padding:.2rem .5rem;border-radius:100px">{{ $svc->badge }}</div>@endif
                <div style="font-size:1.5rem;margin-bottom:.5rem">{{ $svc->icon ?? '🧺' }}</div>
                <div style="font-weight:700;font-size:.9rem;margin-bottom:.2rem">{{ $svc->name }}</div>
                <div style="font-size:.8rem;color:var(--primary);font-weight:700;margin-bottom:.375rem">{{ $svc->price_display }}</div>
                <div style="font-size:.75rem;color:var(--muted)">Est. {{ $svc->estimated_days }} hari</div>
              </div>
            </label>
            @endforeach
          </div>
        </div>
      </div>

      {{-- STEP 2: PICKUP --}}
      <div class="card mb-5">
        <div class="card-header">
          <div class="card-title"><span style="width:26px;height:26px;border-radius:50%;background:var(--primary);color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:700;margin-right:.5rem">2</span> Jadwal Penjemputan</div>
        </div>
        <div class="card-body">
          <div class="form-group">
            <label class="form-label">Area / Kelurahan *</label>
            <select name="pickup_area" class="form-control" required>
              <option value="">Pilih area penjemputan...</option>
              @foreach($areas as $area)
                <option value="{{ $area->name }}" {{ old('pickup_area')==$area->name?'selected':'' }}>{{ $area->name }}</option>
              @endforeach
              <option value="Lainnya (Hubungi kami)" {{ old('pickup_area')=='Lainnya (Hubungi kami)'?'selected':'' }}>Lainnya (Hubungi kami)</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Alamat Lengkap *</label>
            <textarea name="pickup_address" class="form-control" rows="2" placeholder="cth. Jl. Melati No. 5, RT 03/RW 02" required>{{ old('pickup_address', auth()->user()->address) }}</textarea>
          </div>
          <div class="form-row cols-2">
            <div class="form-group">
              <label class="form-label">Tanggal Jemput *</label>
              <input type="date" name="pickup_date" id="pickupDate" class="form-control" min="{{ date('Y-m-d', strtotime('+1 day')) }}" value="{{ old('pickup_date') }}" required onchange="updatePickupTime()">
            </div>
            <div class="form-group">
              <label class="form-label">Jam Jemput *</label>
              <select name="pickup_time_hour" id="pickupHour" class="form-control" required onchange="updatePickupTime()">
                <option value="">Pilih jam...</option>
                @for($h=8;$h<=20;$h++)
                  <option value="{{ sprintf('%02d',$h) }}" {{ old('pickup_time_hour')==sprintf('%02d',$h)?'selected':'' }}>{{ sprintf('%02d',$h) }}:00</option>
                @endfor
              </select>
            </div>
          </div>
          <input type="hidden" name="pickup_time" id="pickupTimeHidden">
        </div>
      </div>

      {{-- STEP 3: DELIVERY & PROMO --}}
      <div class="card mb-5">
        <div class="card-header">
          <div class="card-title"><span style="width:26px;height:26px;border-radius:50%;background:var(--primary);color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:700;margin-right:.5rem">3</span> Pengiriman & Promo</div>
        </div>
        <div class="card-body">
          <label style="display:flex;align-items:center;gap:.75rem;padding:.875rem;border:2px solid var(--border);border-radius:var(--radius);cursor:pointer;margin-bottom:1.25rem;transition:border-color .15s" id="deliveryToggle">
            <input type="checkbox" name="is_delivery" value="1" checked id="deliveryCheck" style="width:18px;height:18px;accent-color:var(--primary)">
            <div>
              <div style="font-weight:600;font-size:.9rem">Antar ke Rumah (Gratis)</div>
              <div style="font-size:.8rem;color:var(--muted)">Cucian bersih diantar langsung ke alamat Anda</div>
            </div>
            <span class="badge badge-success" style="margin-left:auto">Gratis</span>
          </label>

          <div class="form-group">
            <label class="form-label">Kode Promo (opsional)</label>
            <div style="display:flex;gap:.625rem">
              <input type="text" name="promo_code" id="promoCode" class="form-control" placeholder="Masukkan kode promo..." style="text-transform:uppercase" value="{{ old('promo_code') }}">
              <button type="button" class="btn btn-light" onclick="checkPromo()">Cek</button>
            </div>
            <div id="promoResult" style="margin-top:.5rem;font-size:.8rem;display:none"></div>
          </div>

          <div class="form-group">
            <label class="form-label">Catatan Tambahan (opsional)</label>
            <textarea name="notes" class="form-control" rows="2" placeholder="cth. Tolong setrika dengan rapi, ada pakaian delicate...">{{ old('notes') }}</textarea>
          </div>
        </div>
      </div>

      {{-- ORDER SUMMARY --}}
      <div class="card mb-5" id="orderSummary" style="border:2px solid var(--primary)">
        <div class="card-header" style="background:var(--primary-light)">
          <div class="card-title" style="color:var(--primary)"><i class="fas fa-receipt"></i> Ringkasan Pesanan</div>
        </div>
        <div class="card-body">
          <div style="display:flex;flex-direction:column;gap:.625rem;font-size:.875rem">
            <div style="display:flex;justify-content:space-between"><span class="text-muted">Layanan</span><span id="sumService" style="font-weight:600">—</span></div>
            <div style="display:flex;justify-content:space-between"><span class="text-muted">Harga</span><span id="sumPrice" style="font-weight:600">—</span></div>
            <div style="display:flex;justify-content:space-between"><span class="text-muted">Antar Jemput</span><span style="font-weight:600;color:var(--success)">Gratis</span></div>
          </div>
          <div style="background:var(--bg);border-radius:var(--radius);padding:.875rem;margin-top:1rem;font-size:.8rem;color:var(--muted)">
            <i class="fas fa-info-circle" style="color:var(--info)"></i> Harga final dihitung setelah cucian ditimbang oleh staff kami.
          </div>
        </div>
      </div>

      <button type="submit" class="btn btn-primary w-full btn-lg" id="submitBtn" style="font-size:1.0625rem">
        <i class="fas fa-check-circle"></i> Konfirmasi Pesanan
      </button>
    </form>
  </div>
</div>

@push('scripts')
<script>
// Service card selection
document.querySelectorAll('input[name="service_id"]').forEach(radio => {
  radio.addEventListener('change', () => {
    document.querySelectorAll('.svc-option').forEach(o => {
      o.style.borderColor = 'var(--border)';
      o.style.background = '';
    });
    radio.nextElementSibling.style.borderColor = 'var(--primary)';
    radio.nextElementSibling.style.background = 'var(--primary-light)';
  });
  if (radio.checked) {
    radio.nextElementSibling.style.borderColor = 'var(--primary)';
    radio.nextElementSibling.style.background = 'var(--primary-light)';
  }
});

function updateServiceInfo(radio) {
  const opt = radio.nextElementSibling;
  const name = opt.dataset.name;
  const price = parseInt(opt.dataset.price);
  const type = opt.dataset.type;
  document.getElementById('sumService').textContent = name;
  document.getElementById('sumPrice').textContent = 'Rp' + price.toLocaleString('id') + (type === 'kg' ? ' / kg' : ' / item');
}

function updatePickupTime() {
  const date = document.getElementById('pickupDate').value;
  const hour = document.getElementById('pickupHour').value;
  if (date && hour) {
    document.getElementById('pickupTimeHidden').value = date + ' ' + hour + ':00:00';
  }
}

function checkPromo() {
  const code = document.getElementById('promoCode').value.trim();
  const result = document.getElementById('promoResult');
  if (!code) return;
  fetch('{{ route("customer.promo.check") }}', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
    body: JSON.stringify({ code })
  }).then(r => r.json()).then(data => {
    result.style.display = 'block';
    if (data.valid) {
      result.style.color = 'var(--success)';
      result.innerHTML = '<i class="fas fa-check-circle"></i> Kode valid! ' + data.promo.description;
    } else {
      result.style.color = 'var(--danger)';
      result.innerHTML = '<i class="fas fa-times-circle"></i> ' + data.message;
    }
  });
}

// Initialize first selected service
const checkedService = document.querySelector('input[name="service_id"]:checked');
if (checkedService) updateServiceInfo(checkedService);
</script>
@endpush
@endsection

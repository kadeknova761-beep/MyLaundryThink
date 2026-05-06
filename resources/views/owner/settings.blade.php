@extends('layouts.admin')
@section('title','Pengaturan')
@section('content')
<div class="page-header">
  <div>
    <div class="breadcrumb"><a href="{{ route('owner.dashboard') }}">Dashboard</a> <i class="fas fa-chevron-right" style="font-size:.6rem"></i> Pengaturan</div>
    <h1 class="page-title">Pengaturan Sistem</h1>
    <p class="page-desc">Konfigurasi informasi bisnis dan preferensi aplikasi</p>
  </div>
</div>

<div style="display:grid;grid-template-columns:200px 1fr;gap:1.5rem;align-items:start">
  {{-- SIDEBAR TAB --}}
  <div class="card">
    <div style="padding:.75rem">
      @foreach(['general'=>['fas fa-store','Informasi Bisnis'],'contact'=>['fas fa-phone','Kontak'],'area'=>['fas fa-map','Area Layanan'],'promo'=>['fas fa-tag','Kode Promo']] as $tab=>[$icon,$label])
      <button onclick="showTab('{{ $tab }}')" id="tab-{{ $tab }}" class="tab-nav-btn" style="width:100%;display:flex;align-items:center;gap:.625rem;padding:.625rem .875rem;border-radius:var(--radius);border:none;background:none;cursor:pointer;font-size:.8125rem;font-weight:500;text-align:left;color:var(--muted);transition:all .15s;font-family:inherit;margin-bottom:.125rem">
        <i class="{{ $icon }}" style="width:16px"></i> {{ $label }}
      </button>
      @endforeach
    </div>
  </div>

  {{-- CONTENT --}}
  <div>
    <form method="POST" action="{{ route('owner.settings.update') }}" id="settingsForm">
      @csrf

      {{-- GENERAL --}}
      <div id="panel-general" class="tab-panel">
        <div class="card">
          <div class="card-header"><div class="card-title"><i class="fas fa-store" style="color:var(--primary)"></i> Informasi Bisnis</div></div>
          <div class="card-body">
            @if(session('success'))<div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>@endif
            <div class="form-row cols-2">
              <div class="form-group">
                <label class="form-label">Nama Bisnis</label>
                <input type="text" name="settings[app_name]" class="form-control" value="{{ $settings['app_name'] ?? 'MyLaundryThink' }}">
              </div>
              <div class="form-group">
                <label class="form-label">Tagline</label>
                <input type="text" name="settings[tagline]" class="form-control" value="{{ $settings['tagline'] ?? '' }}">
              </div>
            </div>
            <div class="form-row cols-2">
              <div class="form-group">
                <label class="form-label">Jam Operasional</label>
                <input type="text" name="settings[open_hours]" class="form-control" placeholder="08.00 - 21.00" value="{{ $settings['open_hours'] ?? '' }}">
              </div>
              <div class="form-group">
                <label class="form-label">Radius Antar Jemput (km)</label>
                <input type="number" name="settings[delivery_radius]" class="form-control" value="{{ $settings['delivery_radius'] ?? 3 }}" min="1">
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">Mode Maintenance</label>
              <div style="display:flex;align-items:center;gap:.75rem;padding:.875rem;background:var(--bg);border-radius:var(--radius);border:1.5px solid var(--border)">
                <label style="position:relative;width:44px;height:24px;display:inline-block">
                  <input type="checkbox" name="settings[maintenance_mode]" value="1" {{ ($settings['maintenance_mode']??'0')=='1'?'checked':'' }} style="opacity:0;width:0;height:0" onchange="this.parentElement.nextElementSibling.textContent=this.checked?'Aktif (website tidak bisa diakses)':'Nonaktif'">
                  <span style="position:absolute;inset:0;background:var(--border);border-radius:100px;cursor:pointer;transition:.3s;"></span>
                </label>
                <span style="font-size:.875rem">{{ ($settings['maintenance_mode']??'0')=='1'?'Aktif (website tidak bisa diakses)':'Nonaktif' }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- CONTACT --}}
      <div id="panel-contact" class="tab-panel" style="display:none">
        <div class="card">
          <div class="card-header"><div class="card-title"><i class="fas fa-phone" style="color:var(--primary)"></i> Informasi Kontak</div></div>
          <div class="card-body">
            <div class="form-group">
              <label class="form-label">Nomor Telepon</label>
              <input type="text" name="settings[phone]" class="form-control" placeholder="0812-3456-7890" value="{{ $settings['phone'] ?? '' }}">
            </div>
            <div class="form-group">
              <label class="form-label">Nomor WhatsApp (format internasional)</label>
              <div style="position:relative">
                <span style="position:absolute;left:1rem;top:50%;transform:translateY(-50%);font-size:.875rem;color:var(--muted)">+</span>
                <input type="text" name="settings[whatsapp]" class="form-control" style="padding-left:1.75rem" placeholder="6281234567890" value="{{ $settings['whatsapp'] ?? '' }}">
              </div>
              <div style="font-size:.75rem;color:var(--muted);margin-top:.375rem">Contoh: 6281234567890 (tanpa + dan spasi)</div>
            </div>
            <div class="form-group">
              <label class="form-label">Alamat Toko</label>
              <textarea name="settings[address]" class="form-control" rows="2">{{ $settings['address'] ?? '' }}</textarea>
            </div>
          </div>
        </div>
      </div>

      <div style="margin-top:1.25rem;display:flex;justify-content:flex-end">
        <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> Simpan Pengaturan</button>
      </div>
    </form>

    {{-- AREA MANAGEMENT --}}
    <div id="panel-area" class="tab-panel" style="display:none">
      <div class="card">
        <div class="card-header">
          <div class="card-title"><i class="fas fa-map" style="color:var(--primary)"></i> Area Layanan Antar Jemput</div>
          <button class="btn btn-primary btn-sm" onclick="document.getElementById('addAreaForm').style.display=document.getElementById('addAreaForm').style.display==='none'?'block':'none'">
            <i class="fas fa-plus"></i> Tambah Area
          </button>
        </div>
        <div class="card-body">
          <div id="addAreaForm" style="display:none;background:var(--bg);border-radius:var(--radius);padding:1.25rem;margin-bottom:1.25rem;border:1.5px dashed var(--border)">
            <form method="POST" action="/owner/settings/area">
              @csrf
              <div style="display:flex;gap:.75rem;align-items:flex-end">
                <div style="flex:1"><label class="form-label">Nama Area</label><input type="text" name="name" class="form-control" placeholder="cth. Kelurahan Sukamaju" required></div>
                <div style="flex:1"><label class="form-label">Kecamatan</label><input type="text" name="district" class="form-control" placeholder="cth. Jakarta Selatan"></div>
                <button type="submit" class="btn btn-primary">Simpan</button>
              </div>
            </form>
          </div>
          <div style="display:flex;flex-direction:column;gap:.625rem">
            @foreach($areas as $area)
            <div style="display:flex;align-items:center;justify-content:space-between;padding:.875rem 1rem;background:var(--bg);border-radius:var(--radius);border:1px solid var(--border)">
              <div>
                <div style="font-weight:600;font-size:.875rem">{{ $area->name }}</div>
                @if($area->district)<div style="font-size:.75rem;color:var(--muted)">{{ $area->district }}</div>@endif
              </div>
              <div style="display:flex;align-items:center;gap:.5rem">
                <span class="badge {{ $area->is_active?'badge-success':'badge-secondary' }}">{{ $area->is_active?'Aktif':'Nonaktif' }}</span>
              </div>
            </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>

    {{-- PROMO CODES --}}
    <div id="panel-promo" class="tab-panel" style="display:none">
      <div class="card">
        <div class="card-header">
          <div class="card-title"><i class="fas fa-tag" style="color:var(--primary)"></i> Kode Promo</div>
          <button class="btn btn-primary btn-sm" onclick="document.getElementById('addPromoModal').style.display='flex'"><i class="fas fa-plus"></i> Buat Promo</button>
        </div>
        <div class="table-wrap" style="border:none;border-radius:0">
          <table>
            <thead><tr><th>Kode</th><th>Tipe</th><th>Nilai</th><th>Min. Order</th><th>Pemakaian</th><th>Berlaku Sampai</th><th>Status</th></tr></thead>
            <tbody>
              @forelse($promos as $promo)
              <tr>
                <td><span style="font-family:monospace;font-weight:700;background:var(--bg);padding:.25rem .5rem;border-radius:6px;font-size:.8125rem">{{ $promo->code }}</span></td>
                <td style="font-size:.8125rem">{{ $promo->type==='percent'?'Persentase':'Nominal' }}</td>
                <td style="font-weight:700;font-size:.8125rem;color:var(--success)">
                  {{ $promo->type==='percent' ? $promo->value.'%' : 'Rp'.number_format($promo->value,0,',','.') }}
                </td>
                <td style="font-size:.8125rem">Rp{{ number_format($promo->min_order,0,',','.') }}</td>
                <td style="font-size:.8125rem">{{ $promo->usage_count }}{{ $promo->usage_limit ? '/'.$promo->usage_limit : '' }}x</td>
                <td style="font-size:.8125rem;color:var(--muted)">{{ $promo->expires_at ? $promo->expires_at->format('d M Y') : '∞' }}</td>
                <td><span class="badge {{ $promo->is_active?'badge-success':'badge-secondary' }}">{{ $promo->is_active?'Aktif':'Nonaktif' }}</span></td>
              </tr>
              @empty
              <tr><td colspan="7" style="text-align:center;padding:2rem;color:var(--muted)">Belum ada kode promo</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- ADD PROMO MODAL --}}
<div class="modal-overlay" id="addPromoModal" style="display:none" onclick="if(event.target===this)this.style.display='none'">
  <div class="modal-box">
    <div class="modal-header">
      <div class="modal-title"><i class="fas fa-tag" style="color:var(--primary)"></i> Buat Kode Promo</div>
      <button class="modal-close" onclick="document.getElementById('addPromoModal').style.display='none'"><i class="fas fa-times"></i></button>
    </div>
    <form method="POST" action="/owner/promo">
      @csrf
      <div class="modal-body">
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label">Kode Promo *</label>
            <input type="text" name="code" class="form-control" placeholder="cth. NEWUSER10" style="text-transform:uppercase" required>
          </div>
          <div class="form-group">
            <label class="form-label">Tipe Diskon *</label>
            <select name="type" class="form-control" required>
              <option value="percent">Persentase (%)</option>
              <option value="fixed">Nominal (Rp)</option>
            </select>
          </div>
        </div>
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label">Nilai Diskon *</label>
            <input type="number" name="value" class="form-control" placeholder="10" min="1" required>
          </div>
          <div class="form-group">
            <label class="form-label">Min. Order (Rp)</label>
            <input type="number" name="min_order" class="form-control" value="0" min="0">
          </div>
        </div>
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label">Batas Pemakaian</label>
            <input type="number" name="usage_limit" class="form-control" placeholder="Kosongkan = tidak terbatas">
          </div>
          <div class="form-group">
            <label class="form-label">Berlaku Sampai</label>
            <input type="date" name="expires_at" class="form-control" min="{{ date('Y-m-d') }}">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Deskripsi</label>
          <input type="text" name="description" class="form-control" placeholder="cth. Diskon 10% untuk pengguna baru">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" onclick="document.getElementById('addPromoModal').style.display='none'">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Promo</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function showTab(name) {
  document.querySelectorAll('.tab-panel').forEach(p => p.style.display='none');
  document.querySelectorAll('.tab-nav-btn').forEach(b => {
    b.style.background='none'; b.style.color='var(--muted)';
  });
  document.getElementById('panel-'+name).style.display='block';
  const btn = document.getElementById('tab-'+name);
  btn.style.background='var(--primary-light)';
  btn.style.color='var(--primary)';
}
showTab('general');
</script>
@endpush
@endsection

{{-- resources/views/owner/services.blade.php --}}
@extends('layouts.admin')
@section('title','Kelola Layanan')
@section('content')
<div class="page-header">
  <div>
    <div class="breadcrumb"><a href="{{ route('owner.dashboard') }}">Dashboard</a> <i class="fas fa-chevron-right" style="font-size:.6rem"></i> Layanan</div>
    <h1 class="page-title">Kelola Layanan</h1>
    <p class="page-desc">Atur paket layanan laundry yang tersedia</p>
  </div>
  <button class="btn btn-primary" onclick="document.getElementById('addSvcModal').style.display='flex'">
    <i class="fas fa-plus"></i> Tambah Layanan
  </button>
</div>
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1.25rem">
  @foreach($services as $svc)
  <div class="card">
    <div style="padding:1.5rem;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:1rem">
      <div style="width:50px;height:50px;border-radius:14px;background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-size:1.5rem">{{ $svc->icon ?? '🧺' }}</div>
      <div style="flex:1">
        <div style="font-weight:800;font-size:1rem">{{ $svc->name }}</div>
        <div style="font-size:.8rem;color:var(--muted)">{{ ucfirst($svc->type) }}</div>
      </div>
      <span class="badge {{ $svc->is_active ? 'badge-success' : 'badge-secondary' }}">{{ $svc->is_active ? 'Aktif':'Nonaktif' }}</span>
    </div>
    <div class="card-body">
      <div style="font-size:1.625rem;font-weight:800;color:var(--primary);margin-bottom:.875rem">{{ $svc->price_display }}</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:.5rem;font-size:.8rem;margin-bottom:1.25rem">
        <div style="background:var(--bg);padding:.5rem .875rem;border-radius:8px"><span class="text-muted">Est.</span> <strong>{{ $svc->estimated_days }} hari</strong></div>
        <div style="background:var(--bg);padding:.5rem .875rem;border-radius:8px"><span class="text-muted">Min.</span> <strong>{{ $svc->min_weight_kg }} kg</strong></div>
        @if($svc->is_express)<div style="background:#d1fae5;padding:.5rem .875rem;border-radius:8px;color:#065f46"><i class="fas fa-bolt"></i> <strong>Express</strong></div>@endif
        @if($svc->free_pickup)<div style="background:#dbeafe;padding:.5rem .875rem;border-radius:8px;color:#1e40af"><i class="fas fa-truck"></i> <strong>Gratis Jemput</strong></div>@endif
      </div>
      <div style="font-size:.8rem;color:var(--muted);margin-bottom:1.25rem">{{ $svc->description }}</div>
      <div style="display:flex;gap:.5rem">
        <button class="btn btn-light btn-sm" style="flex:1" onclick='showEditSvc({{ json_encode($svc) }})'>
          <i class="fas fa-edit"></i> Edit
        </button>
        <form method="POST" action="{{ route('owner.services.update', $svc) }}" style="flex:1">
          @csrf @method('PATCH')
          <input type="hidden" name="is_active" value="{{ $svc->is_active ? 0 : 1 }}">
          <button type="submit" class="btn {{ $svc->is_active ? 'btn-light' : 'btn-success' }} btn-sm w-full">
            {{ $svc->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
          </button>
        </form>
      </div>
    </div>
  </div>
  @endforeach
</div>

{{-- ADD SERVICE MODAL --}}
<div class="modal-overlay" id="addSvcModal" style="display:none" onclick="if(event.target===this)this.style.display='none'">
  <div class="modal-box" style="max-width:600px">
    <div class="modal-header">
      <div class="modal-title"><i class="fas fa-plus" style="color:var(--primary)"></i> Tambah Layanan Baru</div>
      <button class="modal-close" onclick="document.getElementById('addSvcModal').style.display='none'"><i class="fas fa-times"></i></button>
    </div>
    <form method="POST" action="{{ route('owner.services.store') }}">
      @csrf
      <div class="modal-body">
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label">Nama Layanan *</label>
            <input type="text" name="name" class="form-control" placeholder="cth. Laundry Kiloan" required>
          </div>
          <div class="form-group">
            <label class="form-label">Tipe *</label>
            <select name="type" class="form-control" required>
              @foreach(['kiloan','express','satuan','cuci_setrika','dry_clean'] as $t)
                <option value="{{ $t }}">{{ ucfirst(str_replace('_',' ',$t)) }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Deskripsi</label>
          <textarea name="description" class="form-control" placeholder="Deskripsi singkat layanan..." rows="2"></textarea>
        </div>
        <div class="form-row cols-3">
          <div class="form-group">
            <label class="form-label">Harga/kg (Rp)</label>
            <input type="number" name="price_per_kg" class="form-control" placeholder="0">
          </div>
          <div class="form-group">
            <label class="form-label">Harga Satuan (Rp)</label>
            <input type="number" name="price_flat" class="form-control" placeholder="0">
          </div>
          <div class="form-group">
            <label class="form-label">Min. Berat (kg)</label>
            <input type="number" name="min_weight_kg" class="form-control" value="1" min="1">
          </div>
        </div>
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label">Estimasi Hari *</label>
            <input type="number" name="estimated_days" class="form-control" value="2" min="1" required>
          </div>
          <div class="form-group">
            <label class="form-label">Icon (emoji)</label>
            <input type="text" name="icon" class="form-control" placeholder="👕">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Badge (opsional)</label>
          <input type="text" name="badge" class="form-control" placeholder="cth. Paling Laris">
        </div>
        <div style="display:flex;gap:1.5rem;flex-wrap:wrap">
          <label style="display:flex;align-items:center;gap:.5rem;font-size:.875rem;cursor:pointer">
            <input type="checkbox" name="is_express" value="1" style="accent-color:var(--primary);width:16px;height:16px"> Layanan Express
          </label>
          <label style="display:flex;align-items:center;gap:.5rem;font-size:.875rem;cursor:pointer">
            <input type="checkbox" name="free_pickup" value="1" checked style="accent-color:var(--primary);width:16px;height:16px"> Gratis Antar Jemput
          </label>
          <label style="display:flex;align-items:center;gap:.5rem;font-size:.875rem;cursor:pointer">
            <input type="checkbox" name="is_active" value="1" checked style="accent-color:var(--primary);width:16px;height:16px"> Aktif
          </label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" onclick="document.getElementById('addSvcModal').style.display='none'">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
      </div>
    </form>
  </div>
</div>

{{-- EDIT SERVICE MODAL --}}
<div class="modal-overlay" id="editSvcModal" style="display:none" onclick="if(event.target===this)this.style.display='none'">
  <div class="modal-box" style="max-width:600px">
    <div class="modal-header">
      <div class="modal-title"><i class="fas fa-edit" style="color:var(--primary)"></i> Edit Layanan</div>
      <button class="modal-close" onclick="document.getElementById('editSvcModal').style.display='none'"><i class="fas fa-times"></i></button>
    </div>
    <form id="editSvcForm" method="POST">
      @csrf @method('PATCH')
      <div class="modal-body">
        <div class="form-group"><label class="form-label">Nama Layanan</label><input type="text" name="name" id="editName" class="form-control"></div>
        <div class="form-group"><label class="form-label">Deskripsi</label><textarea name="description" id="editDesc" class="form-control" rows="2"></textarea></div>
        <div class="form-row cols-3">
          <div class="form-group"><label class="form-label">Harga/kg (Rp)</label><input type="number" name="price_per_kg" id="editPriceKg" class="form-control"></div>
          <div class="form-group"><label class="form-label">Harga Satuan</label><input type="number" name="price_flat" id="editPriceFlat" class="form-control"></div>
          <div class="form-group"><label class="form-label">Estimasi Hari</label><input type="number" name="estimated_days" id="editDays" class="form-control"></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" onclick="document.getElementById('editSvcModal').style.display='none'">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function showEditSvc(svc) {
  document.getElementById('editSvcForm').action = '/owner/services/' + svc.id;
  document.getElementById('editName').value = svc.name;
  document.getElementById('editDesc').value = svc.description || '';
  document.getElementById('editPriceKg').value = svc.price_per_kg || '';
  document.getElementById('editPriceFlat').value = svc.price_flat || '';
  document.getElementById('editDays').value = svc.estimated_days;
  document.getElementById('editSvcModal').style.display = 'flex';
}
</script>
@endpush
@endsection

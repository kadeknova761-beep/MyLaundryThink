@extends('layouts.admin')
@section('title','Struk Walk-in')

@section('content')
<div style="max-width:420px;margin:0 auto" id="pageContent">
  <div class="page-header" style="justify-content:center;text-align:center">
    <div>
      <div style="width:64px;height:64px;border-radius:50%;background:#d1fae5;display:flex;align-items:center;justify-content:center;font-size:1.75rem;margin:0 auto .875rem">✅</div>
      <h1 class="page-title">Pesanan Berhasil Dibuat!</h1>
    </div>
  </div>

  {{-- STRUK --}}
  <div class="card" style="border:2px dashed var(--border)" id="receipt">
    <div style="padding:1.5rem;text-align:center;border-bottom:2px dashed var(--border)">
      <div style="font-weight:800;font-size:1.125rem;color:var(--primary)">🧺 {{ \App\Models\Setting::get('app_name','MyLaundryThink') }}</div>
      <div style="font-size:.75rem;color:var(--muted);margin-top:.25rem">{{ \App\Models\Setting::get('address','') }}</div>
      <div style="font-size:.75rem;color:var(--muted)">{{ \App\Models\Setting::get('phone','') }}</div>
    </div>

    <div style="padding:1.5rem;border-bottom:2px dashed var(--border)">
      <div style="text-align:center;margin-bottom:1rem">
        <div style="font-size:.75rem;color:var(--muted)">NO. PESANAN</div>
        <div style="font-size:1.375rem;font-weight:800;color:var(--primary);letter-spacing:.05em">{{ $order->order_number }}</div>
        <div style="font-size:.75rem;color:var(--muted);margin-top:.25rem">{{ $order->created_at->format('d M Y, H:i') }}</div>
      </div>

      <div style="display:flex;flex-direction:column;gap:.5rem;font-size:.875rem">
        <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">Pelanggan</span><span style="font-weight:600">{{ $order->walkin_name }}</span></div>
        <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">No. HP</span><span style="font-weight:600">{{ $order->walkin_phone }}</span></div>
        <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">Layanan</span><span style="font-weight:600">{{ $order->service->name }}</span></div>
        @if($order->weight_kg)
        <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">Berat</span><span style="font-weight:600">{{ $order->weight_kg }} kg</span></div>
        @endif
        @if($rack)
        <div style="display:flex;justify-content:space-between">
          <span style="color:var(--muted)">Nomor Rak</span>
          <span style="font-weight:800;color:var(--primary);font-size:1rem">📦 {{ $rack->code }}</span>
        </div>
        @endif
        <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">Est. Selesai</span><span style="font-weight:600">{{ $order->estimated_done_at?->format('d M Y') }}</span></div>
        <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">Staff</span><span style="font-weight:600">{{ $order->staff->name }}</span></div>
      </div>
    </div>

    @if($order->total_price > 0)
    <div style="padding:1rem 1.5rem;border-bottom:2px dashed var(--border)">
      <div style="display:flex;justify-content:space-between;align-items:center">
        <span style="font-weight:700;font-size:1rem">TOTAL</span>
        <span style="font-weight:800;font-size:1.375rem;color:var(--primary)">Rp{{ number_format($order->total_price,0,',','.') }}</span>
      </div>
      <div style="font-size:.8rem;color:{{ $order->payment_status==='paid'?'var(--success)':'var(--warning)' }};margin-top:.375rem;font-weight:600">
        {{ $order->payment_status==='paid' ? '✅ LUNAS - '.strtoupper($order->payment_method) : '⏳ Bayar saat selesai' }}
      </div>
    </div>
    @endif

    <div style="padding:1.25rem 1.5rem;text-align:center">
      <div style="font-size:.75rem;color:var(--muted);margin-bottom:.5rem">Cek status pesanan di:</div>
      <div style="font-size:.8rem;font-weight:600;color:var(--primary)">{{ url('/cek-pesanan') }}</div>
      <div style="font-size:.875rem;color:var(--muted);margin-top:.5rem">Kode: <strong>{{ $order->order_number }}</strong></div>
      @if($order->walkin_phone)
      <div style="margin-top:.625rem;font-size:.75rem;color:var(--success)">
        <i class="fab fa-whatsapp"></i> Notifikasi WA dikirim ke {{ $order->walkin_phone }}
      </div>
      @endif
    </div>
  </div>

  {{-- TOMBOL PILIH UKURAN PRINT --}}
  <div style="margin-top:1.25rem;background:#fff;border:1px solid var(--border);border-radius:var(--radius-lg);overflow:hidden">
    <div style="padding:.75rem 1rem;background:var(--bg);border-bottom:1px solid var(--border);font-size:.8rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.05em">
      <i class="fas fa-print"></i> Print Struk — Pilih Ukuran Kertas
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:0">
      <button onclick="doPrint('58mm','10px')" style="padding:1rem;border:none;border-right:1px solid var(--border);border-bottom:1px solid var(--border);background:#fff;cursor:pointer;font-family:inherit;transition:background .15s" onmouseover="this.style.background='#f0f7ff'" onmouseout="this.style.background='#fff'">
        <div style="font-size:1.25rem;margin-bottom:.25rem">🧾</div>
        <div style="font-weight:700;font-size:.875rem">Thermal 58mm</div>
        <div style="font-size:.75rem;color:var(--muted)">Printer struk kecil</div>
      </button>
      <button onclick="doPrint('76mm','11px')" style="padding:1rem;border:none;border-bottom:1px solid var(--border);background:#fff;cursor:pointer;font-family:inherit;transition:background .15s" onmouseover="this.style.background='#f0f7ff'" onmouseout="this.style.background='#fff'">
        <div style="font-size:1.25rem;margin-bottom:.25rem">🧾</div>
        <div style="font-weight:700;font-size:.875rem">Thermal 80mm</div>
        <div style="font-size:.75rem;color:var(--muted)">Printer struk standar</div>
      </button>
      <button onclick="doPrint('148mm','12px')" style="padding:1rem;border:none;border-right:1px solid var(--border);background:#fff;cursor:pointer;font-family:inherit;transition:background .15s" onmouseover="this.style.background='#f0f7ff'" onmouseout="this.style.background='#fff'">
        <div style="font-size:1.25rem;margin-bottom:.25rem">📄</div>
        <div style="font-weight:700;font-size:.875rem">Kertas A5</div>
        <div style="font-size:.75rem;color:var(--muted)">Setengah A4</div>
      </button>
      <button onclick="doPrint('190mm','13px')" style="padding:1rem;border:none;background:#fff;cursor:pointer;font-family:inherit;transition:background .15s" onmouseover="this.style.background='#f0f7ff'" onmouseout="this.style.background='#fff'">
        <div style="font-size:1.25rem;margin-bottom:.25rem">📄</div>
        <div style="font-weight:700;font-size:.875rem">Kertas A4</div>
        <div style="font-size:.75rem;color:var(--muted)">Printer biasa/kantor</div>
      </button>
    </div>
  </div>

  <div style="display:flex;gap:.75rem;margin-top:1rem">
    <a href="{{ route('staff.walkin.create') }}" class="btn btn-primary w-full">
      <i class="fas fa-plus"></i> Pesanan Baru
    </a>
    <a href="{{ route('staff.orders.show', $order) }}" class="btn btn-light w-full">
      <i class="fas fa-eye"></i> Lihat Detail
    </a>
  </div>
</div>

@push('scripts')
<script>
function doPrint(width, fontSize) {
  // Ambil isi struk
  const receipt = document.getElementById('receipt').innerHTML;

  // Buka window baru khusus print
  const win = window.open('', '_blank', 'width=600,height=700');
  win.document.write(`
    <!DOCTYPE html>
    <html>
    <head>
      <meta charset="UTF-8">
      <title>Struk - {{ $order->order_number }}</title>
      <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
          font-family: 'Courier New', monospace;
          font-size: ${fontSize};
          background: #fff;
          padding: 8px;
        }
        .receipt-wrap {
          width: ${width};
          margin: 0 auto;
        }
        /* styling struk */
        div { line-height: 1.5; }
        [style*="color: var(--muted)"],
        [style*="color:var(--muted)"] { color: #666 !important; }
        [style*="color: var(--primary)"],
        [style*="color:var(--primary)"] { color: #2563EB !important; }
        [style*="color: var(--success)"],
        [style*="color:var(--success)"] { color: #10b981 !important; }
        [style*="border-bottom: 2px dashed"],
        [style*="border-bottom:2px dashed"] { border-bottom: 1px dashed #ccc !important; }
        img { display: none; }
        @media print {
          body { padding: 0; }
          @page { margin: 4mm; size: ${width} auto; }
        }
      </style>
    </head>
    <body>
      <div class="receipt-wrap">${receipt}</div>
      <script>
        window.onload = function() {
          window.print();
          setTimeout(() => window.close(), 1000);
        }
      <\/script>
    </body>
    </html>
  `);
  win.document.close();
}
</script>
@endpush
@endsection
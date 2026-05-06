@extends('layouts.admin')
@section('title', 'Dashboard Owner')

@section('content')
<div class="page-header">
  <div>
    <div class="breadcrumb"><a href="{{ route('home') }}">Home</a> <i class="fas fa-chevron-right" style="font-size:.6rem"></i> Dashboard</div>
    <h1 class="page-title">Dashboard Owner</h1>
    <p class="page-desc">Selamat datang kembali, {{ auth()->user()->name }}! Berikut ringkasan hari ini.</p>
  </div>
  <div class="d-flex gap-3 align-center">
    <span style="font-size:.8rem;color:var(--muted)"><i class="fas fa-calendar"></i> {{ now()->isoFormat('dddd, D MMMM Y') }}</span>
    <a href="{{ route('owner.orders') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Lihat Pesanan</a>
  </div>
</div>

{{-- STATS --}}
<div class="stats-grid">
  <div class="stat-card blue">
    <div class="stat-icon blue"><i class="fas fa-shopping-bag"></i></div>
    <div class="stat-value">{{ $stats['orders_today'] }}</div>
    <div class="stat-label">Pesanan Hari Ini</div>
    <div style="font-size:.75rem;color:var(--primary);margin-top:.375rem;font-weight:600">
      <i class="fas fa-list"></i> {{ $stats['orders_month'] }} bulan ini
    </div>
  </div>
  <div class="stat-card green">
    <div class="stat-icon green"><i class="fas fa-money-bill-wave"></i></div>
    <div class="stat-value">Rp{{ number_format($stats['revenue_today'],0,',','.') }}</div>
    <div class="stat-label">Pendapatan Hari Ini</div>
    <div style="font-size:.75rem;color:var(--success);margin-top:.375rem;font-weight:600">
      Rp{{ number_format($stats['revenue_month'],0,',','.') }} bulan ini
    </div>
  </div>
  <div class="stat-card amber">
    <div class="stat-icon amber"><i class="fas fa-users"></i></div>
    <div class="stat-value">{{ $stats['total_customers'] }}</div>
    <div class="stat-label">Total Pelanggan</div>
    <div style="font-size:.75rem;color:var(--warning);margin-top:.375rem;font-weight:600">
      +{{ $stats['new_customers'] }} bulan ini
    </div>
  </div>
  <div class="stat-card purple">
    <div class="stat-icon purple"><i class="fas fa-spinner"></i></div>
    <div class="stat-value">{{ $stats['active_orders'] }}</div>
    <div class="stat-label">Pesanan Aktif</div>
    <div style="font-size:.75rem;color:#7c3aed;margin-top:.375rem;font-weight:600">
      {{ $stats['pending_orders'] }} menunggu konfirmasi
    </div>
  </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem;margin-bottom:1.5rem">
  {{-- REVENUE CHART --}}
  <div class="card">
    <div class="card-header">
      <div class="card-title"><i class="fas fa-chart-line" style="color:var(--primary)"></i> Pendapatan 7 Hari Terakhir</div>
      <a href="{{ route('owner.reports') }}" class="btn btn-light btn-sm">Lihat Laporan</a>
    </div>
    <div class="card-body">
      <canvas id="revenueChart" height="220"></canvas>
    </div>
  </div>

  {{-- ORDER BY SERVICE --}}
  <div class="card">
    <div class="card-header">
      <div class="card-title"><i class="fas fa-chart-pie" style="color:var(--primary)"></i> Pesanan per Layanan</div>
    </div>
    <div class="card-body">
      <canvas id="serviceChart" height="220"></canvas>
    </div>
  </div>
</div>

<div style="display:grid;grid-template-columns:3fr 2fr;gap:1.5rem">
  {{-- RECENT ORDERS --}}
  <div class="card">
    <div class="card-header">
      <div class="card-title"><i class="fas fa-clock" style="color:var(--primary)"></i> Pesanan Terbaru</div>
      <a href="{{ route('owner.orders') }}" class="btn btn-light btn-sm">Lihat Semua</a>
    </div>
    <div class="table-wrap" style="border-radius:0;border:none">
      <table>
        <thead>
          <tr>
            <th>No. Pesanan</th>
            <th>Pelanggan</th>
            <th>Layanan</th>
            <th>Total</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse($recentOrders as $order)
          <tr>
            <td>
              <a href="{{ route('owner.orders') }}?search={{ $order->order_number }}" style="font-weight:700;color:var(--primary);font-size:.8125rem">
                {{ $order->order_number }}
              </a>
            </td>
            <td>
              <div style="display:flex;align-items:center;gap:.5rem">
                <img src="{{ $order->customer->avatar_url }}" class="avatar" width="28" height="28">
                <div>
                  <div style="font-weight:600;font-size:.8125rem">{{ $order->customer->name }}</div>
                  <div style="font-size:.75rem;color:var(--muted)">{{ $order->pickup_area }}</div>
                </div>
              </div>
            </td>
            <td style="font-size:.8125rem">{{ $order->service->name }}</td>
            <td style="font-weight:700;font-size:.8125rem">
              @if($order->total_price > 0)
                Rp{{ number_format($order->total_price,0,',','.') }}
              @else
                <span class="text-muted">Belum ditimbang</span>
              @endif
            </td>
            <td>
              <span class="badge {{ $order->status_badge['class'] }}">{{ $order->status_badge['label'] }}</span>
            </td>
          </tr>
          @empty
          <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:2rem">Belum ada pesanan</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- STAFF PERFORMANCE --}}
  <div class="card">
    <div class="card-header">
      <div class="card-title"><i class="fas fa-user-tie" style="color:var(--primary)"></i> Performa Staff</div>
      <a href="{{ route('owner.staff') }}" class="btn btn-light btn-sm">Kelola</a>
    </div>
    <div class="card-body" style="padding:1rem">
      @forelse($staffPerformance as $staff)
      <div style="display:flex;align-items:center;gap:.875rem;padding:.75rem;border-radius:var(--radius);margin-bottom:.5rem;border:1px solid var(--border)">
        <img src="{{ $staff->avatar_url }}" class="avatar" width="40" height="40">
        <div style="flex:1;min-width:0">
          <div style="font-weight:700;font-size:.875rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $staff->name }}</div>
          <div style="font-size:.75rem;color:var(--muted)">{{ $staff->total_handled }} pesanan ditangani</div>
          <div style="margin-top:.375rem;height:5px;background:var(--border);border-radius:100px;overflow:hidden">
            @php $pct = $staff->total_handled > 0 ? round($staff->completed / $staff->total_handled * 100) : 0 @endphp
            <div style="height:100%;width:{{ $pct }}%;background:var(--success);border-radius:100px"></div>
          </div>
        </div>
        <div style="text-align:right;flex-shrink:0">
          <div style="font-weight:800;font-size:1rem;color:{{ $pct >= 80 ? 'var(--success)' : ($pct >= 60 ? 'var(--warning)' : 'var(--danger)') }}">{{ $pct }}%</div>
          <div style="font-size:.7rem;color:var(--muted)">selesai</div>
        </div>
      </div>
      @empty
      <div style="text-align:center;color:var(--muted);padding:2rem;font-size:.875rem">Belum ada data staff</div>
      @endforelse
    </div>
  </div>
</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
const chartData = @json($revenueChart);
const labels  = chartData.map(d => d.date);
const revenue = chartData.map(d => d.revenue);
const orders  = chartData.map(d => d.orders);

// Revenue Chart
new Chart(document.getElementById('revenueChart'), {
  type: 'bar',
  data: {
    labels,
    datasets: [{
      label: 'Pendapatan (Rp)',
      data: revenue,
      backgroundColor: 'rgba(37,99,235,.15)',
      borderColor: '#2563EB',
      borderWidth: 2,
      borderRadius: 8,
      tension: .4,
    },{
      label: 'Jumlah Pesanan',
      data: orders,
      type: 'line',
      borderColor: '#10b981',
      backgroundColor: 'rgba(16,185,129,.1)',
      borderWidth: 2,
      tension: .4,
      pointRadius: 4,
      pointBackgroundColor: '#10b981',
      yAxisID: 'y1',
    }]
  },
  options: {
    responsive: true, maintainAspectRatio: false,
    plugins: { legend: { position: 'bottom', labels: { font: { size: 11 }, boxWidth: 12 } } },
    scales: {
      y: { grid: { color: '#f1f5f9' }, ticks: { callback: v => 'Rp'+Intl.NumberFormat('id').format(v), font: { size: 10 } } },
      y1: { position: 'right', grid: { drawOnChartArea: false }, ticks: { font: { size: 10 } } },
      x: { grid: { display: false }, ticks: { font: { size: 10 } } }
    }
  }
});

// Service Pie Chart
const svcData = @json($ordersByService);
new Chart(document.getElementById('serviceChart'), {
  type: 'doughnut',
  data: {
    labels: svcData.map(s => s.name),
    datasets: [{ data: svcData.map(s => s.orders_count), backgroundColor: ['#2563EB','#10b981','#f59e0b','#ef4444','#7c3aed'], borderWidth: 2, borderColor: '#fff' }]
  },
  options: {
    responsive: true, maintainAspectRatio: false, cutout: '60%',
    plugins: { legend: { position: 'bottom', labels: { font: { size: 11 }, boxWidth: 12 } } }
  }
});
</script>
@endpush
@endsection

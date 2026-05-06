@extends('layouts.admin')
@section('title','Laporan')
@section('content')
<div class="page-header">
  <div>
    <div class="breadcrumb"><a href="{{ route('owner.dashboard') }}">Dashboard</a> <i class="fas fa-chevron-right" style="font-size:.6rem"></i> Laporan</div>
    <h1 class="page-title">Laporan Bisnis</h1>
    <p class="page-desc">Analisis performa dan pendapatan laundry Anda</p>
  </div>
  <div style="display:flex;gap:.5rem">
    @foreach(['week'=>'Minggu Ini','month'=>'Bulan Ini','year'=>'Tahun Ini'] as $p=>$label)
    <a href="{{ route('owner.reports') }}?period={{ $p }}" class="btn {{ $period==$p ? 'btn-primary' : 'btn-light' }} btn-sm">{{ $label }}</a>
    @endforeach
  </div>
</div>

<div class="stats-grid">
  <div class="stat-card green">
    <div class="stat-icon green"><i class="fas fa-money-bill-wave"></i></div>
    <div class="stat-value">Rp{{ number_format($reportData['total_revenue'],0,',','.') }}</div>
    <div class="stat-label">Total Pendapatan</div>
  </div>
  <div class="stat-card blue">
    <div class="stat-icon blue"><i class="fas fa-shopping-bag"></i></div>
    <div class="stat-value">{{ $reportData['total_orders'] }}</div>
    <div class="stat-label">Total Pesanan</div>
  </div>
  <div class="stat-card amber">
    <div class="stat-icon amber"><i class="fas fa-check-circle"></i></div>
    <div class="stat-value">{{ $reportData['completed'] }}</div>
    <div class="stat-label">Pesanan Selesai</div>
  </div>
  <div class="stat-card purple">
    <div class="stat-icon purple"><i class="fas fa-times-circle"></i></div>
    <div class="stat-value">{{ $reportData['cancelled'] }}</div>
    <div class="stat-label">Pesanan Dibatalkan</div>
  </div>
</div>

<div class="card mt-5">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-chart-bar" style="color:var(--primary)"></i> Pendapatan per Layanan</div>
  </div>
  <div class="table-wrap" style="border:none;border-radius:0">
    <table>
      <thead>
        <tr><th>Layanan</th><th>Jumlah Pesanan</th><th>Total Pendapatan</th><th>Rata-rata per Pesanan</th><th>Kontribusi</th></tr>
      </thead>
      <tbody>
        @php $totalRev = $reportData['by_service']->sum('revenue'); @endphp
        @foreach($reportData['by_service'] as $row)
        @php $pct = $totalRev > 0 ? round($row->revenue/$totalRev*100) : 0; @endphp
        <tr>
          <td style="font-weight:600">{{ $row->service->name ?? '—' }}</td>
          <td>{{ $row->count }}</td>
          <td style="font-weight:700;color:var(--success)">Rp{{ number_format($row->revenue,0,',','.') }}</td>
          <td>Rp{{ $row->count > 0 ? number_format($row->revenue/$row->count,0,',','.') : 0 }}</td>
          <td>
            <div style="display:flex;align-items:center;gap:.625rem;min-width:140px">
              <div style="flex:1;height:8px;background:var(--border);border-radius:100px;overflow:hidden">
                <div style="height:100%;width:{{ $pct }}%;background:var(--primary);border-radius:100px"></div>
              </div>
              <span style="font-size:.8rem;font-weight:700;min-width:32px">{{ $pct }}%</span>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection

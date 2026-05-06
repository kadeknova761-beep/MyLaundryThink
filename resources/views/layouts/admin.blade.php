<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ config('app.name','MyLaundryThink') }} - @yield('title','Admin')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<style>
:root{
  --primary:#2563EB;--primary-dark:#1d4ed8;--primary-light:#dbeafe;
  --success:#10b981;--danger:#ef4444;--warning:#f59e0b;--info:#06b6d4;
  --dark:#0f172a;--text:#1e293b;--muted:#64748b;--border:#e2e8f0;
  --bg:#f8fafc;--card:#ffffff;
  --shadow-sm:0 1px 3px rgba(0,0,0,.08);--shadow:0 4px 16px rgba(0,0,0,.10);--shadow-lg:0 8px 32px rgba(0,0,0,.12);
  --radius:12px;--radius-lg:16px;--radius-xl:24px;
}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Plus Jakarta Sans',sans-serif;color:var(--text);background:var(--bg);line-height:1.6}
a{color:inherit;text-decoration:none}

/* TOPBAR */
.topbar{position:fixed;top:0;left:0;right:0;z-index:200;background:#fff;
  border-bottom:1px solid var(--border);height:64px;
  display:flex;align-items:center;padding:0 1.5rem;gap:1rem}
.topbar-brand{display:flex;align-items:center;gap:.625rem;font-weight:800;font-size:1.125rem;color:var(--primary);width:228px}
.topbar-search{flex:1;max-width:400px;position:relative}
.topbar-search input{width:100%;padding:.5rem 1rem .5rem 2.5rem;border:1.5px solid var(--border);border-radius:var(--radius);font-size:.875rem;font-family:inherit;background:var(--bg);transition:border-color .15s}
.topbar-search input:focus{outline:none;border-color:var(--primary);background:#fff}
.topbar-search i{position:absolute;left:.875rem;top:50%;transform:translateY(-50%);color:var(--muted);font-size:.875rem}
.topbar-right{margin-left:auto;display:flex;align-items:center;gap:.75rem}
.topbar-btn{width:40px;height:40px;border-radius:10px;background:var(--bg);border:1.5px solid var(--border);display:flex;align-items:center;justify-content:center;cursor:pointer;color:var(--muted);transition:all .15s;position:relative}
.topbar-btn:hover{border-color:var(--primary);color:var(--primary)}
.notif-dot{position:absolute;top:7px;right:7px;width:8px;height:8px;border-radius:50%;background:var(--danger);border:2px solid #fff}
.user-chip{display:flex;align-items:center;gap:.5rem;padding:.375rem .875rem .375rem .5rem;border:1.5px solid var(--border);border-radius:100px;cursor:pointer;transition:border-color .15s;font-size:.875rem;font-weight:600;background:none}
.user-chip:hover{border-color:var(--primary)}
.user-chip img{width:30px;height:30px;border-radius:50%;object-fit:cover}

/* SIDEBAR */
.sidebar{position:fixed;left:0;top:64px;bottom:0;width:240px;background:#fff;
  border-right:1px solid var(--border);overflow-y:auto;padding:1.25rem .75rem;z-index:100}
.sidebar::-webkit-scrollbar{width:4px}
.sidebar::-webkit-scrollbar-thumb{background:var(--border);border-radius:4px}
.sb-section{margin-bottom:1.5rem}
.sb-label{font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:var(--muted);padding:.25rem .75rem;margin-bottom:.375rem}
.sb-link{display:flex;align-items:center;gap:.625rem;padding:.625rem .875rem;border-radius:var(--radius);font-size:.85rem;font-weight:500;color:var(--muted);transition:all .15s;margin-bottom:.125rem;position:relative}
.sb-link:hover{background:var(--bg);color:var(--text)}
.sb-link.active{background:var(--primary-light);color:var(--primary);font-weight:700}
.sb-link i{width:18px;font-size:.9rem;flex-shrink:0}
.sb-badge{margin-left:auto;background:var(--danger);color:#fff;font-size:.7rem;font-weight:700;padding:.125rem .5rem;border-radius:100px;min-width:20px;text-align:center}
.sb-badge.green{background:var(--success)}
.sb-badge.amber{background:var(--warning)}

/* MAIN */
.main-content{margin-left:240px;padding-top:64px;min-height:100vh}
.main-inner{padding:2rem;max-width:1200px}
.page-header{margin-bottom:2rem;display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;flex-wrap:wrap}
.page-title{font-size:1.5rem;font-weight:800;color:var(--dark)}
.page-desc{font-size:.875rem;color:var(--muted);margin-top:.25rem}
.breadcrumb{display:flex;align-items:center;gap:.5rem;font-size:.8rem;color:var(--muted);margin-bottom:.5rem}
.breadcrumb a:hover{color:var(--primary)}

/* CARDS */
.card{background:#fff;border-radius:var(--radius-lg);border:1px solid var(--border);box-shadow:var(--shadow-sm);overflow:hidden}
.card-header{padding:1.125rem 1.5rem;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
.card-title{font-weight:700;font-size:.9375rem;color:var(--dark);display:flex;align-items:center;gap:.5rem}
.card-body{padding:1.5rem}

/* STATS */
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:1.25rem;margin-bottom:1.75rem}
.stat-card{background:#fff;border:1px solid var(--border);border-radius:var(--radius-lg);padding:1.375rem;transition:all .2s;position:relative;overflow:hidden}
.stat-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;border-radius:var(--radius-lg) var(--radius-lg) 0 0}
.stat-card.blue::before{background:var(--primary)}
.stat-card.green::before{background:var(--success)}
.stat-card.amber::before{background:var(--warning)}
.stat-card.purple::before{background:#7c3aed}
.stat-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.125rem;margin-bottom:.875rem}
.stat-icon.blue{background:var(--primary-light);color:var(--primary)}
.stat-icon.green{background:#d1fae5;color:#065f46}
.stat-icon.amber{background:#fef9c3;color:#92400e}
.stat-icon.purple{background:#ede9fe;color:#6d28d9}
.stat-value{font-size:1.625rem;font-weight:800;color:var(--dark);line-height:1.2}
.stat-label{font-size:.8rem;color:var(--muted);margin-top:.25rem;font-weight:500}

/* BUTTONS */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:.5rem;padding:.625rem 1.25rem;border-radius:var(--radius);font-size:.875rem;font-weight:600;border:none;cursor:pointer;transition:all .2s;white-space:nowrap;font-family:inherit}
.btn-primary{background:var(--primary);color:#fff}.btn-primary:hover{background:var(--primary-dark)}
.btn-success{background:var(--success);color:#fff}
.btn-danger{background:var(--danger);color:#fff}
.btn-warning{background:var(--warning);color:#fff}
.btn-outline{background:transparent;color:var(--primary);border:1.5px solid var(--primary)}.btn-outline:hover{background:var(--primary);color:#fff}
.btn-light{background:var(--bg);color:var(--text);border:1.5px solid var(--border)}.btn-light:hover{border-color:var(--text)}
.btn-sm{padding:.375rem .75rem;font-size:.8rem;border-radius:8px}
.btn-lg{padding:.875rem 1.75rem;font-size:.9375rem}
.btn-icon{width:36px;height:36px;border-radius:8px;padding:0}

/* BADGE */
.badge{display:inline-flex;align-items:center;gap:.3rem;padding:.25rem .625rem;border-radius:100px;font-size:.75rem;font-weight:600;white-space:nowrap}
.badge-primary{background:var(--primary-light);color:var(--primary)}
.badge-success{background:#d1fae5;color:#065f46}
.badge-warning{background:#fef9c3;color:#92400e}
.badge-danger{background:#fee2e2;color:#991b1b}
.badge-info{background:#dbeafe;color:#1e40af}
.badge-secondary{background:#f1f5f9;color:var(--muted)}

/* TABLE */
.table-wrap{overflow-x:auto;border-radius:var(--radius-lg);border:1px solid var(--border)}
table{width:100%;border-collapse:collapse;font-size:.875rem}
thead th{background:#f8fafc;padding:.875rem 1rem;text-align:left;font-weight:700;color:var(--dark);font-size:.8rem;text-transform:uppercase;letter-spacing:.04em;border-bottom:1px solid var(--border);white-space:nowrap}
tbody td{padding:.875rem 1rem;border-bottom:1px solid var(--border);vertical-align:middle}
tbody tr:last-child td{border-bottom:none}
tbody tr:hover{background:#f8fafc}

/* FORMS */
.form-group{margin-bottom:1.25rem}
.form-label{display:block;font-size:.8125rem;font-weight:600;color:var(--dark);margin-bottom:.4375rem}
.form-control{width:100%;padding:.6875rem 1rem;border:1.5px solid var(--border);border-radius:var(--radius);font-family:inherit;font-size:.875rem;color:var(--text);background:#fff;transition:border-color .15s}
.form-control:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px rgba(37,99,235,.08)}
select.form-control{cursor:pointer}
textarea.form-control{resize:vertical;min-height:80px}
.form-row{display:grid;gap:1rem}
.form-row.cols-2{grid-template-columns:1fr 1fr}
.form-row.cols-3{grid-template-columns:1fr 1fr 1fr}

/* MODAL */
.modal-overlay{position:fixed;inset:0;background:rgba(15,23,42,.5);z-index:300;
  display:flex;align-items:center;justify-content:center;padding:1rem;backdrop-filter:blur(4px)}
.modal-box{background:#fff;border-radius:var(--radius-xl);box-shadow:var(--shadow-lg);width:100%;max-width:520px;max-height:90vh;overflow-y:auto}
.modal-header{padding:1.5rem 1.5rem 1rem;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--border)}
.modal-title{font-weight:800;font-size:1.0625rem;color:var(--dark)}
.modal-close{width:32px;height:32px;border-radius:8px;background:var(--bg);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--muted);transition:all .15s}
.modal-close:hover{background:var(--border);color:var(--dark)}
.modal-body{padding:1.5rem}
.modal-footer{padding:1rem 1.5rem;border-top:1px solid var(--border);display:flex;justify-content:flex-end;gap:.75rem}

/* ALERTS */
.alert{padding:1rem 1.25rem;border-radius:var(--radius);margin-bottom:1.25rem;display:flex;align-items:flex-start;gap:.75rem;font-size:.875rem}
.alert-success{background:#d1fae5;color:#065f46;border:1px solid #6ee7b7}
.alert-error{background:#fee2e2;color:#991b1b;border:1px solid #fca5a5}
.alert-info{background:#dbeafe;color:#1e40af;border:1px solid #93c5fd}
.alert-warning{background:#fef9c3;color:#92400e;border:1px solid #fde68a}

/* PAGINATION */
.pagination{display:flex;align-items:center;gap:.375rem;justify-content:center;margin-top:1.5rem}
.page-link{display:flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:8px;font-size:.875rem;font-weight:500;border:1.5px solid var(--border);color:var(--muted);transition:all .15s}
.page-link:hover,.page-link.active{border-color:var(--primary);background:var(--primary);color:#fff}

/* UTILS */
.d-flex{display:flex}.align-center{align-items:center}.justify-between{justify-content:space-between}
.gap-1{gap:.25rem}.gap-2{gap:.5rem}.gap-3{gap:.75rem}.gap-4{gap:1rem}.gap-5{gap:1.5rem}
.w-full{width:100%}.text-center{text-align:center}.text-right{text-align:right}
.text-muted{color:var(--muted)}.text-primary{color:var(--primary)}.text-success{color:var(--success)}.text-danger{color:var(--danger)}
.fw-bold{font-weight:700}.fw-semibold{font-weight:600}.fs-sm{font-size:.8125rem}
.separator{height:1px;background:var(--border);margin:1.25rem 0}
.mt-1{margin-top:.25rem}.mt-2{margin-top:.5rem}.mt-3{margin-top:.75rem}.mt-4{margin-top:1rem}.mt-5{margin-top:1.5rem}.mt-6{margin-top:2rem}
.mb-1{margin-bottom:.25rem}.mb-2{margin-bottom:.5rem}.mb-3{margin-bottom:.75rem}.mb-4{margin-bottom:1rem}.mb-5{margin-bottom:1.5rem}.mb-6{margin-bottom:2rem}
.rounded-full{border-radius:9999px}
.avatar{border-radius:50%;object-fit:cover}
@media(max-width:900px){
  .sidebar{transform:translateX(-100%);transition:transform .3s}.sidebar.open{transform:none}
  .main-content{margin-left:0}.topbar-brand{width:auto}
  .stats-grid{grid-template-columns:1fr 1fr}.form-row.cols-3{grid-template-columns:1fr 1fr}
}
</style>
@stack('head')
</head>
<body>

{{-- TOPBAR --}}
<header class="topbar">
  <div class="topbar-brand">
    <i class="fas fa-tshirt" style="font-size:1.25rem"></i> MyLaundryThink
    <span class="badge badge-primary" style="margin-left:.25rem;font-size:.65rem">
      {{ ucfirst(auth()->user()->role) }}
    </span>
  </div>
  <div class="topbar-search">
    <i class="fas fa-search"></i>
    <input type="text" placeholder="Cari pesanan, pelanggan...">
  </div>
  <div class="topbar-right">
    <a href="{{ route('home') }}" class="topbar-btn" title="Lihat Website">
      <i class="fas fa-globe" style="font-size:.875rem"></i>
    </a>
    <div class="topbar-btn" title="Notifikasi" onclick="toggleNotifPanel()">
      <i class="fas fa-bell" style="font-size:.875rem"></i>
      @if(auth()->user()->unread_notifications_count > 0)
        <span class="notif-dot"></span>
      @endif
    </div>
    <div style="position:relative">
      <button class="user-chip" onclick="document.getElementById('userDrop').classList.toggle('show')">
        <img src="{{ auth()->user()->avatar_url }}" class="avatar" width="30" height="30">
        <span>{{ Str::words(auth()->user()->name, 1, '') }}</span>
        <i class="fas fa-chevron-down" style="font-size:.7rem;color:var(--muted)"></i>
      </button>
      <div id="userDrop" style="display:none;position:absolute;right:0;top:calc(100%+.5rem);background:#fff;border:1px solid var(--border);border-radius:var(--radius-lg);box-shadow:var(--shadow-lg);min-width:200px;overflow:hidden;z-index:300">
        <div style="padding:.875rem 1rem;background:var(--bg);border-bottom:1px solid var(--border)">
          <div style="font-weight:700;font-size:.9rem">{{ auth()->user()->name }}</div>
          <div style="font-size:.75rem;color:var(--muted)">{{ auth()->user()->email }}</div>
          <div style="margin-top:.375rem"><span class="badge badge-primary">{{ ucfirst(auth()->user()->role) }}</span></div>
        </div>
        @if(auth()->user()->isOwner())
          <a href="{{ route('owner.dashboard') }}" style="display:flex;align-items:center;gap:.625rem;padding:.625rem 1rem;font-size:.875rem;transition:background .15s" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''"><i class="fas fa-chart-pie" style="width:16px;color:var(--muted)"></i> Dashboard</a>
          <a href="{{ route('owner.settings') }}" style="display:flex;align-items:center;gap:.625rem;padding:.625rem 1rem;font-size:.875rem;transition:background .15s" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''"><i class="fas fa-cog" style="width:16px;color:var(--muted)"></i> Pengaturan</a>
        @endif
        <div style="border-top:1px solid var(--border)">
          <form method="POST" action="{{ route('logout') }}">@csrf
            <button type="submit" style="width:100%;display:flex;align-items:center;gap:.625rem;padding:.625rem 1rem;font-size:.875rem;background:none;border:none;color:var(--danger);cursor:pointer;font-family:inherit;text-align:left" onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background=''">
              <i class="fas fa-sign-out-alt" style="width:16px"></i> Logout
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</header>

{{-- SIDEBAR --}}
<aside class="sidebar" id="sidebar">
  @if(auth()->user()->isOwner())
    <div class="sb-section">
      <div class="sb-label">Utama</div>
      <a href="{{ route('owner.dashboard') }}" class="sb-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
        <i class="fas fa-chart-pie"></i> Dashboard
      </a>
      <a href="{{ route('owner.reports') }}" class="sb-link {{ request()->routeIs('owner.reports') ? 'active' : '' }}">
        <i class="fas fa-chart-bar"></i> Laporan
      </a>
    </div>
    <div class="sb-section">
      <div class="sb-label">Operasional</div>
      <a href="{{ route('owner.orders') }}" class="sb-link {{ request()->routeIs('owner.orders*') ? 'active' : '' }}">
        <i class="fas fa-list-alt"></i> Semua Pesanan
        @php $pendingCount = \App\Models\Order::where('status','pending')->count(); @endphp
        @if($pendingCount > 0)<span class="sb-badge">{{ $pendingCount }}</span>@endif
      </a>
      <a href="{{ route('owner.customers') }}" class="sb-link {{ request()->routeIs('owner.customers') ? 'active' : '' }}">
        <i class="fas fa-users"></i> Pelanggan
      </a>
    </div>
    <div class="sb-section">
      <div class="sb-label">Manajemen</div>
      <a href="{{ route('owner.staff') }}" class="sb-link {{ request()->routeIs('owner.staff*') ? 'active' : '' }}">
        <i class="fas fa-user-tie"></i> Kelola Staff
      </a>
      <a href="{{ route('owner.services') }}" class="sb-link {{ request()->routeIs('owner.services*') ? 'active' : '' }}">
        <i class="fas fa-concierge-bell"></i> Layanan
      </a>
      <a href="{{ route('owner.settings') }}" class="sb-link {{ request()->routeIs('owner.settings') ? 'active' : '' }}">
        <i class="fas fa-cog"></i> Pengaturan
      </a>
    </div>
  @else
    <div class="sb-section">
      <div class="sb-label">Utama</div>
      <a href="{{ route('staff.dashboard') }}" class="sb-link {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}">
        <i class="fas fa-tachometer-alt"></i> Dashboard
      </a>
    </div>
    <div class="sb-section">
      <div class="sb-label">Pesanan</div>
      <a href="{{ route('staff.orders') }}" class="sb-link {{ request()->routeIs('staff.orders') ? 'active' : '' }}">
        <i class="fas fa-list-alt"></i> Semua Pesanan
      </a>
      <a href="{{ route('staff.orders') }}?mine=1" class="sb-link {{ request()->is('staff/orders') && request('mine') ? 'active' : '' }}">
        <i class="fas fa-tasks"></i> Tugas Saya
        @php $activeCount = \App\Models\Order::where('staff_id',auth()->id())->whereNotIn('status',['delivered','cancelled'])->count(); @endphp
        @if($activeCount > 0)<span class="sb-badge green">{{ $activeCount }}</span>@endif
      </a>
    </div>
    <div class="sb-section">
      <div class="sb-label">Toko</div>
      <a href="{{ route('staff.walkin.create') }}" class="sb-link {{ request()->routeIs('staff.walkin*') ? 'active' : '' }}">
        <i class="fas fa-store"></i> Walk-in / Toko
      </a>
      <a href="{{ route('staff.racks') }}" class="sb-link {{ request()->routeIs('staff.racks') ? 'active' : '' }}">
        <i class="fas fa-th"></i> Manajemen Rak
      </a>
    </div>
  @endif
  <div style="margin-top:auto;padding:1rem .75rem;border-top:1px solid var(--border);margin-top:2rem">
    <a href="{{ route('home') }}" class="sb-link"><i class="fas fa-globe"></i> Lihat Website</a>
  </div>
</aside>

{{-- MAIN --}}
<main class="main-content">
  <div class="main-inner">
    @if(session('success'))
      <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
    @endif
    @yield('content')
  </div>
</main>

<script>
document.addEventListener('click', e => {
  if (!e.target.closest('#userDrop') && !e.target.closest('.user-chip')) {
    document.getElementById('userDrop').classList.remove('show');
    document.getElementById('userDrop').style.display = 'none';
  }
});
document.querySelector('.user-chip').addEventListener('click', () => {
  const d = document.getElementById('userDrop');
  d.style.display = d.style.display === 'none' ? 'block' : 'none';
});
function toggleNotifPanel(){/* implement notification panel */}
</script>
@stack('scripts')
</body>
</html>

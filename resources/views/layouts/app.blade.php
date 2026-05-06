<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ config('app.name', 'MyLaundryThink') }} - @yield('title', 'Laundry Bersih & Antar Jemput')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<style>
:root{
  --primary:#2563EB;--primary-dark:#1d4ed8;--primary-light:#dbeafe;
  --secondary:#0ea5e9;--accent:#f59e0b;
  --success:#10b981;--danger:#ef4444;--warning:#f59e0b;--info:#06b6d4;
  --dark:#0f172a;--text:#1e293b;--muted:#64748b;--border:#e2e8f0;
  --bg:#f8fafc;--card:#ffffff;
  --shadow-sm:0 1px 3px rgba(0,0,0,.08);
  --shadow:0 4px 16px rgba(0,0,0,.10);
  --shadow-lg:0 8px 32px rgba(0,0,0,.12);
  --radius:12px;--radius-lg:16px;--radius-xl:24px;
}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Plus Jakarta Sans',sans-serif;color:var(--text);background:var(--bg);line-height:1.6}
a{color:inherit;text-decoration:none}
img{max-width:100%}

/* NAVBAR */
.navbar{position:fixed;top:0;left:0;right:0;z-index:1000;background:rgba(255,255,255,.95);
  backdrop-filter:blur(12px);border-bottom:1px solid var(--border);
  height:64px;display:flex;align-items:center;padding:0 2rem;gap:2rem}
.navbar-brand{display:flex;align-items:center;gap:.625rem;font-weight:800;font-size:1.25rem;color:var(--primary)}
.navbar-brand i{font-size:1.375rem}
.navbar-nav{display:flex;align-items:center;gap:.25rem;margin-left:auto}
.nav-link{padding:.5rem .875rem;border-radius:8px;font-size:.9rem;font-weight:500;
  color:var(--muted);transition:all .15s}
.nav-link:hover,.nav-link.active{background:var(--primary-light);color:var(--primary)}
.navbar-actions{display:flex;align-items:center;gap:.75rem;margin-left:.5rem}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:.5rem;
  padding:.625rem 1.25rem;border-radius:var(--radius);font-size:.9rem;font-weight:600;
  border:none;cursor:pointer;transition:all .2s;white-space:nowrap}
.btn-primary{background:var(--primary);color:#fff}
.btn-primary:hover{background:var(--primary-dark);transform:translateY(-1px);box-shadow:0 4px 12px rgba(37,99,235,.35)}
.btn-outline{background:transparent;color:var(--primary);border:2px solid var(--primary)}
.btn-outline:hover{background:var(--primary);color:#fff}
.btn-success{background:var(--success);color:#fff}
.btn-danger{background:var(--danger);color:#fff}
.btn-light{background:var(--bg);color:var(--text);border:1px solid var(--border)}
.btn-light:hover{background:#fff;box-shadow:var(--shadow-sm)}
.btn-sm{padding:.375rem .75rem;font-size:.8rem;border-radius:8px}
.btn-lg{padding:.875rem 2rem;font-size:1rem;border-radius:var(--radius-lg)}
.btn-whatsapp{background:#25D366;color:#fff}
.btn-whatsapp:hover{background:#1ebe5d;transform:translateY(-1px);box-shadow:0 4px 12px rgba(37,211,102,.35)}

/* HERO */
.hero{min-height:100vh;display:flex;align-items:center;padding:6rem 2rem 4rem;
  background:linear-gradient(135deg,#f0f7ff 0%,#ffffff 50%,#f0fdf4 100%)}
.hero-content{max-width:1100px;margin:0 auto;display:grid;grid-template-columns:1fr 1fr;gap:4rem;align-items:center}
.hero-badge{display:inline-flex;align-items:center;gap:.5rem;background:var(--primary-light);
  color:var(--primary);padding:.375rem .875rem;border-radius:100px;font-size:.8rem;font-weight:600;margin-bottom:1.5rem}
.hero-title{font-size:3rem;font-weight:800;line-height:1.2;color:var(--dark);margin-bottom:1.25rem}
.hero-title span{color:var(--primary)}
.hero-desc{font-size:1.05rem;color:var(--muted);margin-bottom:2rem;max-width:480px}
.hero-features{display:flex;flex-direction:column;gap:.75rem;margin-bottom:2.5rem}
.hero-feature{display:flex;align-items:center;gap:.75rem;font-size:.95rem;font-weight:500}
.hero-feature i{color:var(--primary);width:20px}
.hero-btns{display:flex;gap:1rem;flex-wrap:wrap}
.hero-image{border-radius:var(--radius-xl);overflow:hidden;box-shadow:var(--shadow-lg);aspect-ratio:4/3;background:#e2e8f0}
.hero-image img{width:100%;height:100%;object-fit:cover}

/* SECTIONS */
.section{padding:5rem 2rem}
.section-inner{max-width:1100px;margin:0 auto}
.section-header{text-align:center;margin-bottom:3.5rem}
.section-label{display:inline-flex;align-items:center;gap:.5rem;
  background:var(--primary-light);color:var(--primary);
  padding:.375rem .875rem;border-radius:100px;font-size:.8rem;font-weight:600;margin-bottom:1rem}
.section-title{font-size:2.25rem;font-weight:800;color:var(--dark);margin-bottom:.75rem}
.section-desc{color:var(--muted);max-width:560px;margin:0 auto;font-size:1rem}

/* CARDS */
.card{background:var(--card);border-radius:var(--radius-lg);border:1px solid var(--border);
  box-shadow:var(--shadow-sm);overflow:hidden}
.card-body{padding:1.5rem}
.card-header{padding:1.25rem 1.5rem;border-bottom:1px solid var(--border);
  display:flex;align-items:center;justify-content:space-between}
.card-title{font-weight:700;font-size:1rem;color:var(--dark)}

/* SERVICE CARDS */
.services-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:1.5rem}
.service-card{background:var(--card);border:2px solid var(--border);border-radius:var(--radius-lg);
  padding:1.75rem;transition:all .25s;position:relative;cursor:pointer}
.service-card:hover,.service-card.active{border-color:var(--primary);box-shadow:0 8px 24px rgba(37,99,235,.12)}
.service-icon{width:56px;height:56px;border-radius:14px;background:var(--primary);
  display:flex;align-items:center;justify-content:center;font-size:1.5rem;margin-bottom:1.25rem}
.service-badge{position:absolute;top:.875rem;right:.875rem;background:var(--primary);
  color:#fff;font-size:.7rem;font-weight:700;padding:.25rem .625rem;border-radius:100px}
.service-badge.featured{background:var(--accent)}
.service-name{font-weight:700;font-size:1rem;margin-bottom:.375rem;color:var(--dark)}
.service-desc{font-size:.875rem;color:var(--muted)}

/* PRICING */
.pricing-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem;align-items:start}
.price-card{background:var(--card);border:2px solid var(--border);border-radius:var(--radius-xl);padding:2rem;transition:all .25s}
.price-card.featured{border-color:var(--primary);box-shadow:0 8px 32px rgba(37,99,235,.15);transform:scale(1.03)}
.price-badge{text-align:center;margin-bottom:1.5rem}
.price-badge span{display:inline-flex;align-items:center;gap:.375rem;
  background:var(--primary);color:#fff;font-size:.8rem;font-weight:700;
  padding:.375rem 1rem;border-radius:100px}
.price-name{font-size:1.125rem;font-weight:700;color:var(--dark);margin-bottom:.375rem}
.price-tagline{font-size:.875rem;color:var(--muted);margin-bottom:1.25rem}
.price-amount{font-size:2.5rem;font-weight:800;color:var(--primary);margin-bottom:1.5rem}
.price-amount span{font-size:1rem;font-weight:500;color:var(--muted)}
.price-features{display:flex;flex-direction:column;gap:.625rem;margin-bottom:2rem}
.price-feature{display:flex;align-items:center;gap:.625rem;font-size:.9rem}
.price-feature i{color:var(--success);font-size:.875rem}

/* TESTIMONIALS */
.testimonials-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem}
.testimonial-card{background:var(--card);border:1px solid var(--border);
  border-radius:var(--radius-lg);padding:1.5rem;transition:all .25s}
.testimonial-card:hover{transform:translateY(-3px);box-shadow:var(--shadow)}
.stars{display:flex;gap:.25rem;margin-bottom:.875rem}
.star{color:#f59e0b;font-size:1rem}
.testimonial-text{font-size:.9rem;color:var(--text);margin-bottom:1.25rem;line-height:1.7}
.reviewer-name{font-weight:700;font-size:.9rem;color:var(--dark)}
.reviewer-role{font-size:.8rem;color:var(--muted)}

/* AREA MAP */
.area-grid{display:grid;grid-template-columns:1fr 1fr;gap:4rem;align-items:center}
.area-list{display:flex;flex-direction:column;gap:.875rem}
.area-item{display:flex;align-items:center;gap:.875rem;padding:.875rem 1rem;
  background:var(--card);border:1px solid var(--border);border-radius:var(--radius);font-weight:500;font-size:.95rem}
.area-item i{color:var(--primary);font-size:1rem;width:18px}
.map-frame{border-radius:var(--radius-xl);overflow:hidden;border:1px solid var(--border);
  box-shadow:var(--shadow);height:380px}
.map-frame iframe{width:100%;height:100%;border:none}

/* FOOTER */
footer{background:var(--dark);color:#94a3b8;padding:4rem 2rem 2rem}
.footer-inner{max-width:1100px;margin:0 auto}
.footer-grid{display:grid;grid-template-columns:1.5fr 1fr 1fr 1.25fr;gap:3rem;margin-bottom:3rem}
.footer-brand{font-size:1.25rem;font-weight:800;color:#fff;display:flex;align-items:center;gap:.625rem;margin-bottom:1rem}
.footer-desc{font-size:.875rem;line-height:1.7;max-width:260px}
.footer-title{font-size:.9rem;font-weight:700;color:#fff;margin-bottom:1.25rem}
.footer-links{display:flex;flex-direction:column;gap:.625rem}
.footer-link{font-size:.875rem;color:#94a3b8;transition:color .15s;display:flex;align-items:center;gap:.5rem}
.footer-link:hover{color:#fff}
.footer-bottom{border-top:1px solid rgba(255,255,255,.08);padding-top:1.5rem;
  display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.75rem}
.footer-copy{font-size:.8rem}

/* ALERTS */
.alert{padding:1rem 1.25rem;border-radius:var(--radius);margin-bottom:1.25rem;
  display:flex;align-items:flex-start;gap:.75rem;font-size:.9rem}
.alert-success{background:#d1fae5;color:#065f46;border:1px solid #6ee7b7}
.alert-error{background:#fee2e2;color:#991b1b;border:1px solid #fca5a5}
.alert-info{background:#dbeafe;color:#1e40af;border:1px solid #93c5fd}
.alert-warning{background:#fef9c3;color:#92400e;border:1px solid #fde68a}

/* FORMS */
.form-group{margin-bottom:1.25rem}
.form-label{display:block;font-size:.875rem;font-weight:600;color:var(--dark);margin-bottom:.5rem}
.form-control{width:100%;padding:.75rem 1rem;border:2px solid var(--border);border-radius:var(--radius);
  font-family:inherit;font-size:.9rem;color:var(--text);background:#fff;
  transition:border-color .15s,box-shadow .15s}
.form-control:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px rgba(37,99,235,.1)}
.form-control.is-invalid{border-color:var(--danger)}
.form-error{font-size:.8rem;color:var(--danger);margin-top:.375rem;display:flex;align-items:center;gap:.375rem}
select.form-control{cursor:pointer}
textarea.form-control{resize:vertical;min-height:100px}

/* BADGES */
.badge{display:inline-flex;align-items:center;gap:.375rem;padding:.25rem .625rem;
  border-radius:100px;font-size:.75rem;font-weight:600}
.badge-primary{background:var(--primary-light);color:var(--primary)}
.badge-success{background:#d1fae5;color:#065f46}
.badge-warning{background:#fef9c3;color:#92400e}
.badge-danger{background:#fee2e2;color:#991b1b}
.badge-info{background:#dbeafe;color:#1e40af}
.badge-secondary{background:#f1f5f9;color:var(--muted)}

/* STATS */
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:1.25rem}
.stat-card{background:var(--card);border:1px solid var(--border);border-radius:var(--radius-lg);
  padding:1.5rem;transition:all .2s}
.stat-card:hover{transform:translateY(-2px);box-shadow:var(--shadow)}
.stat-icon{width:48px;height:48px;border-radius:12px;display:flex;align-items:center;
  justify-content:center;font-size:1.25rem;margin-bottom:1rem}
.stat-icon.blue{background:var(--primary-light);color:var(--primary)}
.stat-icon.green{background:#d1fae5;color:#065f46}
.stat-icon.amber{background:#fef9c3;color:#92400e}
.stat-icon.purple{background:#ede9fe;color:#6d28d9}
.stat-value{font-size:1.75rem;font-weight:800;color:var(--dark);line-height:1.2}
.stat-label{font-size:.8rem;color:var(--muted);margin-top:.25rem;font-weight:500}
.stat-change{font-size:.8rem;margin-top:.375rem;font-weight:600}
.stat-change.up{color:var(--success)}
.stat-change.down{color:var(--danger)}

/* TABLE */
.table-wrap{overflow-x:auto;border-radius:var(--radius-lg);border:1px solid var(--border)}
table{width:100%;border-collapse:collapse;font-size:.875rem}
thead th{background:#f8fafc;padding:.875rem 1rem;text-align:left;font-weight:700;
  color:var(--dark);font-size:.8rem;text-transform:uppercase;letter-spacing:.05em;
  border-bottom:1px solid var(--border)}
tbody td{padding:.875rem 1rem;border-bottom:1px solid var(--border);color:var(--text);vertical-align:middle}
tbody tr:last-child td{border-bottom:none}
tbody tr:hover{background:#f8fafc}

/* ORDER TRACK PROGRESS */
.order-progress{display:flex;flex-direction:column;gap:0}
.progress-step{display:flex;gap:1.25rem;padding-bottom:1.5rem;position:relative}
.progress-step:last-child{padding-bottom:0}
.progress-step-line{width:2px;background:var(--border);position:absolute;left:19px;top:40px;bottom:0}
.progress-step.done .progress-step-line{background:var(--primary)}
.progress-dot{width:40px;height:40px;border-radius:50%;border:2px solid var(--border);
  background:#fff;display:flex;align-items:center;justify-content:center;font-size:.875rem;
  flex-shrink:0;z-index:1;position:relative;color:var(--muted)}
.progress-step.done .progress-dot{border-color:var(--primary);background:var(--primary);color:#fff}
.progress-step.current .progress-dot{border-color:var(--primary);color:var(--primary);
  box-shadow:0 0 0 4px rgba(37,99,235,.15)}
.progress-info{padding-top:.5rem}
.progress-title{font-weight:700;font-size:.9rem;color:var(--dark)}
.progress-time{font-size:.8rem;color:var(--muted);margin-top:.2rem}

/* SIDEBAR NAV (admin) */
.admin-layout{display:flex;min-height:100vh;padding-top:64px}
.sidebar{width:260px;background:var(--card);border-right:1px solid var(--border);
  position:fixed;left:0;top:64px;bottom:0;overflow-y:auto;padding:1.5rem 1rem;z-index:100}
.sidebar-section{margin-bottom:1.75rem}
.sidebar-section-label{font-size:.7rem;font-weight:700;text-transform:uppercase;
  letter-spacing:.1em;color:var(--muted);padding:.25rem .75rem;margin-bottom:.5rem}
.sidebar-link{display:flex;align-items:center;gap:.75rem;padding:.625rem .875rem;
  border-radius:var(--radius);font-size:.875rem;font-weight:500;color:var(--muted);
  transition:all .15s;margin-bottom:.125rem}
.sidebar-link:hover{background:var(--bg);color:var(--text)}
.sidebar-link.active{background:var(--primary-light);color:var(--primary);font-weight:600}
.sidebar-link i{width:18px;font-size:.9rem}
.sidebar-badge{margin-left:auto;background:var(--danger);color:#fff;
  font-size:.7rem;font-weight:700;padding:.15rem .5rem;border-radius:100px}
.admin-main{flex:1;margin-left:260px;padding:2rem;max-width:calc(100vw - 260px)}
.admin-main .page-header{margin-bottom:2rem}
.page-title{font-size:1.625rem;font-weight:800;color:var(--dark)}
.page-desc{font-size:.9rem;color:var(--muted);margin-top:.25rem}

/* NOTIFICATION BELL */
.notif-bell{position:relative;width:40px;height:40px;border-radius:10px;
  background:var(--bg);border:1px solid var(--border);display:flex;align-items:center;
  justify-content:center;cursor:pointer;color:var(--muted);transition:all .15s}
.notif-bell:hover{border-color:var(--primary);color:var(--primary)}
.notif-dot{position:absolute;top:6px;right:6px;width:10px;height:10px;
  border-radius:50%;background:var(--danger);border:2px solid #fff}

/* MOBILE */
@media(max-width:768px){
  .hero-content{grid-template-columns:1fr}
  .hero-image{display:none}
  .hero-title{font-size:2rem}
  .services-grid{grid-template-columns:1fr 1fr}
  .pricing-grid{grid-template-columns:1fr}
  .testimonials-grid{grid-template-columns:1fr}
  .area-grid{grid-template-columns:1fr}
  .footer-grid{grid-template-columns:1fr 1fr}
  .stats-grid{grid-template-columns:1fr 1fr}
  .admin-layout{flex-direction:column}
  .sidebar{width:100%;position:relative;top:0;height:auto}
  .admin-main{margin-left:0;max-width:100%}
  .navbar-nav{display:none}
}

/* UTILS */
.text-center{text-align:center}.text-right{text-align:right}.text-muted{color:var(--muted)}
.text-primary{color:var(--primary)}.text-success{color:var(--success)}.text-danger{color:var(--danger)}
.fw-bold{font-weight:700}.fw-semibold{font-weight:600}
.mt-1{margin-top:.25rem}.mt-2{margin-top:.5rem}.mt-3{margin-top:.75rem}
.mt-4{margin-top:1rem}.mt-5{margin-top:1.5rem}.mt-6{margin-top:2rem}
.mb-1{margin-bottom:.25rem}.mb-2{margin-bottom:.5rem}.mb-3{margin-bottom:.75rem}
.mb-4{margin-bottom:1rem}.mb-5{margin-bottom:1.5rem}.mb-6{margin-bottom:2rem}
.d-flex{display:flex}.align-center{align-items:center}.justify-between{justify-content:space-between}
.gap-1{gap:.25rem}.gap-2{gap:.5rem}.gap-3{gap:.75rem}.gap-4{gap:1rem}.gap-5{gap:1.5rem}
.w-full{width:100%}.rounded-full{border-radius:9999px}
.separator{height:1px;background:var(--border);margin:1.5rem 0}
.spinner{width:20px;height:20px;border:2px solid rgba(255,255,255,.3);border-top-color:#fff;border-radius:50%;animation:spin .6s linear infinite;display:inline-block}
@keyframes spin{to{transform:rotate(360deg)}}
.skeleton{background:linear-gradient(90deg,#f0f0f0 25%,#e0e0e0 50%,#f0f0f0 75%);background-size:200% 100%;animation:shimmer 1.5s infinite;border-radius:6px}
@keyframes shimmer{0%{background-position:200% 0}100%{background-position:-200% 0}}
</style>
@stack('head')
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar">
  <a href="{{ route('home') }}" class="navbar-brand">
    <i class="fas fa-tshirt"></i> MyLaundryThink
  </a>
  <div class="navbar-nav">
    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
    <a href="{{ route('services') }}" class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}">Layanan</a>
    <a href="{{ route('pricing') }}" class="nav-link {{ request()->routeIs('pricing') ? 'active' : '' }}">Harga</a>
    <a href="{{ route('track') }}" class="nav-link {{ request()->routeIs('track*') ? 'active' : '' }}">Cek Pesanan</a>
  </div>
  <div class="navbar-actions">
    @guest
      <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Login</a>
      <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
    @else
      <div class="notif-bell" onclick="window.location='{{ auth()->user()->isCustomer() ? route('customer.dashboard') : (auth()->user()->isStaff() ? route('staff.dashboard') : route('owner.dashboard')) }}'">
        <i class="fas fa-bell" style="font-size:.9rem"></i>
        @if(auth()->user()->unread_notifications_count > 0)
          <span class="notif-dot"></span>
        @endif
      </div>
      <div style="position:relative">
        <button onclick="this.nextElementSibling.classList.toggle('show')" style="display:flex;align-items:center;gap:.5rem;background:none;border:1px solid var(--border);border-radius:100px;padding:.375rem .75rem .375rem .5rem;cursor:pointer;font-family:inherit;font-size:.875rem;font-weight:600">
          <img src="{{ auth()->user()->avatar_url }}" alt="" style="width:28px;height:28px;border-radius:50%;object-fit:cover">
          {{ Str::words(auth()->user()->name, 1, '') }}
          <i class="fas fa-chevron-down" style="font-size:.7rem;color:var(--muted)"></i>
        </button>
        <div class="dropdown-menu" style="display:none;position:absolute;right:0;top:calc(100% + .5rem);background:#fff;border:1px solid var(--border);border-radius:var(--radius-lg);box-shadow:var(--shadow-lg);min-width:180px;overflow:hidden;z-index:200">
          <div style="padding:.75rem 1rem;border-bottom:1px solid var(--border)">
            <div style="font-weight:700;font-size:.875rem">{{ auth()->user()->name }}</div>
            <div style="font-size:.75rem;color:var(--muted)">{{ ucfirst(auth()->user()->role) }}</div>
          </div>
          @if(auth()->user()->isOwner())
            <a href="{{ route('owner.dashboard') }}" style="display:flex;align-items:center;gap:.625rem;padding:.625rem 1rem;font-size:.875rem;color:var(--text)"><i class="fas fa-chart-pie" style="width:16px;color:var(--muted)"></i> Dashboard Owner</a>
          @elseif(auth()->user()->isStaff())
            <a href="{{ route('staff.dashboard') }}" style="display:flex;align-items:center;gap:.625rem;padding:.625rem 1rem;font-size:.875rem;color:var(--text)"><i class="fas fa-tasks" style="width:16px;color:var(--muted)"></i> Dashboard Staff</a>
          @else
            <a href="{{ route('customer.dashboard') }}" style="display:flex;align-items:center;gap:.625rem;padding:.625rem 1rem;font-size:.875rem;color:var(--text)"><i class="fas fa-home" style="width:16px;color:var(--muted)"></i> Dasbor Saya</a>
            <a href="{{ route('customer.orders.create') }}" style="display:flex;align-items:center;gap:.625rem;padding:.625rem 1rem;font-size:.875rem;color:var(--text)"><i class="fas fa-plus" style="width:16px;color:var(--muted)"></i> Pesan Sekarang</a>
            <a href="{{ route('customer.profile') }}" style="display:flex;align-items:center;gap:.625rem;padding:.625rem 1rem;font-size:.875rem;color:var(--text)"><i class="fas fa-user" style="width:16px;color:var(--muted)"></i> Profil Saya</a>
          @endif
          <div style="border-top:1px solid var(--border)">
            <form method="POST" action="{{ route('logout') }}">@csrf
              <button type="submit" style="width:100%;display:flex;align-items:center;gap:.625rem;padding:.625rem 1rem;font-size:.875rem;background:none;border:none;color:var(--danger);cursor:pointer;font-family:inherit;text-align:left">
                <i class="fas fa-sign-out-alt" style="width:16px"></i> Logout
              </button>
            </form>
          </div>
        </div>
      </div>
    @endguest
  </div>
</nav>

{{-- FLASH MESSAGES --}}
@if(session('success') || session('error') || session('info'))
<div style="position:fixed;top:72px;right:1.5rem;z-index:9999;max-width:380px">
  @if(session('success'))
    <div class="alert alert-success" style="box-shadow:var(--shadow-lg)">
      <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
  @endif
  @if(session('error'))
    <div class="alert alert-error" style="box-shadow:var(--shadow-lg)">
      <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    </div>
  @endif
  @if(session('info'))
    <div class="alert alert-info" style="box-shadow:var(--shadow-lg)">
      <i class="fas fa-info-circle"></i> {{ session('info') }}
    </div>
  @endif
</div>
@endif

@yield('content')

<footer>
  <div class="footer-inner">
    <div class="footer-grid">
      <div>
        <div class="footer-brand"><i class="fas fa-tshirt"></i> MyLaundryThink</div>
        <p class="footer-desc">Jasa laundry kiloan & satuan dengan layanan antar jemput. Bersih, wangi, dan cepat.</p>
      </div>
      <div>
        <div class="footer-title">Kontak Kami</div>
        <div class="footer-links">
          <span class="footer-link"><i class="fas fa-phone"></i> {{ \App\Models\Setting::get('phone','0812-3456-7890') }}</span>
          <span class="footer-link"><i class="fas fa-map-marker-alt"></i> {{ \App\Models\Setting::get('address','Jl. Contoh No. 123') }}</span>
          <span class="footer-link"><i class="fas fa-clock"></i> {{ \App\Models\Setting::get('open_hours','08.00 - 21.00') }}</span>
        </div>
      </div>
      <div>
        <div class="footer-title">Layanan Kami</div>
        <div class="footer-links">
          <a href="{{ route('services') }}" class="footer-link"><i class="fas fa-tshirt"></i> Laundry Kiloan</a>
          <a href="{{ route('services') }}" class="footer-link"><i class="fas fa-bolt"></i> Laundry Express</a>
          <a href="{{ route('services') }}" class="footer-link"><i class="fas fa-truck"></i> Antar Jemput</a>
          <a href="{{ route('pricing') }}" class="footer-link"><i class="fas fa-tag"></i> Cek Harga</a>
        </div>
      </div>
      <div>
        <div class="footer-title">Siap Laundry Hari Ini?</div>
        <p style="font-size:.875rem;margin-bottom:1.25rem">Tinggal chat, kami jemput cucianmu.</p>
        <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp','6281234567890') }}" target="_blank" class="btn btn-whatsapp">
          <i class="fab fa-whatsapp"></i> Pesan via WhatsApp
        </a>
      </div>
    </div>
    <div class="footer-bottom">
      <span class="footer-copy">© {{ date('Y') }} MyLaundryThink. All rights reserved.</span>
      <span class="footer-copy">Made with ❤️ for clean clothes</span>
    </div>
  </div>
</footer>

<script>
// Auto-hide flash messages
setTimeout(() => {
  document.querySelectorAll('.alert').forEach(a => a.style.opacity='0');
}, 4000);
// Close dropdown on outside click
document.addEventListener('click', e => {
  if (!e.target.closest('[onclick]')) {
    document.querySelectorAll('.dropdown-menu.show').forEach(d => d.classList.remove('show'));
  }
});
</script>
@stack('scripts')
</body>
</html>

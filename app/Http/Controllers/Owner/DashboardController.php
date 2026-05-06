<?php
// app/Http/Controllers/Owner/DashboardController.php
namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\{Order, User, Service, Testimonial, Setting, PromoCode};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today      = today();
        $thisMonth  = now()->startOfMonth();

        $stats = [
            'orders_today'    => Order::whereDate('created_at', $today)->count(),
            'orders_month'    => Order::where('created_at', '>=', $thisMonth)->count(),
            'revenue_today'   => Order::whereDate('created_at', $today)->where('payment_status','paid')->sum('total_price'),
            'revenue_month'   => Order::where('created_at', '>=', $thisMonth)->where('payment_status','paid')->sum('total_price'),
            'total_customers' => User::where('role','customer')->count(),
            'new_customers'   => User::where('role','customer')->where('created_at','>=', $thisMonth)->count(),
            'active_orders'   => Order::whereNotIn('status',['delivered','cancelled'])->count(),
            'pending_orders'  => Order::where('status','pending')->count(),
        ];

        // Revenue chart last 7 days
        $revenueChart = collect(range(6, 0))->map(function($d) {
            $date  = today()->subDays($d);
            return [
                'date'    => $date->format('d M'),
                'revenue' => Order::whereDate('created_at', $date)->where('payment_status','paid')->sum('total_price'),
                'orders'  => Order::whereDate('created_at', $date)->count(),
            ];
        });

        // Orders by service
        $ordersByService = Service::withCount('orders')->orderByDesc('orders_count')->get();

        // Recent orders
        $recentOrders = Order::with(['customer','service','staff'])
            ->latest()->limit(10)->get();

        // Top staff performance
        $staffPerformance = User::where('role','staff')
            ->withCount(['assignedOrders as total_handled',
                'assignedOrders as completed' => fn($q) => $q->where('status','delivered')])
            ->get();

        return view('owner.dashboard', compact('stats','revenueChart','ordersByService','recentOrders','staffPerformance'));
    }

    // Orders management
    public function orders(Request $request)
    {
        $query = Order::with(['customer','service','staff'])->latest();
        if ($request->search) {
            $q = $request->search;
            $query->where(fn($sq) => $sq->where('order_number','like',"%$q%")
                ->orWhereHas('customer', fn($c) => $c->where('name','like',"%$q%")));
        }
        if ($request->status) $query->where('status', $request->status);
        if ($request->service_id) $query->where('service_id', $request->service_id);
        if ($request->date_from) $query->whereDate('created_at','>=', $request->date_from);
        if ($request->date_to)   $query->whereDate('created_at','<=', $request->date_to);

        $orders   = $query->paginate(20)->withQueryString();
        $services = Service::all();
        return view('owner.orders', compact('orders','services'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate(['status'=>'required|string', 'notes'=>'nullable|string']);
        $order->update(['status'=>$request->status, 'staff_notes'=>$request->notes]);
        \App\Models\OrderStatusLog::create([
            'order_id' => $order->id,
            'user_id'  => auth()->id(),
            'status'   => $request->status,
            'notes'    => $request->notes,
        ]);
        // Notify customer
        \App\Models\Notification::create([
            'user_id' => $order->customer_id,
            'title'   => 'Status Pesanan Diperbarui',
            'body'    => "Pesanan #{$order->order_number} sekarang: {$order->status_badge['label']}",
            'type'    => 'order',
        ]);
        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    // Staff management
    public function staff()
    {
        $staff = User::where('role','staff')
            ->withCount(['assignedOrders as total_orders',
                'assignedOrders as completed_orders' => fn($q) => $q->where('status','delivered')])
            ->get();
        return view('owner.staff', compact('staff'));
    }

    public function storeStaff(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users',
            'phone'    => 'required',
            'password' => 'required|min:8',
        ]);
        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => \Hash::make($request->password),
            'role'     => 'staff',
        ]);
        return back()->with('success', 'Staff baru berhasil ditambahkan.');
    }

    public function toggleStaffStatus(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', 'Status staff berhasil diubah.');
    }

    // Services management
    public function services()
    {
        $services = Service::orderBy('sort_order')->get();
        return view('owner.services', compact('services'));
    }

    public function storeService(Request $request)
    {
        $request->validate([
            'name'           => 'required',
            'type'           => 'required',
            'estimated_days' => 'required|integer',
        ]);
        $slug = \Str::slug($request->name);
        $i = 1;
        while (Service::where('slug', $slug)->exists()) $slug = \Str::slug($request->name).'-'.$i++;
        Service::create(array_merge($request->all(), ['slug'=>$slug]));
        return back()->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function updateService(Request $request, Service $service)
    {
        $service->update($request->all());
        return back()->with('success', 'Layanan berhasil diperbarui.');
    }

    // Customers
    public function customers(Request $request)
    {
        $query = User::where('role','customer')
            ->withCount('orders')
            ->withSum(['orders as total_spent' => fn($q) => $q->where('payment_status','paid')], 'total_price')
            ->latest();
        if ($request->search) {
            $q = $request->search;
            $query->where(fn($sq) => $sq->where('name','like',"%$q%")->orWhere('email','like',"%$q%")->orWhere('phone','like',"%$q%"));
        }
        $customers = $query->paginate(20)->withQueryString();
        return view('owner.customers', compact('customers'));
    }

    // Settings
    public function settings()
    {
        $settings = Setting::all()->pluck('value','key');
        $areas    = \App\Models\ServiceArea::all();
        $promos   = PromoCode::latest()->get();
        return view('owner.settings', compact('settings','areas','promos'));
    }

    public function updateSettings(Request $request)
    {
        foreach ($request->settings ?? [] as $key => $value) {
            Setting::set($key, $value);
        }
        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }

    // Reports
    public function reports(Request $request)
    {
        $period = $request->period ?? 'month';
        $from   = match($period) {
            'week'  => now()->startOfWeek(),
            'month' => now()->startOfMonth(),
            'year'  => now()->startOfYear(),
            default => now()->startOfMonth(),
        };
        $reportData = [
            'total_revenue'  => Order::where('created_at','>=',$from)->where('payment_status','paid')->sum('total_price'),
            'total_orders'   => Order::where('created_at','>=',$from)->count(),
            'completed'      => Order::where('created_at','>=',$from)->where('status','delivered')->count(),
            'cancelled'      => Order::where('created_at','>=',$from)->where('status','cancelled')->count(),
            'by_service'     => Order::where('created_at','>=',$from)->with('service')
                ->select('service_id', DB::raw('COUNT(*) as count'), DB::raw('SUM(total_price) as revenue'))
                ->groupBy('service_id')->get(),
        ];
        return view('owner.reports', compact('reportData','period'));
    }
}

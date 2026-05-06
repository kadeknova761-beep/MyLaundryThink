<?php
// ============================================================
// app/Http/Controllers/Staff/DashboardController.php
// ============================================================
namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\{Order, User, OrderStatusLog, Notification};
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $staff  = auth()->user();
        $today  = today();
        $stats  = [
            'my_orders_today'    => Order::where('staff_id', $staff->id)->whereDate('created_at', $today)->count(),
            'my_orders_active'   => Order::where('staff_id', $staff->id)->whereNotIn('status',['delivered','cancelled'])->count(),
            'my_completed_today' => Order::where('staff_id', $staff->id)->whereDate('done_at', $today)->where('status','delivered')->count(),
            'pending_unassigned' => Order::whereNull('staff_id')->where('status','pending')->count(),
        ];
        $myOrders    = Order::where('staff_id', $staff->id)
            ->whereNotIn('status',['delivered','cancelled'])
            ->with(['customer','service'])->latest()->limit(8)->get();
        $unassigned  = Order::whereNull('staff_id')->where('status','pending')
            ->with(['customer','service'])->latest()->limit(5)->get();

        return view('staff.dashboard', compact('stats','myOrders','unassigned'));
    }

    public function orders(Request $request)
    {
        $query = Order::with(['customer','service'])->latest();

        // Tab aktif / histori
        $tab = $request->tab ?? 'active';

        if ($tab === 'active') {
            $query->whereNotIn('status', ['delivered','picked_by_cust','cancelled','ready_pickup']);
        } elseif ($tab === 'ready') {
            // Khusus yang siap diambil (walk-in)
            $query->whereIn('status', ['ready_pickup','ready']);
        } elseif ($tab === 'history') {
            $query->whereIn('status', ['delivered','picked_by_cust','cancelled']);
        }

        // Filter tambahan
        if ($request->mine) $query->where('staff_id', auth()->id());
        if ($request->status) $query->where('status', $request->status);
        if ($request->search) {
            $q = $request->search;
            $query->where(fn($sq) => $sq->where('order_number','like',"%$q%")
                ->orWhereHas('customer', fn($c) => $c->where('name','like',"%$q%")
                ->orWhere('phone','like',"%$q%")));
        }
        if ($request->date_from) $query->whereDate('created_at','>=', $request->date_from);
        if ($request->date_to)   $query->whereDate('created_at','<=', $request->date_to);

        $orders = $query->paginate(20)->withQueryString();
        $tab    = $request->tab ?? 'active';

        // Hitung badge
        $activeCount  = Order::whereNotIn('status',['delivered','picked_by_cust','cancelled','ready_pickup','ready'])->count();
        $historyCount = Order::whereIn('status',['delivered','picked_by_cust','cancelled'])->count();
        $readyCount   = Order::whereIn('status',['ready_pickup','ready'])->count();

        return view('staff.orders', compact('orders','tab','activeCount','historyCount','readyCount'));
    }

    public function showOrder(Order $order)
    {
        $order->load(['customer','service','items','statusLogs.user']);
        return view('staff.order-detail', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate(['status' => 'required', 'notes' => 'nullable|string']);
        $old = $order->status;
        $order->update([
            'status'      => $request->status,
            'staff_id'    => auth()->id(),
            'staff_notes' => $request->notes,
            'done_at'     => $request->status === 'delivered' ? now() : $order->done_at,
        ]);
        OrderStatusLog::create([
            'order_id' => $order->id,
            'user_id'  => auth()->id(),
            'status'   => $request->status,
            'notes'    => $request->notes,
        ]);
        Notification::create([
            'user_id' => $order->customer_id,
            'title'   => 'Update Pesanan ' . $order->order_number,
            'body'    => 'Status pesanan Anda diperbarui menjadi: ' . $order->status_badge['label'],
            'type'    => 'order',
        ]);

        // Kirim WA
        app(\App\Services\WhatsAppService::class)->sendStatusUpdate($order, $request->notes ?? '');

        // Kirim info harga kalau baru selesai ditimbang
        if ($order->total_price > 0 && $old === 'processing') {
            app(\App\Services\WhatsAppService::class)->sendPaymentInfo($order);
        }

        return back()->with('success', 'Status berhasil diperbarui.');
    }

    public function takeOrder(Order $order)
    {
        $order->update(['staff_id' => auth()->id(), 'status' => 'confirmed']);
        OrderStatusLog::create(['order_id'=>$order->id,'user_id'=>auth()->id(),'status'=>'confirmed']);
        return back()->with('success', 'Pesanan berhasil diambil.');
    }

    public function updateWeight(Request $request, Order $order)
    {
        $request->validate(['weight_kg'=>'required|numeric|min:0.1']);
        $weight   = $request->weight_kg;
        $service  = $order->service;
        $subtotal = $service->price_per_kg
            ? $weight * $service->price_per_kg
            : $service->price_flat;
        $order->update([
            'weight_kg' => $weight,
            'subtotal'  => $subtotal,
            'total_price'=> $subtotal - ($order->discount ?? 0) + ($order->delivery_fee ?? 0),
        ]);
        return back()->with('success', 'Berat dan harga berhasil diperbarui.');
    }
}

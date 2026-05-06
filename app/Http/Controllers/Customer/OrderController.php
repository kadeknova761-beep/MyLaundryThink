<?php
// app/Http/Controllers/Customer/OrderController.php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\{Order, Service, ServiceArea, PromoCode, Notification, Testimonial};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Services\WhatsAppService;

class OrderController extends Controller
{
    public function dashboard()
    {
        $user   = auth()->user();
        $orders = Order::where('customer_id', $user->id)
            ->with('service')->latest()->limit(5)->get();
        $stats  = [
            'total_orders'  => Order::where('customer_id', $user->id)->count(),
            'active_orders' => Order::where('customer_id', $user->id)->whereNotIn('status',['delivered','cancelled'])->count(),
            'total_spent'   => Order::where('customer_id', $user->id)->where('payment_status','paid')->sum('total_price'),
        ];
        $notifications = Notification::where('user_id', $user->id)->latest()->limit(5)->get();
        return view('customer.dashboard', compact('orders','stats','notifications'));
    }

    public function orderHistory(Request $request)
    {
        $query = Order::where('customer_id', auth()->id())->with('service')->latest();
        if ($request->status) $query->where('status', $request->status);
        $orders = $query->paginate(10)->withQueryString();
        return view('customer.orders', compact('orders'));
    }

    public function showOrder(Order $order)
    {
        if ($order->customer_id !== auth()->id()) abort(403);
        $order->load(['service','items','statusLogs']);
        return view('customer.order-detail', compact('order'));
    }

    public function createOrder()
    {
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();
        $areas    = ServiceArea::where('is_active', true)->get();
        return view('customer.create-order', compact('services','areas'));
    }

    public function storeOrder(Request $request)
    {
        $request->validate([
            'service_id'     => 'required|exists:services,id',
            'pickup_address' => 'required|string',
            'pickup_area'    => 'required|string',
            'pickup_time'    => 'required|date|after:now',
            'notes'          => 'nullable|string|max:500',
        ]);

        $service     = Service::findOrFail($request->service_id);
        $deliveryFee = $request->is_delivery ? 0 : 0; // free delivery
        $subtotal    = 0; // will be set after weighing

        // Apply promo
        $discount = 0;
        if ($request->promo_code) {
            $promo = PromoCode::where('code', strtoupper($request->promo_code))->first();
            if ($promo && $promo->isValid()) {
                $promo->increment('usage_count');
            }
        }

        $order = Order::create([
            'order_number'     => Order::generateOrderNumber(),
            'customer_id'      => auth()->id(),
            'service_id'       => $service->id,
            'status'           => 'pending',
            'subtotal'         => 0,
            'discount'         => $discount,
            'delivery_fee'     => $deliveryFee,
            'total_price'      => 0,
            'pickup_address'   => $request->pickup_address,
            'pickup_area'      => $request->pickup_area,
            'pickup_time'      => $request->pickup_time,
            'estimated_done_at'=> now()->addDays($service->estimated_days),
            'notes'            => $request->notes,
            'is_pickup'        => true,
            'is_delivery'      => $request->boolean('is_delivery', true),
        ]);

        \App\Models\OrderStatusLog::create(['order_id'=>$order->id,'user_id'=>auth()->id(),'status'=>'pending']);

        // Notify staff/owner
        \App\Models\User::where('role','owner')->orWhere('role','staff')
            ->each(fn($u) => Notification::create([
                'user_id' => $u->id,
                'title'   => 'Pesanan Baru!',
                'body'    => "Pesanan #{$order->order_number} dari {$order->customer->name} menunggu konfirmasi.",
                'type'    => 'order',
            ]));

        app(WhatsAppService::class)->sendOrderCreated($order);
        return redirect()->route('customer.orders.show', $order)
            ->with('success', "Pesanan #{$order->order_number} berhasil dibuat! Kami akan segera menghubungi Anda.");
    }

    public function cancelOrder(Order $order)
    {
        if ($order->customer_id !== auth()->id()) abort(403);
        if (!in_array($order->status, ['pending','confirmed'])) {
            return back()->with('error', 'Pesanan tidak dapat dibatalkan karena sudah diproses.');
        }
        $order->update(['status' => 'cancelled']);
        \App\Models\OrderStatusLog::create(['order_id'=>$order->id,'user_id'=>auth()->id(),'status'=>'cancelled']);
        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function submitReview(Request $request, Order $order)
    {
        if ($order->customer_id !== auth()->id()) abort(403);
        $request->validate(['rating'=>'required|integer|min:1|max:5','review'=>'nullable|string|max:500']);
        $order->update(['rating'=>$request->rating,'review'=>$request->review,'reviewed_at'=>now()]);
        Testimonial::create([
            'user_id' => auth()->id(),
            'order_id'=> $order->id,
            'rating'  => $request->rating,
            'comment' => $request->review ?? '',
            'is_approved' => true,
        ]);
        return back()->with('success', 'Terima kasih atas ulasan Anda!');
    }

    public function profile()
    {
        return view('customer.profile', ['user' => auth()->user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'required|string',
            'address' => 'nullable|string',
            'email'   => 'required|email|unique:users,email,'.$user->id,
        ]);
        $user->update($request->only('name','phone','address','email'));
        if ($request->filled('password')) {
            $request->validate(['password'=>'confirmed|min:8']);
            $user->update(['password' => Hash::make($request->password)]);
        }
        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function checkPromo(Request $request)
    {
        $promo = PromoCode::where('code', strtoupper($request->code))->first();
        if (!$promo || !$promo->isValid()) {
            return response()->json(['valid'=>false,'message'=>'Kode promo tidak valid atau sudah kedaluwarsa.']);
        }
        return response()->json(['valid'=>true,'promo'=>[
            'code'=>$promo->code,'type'=>$promo->type,'value'=>$promo->value,
            'description'=>$promo->description,
        ]]);
    }

    public function markNotificationRead(Notification $notification)
    {
        if ($notification->user_id === auth()->id()) {
            $notification->update(['is_read' => true]);
        }
        return response()->json(['ok'=>true]);
    }
}

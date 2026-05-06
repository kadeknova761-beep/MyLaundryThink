<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\{Order, Service, Rack, User, OrderStatusLog, Notification};
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class WalkinController extends Controller
{
    // Form input pesanan walk-in
    public function create()
    {
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();
        $racks    = Rack::where('is_active', true)->orderBy('code')->get();
        return view('staff.walkin', compact('services', 'racks'));
    }

    // Simpan pesanan walk-in
    public function store(Request $request)
    {
        $request->validate([
            'walkin_name'  => 'required|string|max:255',
            'walkin_phone' => 'required|string|min:10',
            'service_id'   => 'required|exists:services,id',
            'weight_kg'    => 'nullable|numeric|min:0.1',
            'rack_id'      => 'nullable|exists:racks,id',
            'notes'        => 'nullable|string',
            'payment_method' => 'nullable|string',
        ]);

        $service  = Service::findOrFail($request->service_id);

        // Hitung harga kalau sudah ada berat
        $subtotal = 0;
        if ($request->weight_kg) {
            $subtotal = $service->price_per_kg
                ? $request->weight_kg * $service->price_per_kg
                : $service->price_flat;
        } elseif ($service->price_flat) {
            $subtotal = $service->price_flat;
        }

        // Cek atau buat customer berdasarkan nomor HP
        $customer = User::where('phone', $request->walkin_phone)
            ->where('role', 'customer')
            ->first();

        if (!$customer) {
            $customer = User::create([
                'name'     => $request->walkin_name,
                'email'    => 'walkin_' . time() . '_' . rand(100,999) . '@walkin.local',
                'phone'    => $request->walkin_phone,
                'password' => Hash::make(str()->random(12)),
                'role'     => 'customer',
            ]);
        }

        // Buat pesanan
        $order = Order::create([
            'order_number'     => Order::generateOrderNumber(),
            'customer_id'      => $customer->id,
            'staff_id'         => auth()->id(),
            'service_id'       => $service->id,
            'status'           => 'processing',
            'weight_kg'        => $request->weight_kg,
            'subtotal'         => $subtotal,
            'total_price'      => $subtotal,
            'pickup_address'   => 'Walk-in (Datang Langsung)',
            'pickup_area'      => 'Toko',
            'is_walkin'        => true,
            'is_pickup'        => false,
            'is_delivery'      => $request->boolean('is_delivery'),
            'walkin_name'      => $request->walkin_name,
            'walkin_phone'     => $request->walkin_phone,
            'rack_id'          => $request->rack_id,
            'rack_code'        => $request->rack_id
                ? Rack::find($request->rack_id)->code
                : null,
            'notes'            => $request->notes,
            'payment_method'   => $request->payment_method,
            'payment_status'   => $request->payment_method ? 'paid' : 'unpaid',
            'paid_at'          => $request->payment_method ? now() : null,
            'estimated_done_at'=> now()->addDays($service->estimated_days),
        ]);

        // Update status rak
        if ($request->rack_id) {
            Rack::find($request->rack_id)->update([
                'status'           => 'occupied',
                'current_order_id' => $order->id,
            ]);
        }

        // Log status
        OrderStatusLog::create([
            'order_id' => $order->id,
            'user_id'  => auth()->id(),
            'status'   => 'processing',
            'notes'    => 'Pesanan walk-in oleh ' . auth()->user()->name,
        ]);

        // Kirim WA notifikasi ke customer
    if (!empty($order->walkin_phone)) {
        try {
            app(WhatsAppService::class)->sendWalkinConfirmation($order);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('WA Error: ' . $e->getMessage());
        }
    }

        return redirect()->route('staff.walkin.receipt', $order)
            ->with('success', "Pesanan {$order->order_number} berhasil dibuat!");
    }

    // Struk mini walk-in
    public function receipt(Order $order)
    {
        $order->load(['service', 'staff']);
        $rack = $order->rack_id ? Rack::find($order->rack_id) : null;
        return view('staff.walkin-receipt', compact('order', 'rack'));
    }

    // Manajemen rak
    public function racks()
    {
        $racks  = Rack::with('currentOrder.customer')->orderBy('code')->get();
        $orders = Order::whereNotIn('status', ['delivered','cancelled'])
            ->whereNotNull('rack_id')
            ->with(['customer','service'])
            ->get();
        return view('staff.racks', compact('racks', 'orders'));
    }

    // Assign rak ke pesanan
    public function assignRack(Request $request, Order $order)
    {
        $request->validate(['rack_id' => 'required|exists:racks,id']);

        // Kosongkan rak lama
        if ($order->rack_id) {
            Rack::find($order->rack_id)->update([
                'status'           => 'available',
                'current_order_id' => null,
            ]);
        }

        $rack = Rack::findOrFail($request->rack_id);
        $order->update([
            'rack_id'   => $rack->id,
            'rack_code' => $rack->code,
        ]);
        $rack->update([
            'status'           => 'occupied',
            'current_order_id' => $order->id,
        ]);

        return back()->with('success', "Pesanan dipindah ke rak {$rack->code}");
    }

    // Kosongkan rak (pesanan selesai/diambil)
    public function clearRack(Rack $rack)
    {
        if ($rack->current_order_id) {
            Order::find($rack->current_order_id)?->update([
                'rack_id'   => null,
                'rack_code' => null,
            ]);
        }
        $rack->update([
            'status'           => 'available',
            'current_order_id' => null,
        ]);
        return back()->with('success', "Rak {$rack->code} berhasil dikosongkan.");
    }

    // Tambah rak baru
    public function storeRack(Request $request)
    {
        $request->validate([
            'code'     => 'required|unique:racks,code',
            'label'    => 'nullable|string',
            'location' => 'nullable|string',
            'color'    => 'nullable|string',
            'capacity' => 'nullable|integer|min:1',
        ]);
        Rack::create($request->all());
        return back()->with('success', 'Rak baru berhasil ditambahkan!');
    }
}
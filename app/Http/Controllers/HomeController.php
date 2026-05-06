<?php
// app/Http/Controllers/HomeController.php
namespace App\Http\Controllers;

use App\Models\{Service, Testimonial, ServiceArea, Order};
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $services     = Service::where('is_active', true)->orderBy('sort_order')->get();
        $testimonials = Testimonial::where('is_approved', true)->where('is_featured', true)->with('user')->latest()->limit(6)->get();
        $areas        = ServiceArea::where('is_active', true)->limit(6)->get();
        return view('home', compact('services', 'testimonials', 'areas'));
    }

    public function services()
    {
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();
        return view('services', compact('services'));
    }

    public function pricing()
    {
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();
        return view('pricing', compact('services'));
    }

    public function trackOrder()
    {
        return view('track');
    }

    public function doTrackOrder(Request $request)
    {
        $request->validate(['order_number' => 'required|string']);
        $order = Order::where('order_number', strtoupper(trim($request->order_number)))
            ->with(['service', 'statusLogs', 'customer'])->first();
        return view('track', compact('order'));
    }
}

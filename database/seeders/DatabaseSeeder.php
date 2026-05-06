<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Service;
use App\Models\Order;
use App\Models\Testimonial;
use App\Models\Setting;
use App\Models\ServiceArea;
use App\Models\PromoCode;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        $owner = User::create([
            'name' => 'Admin Owner',
            'email' => 'owner@mylaundry.com',
            'phone' => '081234567890',
            'address' => 'Jl. Maju No. 1, Jakarta Selatan',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);

        // Rak
    $locations = ['Baris A', 'Baris B', 'Baris C'];
    $colors    = ['#2563EB', '#10b981', '#f59e0b'];
    foreach ($locations as $li => $loc) {
        for ($i = 1; $i <= 5; $i++) {
            \App\Models\Rack::create([
                'code'     => chr(65 + $li) . $i, // A1, A2, B1, dst
                'label'    => "Rak {$loc}-{$i}",
                'location' => $loc,
                'status'   => 'available',
                'capacity' => 3,
                'color'    => $colors[$li],
            ]);
        }
    }

        $staff1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@mylaundry.com',
            'phone' => '081234567891',
            'password' => Hash::make('password'),
            'role' => 'staff',
        ]);

        $staff2 = User::create([
            'name' => 'Siti Rahayu',
            'email' => 'siti@mylaundry.com',
            'phone' => '081234567892',
            'password' => Hash::make('password'),
            'role' => 'staff',
        ]);

        $customers = [];
        $customerData = [
            ['name' => 'Rina Wati',      'email' => 'rina@example.com',  'phone' => '081200000001'],
            ['name' => 'Andi Pratama',   'email' => 'andi@example.com',  'phone' => '081200000002'],
            ['name' => 'Siti Aminah',    'email' => 'sitia@example.com', 'phone' => '081200000003'],
            ['name' => 'Budi Hartono',   'email' => 'budih@example.com', 'phone' => '081200000004'],
            ['name' => 'Dewi Lestari',   'email' => 'dewi@example.com',  'phone' => '081200000005'],
        ];
        foreach ($customerData as $cd) {
            $customers[] = User::create(array_merge($cd, [
                'password' => Hash::make('password'),
                'role' => 'customer',
            ]));
        }

        // Services
        $services = [
            [
                'name' => 'Laundry Kiloan',
                'slug' => 'kiloan',
                'description' => 'Cocok untuk pakaian harian. Bersih, wangi, dan rapi.',
                'type' => 'kiloan',
                'price_per_kg' => 6000,
                'estimated_days' => 3,
                'min_weight_kg' => 3,
                'free_pickup' => true,
                'icon' => '👕',
                'sort_order' => 1,
            ],
            [
                'name' => 'Laundry Express',
                'slug' => 'express',
                'description' => 'Butuh cepat? Cucian selesai dalam 1 hari.',
                'type' => 'express',
                'price_per_kg' => 9000,
                'estimated_days' => 1,
                'min_weight_kg' => 2,
                'is_express' => true,
                'free_pickup' => true,
                'icon' => '⚡',
                'badge' => 'Paling Laris',
                'sort_order' => 2,
            ],
            [
                'name' => 'Laundry Satuan',
                'slug' => 'satuan',
                'description' => 'Jas, bed cover, selimut, boneka, dan lainnya.',
                'type' => 'satuan',
                'price_flat' => 15000,
                'estimated_days' => 3,
                'min_weight_kg' => 1,
                'icon' => '📦',
                'sort_order' => 3,
            ],
            [
                'name' => 'Cuci + Setrika',
                'slug' => 'cuci-setrika',
                'description' => 'Pakaian langsung siap pakai, rapi & harum.',
                'type' => 'cuci_setrika',
                'price_per_kg' => 7500,
                'estimated_days' => 2,
                'min_weight_kg' => 2,
                'free_pickup' => true,
                'icon' => '✨',
                'sort_order' => 4,
            ],
            [
                'name' => 'Dry Clean',
                'slug' => 'dry-clean',
                'description' => 'Untuk pakaian premium, jas, gaun, dan pakaian formal.',
                'type' => 'dry_clean',
                'price_flat' => 35000,
                'estimated_days' => 4,
                'min_weight_kg' => 1,
                'icon' => '🎩',
                'sort_order' => 5,
            ],
        ];
        foreach ($services as $svc) {
            Service::create($svc);
        }

        // Service Areas
        $areas = [
            'Kelurahan Sukamaju', 'Kelurahan Sukasari', 'Perumahan Griya Asri',
            'Area Kos & Kontrakan Sekitar', 'Kelurahan Maju Jaya', 'Komplek Perumahan Indah',
        ];
        foreach ($areas as $area) {
            ServiceArea::create(['name' => $area, 'district' => 'Jakarta Selatan']);
        }

        // Promo Codes
        PromoCode::create([
            'code' => 'NEWUSER10',
            'description' => 'Diskon 10% untuk pengguna baru',
            'type' => 'percent',
            'value' => 10,
            'min_order' => 20000,
            'usage_limit' => 100,
            'is_active' => true,
            'expires_at' => now()->addMonths(3),
        ]);
        PromoCode::create([
            'code' => 'EXPRESS5K',
            'description' => 'Potongan Rp5.000 untuk laundry express',
            'type' => 'fixed',
            'value' => 5000,
            'min_order' => 30000,
            'usage_limit' => 50,
            'is_active' => true,
            'expires_at' => now()->addMonths(1),
        ]);

        // Settings
        $defaultSettings = [
            ['key' => 'app_name',       'value' => 'MyLaundryThink', 'type' => 'text'],
            ['key' => 'tagline',        'value' => 'Laundry Bersih, Wangi, Antar Jemput', 'type' => 'text'],
            ['key' => 'phone',          'value' => '0812-3456-7890', 'type' => 'text'],
            ['key' => 'whatsapp',       'value' => '6281234567890', 'type' => 'text'],
            ['key' => 'address',        'value' => 'Jl. Contoh No. 123, Jakarta Selatan', 'type' => 'text'],
            ['key' => 'open_hours',     'value' => '08.00 - 21.00', 'type' => 'text'],
            ['key' => 'delivery_radius','value' => '3', 'type' => 'number'],
            ['key' => 'free_delivery_min', 'value' => '15000', 'type' => 'number'],
            ['key' => 'maintenance_mode', 'value' => '0', 'type' => 'boolean'],
        ];
        foreach ($defaultSettings as $s) {
            Setting::create($s);
        }

        // Orders with sample data
        $service = Service::where('slug', 'express')->first();
        $order = Order::create([
            'order_number'    => 'MLT-' . date('Ymd') . '-001',
            'customer_id'     => $customers[0]->id,
            'staff_id'        => $staff1->id,
            'service_id'      => $service->id,
            'status'          => 'processing',
            'weight_kg'       => 4.5,
            'subtotal'        => 40500,
            'delivery_fee'    => 0,
            'total_price'     => 40500,
            'pickup_address'  => 'Jl. Melati No. 5, Jakarta Selatan',
            'pickup_area'     => 'Kelurahan Sukamaju',
            'is_pickup'       => true,
            'is_delivery'     => true,
            'payment_status'  => 'paid',
            'paid_at'         => now(),
            'estimated_done_at' => now()->addDay(),
        ]);

        // Testimonials
        $testimonialData = [
            [$customers[0]->id, 5, 'Cuciannya bersih, wangi, dan rapi. Enak banget tinggal tunggu di rumah, dijemput pula.'],
            [$customers[1]->id, 5, 'Laundry express-nya ngebut. Besoknya langsung jadi. Recommended!'],
            [$customers[2]->id, 4, 'Harga jelas, pelayanan ramah, hasilnya konsisten bersih.'],
            [$customers[3]->id, 5, 'Pelayanan cepat dan hasilnya memuaskan. Sangat membantu di tengah kesibukan kerja.'],
            [$customers[4]->id, 5, 'Pelayanan ramah dan hasil laundry selalu memuaskan. Sangat membantu pekerjaan saya.'],
        ];
        foreach ($testimonialData as [$uid, $rating, $comment]) {
            Testimonial::create([
                'user_id'     => $uid,
                'rating'      => $rating,
                'comment'     => $comment,
                'is_featured' => true,
                'is_approved' => true,
            ]);
        }
    }
}

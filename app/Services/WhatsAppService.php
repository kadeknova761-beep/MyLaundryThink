<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected string $token;
    protected string $baseUrl = 'https://api.fonnte.com/send';

    public function __construct()
    {
        $this->token = env('FONNTE_TOKEN', '');
    }

    public function send(string $phone, string $message): bool
    {
        if (empty($this->token)) {
            Log::warning('WhatsApp: FONNTE_TOKEN belum diset');
            return false;
        }

        $phone = $this->formatPhone($phone);

        try {
            $response = Http::withHeaders([
                'Authorization' => $this->token,
            ])->post($this->baseUrl, [
                'target'  => $phone,
                'message' => $message,
            ]);

            return $response->successful() && $response->json('status') === true;

        } catch (\Exception $e) {
            Log::error('WhatsApp error: ' . $e->getMessage());
            return false;
        }
    }

    private function formatPhone(string $phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }
        if (!str_starts_with($phone, '62')) {
            $phone = '62' . $phone;
        }
        return $phone;
    }

    // =============================================
    // TEMPLATE 1 - Pesanan Baru Dibuat
    // =============================================
    public function sendOrderCreated(\App\Models\Order $order): bool
    {
        $appName    = \App\Models\Setting::get('app_name', 'MyLaundryThink');
        $phone      = \App\Models\Setting::get('whatsapp', '');
        $trackUrl   = url('/cek-pesanan');
        $pickupTime = $order->pickup_time
            ? $order->pickup_time->format('d M Y, H:i')
            : '-';

        $msg  = "🧺 *{$appName}*\n";
        $msg .= str_repeat("─", 30) . "\n\n";
        $msg .= "Halo *{$order->customer->name}*! 👋\n";
        $msg .= "Pesanan kamu berhasil dibuat!\n\n";

        $msg .= "📋 *DETAIL PESANAN*\n";
        $msg .= "┌─────────────────────\n";
        $msg .= "│ No. Pesanan : *{$order->order_number}*\n";
        $msg .= "│ Layanan     : {$order->service->name}\n";
        $msg .= "│ Harga       : {$order->service->price_display}\n";
        $msg .= "│ Est. Selesai: {$order->service->estimated_days} hari\n";
        $msg .= "└─────────────────────\n\n";

        $msg .= "📍 *ALAMAT PENJEMPUTAN*\n";
        $msg .= "┌─────────────────────\n";
        $msg .= "│ {$order->pickup_address}\n";
        $msg .= "│ Area: {$order->pickup_area}\n";
        $msg .= "│ Waktu: {$pickupTime}\n";
        $msg .= "└─────────────────────\n\n";

        $msg .= "🔍 *CEK STATUS PESANAN*\n";
        $msg .= "{$trackUrl}\n\n";
        $msg .= "Masukkan nomor pesanan: *{$order->order_number}*\n\n";

        $msg .= "📞 Butuh bantuan? Hubungi kami:\n";
        $msg .= "wa.me/{$phone}\n\n";

        $msg .= str_repeat("─", 30) . "\n";
        $msg .= "_Terima kasih telah menggunakan {$appName}!_ 🙏";

        return $this->send($order->customer->phone, $msg);
    }

    // =============================================
    // TEMPLATE 2 - Update Status Pesanan
    // =============================================
    public function sendStatusUpdate(\App\Models\Order $order, string $notes = ''): bool
    {
        $appName  = \App\Models\Setting::get('app_name', 'MyLaundryThink');
        $trackUrl = url('/cek-pesanan');

        $statusEmoji = match($order->status) {
            'confirmed'  => '✅',
            'picked_up'  => '🚗',
            'processing' => '⚙️',
            'washing'    => '🫧',
            'drying'     => '💨',
            'ironing'    => '👔',
            'ready'      => '📦',
            'delivering' => '🛵',
            'delivered'  => '🎉',
            'cancelled'  => '❌',
            default      => '📌',
        };

        $statusMsg = match($order->status) {
        'confirmed'      => 'Pesanan kamu sudah dikonfirmasi, kami akan segera menjemput!',
        'picked_up'      => 'Cucian kamu sudah kami jemput dan dalam perjalanan ke laundry!',
        'processing'     => 'Cucian kamu sedang kami proses dengan teliti.',
        'washing'        => 'Cucian kamu sedang dicuci bersih sekarang!',
        'drying'         => 'Cucian kamu sedang dikeringkan.',
        'ironing'        => 'Cucian kamu sedang disetrika rapi.',
        'ready'          => 'Cucian kamu sudah siap dan akan segera diantar!',
        'ready_pickup'   => 'Cucian kamu sudah selesai dan siap diambil di toko kami!',  // ← walk-in
        'delivering'     => 'Cucian kamu sedang dalam perjalanan ke rumah kamu!',
        'delivered'      => 'Cucian kamu sudah sampai! Semoga bersih dan wangi ya 😊',
        'picked_by_cust' => 'Cucian sudah diambil. Terima kasih sudah menggunakan layanan kami!', // ← walk-in
        'cancelled'      => 'Pesanan kamu telah dibatalkan.',
        default          => 'Status pesanan kamu telah diperbarui.',
    };

        $msg  = "🧺 *{$appName}*\n";
        $msg .= str_repeat("─", 30) . "\n\n";
        $msg .= "Halo *{$order->customer->name}*! 👋\n\n";

        $msg .= "{$statusEmoji} *UPDATE PESANAN*\n";
        $msg .= "┌─────────────────────\n";
        $msg .= "│ No. Pesanan : *{$order->order_number}*\n";
        $msg .= "│ Layanan     : {$order->service->name}\n";
        $msg .= "│ Status Baru : *{$order->status_badge['label']}*\n";
        $msg .= "└─────────────────────\n\n";

        $msg .= "💬 {$statusMsg}\n";

        if ($notes) {
            $msg .= "\n📝 *Catatan Staff:*\n_{$notes}_\n";
        }

        // Pesan khusus per status
        if ($order->status === 'delivered') {
            $msg .= "\n⭐ *Puas dengan layanan kami?*\n";
            $msg .= "Berikan ulasan kamu di aplikasi ya!\n";
        } elseif ($order->status === 'ready') {
            $msg .= "\n🛵 Tim kami akan segera mengantar cucian kamu!\n";
        } elseif ($order->status === 'cancelled') {
            $msg .= "\n❓ Ada pertanyaan? Hubungi kami ya.\n";
        }

        $msg .= "\n🔍 *CEK STATUS REAL-TIME*\n";
        $msg .= "{$trackUrl}\n";
        $msg .= "No. Pesanan: *{$order->order_number}*\n\n";

        $msg .= str_repeat("─", 30) . "\n";
        $msg .= "_{$appName} - Bersih, Wangi, Antar Jemput_ 🧺";

        return $this->send($order->customer->phone, $msg);
    }

    // =============================================
    // TEMPLATE 3 - Info Harga / Siap Bayar
    // =============================================
    public function sendPaymentInfo(\App\Models\Order $order): bool
    {
        $appName  = \App\Models\Setting::get('app_name', 'MyLaundryThink');
        $trackUrl = url('/cek-pesanan');

        $msg  = "🧺 *{$appName}*\n";
        $msg .= str_repeat("─", 30) . "\n\n";
        $msg .= "Halo *{$order->customer->name}*! 👋\n\n";

        $msg .= "💰 *INFO TAGIHAN PESANAN*\n";
        $msg .= "┌─────────────────────\n";
        $msg .= "│ No. Pesanan : *{$order->order_number}*\n";
        $msg .= "│ Layanan     : {$order->service->name}\n";
        $msg .= "│ Berat       : {$order->weight_kg} kg\n";
        $msg .= "│ Harga/kg    : Rp" . number_format($order->service->price_per_kg, 0, ',', '.') . "\n";
        $msg .= "│ Antar Jemput: *GRATIS*\n";
        $msg .= "└─────────────────────\n";
        $msg .= "  💵 TOTAL: *Rp" . number_format($order->total_price, 0, ',', '.') . "*\n\n";

        $msg .= "💳 *CARA PEMBAYARAN*\n";
        $msg .= "Pembayaran dilakukan saat cucian diantar.\n";
        $msg .= "Bisa tunai atau transfer.\n\n";

        $msg .= "🔍 *CEK STATUS PESANAN*\n";
        $msg .= "{$trackUrl}\n";
        $msg .= "No. Pesanan: *{$order->order_number}*\n\n";

        $msg .= str_repeat("─", 30) . "\n";
        $msg .= "_Terima kasih!_ 🙏";

        return $this->send($order->customer->phone, $msg);
    }

    // =============================================
    // TEMPLATE 4 - Pengingat Pesanan Belum Bayar
    // =============================================
    public function sendPaymentReminder(\App\Models\Order $order): bool
    {
        $appName  = \App\Models\Setting::get('app_name', 'MyLaundryThink');
        $trackUrl = url('/cek-pesanan');

        $msg  = "🧺 *{$appName}*\n";
        $msg .= str_repeat("─", 30) . "\n\n";
        $msg .= "Halo *{$order->customer->name}*! 👋\n\n";

        $msg .= "⏰ *PENGINGAT PEMBAYARAN*\n\n";
        $msg .= "Pesanan *{$order->order_number}* senilai\n";
        $msg .= "*Rp" . number_format($order->total_price, 0, ',', '.') . "* belum dibayar.\n\n";
        $msg .= "Pembayaran dilakukan saat cucian diantar ya! 😊\n\n";

        $msg .= "🔍 Cek status: {$trackUrl}\n\n";

        $msg .= str_repeat("─", 30) . "\n";
        $msg .= "_{$appName}_ 🧺";

        return $this->send($order->customer->phone, $msg);
    }
    // TEMPLATE 5 - Konfirmasi Walk-in
    public function sendWalkinConfirmation(\App\Models\Order $order): bool
    {
        $appName  = \App\Models\Setting::get('app_name', 'MyLaundryThink');
        $trackUrl = url('/cek-pesanan');

        $msg  = "🧺 *{$appName}*\n";
        $msg .= str_repeat("─", 30) . "\n\n";
        $msg .= "Halo *{$order->walkin_name}*! 👋\n";
        $msg .= "Terima kasih sudah datang ke toko kami!\n\n";

        $msg .= "🏪 *PESANAN WALK-IN*\n";
        $msg .= "┌─────────────────────\n";
        $msg .= "│ No. Pesanan : *{$order->order_number}*\n";
        $msg .= "│ Layanan     : {$order->service->name}\n";
        if ($order->weight_kg) {
            $msg .= "│ Berat       : {$order->weight_kg} kg\n";
        }
        if ($order->total_price > 0) {
            $msg .= "│ Total       : *Rp" . number_format($order->total_price, 0, ',', '.') . "*\n";
        }
        if ($order->rack_code) {
            $msg .= "│ Nomor Rak   : *{$order->rack_code}*\n";
        }
        $msg .= "│ Est. Selesai: " . ($order->estimated_done_at
            ? $order->estimated_done_at->format('d M Y')
            : $order->service->estimated_days . ' hari') . "\n";
        $msg .= "└─────────────────────\n\n";

        if ($order->rack_code) {
            $msg .= "🗂️ Cucian kamu disimpan di *Rak {$order->rack_code}*\n\n";
        }

        $msg .= "🔍 *CEK STATUS PESANAN*\n";
        $msg .= "{$trackUrl}\n";
        $msg .= "No. Pesanan: *{$order->order_number}*\n\n";

        $msg .= str_repeat("─", 30) . "\n";
        $msg .= "_Simpan nomor pesanan ini ya!_ 🙏";

        if (empty($order->walkin_phone)) return false;
        return $this->send((string) $order->walkin_phone, $msg);
    }
}
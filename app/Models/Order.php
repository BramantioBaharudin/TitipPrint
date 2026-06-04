<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_id',
        'nama_lengkap',
        'nomor_wa',
        'file_path',
        'file_name',
        'color_mode',
        'paper_size',
        'jumlah_halaman',
        'halaman_print',
        'jumlah_rangkap',
        'base_total',
        'unique_code',
        'grand_total',
        'status',
    ];

    /**
     * Generate unique order ID in format #TP-XXXX
     */
    public static function generateOrderId(): string
    {
        $lastOrder = self::orderBy('id', 'desc')->first();
        $nextNumber = $lastOrder ? ($lastOrder->id + 1) : 1;
        return '#TP-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Format price to Indonesian Rupiah
     */
    public function getFormattedTotal(): string
    {
        return 'Rp ' . number_format($this->grand_total, 0, ',', '.');
    }

    /**
     * Get WhatsApp URL for notification
     */
    public function getWhatsAppUrl(string $type): string
    {
        $phone = preg_replace('/[^0-9]/', '', $this->nomor_wa);
        // Convert 08xx to 628xx
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        $name = urlencode($this->nama_lengkap);
        $orderId = urlencode($this->order_id);

        if ($type === 'selesai') {
            $text = "Halo%20{$name},%20pesanan%20print%20kamu%20(Order%20ID:%20{$orderId})%20sudah%20selesai%20dicetak%20dan%20siap%20diambil!";
        } else {
            $text = "Halo%20{$name},%20mohon%20maaf%20pesanan%20print%20kamu%20(Order%20ID:%20{$orderId})%20harus%20kami%20cancel%20karena%20pembayaran%20belum%20masuk.%20Silakan%20order%20ulang.";
        }

        return "https://wa.me/{$phone}?text={$text}";
    }

    /**
     * Get status badge color class
     */
    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'menunggu' => 'bg-yellow-100 text-yellow-800',
            'diproses' => 'bg-blue-100 text-blue-800',
            'selesai' => 'bg-green-100 text-green-800',
            'dibatalkan' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Get status display label
     */
    public function getStatusLabel(): string
    {
        return match($this->status) {
            'menunggu' => 'Menunggu',
            'diproses' => 'Processing',
            'selesai' => 'Completed',
            'dibatalkan' => 'Cancelled',
            default => $this->status,
        };
    }
}

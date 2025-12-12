<?php 
namespace App\Services;

use App\Models\Voucher;
use Carbon\Carbon;

class VoucherService
{
    public function validateVoucher($code, $orderTotal)
    {
        $voucher = Voucher::where('code', $code)->first();

        if (!$voucher) {
            return ['valid' => false, 'message' => 'Kode voucher tidak ditemukan.'];
        }

        if (!$voucher->active) {
            return ['valid' => false, 'message' => 'Voucher tidak aktif.'];
        }

        if ($voucher->quota <= 0) {
            return ['valid' => false, 'message' => 'Voucher sudah habis.'];
        }

        if (now()->lt($voucher->start_date) || now()->gt($voucher->end_date)) {
            return ['valid' => false, 'message' => 'Voucher sudah expired.'];
        }

        if ($orderTotal < $voucher->min_order) {
            return ['valid' => false, 'message' => 'Minimal order Rp ' . number_format($voucher->min_order)];
        }

        // Hitung diskon
        if ($voucher->type === 'percent') {
            $discount = $orderTotal * ($voucher->value / 100);

            // batasi max discount
            if ($voucher->max_discount && $discount > $voucher->max_discount) {
                $discount = $voucher->max_discount;
            }
        } else {
            $discount = $voucher->value;
        }

        return [
            'valid' => true,
            'voucher' => $voucher,
            'discount' => $discount,
            'final_total' => max(0, $orderTotal - $discount)
        ];
    }
}

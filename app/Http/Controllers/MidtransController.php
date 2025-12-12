<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Facades\Log;

class MidtransController extends Controller
{
    public function callback(Request $request)
    {
        $serverKey = config('midtrans.serverKey');

        // Validasi signature_key dari Midtrans
        $signature = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);
        if ($signature !== $request->signature_key) {
            Log::warning("Midtrans signature mismatch: " . json_encode($request->all()));
            return response()->json(['message' => 'Invalid signature'], 401);
        }

        // Ambil transaksi berdasarkan order_id
        $transaction = Transaction::where('order_id', $request->order_id)->first();
        if (!$transaction) {
            Log::warning("Midtrans callback: transaksi tidak ditemukan: " . $request->order_id);
            return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
        }

        // Update status transaksi
        switch ($request->transaction_status) {
            case 'capture':
            case 'settlement':
                $transaction->status = 'success';
                break;
            case 'deny':
            case 'expire':
            case 'cancel':
                $transaction->status = 'failed';
                break;
            case 'pending':
                $transaction->status = 'pending';
                break;
        }

        $transaction->save();

        // Optional: Log notifikasi untuk debugging
        Log::info("Midtrans callback processed: " . json_encode($transaction));

        return response()->json(['message' => 'Callback processed']);
    }
}

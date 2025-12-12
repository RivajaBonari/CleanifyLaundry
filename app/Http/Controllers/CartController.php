<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Voucher;
use App\Services\VoucherService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Midtrans\Snap;

class CartController extends Controller
{

    public function add(Request $request, $service_id)
    {
        $user_id = Auth::id();

        // Ambil service yang mau dimasukkan
        $service = Service::findOrFail($service_id);
        $mitraIdServiceBaru = $service->user_id;

        // Cek isi keranjang user
        $cartItems = CartItem::where('user_id', $user_id)->get();

        // Jika keranjang sudah punya item
        if ($cartItems->count() > 0) {

            // Ambil mitra dari item pertama di keranjang
            $mitraIdDiKeranjang = $cartItems->first()->service->user_id;

            // Jika berbeda → tolak
            if ($mitraIdDiKeranjang !== $mitraIdServiceBaru) {
                return back()->with('error', 'Aduhh.. Keranjang kita cuman bisa berisi layanan dari satu laundry saja. hapus atau selesaikan dulu lah yang ada di keranjang mu yaa');
            }
        }

        // Jika mitra sama → lanjut tambah item
        $item = CartItem::where('user_id', $user_id)
            ->where('service_id', $service_id)
            ->first();

        if ($item) {
            $item->quantity += 1;
            $item->save();
        } else {
            CartItem::create([
                'user_id' => $user_id,
                'service_id' => $service_id,
                'quantity' => 1
            ]);
        }

        return back()->with('success', 'Berhasil ditambahkan ke keranjang!');
    }

    public function ajaxIncrease($id)
    {
        $item = CartItem::where('id', $id)
            ->where('user_id', Auth::id())
            ->with('service')
            ->firstOrFail();

        $item->quantity += 1;
        $item->save();

        // Hitung total keranjang
        $total = CartItem::where('user_id', Auth::id())
            ->with('service')
            ->get()
            ->sum(fn($i) => $i->quantity * $i->service->price);

        return response()->json([
            'success' => true,
            'quantity' => $item->quantity,
            'item_total' => $item->quantity * $item->service->price,
            'cart_total' => $total
        ]);
    }

    public function ajaxDecrease($id)
    {
        $item = CartItem::where('id', $id)
            ->where('user_id', Auth::id())
            ->with('service')
            ->firstOrFail();

        if ($item->quantity <= 1) {
            $item->delete();
            $deleted = true;
        } else {
            $item->quantity -= 1;
            $item->save();
            $deleted = false;
        }

        $total = CartItem::where('user_id', Auth::id())
            ->with('service')
            ->get()
            ->sum(fn($i) => $i->quantity * $i->service->price);

        return response()->json([
            'success' => true,
            'deleted' => $deleted,
            'quantity' => $deleted ? 0 : $item->quantity,
            'cart_total' => $total
        ]);
    }

    // public function proses(Request $request)
    // {
    //     // Set your Merchant Server Key
    //     \Midtrans\Config::$serverKey = config('midtrans.serverKey');
    //     // Set to Development/Sandbox Environment (default). Set to true for Production Environment (accept real transaction).
    //     \Midtrans\Config::$isProduction = false;
    //     // Set sanitization on (default)
    //     \Midtrans\Config::$isSanitized = true;
    //     // Set 3DS transaction for credit card to true
    //     \Midtrans\Config::$is3ds = true;

    //     $params = array(
    //         'transaction_details' => array(
    //             'order_id' => rand(),
    //             'gross_amount' => $data['price'],
    //         ),
    //         'customer_details' => array(
    //             'name' => Auth::user()->name,
    //             'email' => Auth::user()->email,
    //         ),
    //     );

    //     $snapToken = \Midtrans\Snap::getSnapToken($params);
    //     $transaction->snap_token = $snapToken;
    //     $transaction->save();
    // }

    // public function checkout(Request $request)
    // {
    //     $request->validate([
    //         'address' => 'required|string|max:255',
    //     ]);
    //     $user = Auth::user();
    //     $address = $request->address;
    //     $items = CartItem::where('user_id', $user->id)->with('service')->get();

    //     if ($items->isEmpty()) {
    //         return response()->json(['status' => 'error', 'message' => 'Keranjang kosong'], 400);
    //     }

    //     $total = $items->sum(fn($i) => $i->service->price * $i->quantity);

    //     $voucherCode = $request->voucher;
    //     $discount = 0;
    //     $finalTotal = $total;

    //     if ($voucherCode) {
    //         $voucher = Voucher::where('code', $voucherCode)
    //             ->where('active', 1)
    //             ->where('start_date', '<=', now())
    //             ->where('end_date', '>=', now())
    //             ->first();
    //         if ($voucher) {
    //             $discount = $voucher->type === 'percent'
    //                 ? min($total * $voucher->value / 100, $voucher->max_discount)
    //                 : $voucher->value;
    //             $finalTotal = $total - $discount;
    //         }
    //     }

    //     $orderId = 'ORD-' . time();

    //     // Midtrans
    //     \Midtrans\Config::$serverKey = config('midtrans.serverKey');
    //     \Midtrans\Config::$isProduction = false;
    //     \Midtrans\Config::$isSanitized = true;
    //     \Midtrans\Config::$is3ds = true;

    //     $params = [
    //         'transaction_details' => [
    //             'order_id' => $orderId,
    //             'gross_amount' => $finalTotal, // ini sudah benar
    //         ],
    //         'customer_details' => [
    //             'first_name' => $user->name,
    //             'email' => $user->email,
    //             'phone' => $user->phone,
    //         ],
    //         'item_details' => $items->map(function ($i) use ($finalTotal, $total, $discount) {
    //             $price = $i->service->price;

    //             // Hitung proporsional harga diskon
    //             $proportionalDiscount = $discount * ($price * $i->quantity) / $total;
    //             $priceAfterDiscount = ($price * $i->quantity - $proportionalDiscount) / $i->quantity;

    //             return [
    //                 'id' => $i->service_id,
    //                 'price' => round($priceAfterDiscount), // harga setelah diskon
    //                 'quantity' => $i->quantity,
    //                 'name' => $i->service->name
    //             ];
    //         })->toArray(),
    //     ];


    //     $snapToken = \Midtrans\Snap::getSnapToken($params);

    //     return response()->json([
    //         'status' => 'success',
    //         'snap_token' => $snapToken,
    //         'final_total' => $finalTotal,
    //         'discount' => $discount
    //     ]);
    // }

    // transaksi suksses
    // public function checkout(Request $request)
    // {
    //     $request->validate([
    //         'address' => 'required|string|max:255',
    //     ]);

    //     $user = Auth::user();
    //     $address = $request->address;
    //     $items = CartItem::where('user_id', $user->id)->with('service')->get();

    //     if ($items->isEmpty()) {
    //         return response()->json(['status' => 'error', 'message' => 'Keranjang kosong'], 400);
    //     }

    //     $total = $items->sum(fn($i) => $i->service->price * $i->quantity);

    //     $voucherCode = $request->voucher;
    //     $discount = 0;
    //     $finalTotal = $total;

    //     if ($voucherCode) {
    //         $voucher = Voucher::where('code', $voucherCode)
    //             ->where('active', 1)
    //             ->where('start_date', '<=', now())
    //             ->where('end_date', '>=', now())
    //             ->first();
    //         if ($voucher) {
    //             $discount = $voucher->type === 'percent'
    //                 ? min($total * $voucher->value / 100, $voucher->max_discount)
    //                 : $voucher->value;
    //             $finalTotal = $total - $discount;
    //         }
    //     }

    //     $orderId = 'ORD-' . time();

    //     // Midtrans
    //     \Midtrans\Config::$serverKey = config('midtrans.serverKey');
    //     \Midtrans\Config::$isProduction = false;
    //     \Midtrans\Config::$isSanitized = true;
    //     \Midtrans\Config::$is3ds = true;

    //     $params = [
    //         'transaction_details' => [
    //             'order_id' => $orderId,
    //             'gross_amount' => $finalTotal,
    //         ],
    //         'customer_details' => [
    //             'first_name' => $user->name,
    //             'email' => $user->email,
    //             'phone' => $user->phone,
    //         ],
    //         'item_details' => $items->map(function ($i) use ($finalTotal, $total, $discount) {
    //             $price = $i->service->price;
    //             $proportionalDiscount = $discount * ($price * $i->quantity) / $total;
    //             $priceAfterDiscount = ($price * $i->quantity - $proportionalDiscount) / $i->quantity;

    //             return [
    //                 'id' => $i->service_id,
    //                 'price' => round($priceAfterDiscount),
    //                 'quantity' => $i->quantity,
    //                 'name' => $i->service->name
    //             ];
    //         })->toArray(),
    //     ];

    //     $snapToken = \Midtrans\Snap::getSnapToken($params);

    //     // Simpan transaksi ke tabel transactions
    //     \App\Models\Transaction::create([
    //         'user_id' => $user->id,
    //         'order_id' => $orderId,
    //         'total_amount' => $finalTotal,
    //         'snap_token' => $snapToken,
    //         'status' => 'pending',
    //     ]);

    //     return response()->json([
    //         'status' => 'success',
    //         'snap_token' => $snapToken,
    //         'final_total' => $finalTotal,
    //         'discount' => $discount
    //     ]);
    // }


    // public function checkout(Request $request)
    // {
    //     $request->validate([
    //         'address' => 'required|string|max:255',
    //         'note' => 'required|min:5',
    //         'latitude' => 'required|numeric',
    //         'longitude' => 'required|numeric',
    //     ]);

    //     $user = Auth::user();
    //     // Simpan lokasi terbaru user
    //     // $user->update([
    //     //     'address' => $request->address,
    //     //     'latitude' => $request->latitude,
    //     //     'longitude' => $request->longitude,
    //     // ]);
    //     $address = $request->address;
    //     $note = $request->note;
    //     $latitude = $request->latitude;
    //     $longitude = $request->longitude;

    //     $items = CartItem::where('user_id', $user->id)
    //         ->with('service')
    //         ->get();

    //     if ($items->isEmpty()) {
    //         return response()->json([
    //             'status' => 'error',
    //             'message' => 'Keranjang kosong'
    //         ], 400);
    //     }

    //     // Ambil pemilik laundry dari service pertama
    //     $firstService = $items->first()->service;
    //     if (!$firstService) {
    //         return response()->json([
    //             'status' => 'error',
    //             'message' => 'Data service tidak ditemukan'
    //         ], 400);
    //     }
    //     $laundryId = $firstService->user_id; // gunakan user_id sebagai laundry_id

    //     // Hitung total dan diskon
    //     $total = $items->sum(fn($i) => $i->service->price * $i->quantity);

    //     $voucherCode = $request->voucher;
    //     $discount = 0;
    //     $finalTotal = $total;

    //     if ($voucherCode) {
    //         $voucher = \App\Models\Voucher::where('code', $voucherCode)
    //             ->where('active', 1)
    //             ->where('start_date', '<=', now())
    //             ->where('end_date', '>=', now())
    //             ->first();

    //         if ($voucher) {
    //             $discount = $voucher->type === 'percent'
    //                 ? min($total * $voucher->value / 100, $voucher->max_discount)
    //                 : $voucher->value;
    //             $finalTotal = $total - $discount;
    //         }
    //     }

    //     $orderId = 'ORD-' . time();

    //     // Konfigurasi Midtrans
    //     \Midtrans\Config::$serverKey = config('midtrans.serverKey');
    //     \Midtrans\Config::$isProduction = false;
    //     \Midtrans\Config::$isSanitized = true;
    //     \Midtrans\Config::$is3ds = true;

    //     $params = [
    //         'transaction_details' => [
    //             'order_id' => $orderId,
    //             'gross_amount' => $finalTotal,
    //         ],
    //         'customer_details' => [
    //             'first_name' => $user->name,
    //             'email' => $user->email,
    //             'phone' => $user->phone,
    //         ],
    //         'item_details' => $items->map(function ($i) use ($total, $discount) {
    //             $price = $i->service->price;
    //             $proportionalDiscount = $discount * ($price * $i->quantity) / $total;
    //             $priceAfterDiscount = ($price * $i->quantity - $proportionalDiscount) / $i->quantity;

    //             return [
    //                 'id' => $i->service_id,
    //                 'price' => round($priceAfterDiscount),
    //                 'quantity' => $i->quantity,
    //                 'name' => $i->service->name
    //             ];
    //         })->toArray(),
    //     ];

    //     try {
    //         $snapToken = Snap::getSnapToken($params);

    //         // Simpan semua data dalam satu transaksi DB
    //         DB::transaction(function () use ($user, $orderId, $finalTotal, $snapToken, $address, $note, $latitude, $longitude, $items, $laundryId) {
    //             // Simpan transaksi
    //             Transaction::create([
    //                 'user_id' => $user->id,
    //                 'order_id' => $orderId,
    //                 'total_amount' => $finalTotal,
    //                 'snap_token' => $snapToken,
    //                 'status' => 'pending',
    //             ]);

    //             // Simpan order
    //             $order = Order::create([
    //                 'customer_id' => $user->id,
    //                 'address' => $address,
    //                 'note' => $note,
    //                 'latitude' => $request->latitude,
    //                 'longitude' => $request->longitude,
    //                 'midtrans_order_id' => $orderId,
    //                 'laundry_id' => $laundryId,
    //                 'total_price' => $finalTotal,
    //                 'status' => 'pending',
    //             ]);

    //             // Simpan order items
    //             foreach ($items as $i) {
    //                 OrderItem::create([
    //                     'order_id' => $order->id,
    //                     'item_name' => $i->service->name,
    //                     'quantity' => $i->quantity,
    //                     'price' => $i->service->price * $i->quantity,
    //                     'jumlah_kg' => $i->quantity,
    //                     'catatan' => null,
    //                 ]);
    //             }
    //             // **Kosongkan keranjang user**
    //             CartItem::where('user_id', $user->id)->delete();
    //         });

    //         return response()->json([
    //             'status' => 'success',
    //             'snap_token' => $snapToken,
    //             'final_total' => $finalTotal,
    //             'discount' => $discount
    //         ]);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'status' => 'error',
    //             'message' => 'Terjadi kesalahan: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }

    public function reviewCart(Request $request, VoucherService $voucherService)
    {
        $user = Auth::user();

        $cartItems = CartItem::where('user_id', $user->id)
            ->with('service')
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Keranjang kosong.'
            ]);
        }

        $items = $cartItems->map(function ($i) {
            return [
                'name'     => $i->service->name,
                'quantity' => $i->quantity,
                'price'    => $i->service->price,
                'total'    => $i->quantity * $i->service->price
            ];
        });

        $total = $items->sum('total');

        $voucherData = null;
        $finalTotal = $total;

        if ($request->filled('voucher')) {
            $voucherData = $voucherService->validateVoucher($request->voucher, $total);

            if ($voucherData['valid']) {
                $finalTotal = $voucherData['final_total'];
            }
        }
        return response()->json([
            'status' => 'success',
            'items'  => $items,
            'total'  => $total,
            'voucher' => $voucherData,
            'final_total' => $finalTotal
        ]);
    }
    public function review()
    {
        $user = Auth::user();

        $cartItems = CartItem::where('user_id', $user->id)
            ->with('service')
            ->get();

        $total = $cartItems->sum(function ($item) {
            return $item->service->price * $item->quantity;
        });

        return view('customer.checkout', compact('cartItems', 'total') + [
            'loyalty_points' => $user->loyalty_points ?? 0
        ]);
    }


    public function checkVoucher(Request $request)
    {
        $code = $request->code;
        $user = Auth::user();

        $items = CartItem::where('user_id', $user->id)->with('service')->get();
        $total = $items->sum(fn($i) => $i->service->price * $i->quantity);

        $voucher = Voucher::where('code', $code)
            ->where('active', 1)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->first();

        if (!$voucher) {
            return response()->json([
                'success' => false,
                'message' => 'Voucher tidak valid atau sudah kadaluarsa'
            ]);
        }

        $discount = $voucher->type === 'percent'
            ? min(($total * $voucher->value) / 100, $voucher->max_discount)
            : $voucher->value;

        $finalTotal = max($total - $discount, 0);

        return response()->json([
            'success' => true,
            'discount' => $discount,
            'final_total' => $finalTotal
        ]);
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'address'   => 'required|string|max:255',
            'note'      => 'required|min:5',
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
            'voucher'   => 'nullable|string',
        ]);

        $user = Auth::user();
        $items = CartItem::where('user_id', $user->id)->with('service')->get();
        if ($items->isEmpty()) return response()->json(['status' => 'error', 'message' => 'Keranjang kosong'], 400);

        $firstService = $items->first()->service;
        $laundry = User::where('id', $firstService->user_id)->where('role', 'mitra')->first();
        if (!$laundry) return response()->json(['status' => 'error', 'message' => 'Data mitra laundry tidak ditemukan'], 400);

        $subtotal = $items->sum(fn($i) => $i->service->price * $i->quantity);

        // Voucher
        $discount = 0;
        if ($request->voucher) {
            $voucher = Voucher::where('code', $request->voucher)
                ->where('active', 1)
                ->where('start_date', '<=', now())
                ->where('end_date', '>=', now())
                ->first();
            if ($voucher) $discount = $voucher->type === 'percent' ? min($subtotal * $voucher->value / 100, $voucher->max_discount) : $voucher->value;
        }

        // Distance & Ongkir
        $distance = $this->calculateDistance($request->latitude, $request->longitude, $laundry->latitude, $laundry->longitude);
        $ratePerKm = 3000;
        $minOngkir = 5000;
        $ongkir = max($minOngkir, ceil($distance * $ratePerKm));

        $laundryAfterDiscount = max($subtotal - $discount, 0);
        $amountForMidtrans = $laundryAfterDiscount;
        $finalTotalOrder = $amountForMidtrans + $ongkir;

        $orderId = "ORD-" . time();
        \Midtrans\Config::$serverKey = config('midtrans.serverKey');
        \Midtrans\Config::$isProduction = false;
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;

        $itemDetails = $items->map(function ($i) use ($subtotal, $discount) {
            $price = $i->service->price;
            $discProp = $subtotal > 0 ? $discount * ($price * $i->quantity) / $subtotal : 0;
            $afterDisc = ($price * $i->quantity - $discProp) / max($i->quantity, 1);
            return ['id' => $i->service_id, 'price' => round($afterDisc), 'quantity' => $i->quantity, 'name' => $i->service->name];
        })->toArray();

        $params = [
            'transaction_details' => ['order_id' => $orderId, 'gross_amount' => round($amountForMidtrans)],
            'customer_details' => ['first_name' => $user->name, 'email' => $user->email, 'phone' => $user->phone],
            'item_details' => $itemDetails
        ];

        try {
            $snapToken = Snap::getSnapToken($params);

            DB::transaction(function () use ($user, $orderId, $amountForMidtrans, $snapToken, $request, $items, $laundry, $discount, $ongkir, $finalTotalOrder) {
                Transaction::create([
                    'user_id' => $user->id,
                    'order_id' => $orderId,
                    'total_amount' => $amountForMidtrans,
                    'snap_token' => $snapToken,
                    'status' => 'pending'
                ]);

                $order = Order::create([
                    'customer_id' => $user->id,
                    'address' => $request->address,
                    'note' => $request->note,
                    'latitude' => $request->latitude,
                    'longitude' => $request->longitude,
                    'phone' => $user->phone,
                    'midtrans_order_id' => $orderId,
                    'laundry_id' => $laundry->id,
                    'total_price' => $finalTotalOrder,
                    'ongkir' => $ongkir,
                    'status' => 'pending'
                ]);

                foreach ($items as $i) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'item_name' => $i->service->name,
                        'quantity' => $i->quantity,
                        'price' => ($i->service->price * $i->quantity),
                        'jumlah_kg' => $i->quantity
                    ]);
                }

                CartItem::where('user_id', $user->id)->delete();
            });

            return response()->json([
                'status' => 'success',
                'snap_token' => $snapToken,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'ongkir' => $ongkir,
                'final_total' => $finalTotalOrder,
                'distance_km' => round($distance, 2)
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function calcShipping(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'voucher' => 'nullable|string'
        ]);

        $user = Auth::user();

        $items = CartItem::where('user_id', $user->id)->with('service')->get();
        if ($items->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Keranjang kosong'
            ], 400);
        }

        $firstService = $items->first()->service;
        $laundry = User::where('id', $firstService->user_id)->where('role', 'mitra')->first();
        if (!$laundry) {
            return response()->json(['status' => 'error', 'message' => 'Data mitra tidak ditemukan'], 400);
        }

        $total = $items->sum(fn($i) => $i->service->price * $i->quantity);

        // voucher discount
        $discount = 0;
        if ($request->voucher) {
            $voucher = Voucher::where('code', $request->voucher)
                ->where('active', 1)
                ->first();
            if ($voucher) {
                $discount = $voucher->type === 'percent'
                    ? min($total * $voucher->value / 100, $voucher->max_discount)
                    : $voucher->value;
            }
        }

        // ongkir by distance
        $distance = $this->calculateDistance(
            $request->latitude,
            $request->longitude,
            $laundry->latitude,
            $laundry->longitude
        );

        $ratePerKm = 3000;
        $minOngkir = 5000;
        $ongkir = max($minOngkir, ceil($distance * $ratePerKm));

        $finalTotal = ($total - $discount) + $ongkir;

        return response()->json([
            'status' => 'success',
            'ongkir' => $ongkir,
            'distance_km' => round($distance, 2),
            'discount' => $discount,
            'subtotal' => $total,
            'final_total' => $finalTotal
        ]);
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }
}

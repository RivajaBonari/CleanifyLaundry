<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DriverOrderController extends Controller
{
    public function index()
    {
        /** @var Driver $driver */
        $driver = Auth::guard('driver')->user();
        $currentOrder = $driver->currentOrder;

        if (!$driver->is_online) {
            return view('driver.orders.index', [
                'orders' => collect(),
                'currentOrder' => $currentOrder
            ]);
        }

        $orders = Order::with('customer', 'laundry')
            ->where('status', 'pending')
            ->get();

        return view('driver.orders.index', compact('orders', 'currentOrder'));
    }


    public function take(int $orderId)
    {
        /** @var Driver $driver */
        $driver = Auth::guard('driver')->user();

        if ($driver->current_order_id) {
            return back()->with('error', 'Selesaikan order sebelumnya.');
        }

        /** @var Order $order */
        $order = Order::findOrFail($orderId);

        if ($order->driver_id) {
            return back()->with('error', 'Order sudah diambil driver lain.');
        }

        $order->driver_id = $driver->id;
        $order->status = 'driver_assigned';
        $order->save();

        $driver->current_order_id = $order->id;
        $driver->save();

        return redirect()->route('driver.active');
    }


    public function active()
    {
        /** @var Driver $driver */
        $driver = Auth::guard('driver')->user();
        $currentOrder = $driver->currentOrder;

        return view('driver.orders.active', compact('currentOrder'));
    }


    public function updateStatus(Request $request, int $orderId)
    {
        /** @var Driver $driver */
        $driver = Auth::guard('driver')->user();

        /** @var Order $order */
        $order = Order::findOrFail($orderId);

        $allowed = [
            'driver_assigned',
            'driver_on_the_way',
            'driver_arrived',
            'picked_up',
            'on_the_way_to_laundry',
            'laundry_received'
        ];

        if (!in_array($request->status, $allowed, true)) {
            return back()->with('error', 'Status tidak valid.');
        }

        if ($order->driver_id !== $driver->id) {
            return back()->with('error', 'Anda tidak boleh mengubah order ini.');
        }

        $order->status = $request->status;
        $order->save();

        if ($request->status === 'laundry_received') {

            // tandai order selesai  washing process
            $order->status = 'washing process';
            $order->save();

            // hapus order aktif driver
            $driver->current_order_id = null;
            $driver->save();

            return redirect()->route('driver.orders')
                ->with('completed', 'Order telah selesai. Komisi Ongkir: Rp ' .
                    number_format($order->delivery_price, 0, ',', '.'));
        }


        return redirect()->route('driver.active')->with('success', 'Status diperbarui.');
    }


    public function profile()
    {
        /** @var Driver $driver */
        $driver = Auth::guard('driver')->user();

        return view('driver.orders.profile', compact('driver'));
    }
}

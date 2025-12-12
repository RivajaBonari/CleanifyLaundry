<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function dashboard()
    {
        $mitra = User::with(['services', 'reviews'])
            ->where('status', 'active')
            ->where('role', 'mitra')
            ->whereHas('services')
            ->get();

        return view('customer.layanan', compact('mitra'));
    }

    public function about()
    {
        return view('customer.about');
    }

    public function detailMitra($id)
    {
        $mitraDetail = User::with('services', 'reviews.user')
            ->where('role', 'mitra')
            ->where('status', 'active')
            ->findOrFail($id);

        return view('customer.detail', compact('mitraDetail'));
    }

    public function storeUlasan(Request $request, $mitraId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
            'photo' => 'nullable|image|max:2048', // opsional, max 2MB
        ]);


        $user = Auth::user();

        $reviewData = [
            'user_id' => $mitraId,       // mitra yang diulas
            'customer_id' => $user->id,  // customer yang mengulas
            'rating' => $request->rating,
            'comment' => $request->comment,
        ];

        // Simpan foto jika ada
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('reviews', 'public');
            $reviewData['photo'] = $path;
        }

        Review::create($reviewData);

        return redirect()->back()->with('success', 'Ulasan berhasil dikirim!');
    }

    public function pesanan()
    {
        return view('customer.pesanan');
    }

    // public function show($id)
    // {
    //     $order = Order::where('customer_id', Auth::id())
    //         ->where('id', $id)
    //         ->first();

    //     if (!$order) {
    //         return response()->json([
    //             "status" => "error",
    //             "message" => "Pesanan tidak ditemukan"
    //         ]);
    //     }

    //     return response()->json([
    //         "status" => "success",
    //         "order" => $order
    //     ]);
    // }
}

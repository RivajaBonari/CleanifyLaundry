<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class MitraController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        return view('mitra.dashboard', compact('user'));
    }

    public function pesananMasuk()
    {
        $user = Auth::user();
        $mitra = Auth::user();

        // Validasi role
        if ($mitra->role !== 'mitra') {
            abort(403, 'Akses ditolak');
        }

        // Ambil semua order yang ditujukan ke mitra ini
        $orders = Order::where('laundry_id', $mitra->id)
            ->with('items', 'customer')
            ->orderBy('id', 'DESC')
            ->get();
        return view('mitra.pesananMasuk', compact('user', 'orders'));
    }

    public function dataPesanan()
    {
        $user = Auth::user();
        return view('mitra.dataPesanan', compact('user'));
    }
    public function dataPelanggan()
    {
        $user = Auth::user();
        return view('mitra.dataPelanggan', compact('user'));
    }
    public function layananLaundry()
    {
        $user = Auth::user();
        $services = Service::where('user_id', Auth::id())->get();
        return view('mitra.layananLaundry', compact('services', 'user'));
    }
    public function ulasan()
    {
        $user = Auth::user();
        return view('mitra.ulasan', compact('user'));
    }
    public function dataTransaksi()
    {
        $user = Auth::user();
        return view('mitra.dataTransaksi', compact('user'));
    }
    public function laporanPendapatan()
    {
        $user = Auth::user();
        return view('mitra.laporanPendapatan', compact('user'));
    }
    public function kelolaCRM()
    {
        $user = Auth::user();
        return view('mitra.kelolaCRM', compact('user'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'description' => 'nullable|string',
            'image'       => 'nullable|image'
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/services'), $imageName);
        }

        Service::create([
            'user_id'     => Auth::id(), // mitra pemilik layanan
            'name'        => $request->name,
            'price'       => $request->price,
            'description' => $request->description,
            'image'       => $imageName
        ]);

        return back()->with('success', 'Layanan berhasil ditambahkan');
    }
    public function updateProfile(Request $request)
    {
        $user = User::find(Auth::id());

        $request->validate([
            'business_name' => 'nullable|string|max:255',
            'name'          => 'nullable|string|max:255',
            'phone'         => 'nullable|string|max:20',
            'address'       => 'nullable|string',
            'latitude'      => 'nullable|numeric',
            'longitude'     => 'nullable|numeric',
            'photos'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user->business_name = $request->business_name;
        $user->name          = $request->name;
        $user->phone         = $request->phone;
        $user->address       = $request->address;
        $user->latitude      = $request->latitude;
        $user->longitude     = $request->longitude;

        // Upload logo
        if ($request->hasFile('photos')) {
            if ($user->photos && Storage::disk('public')->exists($user->photos)) {
                Storage::disk('public')->delete($user->photos);
            }

            $path = $request->file('photos')->store('logos', 'public');
            $user->photos = $path;
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui!');
    }



    // // Kembalikan URL baru logo untuk update sidebar
    // return response()->json([
    //     'success' => true,
    //     'logo_url' => $user->photos ? asset('storage/' . $user->photos) : asset('assets/images/logos/lgo.png')
    // ]);

    // public function updateProfile(Request $request)
    // {
    //     // PASTIKAN MODEL USER DIPAKAI
    //     $user = User::find(Auth::id());

    //     $request->validate([
    //         'business_name' => 'nullable|string|max:255',
    //         'phone'         => 'nullable|string|max:20',
    //         'address'       => 'nullable|string',
    //         'photos'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    //     ]);

    //     $user->business_name = $request->business_name;
    //     $user->phone = $request->phone;
    //     $user->address = $request->address;

    //     if ($request->hasFile('photos')) {

    //         if (!empty($user->photos) && Storage::disk('public')->exists($user->photos)) {
    //             Storage::disk('public')->delete($user->photos);
    //         }

    //         $path = $request->file('photos')->store('logos', 'public');
    //         $user->photos = $path;
    //     }

    //     $user->save();

    //     return back()->with('success', 'Profil berhasil diperbarui!');
    // }
}

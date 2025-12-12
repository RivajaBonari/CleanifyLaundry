<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DriverCOntroller extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:drivers,email',
            'phone'    => 'required|string|max:20',
            'address'  => 'nullable|string|max:255',
            'plate'    => 'required|string|max:50',
            'sim'      => 'required|file|mimes:jpg,png|max:2048',
            'stnk'     => 'required|file|mimes:jpg,png|max:2048',
            'ktp'      => 'required|file|mimes:jpg,png|max:2048',
        ]);

        // Upload file ke storage/public/drivers/
        $simPath  = $request->file('sim')->store('drivers/sim', 'public');
        $stnkPath = $request->file('stnk')->store('drivers/stnk', 'public');
        $ktpPath  = $request->file('ktp')->store('drivers/ktp', 'public');

        // Simpan ke database
        Driver::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'phone'    => $validated['phone'],
            'address'  => $validated['address'] ?? null,
            'plate'    => $validated['plate'],
            'sim'      => $simPath,
            'stnk'     => $stnkPath,
            'ktp'      => $ktpPath,
            'password' => Hash::make('cleanify123'),
            'status'   => 'pending',
        ]);

        return back()->with('success', 'Yeay! Pendaftaran kamu sudah kami terima 🎉 Tim Cleanify sedang memverifikasi data kamu. Tunggu ya, kami akan kabari hasilnya maksimal dalam 24 jam.');
    }

    public function approve($id)
    {
        $driver = Driver::findOrFail($id);
        $driver->status = 'approved';
        $driver->save();

        return back()->with('success', 'Driver telah disetujui!');
    }
    public function verify($id)
    {
        $driver = Driver::findOrFail($id);
        $driver->status = 'approved';
        $driver->save();

        return response()->json(['success' => true]);
    }
    public function uploadPhoto(Request $request, $id)
    {
        $driver = Driver::findOrFail($id);

        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $path = $photo->store('drivers', 'public');

            // hapus foto lama jika bukan default
            if ($driver->photo && $driver->photo !== 'default.png' && Storage::disk('public')->exists($driver->photo)) {
                Storage::disk('public')->delete($driver->photo);
            }

            $driver->photo = $path;
            $driver->save();

            return response()->json(['photo_url' => asset('storage/' . $path)]);
        }

        return response()->json(['error' => 'No file uploaded'], 400);
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required',
        ]);

        $driver = Driver::where('email', $request->login)
            ->orWhere('phone', $request->login)
            ->first();

        if (!$driver || !Hash::check($request->password, $driver->password)) {
            return back()->with('error', 'Email/HP atau password salah.');
        }

        if ($driver->status !== 'approved') {
            return back()->with('error', 'Akun anda belum disetujui admin.');
        }

        // Login langsung pakai model
        Auth::guard('driver')->login($driver); // pastikan ini Driver model

        $request->session()->regenerate();

        return redirect()->route('driver.orders');
    }

    public function updateLocation(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        /** @var \App\Models\Driver $driver */
        $driver = Auth::guard('driver')->user();

        if (!$driver) {
            return response()->json(['status' => 'error', 'message' => 'Driver not authenticated'], 401);
        }

        $driver->latitude = $request->latitude;
        $driver->longitude = $request->longitude;
        $driver->save();

        return response()->json(['status' => 'success']);
    }

    public function logout()
    {
        Auth::guard('driver')->logout();
        return redirect()->route('landing');
    }

    public function toggleOnline(Request $request)
    {
        /** @var \App\Models\Driver $driver */
        $driver = Auth::guard('driver')->user();

        $driver->is_online = $request->is_online;
        $driver->save();

        return response()->json(['success' => true]);
    }
}

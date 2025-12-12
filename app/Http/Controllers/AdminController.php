<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class AdminController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        return view('admin.dashboard', compact('user'));
    }
    public function dataMitra()
    {
        // $mitras = User::all();
        $user = Auth::user();
        $mitras = User::where('role', 'mitra')->get();
        return view('admin.dataMitra', compact('mitras', 'user'));
    }
    public function dataDriver()
    {
        $user = Auth::user();
        $drivers = Driver::all();
        return view('admin.dataDriver', compact('drivers', 'user'));
    }
    public function dataPelanggan()
    {
        $user = Auth::user();

        // Ambil pelanggan dan relasi order
        $pelanggans = User::where('role', 'customer')
            ->with(['orders' => function ($query) {
                $query->select('customer_id', 'total_price', 'status', 'created_at');
            }])
            ->get();

        // Tambahkan total order dan total belanja
        $pelanggans->map(function ($pelanggan) {
            $pelanggan->total_order = $pelanggan->orders->count();
            $pelanggan->total_belanja = $pelanggan->orders->sum('total_price');
            return $pelanggan;
        });

        return view('admin.dataPelanggan', compact('user', 'pelanggans'));
    }

    public function dataPesanan()
    {
        $user = Auth::user();
        return view('admin.dataPesanan', compact('user'));
    }
    public function dataTransaksi()
    {
        $user = Auth::user();
        return view('admin.dataTransaksi', compact('user'));
    }
    public function laporan()
    {
        $user = Auth::user();
        return view('admin.laporanPendapatan', compact('user'));
    }
    public function kelolaCRM()
    {
        $user = Auth::user();
        return view('admin.kelolaCRM', compact('user'));
    }
    public function landing()
    {
        return view('landing');
    }
    // public function updateMitraStatus(Request $request, $id)
    // {
    //     $request->validate(['status' => 'required|in:active,tolak']);

    //     $mitra = User::where('role', 'mitra')->findOrFail($id);
    //     $mitra->status = $request->status;
    //     $mitra->save();

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Status mitra berhasil diperbarui menjadi ' . ucfirst($request->status)
    //     ]);
    // }

    public function updateMitraStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:active,pending,tolak'
        ]);

        try {
            // hanya ambil user yg role = mitra
            $mitra = User::where('role', 'mitra')->findOrFail($id);

            $mitra->status = $request->status;
            $mitra->save();

            try {
                $phone = preg_replace('/[^0-9]/', '', $mitra->phone);

                if (Str::startsWith($phone, '0')) {
                    $phone = '62' . substr($phone, 1);
                }

                // === Pesan Berdasarkan Status ===
                if ($mitra->status === 'active') {
                    $message = "Halo {$mitra->name}, akun mitra Anda telah *disetujui* 🎉.\nSilakan login menggunakan email dan password yang sudah Anda daftarkan.";
                } elseif ($mitra->status === 'tolak') {
                    $message = "Halo {$mitra->name}, akun mitra Anda saat ini *dinonaktifkan* oleh admin.\nJika Anda ingin mengaktifkan kembali akun, silakan hubungi pihak Cleanify.";
                } else {
                    $message = "Halo {$mitra->name}, status akun Anda saat ini *pending*.\nMohon menunggu proses verifikasi.";
                }

                // === Kirim WA via Fonnte ===
                $fonnteToken = env('FONNTE_TOKEN');

                if ($fonnteToken && $phone) {
                    $res = Http::withHeaders(['Authorization' => $fonnteToken])
                        ->asForm()
                        ->post('https://api.fonnte.com/send', [
                            'target' => $phone,
                            'message' => $message,
                        ]);

                    if (! $res->successful()) {
                        Log::warning('WA send failed', ['mitra_id' => $mitra->id, 'resp' => $res->body()]);
                    }
                }
            } catch (\Exception $e) {
                Log::error('WA send exception', ['error' => $e->getMessage(), 'mitra_id' => $mitra->id]);
            }


            return response()->json([
                'success' => true,
                'message' => 'Status mitra berhasil diperbarui.'
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['success' => false, 'message' => 'Mitra tidak ditemukan.'], 404);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (\Exception $e) {
            // Log detail supaya bisa dicek di storage/logs
            Log::error('updateMitraStatus error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['success' => false, 'message' => 'Server error: ' . $e->getMessage()], 500);
        }
    }

    public function updateProfile(Request $request)
    {
        $user = User::find(Auth::id());

        $request->validate([
            'business_name' => 'nullable|string|max:255',
            'name' => 'nullable|string|max:255',
            'phone'         => 'nullable|string|max:20',
            'address'       => 'nullable|string',
            'photos'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user->business_name = $request->business_name;
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->address = $request->address;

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
}

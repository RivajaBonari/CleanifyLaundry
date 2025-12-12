<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = Service::all();
        return view('mitra.layananLaundry', compact('services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'description' => 'nullable|string',
            'image'       => 'required|image|mimes:jpg,jpeg,png',
        ]);

        // Upload file
        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('uploads/services'), $imageName);

        // Simpan ke database
        Service::create([
            'user_id'    => Auth::id(),
            'name'        => $request->name,
            'price'       => $request->price,
            'description' => $request->description,
            'image'       => $imageName
        ]);

        return back()->with('success', 'Layanan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        //
    }

    public function edit($id)
    {
        $service = Service::where('user_id', Auth::id())->findOrFail($id);

        return view('mitra.layanan.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $service = Service::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        // Jika upload gambar baru → hapus yang lama
        if ($request->hasFile('image')) {

            // Hapus gambar lama
            $oldImage = public_path('uploads/services/' . $service->image);
            if (file_exists($oldImage)) {
                unlink($oldImage);
            }

            // Upload gambar baru
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/services'), $imageName);

            $service->image = $imageName;
        }

        // Update field biasa
        $service->update([
            'name'        => $request->name,
            'price'       => $request->price,
            'description' => $request->description,
            'image'       => $service->image
        ]);

        return redirect()->route('mitra.layananLaundry')
            ->with('success', 'Layanan berhasil diperbarui!');
    }
    public function destroy($id)
    {
        $service = Service::where('user_id', Auth::id())->findOrFail($id);

        // hapus gambar
        $imagePath = public_path('uploads/services/' . $service->image);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }

        $service->delete();

        return back()->with('success', 'Layanan berhasil dihapus!');
    }
}

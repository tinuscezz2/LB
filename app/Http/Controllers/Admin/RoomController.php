<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{

    public function edit($id)
    {
        $room = Room::findOrFail($id);
        return view('admin.edit', compact('room'));
    }


    public function update(Request $request, $id)
    {
        $room = Room::findOrFail($id);

        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $data = [
            'name'        => $request->name,
            'type'        => $request->type,
            'price'       => $request->price,
            'description' => $request->description,
            // Model sudah meng-cast 'features' ke array, jadi jangan di-json_encode lagi
            'features'    => $request->input('features', []),
        ];

        // Jika upload gambar baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama dari disk public
            if ($room->image && Storage::disk('public')->exists($room->image)) {
                Storage::disk('public')->delete($room->image);
            }
            $data['image'] = $request->file('image')->store('rooms', 'public');
        }

        $room->update($data);

        return redirect()
            ->route('admin.rooms', ['category' => $room->category])
            ->with('success', 'Kamar berhasil diperbarui!');
    }


    public function index(Request $request)
    {
        $query = Room::query();

        // Filter berdasarkan tab kategori (default: Kamar Atas Laut, sama seperti tab di view)
        $category = $request->input('category', 'Kamar Atas Laut');
        $query->where('category', $category);

        // Filter berdasarkan Pencarian Nama Kamar
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter berdasarkan Tipe Kamar
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter berdasarkan Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Ambil data kamar beserta pagination (agar parameter filter tidak hilang saat ganti halaman)
        $rooms = $query->latest()->paginate(10)->withQueryString();

        return view('admin.rooms', compact('rooms'));
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        // 1. Validasi input
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required|string',
            'type'        => 'required|string',
            'price'       => 'required|numeric',
            'status'      => 'required|string',
            'description' => 'nullable|string',
            'features'    => 'nullable|array',
            'image'       => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        // 2. Simpan Gambar Main Thumbnail 
        // Catatan: Jangan tambahkan 'storage/' di depan, cukup simpan relatif path-nya (e.g., 'rooms/filename.jpg')
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('rooms', 'public');
        }

        // 3. Generate Code
        $validated['code'] = 'RM-' . strtoupper(Str::random(5));

        // 4. Simpan ke Database
        $room = Room::create($validated);

        return redirect()
            ->route('admin.rooms', ['category' => $room->category])
            ->with('success', 'Room created successfully!');
    }

    public function destroy($id)
    {
        $room = Room::findOrFail($id);

        if ($room->image && Storage::disk('public')->exists($room->image)) {
            Storage::disk('public')->delete($room->image);
        }

        $category = $room->category;
        $room->delete();

        return redirect()
            ->route('admin.rooms', ['category' => $category])
            ->with('success', 'Kamar berhasil dihapus!');
    }

    public function indexKamarLaut()
    {
        // Mengambil kamar yang berkategori 'kamar-laut' atau 'Kamar Atas Laut'
        // Menggunakan whereIn atau orWhere agar lebih fleksibel terhadap penulisan value di database
        $rooms = Room::whereIn('category', ['kamar-laut', 'Kamar Atas Laut', 'kamar_laut'])
                    ->latest()
                    ->get();

        // Memanggil view 'kamarLaut' (sesuai nama file blade Anda: kamarLaut.blade.php)
        return view('kamarLaut', compact('rooms'));
    }

    public function indexKamarDarat()
    {
        // Mengambil kamar yang nilai kategorinya cocok dengan salah satu dari format ini
        $rooms = Room::whereIn('category', [
            'kamar-darat', 
            'Kamar Darat', 
            'kamar_darat', 
            'darat', 
            'KAMAR DARAT'
        ])
        ->latest()
        ->get();

        return view('kamar', compact('rooms'));
    }
}
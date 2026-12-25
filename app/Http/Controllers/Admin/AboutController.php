<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutContent;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    // Menampilkan halaman form edit About Us
    public function edit()
    {
        $about = AboutContent::first() ?? new AboutContent();
        return view('admin.about', compact('about'));
    }

    // Memproses penyimpanan perubahan
    public function update(Request $request)
    {
        $about = AboutContent::first();

        // 1. Handle single upload untuk Hero Image Visual Identity
        $heroPath = $about ? $about->hero_image : null;
        if ($request->hasFile('hero_image')) {
            if ($about && $about->hero_image && file_exists(public_path($about->hero_image))) {
                @unlink(public_path($about->hero_image));
            }
            $file = $request->file('hero_image');
            $filename = 'about_hero_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/about'), $filename);
            $heroPath = 'uploads/about/' . $filename;
        }

        // 2. Handle MULTIPLE UPLOADS untuk Gallery Preview (Perbaikan Disini)
        $currentGallery = [];
        if ($about && $about->gallery_images) {
            // Memastikan data gallery lama dibaca sebagai array tulen
            $currentGallery = is_array($about->gallery_images) 
                ? $about->gallery_images 
                : json_decode($about->gallery_images, true) ?? [];
        }

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                $filename = 'gallery_' . uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/about/gallery'), $filename);
                
                // Memasukkan semua foto baru satu per satu ke dalam antrean array
                $currentGallery[] = 'uploads/about/gallery/' . $filename;
            }
        }

        // Menyimpan atau memperbarui data (ID: 1)
        AboutContent::updateOrCreate(
            ['id' => 1],
            [
                'story_narrative' => $request->story_narrative,
                'mission_statement' => $request->mission_statement,
                'hero_image' => $heroPath,
                
                // PENTING: array_filter akan membuang semua element array yang bernilai null/kosong
                'gallery_images' => array_values(array_filter($currentGallery)), 
            ]
        );

        return redirect()->back()->with('success', 'About Us content updated successfully!');
    }

    // METHOD BARU: Letakkan di bawah method update()
    public function deleteImage(Request $request)
    {
        $request->validate([
            'image_path' => 'required|string'
        ]);

        $about = AboutContent::first();

        if ($about && $about->gallery_images) {
            $currentGallery = $about->gallery_images;

            // Cari path gambar di dalam array gallery_images
            if (($key = array_search($request->image_path, $currentGallery)) !== false) {
                
                // 1. Hapus file fisik dari folder public agar tidak penuh
                $physicalPath = public_path($request->image_path);
                if (file_exists($physicalPath)) {
                    @unlink($physicalPath);
                }

                // 2. Hapus path dari array
                unset($currentGallery[$key]);

                // 3. Reset index array dan simpan kembali ke database
                $about->gallery_images = array_values($currentGallery);
                $about->save();
            }
        }

        return redirect()->back()->with('success', 'Foto berhasil dihapus dari galeri!');
    }
}
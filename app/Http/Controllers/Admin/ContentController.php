<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingContent;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    // METHOD EDIT INI YANG HILANG/BELUM ADA
    public function edit()
    {
        // Mengambil data pertama, jika belum ada maka buat instance baru
        $content = LandingContent::first() ?? new LandingContent();
        return view('admin.content', compact('content'));
    }

    public function update(Request $request)
    {
        $content = LandingContent::first();

        $images = [];
        $imageFields = ['hero_image', 'story_image', 'room1_image', 'room2_image', 'room3_image'];

        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                if ($content && $content->$field && file_exists(public_path($content->$field))) {
                    @unlink(public_path($content->$field));
                }
                $file = $request->file($field);
                $filename = $field . '_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads'), $filename);
                $images[$field] = 'uploads/' . $filename;
            } else {
                $images[$field] = $content ? $content->$field : null;
            }
        }

        LandingContent::updateOrCreate(
            ['id' => 1],
            [
                'hero_title' => $request->hero_title,
                'hero_subtitle' => $request->hero_subtitle,
                'accommodation_title' => $request->accommodation_title,
                'brand_narrative' => $request->brand_narrative,
                'hero_image' => $images['hero_image'],
                'story_image' => $images['story_image'],

                // Room 1
                'room1_name' => $request->room1_name,
                'room1_type' => $request->room1_type,
                'room1_price' => $request->room1_price,
                'room1_features' => $request->room1_features,
                'room1_image' => $images['room1_image'],

                // Room 2
                'room2_name' => $request->room2_name,
                'room2_type' => $request->room2_type,
                'room2_price' => $request->room2_price,
                'room2_features' => $request->room2_features,
                'room2_image' => $images['room2_image'],

                // Room 3
                'room3_name' => $request->room3_name,
                'room3_type' => $request->room3_type,
                'room3_price' => $request->room3_price,
                'room3_features' => $request->room3_features,
                'room3_image' => $images['room3_image'],
            ]
        );

        return redirect()->back()->with('success', 'Website content updated successfully!');
    }

    public function showHome()
    {
        $content = LandingContent::first();
        return view('home', compact('content'));
    }
}
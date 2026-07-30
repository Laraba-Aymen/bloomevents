<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HomeSection;
use Illuminate\Http\Request;

class HomeSectionController extends Controller
{
    public function index()
    {
        return HomeSection::active()->orderBy('sort_order')->get();
    }

    public function adminIndex()
    {
        return HomeSection::orderBy('sort_order')->get();
    }

    public function show($key)
    {
        return HomeSection::where('section_key', $key)->firstOrFail();
    }

    public function update(Request $request, $key)
    {
        $section = HomeSection::where('section_key', $key)->firstOrFail();

        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'image' => 'nullable|string|max:500',
            'additional_images' => 'nullable|array',
            'button_text' => 'nullable|string|max:255',
            'button_url' => 'nullable|string|max:500',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'settings' => 'nullable|array',
        ]);

        $section->update($data);

        return $section;
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $file = $request->file('image');
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/sections'), $filename);

        return response()->json([
            'url' => '/uploads/sections/' . $filename,
        ]);
    }

    public function hero(Request $request)
    {
        $section = HomeSection::where('section_key', 'hero')->first();
        if (!$section || !$section->is_active) {
            return response()->json([
                'title' => 'نصنع الجمال',
                'subtitle' => 'لمناسبتك',
                'content' => 'نقدم أفخم ديكورات الأفراح والمناسبات في الجزائر. من الزفاف إلى الخطوبة والتخرج — نصنع لحظاتك السعيدة بلمسة من الأناقة.',
                'button_text' => 'اطلب خدمتك الآن',
                'button_url' => '/booking',
                'image' => null,
                'settings' => ['overlay_opacity' => 0.5, 'background_color' => '#1a1a2e'],
            ]);
        }
        return $section;
    }
}

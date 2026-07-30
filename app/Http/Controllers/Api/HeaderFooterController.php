<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FooterConfig;
use App\Models\HeaderConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HeaderFooterController extends Controller
{
    public function indexHeaders()
    {
        return response()->json(HeaderConfig::all());
    }

    public function showHeader($id)
    {
        $header = HeaderConfig::find($id);

        if (!$header) {
            return response()->json(['message' => 'Header not found'], 404);
        }

        return response()->json($header);
    }

    public function storeHeader(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'layout' => 'nullable|string',
            'design' => 'nullable|json',
            'logo' => 'nullable|json',
            'menuItems' => 'nullable|json',
            'actions' => 'nullable|json',
            'settings' => 'nullable|json',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $header = HeaderConfig::create($request->all());

        return response()->json($header, 201);
    }

    public function updateHeader(Request $request, $id)
    {
        $header = HeaderConfig::find($id);

        if (!$header) {
            return response()->json(['message' => 'Header not found'], 404);
        }

        $header->update($request->all());

        return response()->json($header);
    }

    public function activateHeader($id)
    {
        $header = HeaderConfig::find($id);

        if (!$header) {
            return response()->json(['message' => 'Header not found'], 404);
        }

        HeaderConfig::where('isActive', true)->update(['isActive' => false]);
        $header->update(['isActive' => true]);

        return response()->json($header);
    }

    public function deleteHeader($id)
    {
        $header = HeaderConfig::find($id);

        if (!$header) {
            return response()->json(['message' => 'Header not found'], 404);
        }

        $header->delete();

        return response()->json(['message' => 'Header deleted']);
    }

    public function indexFooters()
    {
        return response()->json(FooterConfig::all());
    }

    public function showFooter($id)
    {
        $footer = FooterConfig::find($id);

        if (!$footer) {
            return response()->json(['message' => 'Footer not found'], 404);
        }

        return response()->json($footer);
    }

    public function storeFooter(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'design' => 'nullable|json',
            'columns' => 'nullable|json',
            'bottom' => 'nullable|json',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $footer = FooterConfig::create($request->all());

        return response()->json($footer, 201);
    }

    public function updateFooter(Request $request, $id)
    {
        $footer = FooterConfig::find($id);

        if (!$footer) {
            return response()->json(['message' => 'Footer not found'], 404);
        }

        $footer->update($request->all());

        return response()->json($footer);
    }

    public function activateFooter($id)
    {
        $footer = FooterConfig::find($id);

        if (!$footer) {
            return response()->json(['message' => 'Footer not found'], 404);
        }

        FooterConfig::where('isActive', true)->update(['isActive' => false]);
        $footer->update(['isActive' => true]);

        return response()->json($footer);
    }

    public function deleteFooter($id)
    {
        $footer = FooterConfig::find($id);

        if (!$footer) {
            return response()->json(['message' => 'Footer not found'], 404);
        }

        $footer->delete();

        return response()->json(['message' => 'Footer deleted']);
    }

    public function getActiveHeader()
    {
        $header = HeaderConfig::where('isActive', true)->first();

        if (!$header) {
            return response()->json(['message' => 'No active header found'], 404);
        }

        return response()->json($header);
    }

    public function getActiveFooter()
    {
        $footer = FooterConfig::where('isActive', true)->first();

        if (!$footer) {
            return response()->json(['message' => 'No active footer found'], 404);
        }

        return response()->json($footer);
    }

    public function seed()
    {
        $header = HeaderConfig::firstOrCreate(
            ['name' => 'Default Arabic Header'],
            [
                'layout' => 'logo-center',
                'design' => json_encode(['backgroundColor' => '#ffffff', 'textColor' => '#333333']),
                'logo' => json_encode(['url' => '/images/logo.png', 'alt' => 'BloomEvents']),
                'menuItems' => json_encode([
                    ['label' => 'الرئيسية', 'url' => '/', 'order' => 1],
                    ['label' => 'الخدمات', 'url' => '/services', 'order' => 2],
                    ['label' => 'المعرض', 'url' => '/gallery', 'order' => 3],
                    ['label' => 'اتصل بنا', 'url' => '/contact', 'order' => 4],
                ]),
                'isActive' => true,
            ]
        );

        $footer = FooterConfig::firstOrCreate(
            ['name' => 'Default Footer'],
            [
                'design' => json_encode(['backgroundColor' => '#1a1a2e', 'textColor' => '#ffffff']),
                'columns' => json_encode([
                    ['title' => 'روابط سريعة', 'links' => [['label' => 'الرئيسية', 'url' => '/'], ['label' => 'الخدمات', 'url' => '/services']]],
                    ['title' => 'تواصل معنا', 'links' => [['label' => 'واتساب', 'url' => '#'], ['label' => 'بريد إلكتروني', 'url' => '#']]],
                ]),
                'bottom' => json_encode(['text' => 'جميع الحقوق محفوظة © BloomEvents']),
                'isActive' => true,
            ]
        );

        return response()->json(['message' => 'Header and footer seeded successfully', 'header' => $header, 'footer' => $footer]);
    }
}

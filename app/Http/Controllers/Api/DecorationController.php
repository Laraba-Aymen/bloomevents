<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Decoration;
use App\Models\DecorationImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DecorationController extends Controller
{
    public function index()
    {
        return response()->json(Decoration::with('decorationImages')->orderBy('sortOrder')->get());
    }

    public function byEventType($eventTypeId)
    {
        $decorations = Decoration::where('event_type_id', $eventTypeId)
            ->with('decorationImages')
            ->orderBy('sortOrder')
            ->get();

        return response()->json($decorations);
    }

    public function show($id)
    {
        $decoration = Decoration::with('decorationImages')->find($id);

        if (!$decoration) {
            return response()->json(['message' => 'Decoration not found'], 404);
        }

        return response()->json($decoration);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'event_type_id' => 'required|exists:event_types,id',
            'price' => 'nullable|numeric',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $decoration = Decoration::create($request->all());

        return response()->json($decoration, 201);
    }

    public function update(Request $request, $id)
    {
        $decoration = Decoration::find($id);

        if (!$decoration) {
            return response()->json(['message' => 'Decoration not found'], 404);
        }

        $decoration->update($request->all());

        return response()->json($decoration);
    }

    public function destroy($id)
    {
        $decoration = Decoration::find($id);

        if (!$decoration) {
            return response()->json(['message' => 'Decoration not found'], 404);
        }

        $decoration->delete();

        return response()->json(['message' => 'Decoration deleted']);
    }

    public function addImage(Request $request, $id)
    {
        $decoration = Decoration::find($id);

        if (!$decoration) {
            return response()->json(['message' => 'Decoration not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'url' => 'required|string',
            'isPrimary' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        if ($request->boolean('isPrimary')) {
            DecorationImage::where('decoration_id', $id)->update(['isPrimary' => false]);
        }

        $image = DecorationImage::create([
            'decoration_id' => $id,
            'url' => $request->url,
            'isPrimary' => $request->boolean('isPrimary'),
        ]);

        return response()->json($image, 201);
    }

    public function removeImage($imageId)
    {
        $image = DecorationImage::find($imageId);

        if (!$image) {
            return response()->json(['message' => 'Image not found'], 404);
        }

        $image->delete();

        return response()->json(['message' => 'Image removed']);
    }
}

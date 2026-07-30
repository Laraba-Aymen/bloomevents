<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MediaFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    public function index()
    {
        $media = MediaFile::orderBy('created_at', 'desc')->get();

        return response()->json($media);
    }

    public function upload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|max:10240',
            'folder' => 'nullable|string|max:255',
            'alt' => 'nullable|string|max:255',
            'tags' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $file = $request->file('file');
        $folder = $request->input('folder', 'uploads');
        $filename = Str::random(20) . '.' . $file->getClientOriginalExtension();

        $path = $file->storeAs("public/{$folder}", $filename);

        $media = MediaFile::create([
            'filename' => $filename,
            'url' => Storage::url($path),
            'mimeType' => $file->getMimeType(),
            'size' => $file->getSize(),
            'folder' => $folder,
            'alt' => $request->alt,
            'tags' => $request->tags,
        ]);

        return response()->json($media, 201);
    }

    public function destroy($id)
    {
        $media = MediaFile::find($id);

        if (!$media) {
            return response()->json(['message' => 'Media not found'], 404);
        }

        $path = str_replace('/storage/', 'public/', $media->url);

        if (Storage::exists($path)) {
            Storage::delete($path);
        }

        $media->delete();

        return response()->json(['message' => 'Media deleted']);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\PageVersion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::select('id', 'slug', 'title', 'status', 'version', 'updated_at')
            ->orderBy('updated_at', 'desc')
            ->get();

        return response()->json($pages);
    }

    public function show($slug)
    {
        $page = Page::where('slug', $slug)->first();

        if (!$page) {
            return response()->json(['message' => 'Page not found'], 404);
        }

        $sections = PageSection::where('page_id', $page->id)
            ->orderBy('sortOrder')
            ->get();

        return response()->json([
            'page' => $page,
            'sections' => $sections,
        ]);
    }

    public function adminIndex()
    {
        $pages = Page::with('author:id,username,fullName')
            ->orderBy('updated_at', 'desc')
            ->get();

        return response()->json($pages);
    }

    public function adminShow($id)
    {
        $page = Page::with('author:id,username,fullName')->find($id);

        if (!$page) {
            return response()->json(['message' => 'Page not found'], 404);
        }

        $sections = PageSection::where('page_id', $page->id)
            ->orderBy('sortOrder')
            ->get();

        $nodes = PageNode::where('page_id', $page->id)
            ->orderBy('sortOrder')
            ->get();

        $versions = PageVersion::where('page_id', $page->id)
            ->orderBy('version', 'desc')
            ->get();

        return response()->json([
            'page' => $page,
            'sections' => $sections,
            'nodes' => $nodes,
            'versions' => $versions,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'slug' => 'required|string|unique:pages,slug|max:255',
            'title' => 'required|string|max:255',
            'titleAr' => 'nullable|string|max:255',
            'status' => 'nullable|string|in:draft,published',
            'customCss' => 'nullable|string',
            'customJs' => 'nullable|string',
            'seo' => 'nullable|json',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->all();
        $data['author_id'] = $request->user()->id ?? null;
        $data['version'] = 1;

        $page = Page::create($data);

        return response()->json($page, 201);
    }

    public function update(Request $request, $id)
    {
        $page = Page::find($id);

        if (!$page) {
            return response()->json(['message' => 'Page not found'], 404);
        }

        $page->update($request->all());

        return response()->json($page);
    }

    public function destroy($id)
    {
        $page = Page::find($id);

        if (!$page) {
            return response()->json(['message' => 'Page not found'], 404);
        }

        $page->delete();

        return response()->json(['message' => 'Page deleted']);
    }

    public function publish($id)
    {
        $page = Page::find($id);

        if (!$page) {
            return response()->json(['message' => 'Page not found'], 404);
        }

        $sections = PageSection::where('page_id', $page->id)->get();
        $nodes = PageNode::where('page_id', $page->id)->get();

        PageVersion::create([
            'page_id' => $page->id,
            'version' => $page->version,
            'sections' => json_encode($sections),
            'nodes' => json_encode($nodes),
        ]);

        $page->increment('version');
        $page->update(['status' => 'published']);

        return response()->json(['message' => 'Page published', 'version' => $page->version]);
    }

    public function rollback(Request $request, $id, $version)
    {
        $page = Page::find($id);

        if (!$page) {
            return response()->json(['message' => 'Page not found'], 404);
        }

        $versionData = PageVersion::where('page_id', $id)
            ->where('version', $version)
            ->first();

        if (!$versionData) {
            return response()->json(['message' => 'Version not found'], 404);
        }

        $sections = json_decode($versionData->sections, true) ?? [];
        $nodes = json_decode($versionData->nodes, true) ?? [];

        PageSection::where('page_id', $id)->delete();
        PageNode::where('page_id', $id)->delete();

        foreach ($sections as $sectionData) {
            unset($sectionData['id'], $sectionData['page_id'], $sectionData['created_at'], $sectionData['updated_at']);
            PageSection::create(array_merge($sectionData, ['page_id' => $id]));
        }

        foreach ($nodes as $nodeData) {
            unset($nodeData['id'], $nodeData['page_id'], $nodeData['created_at'], $nodeData['updated_at']);
            PageNode::create(array_merge($nodeData, ['page_id' => $id]));
        }

        return response()->json(['message' => "Page rolled back to version {$version}"]);
    }

    public function versions($id)
    {
        $versions = PageVersion::where('page_id', $id)
            ->orderBy('version', 'desc')
            ->get();

        return response()->json($versions);
    }

    public function addSection(Request $request, $pageId)
    {
        $page = Page::find($pageId);

        if (!$page) {
            return response()->json(['message' => 'Page not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'component_id' => 'nullable|string',
            'props' => 'nullable|json',
            'styles' => 'nullable|json',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $maxOrder = PageSection::where('page_id', $pageId)->max('sortOrder') ?? 0;

        $section = PageSection::create([
            'page_id' => $pageId,
            'uuid' => (string) Str::uuid(),
            'component_id' => $request->componentId,
            'props' => $request->props,
            'styles' => $request->styles,
            'sortOrder' => $maxOrder + 1,
        ]);

        return response()->json($section, 201);
    }

    public function updateSection(Request $request, $uuid)
    {
        $section = PageSection::where('uuid', $uuid)->first();

        if (!$section) {
            return response()->json(['message' => 'Section not found'], 404);
        }

        $section->update($request->all());

        return response()->json($section);
    }

    public function deleteSection($uuid)
    {
        $section = PageSection::where('uuid', $uuid)->first();

        if (!$section) {
            return response()->json(['message' => 'Section not found'], 404);
        }

        $section->delete();

        return response()->json(['message' => 'Section deleted']);
    }

    public function reorderSections(Request $request, $pageId)
    {
        $validator = Validator::make($request->all(), [
            'uuids' => 'required|array',
            'uuids.*' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        foreach ($request->uuids as $index => $uuid) {
            PageSection::where('uuid', $uuid)->where('page_id', $pageId)
                ->update(['sortOrder' => $index + 1]);
        }

        return response()->json(['message' => 'Sections reordered']);
    }
}

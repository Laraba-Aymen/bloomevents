<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PageNode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class FlexBuilderController extends Controller
{
    public function getNodes($pageId)
    {
        $nodes = PageNode::where('page_id', $pageId)->get();
        $tree = $this->buildTree($nodes);

        return response()->json($tree);
    }

    public function addNode(Request $request, $pageId)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|string|max:255',
            'parent_id' => 'nullable|string',
            'content' => 'nullable|json',
            'styles' => 'nullable|json',
            'width' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $maxOrder = PageNode::where('page_id', $pageId)
            ->where('parent_id', $request->parentId)
            ->max('sortOrder') ?? 0;

        $node = PageNode::create([
            'page_id' => $pageId,
            'parent_id' => $request->parentId,
            'type' => $request->type,
            'uuid' => (string) Str::uuid(),
            'content' => $request->content,
            'styles' => $request->styles,
            'width' => $request->width,
            'sortOrder' => $maxOrder + 1,
        ]);

        return response()->json($node, 201);
    }

    public function updateNode(Request $request, $uuid)
    {
        $node = PageNode::where('uuid', $uuid)->first();

        if (!$node) {
            return response()->json(['message' => 'Node not found'], 404);
        }

        $node->update($request->all());

        return response()->json($node);
    }

    public function deleteNode($uuid)
    {
        $node = PageNode::where('uuid', $uuid)->first();

        if (!$node) {
            return response()->json(['message' => 'Node not found'], 404);
        }

        $this->deleteChildren($node->uuid);

        $node->delete();

        return response()->json(['message' => 'Node deleted']);
    }

    public function duplicateNode($uuid)
    {
        $original = PageNode::where('uuid', $uuid)->first();

        if (!$original) {
            return response()->json(['message' => 'Node not found'], 404);
        }

        $newUuid = (string) Str::uuid();
        $clone = PageNode::create([
            'page_id' => $original->pageId,
            'parent_id' => $original->parentId,
            'type' => $original->type,
            'uuid' => $newUuid,
            'content' => $original->content,
            'styles' => $original->styles,
            'width' => $original->width,
            'sortOrder' => $original->sortOrder + 1,
        ]);

        $this->duplicateChildren($original->uuid, $newUuid);

        return response()->json($clone, 201);
    }

    public function reorderNodes(Request $request, $pageId)
    {
        $validator = Validator::make($request->all(), [
            'parent_id' => 'nullable|string',
            'uuids' => 'required|array',
            'uuids.*' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        foreach ($request->uuids as $index => $uuid) {
            PageNode::where('uuid', $uuid)->where('page_id', $pageId)
                ->update([
                    'sortOrder' => $index + 1,
                    'parent_id' => $request->parentId,
                ]);
        }

        return response()->json(['message' => 'Nodes reordered']);
    }

    private function buildTree($nodes, $parentId = null)
    {
        $tree = [];

        foreach ($nodes as $node) {
            if ($node->parentId === $parentId) {
                $children = $this->buildTree($nodes, $node->uuid);
                $node->children = $children;
                $tree[] = $node;
            }
        }

        return $tree;
    }

    private function deleteChildren($parentUuid)
    {
        $children = PageNode::where('parent_id', $parentUuid)->get();

        foreach ($children as $child) {
            $this->deleteChildren($child->uuid);
            $child->delete();
        }
    }

    private function duplicateChildren($originalParentUuid, $newParentUuid)
    {
        $children = PageNode::where('parent_id', $originalParentUuid)->get();

        foreach ($children as $child) {
            $newChildUuid = (string) Str::uuid();

            PageNode::create([
                'page_id' => $child->pageId,
                'parent_id' => $newParentUuid,
                'type' => $child->type,
                'uuid' => $newChildUuid,
                'content' => $child->content,
                'styles' => $child->styles,
                'width' => $child->width,
                'sortOrder' => $child->sortOrder,
            ]);

            $this->duplicateChildren($child->uuid, $newChildUuid);
        }
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FooterConfig;
use App\Models\HeaderConfig;
use App\Models\Language;
use App\Models\Page;
use App\Models\PageNode;
use App\Models\PageSection;
use App\Models\Popup;
use App\Models\Theme;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    public function siteData()
    {
        $activeTheme = Theme::where('isActive', true)->first();

        $tokens = [];
        if ($activeTheme && $activeTheme->tokens) {
            $parsed = json_decode($activeTheme->tokens, true);
            if (is_array($parsed)) {
                foreach ($parsed as $key => $value) {
                    $tokens["--{$key}"] = $value;
                }
            }
        }

        $activeHeader = HeaderConfig::where('isActive', true)->first();
        $activeFooter = FooterConfig::where('isActive', true)->first();
        $languages = Language::where('isActive', true)->get();
        $defaultLanguage = Language::where('isDefault', true)->first();
        $activePopups = Popup::where('isActive', true)->get();

        return response()->json([
            'theme' => $activeTheme ? [
                'id' => $activeTheme->id,
                'name' => $activeTheme->name,
                'nameAr' => $activeTheme->nameAr,
                'tokens' => $tokens,
            ] : null,
            'activeHeader' => $activeHeader,
            'activeFooter' => $activeFooter,
            'languages' => $languages,
            'defaultLanguage' => $defaultLanguage,
            'activePopups' => $activePopups,
        ]);
    }

    public function page($slug)
    {
        $page = Page::where('slug', $slug)->first();

        if (!$page) {
            return response()->json(['message' => 'Page not found'], 404);
        }

        $sections = PageSection::where('page_id', $page->id)
            ->orderBy('sortOrder')
            ->get();

        $nodes = $this->buildNodeTree(PageNode::where('page_id', $page->id)->get());

        return response()->json([
            'page' => $page,
            'sections' => $sections,
            'nodes' => $nodes,
        ]);
    }

    private function buildNodeTree($nodes, $parentId = null)
    {
        $tree = [];

        foreach ($nodes as $node) {
            if ($node->parentId === $parentId) {
                $children = $this->buildNodeTree($nodes, $node->uuid);
                $node->children = $children;
                $tree[] = $node;
            }
        }

        return $tree;
    }
}

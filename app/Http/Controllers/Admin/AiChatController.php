<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AiSeoService;
use App\Services\MarkdownConverter;
use App\Services\PostService;
use Illuminate\Http\Request;

class AiChatController extends Controller
{
    public function saveDraft(Request $request, PostService $postService, MarkdownConverter $md)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'content' => 'required|string|max:200000',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'focus_keyword' => 'nullable|string|max:100',
        ]);

        $rawContent = $validated['content'];
        $html = $md->toHtml($rawContent);

        $title = trim((string) ($validated['title'] ?? ''));

        if ($title === '') {
            $plain = $md->toPlain($rawContent);
            $firstLine = strtok(ltrim($plain), "\n");
            $title = trim(preg_replace('/^[#*\->\s]+/', '', (string) $firstLine));

            if (mb_strlen($title) > 120) {
                $title = mb_substr($title, 0, 120);
            }

            if ($title === '') {
                $title = __('AI Generated Content') . ' ' . now()->format('Y-m-d H:i');
            }
        }

        $post = $postService->create([
            'title' => $title,
            'content' => $html,
            'excerpt' => $validated['seo_description'] ?? '',
            'type' => 'post',
            'status' => 'draft',
            'edit_mode' => 'classic',
            'seo_title' => $validated['seo_title'] ?? '',
            'seo_description' => $validated['seo_description'] ?? '',
            'focus_keyword' => $validated['focus_keyword'] ?? '',
        ], $request);

        return response()->json([
            'success' => true,
            'post_id' => $post->id,
            'edit_url' => route('admin.posts.edit', $post),
            'message' => __('Draft post created.'),
        ]);
    }

    public function generateSeo(Request $request, AiSeoService $seo, MarkdownConverter $md)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'content' => 'required|string|max:200000',
            'locale' => 'nullable|string|max:10',
        ]);

        $plain = $md->toPlain($validated['content']);
        $locale = $validated['locale'] ?? config('app.locale');

        $title = trim((string) ($validated['title'] ?? ''));

        if ($title === '') {
            $firstLine = strtok(ltrim($plain), "\n");
            $title = trim((string) $firstLine);
        }

        $result = $seo->generateMeta($title, $plain, $locale);

        if (!($result['success'] ?? false)) {
            return response()->json([
                'success' => false,
                'message' => $result['error'] ?? __('SEO generation failed.'),
            ], 422);
        }

        $data = $result['data'] ?? [];

        return response()->json([
            'success' => true,
            'seo_title' => $data['seo_title'] ?? '',
            'seo_description' => $data['seo_description'] ?? '',
            'focus_keyword' => $data['focus_keyword'] ?? '',
        ]);
    }
}
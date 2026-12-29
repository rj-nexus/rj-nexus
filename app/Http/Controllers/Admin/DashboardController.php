<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Comment;
use App\Models\User;
use App\Models\Media;
use App\Services\AiAgentService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(AiAgentService $aiService)
    {
        $stats = [
            'posts' => Post::where('type', 'post')->count(),
            'pages' => Post::where('type', 'page')->count(),
            'comments' => Comment::count(),
            'users' => User::count(),
            'media' => Media::count(),
        ];

        $recentPosts = Post::with('author')->orderByDesc('created_at')->limit(5)->get();

        $recentComments = Comment::with('post')->orderByDesc('created_at')->limit(5)->get();

        $aiModels = $aiService->getAvailableModels();
        $aiDefault = $aiService->defaultModel();

        return view('admin.dashboard', compact('stats', 'recentPosts', 'recentComments', 'aiModels', 'aiDefault'));
    }

    public function askAi(Request $request, AiAgentService $aiService)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:2000',
            'model' => 'nullable|string|in:free,openrouter',
        ]);

        $question = $validated['question'];
        $model = $validated['model'] ?? $aiService->defaultModel();

        return response()->json($aiService->ask($question, '', [
            'model' => $model,
        ]));
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use OpenAI\Laravel\Facades\OpenAI;

class ContentController extends Controller
{
    /**
     * Show the form for creating a new post.
     */
    public function create()
    {
        return view('content.create');
    }

    /**
     * Store a newly created post in storage (calls OpenAI).
     */
    public function store(Request $request)
    {
        $request->validate([
            'keyword' => 'required|string|max:255',
            'tone'    => 'required|string',
            'length'  => 'required|string'
        ]);

        $prompt = "Write a {$request->length} SEO-optimized blog post about '{$request->keyword}' in a {$request->tone} tone. Use markdown formatting.";

        try {
            $result = OpenAI::chat()->create([
                'model' => 'gpt-3.5-turbo',
                'messages' => [
                    ['role' => 'user', 'content' => $prompt],
                ],
            ]);

            $content = $result->choices[0]->message->content;

            $post = Post::create([
                'title' => 'Blog: ' . $request->keyword,
                'content' => $content,
                'user_id' => auth()->id() ?? 1, // Mock user ID for demo
            ]);

            return redirect()->route('content.show', $post->id)->with('success', 'Content generated successfully!');
        } catch (\Exception $e) {
            return back()->withError('Failed to generate content: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified post.
     */
    public function show(Post $post)
    {
        return view('content.show', compact('post'));
    }
}

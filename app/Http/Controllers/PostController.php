<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::with('user')->latest()->paginate(10);

        return view('post.posts', compact('posts'));
    }

    public function create(): View
    {
        $users = User::orderBy('name')->get();

        return view('post.create', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'user_id' => ['bail', 'required', 'exists:users,id'],
            'title' => ['bail', 'required', 'string', 'min:2', 'max:255', 'unique:posts,title'],
            'content' => ['bail', 'required', 'string', 'max:2000'],
        ], [
            'user_id.required' => 'User is required.',
            'title.required' => 'Post title is required.',
            'title.min' => 'Post title must be at least 2 characters.',
            'content.required' => 'Post content is required.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();

        Post::create($validated);

        return redirect()->route('posts.index')->with('success', 'Post created successfully.');
    }

    public function show(string $id): View
    {
        $post = Post::with('user')->findOrFail($id);

        return view('post.show', compact('post'));
    }

    public function edit(string $id): View
    {
        $post = Post::findOrFail($id);
        $users = User::orderBy('name')->get();

        return view('post.edit', compact('post', 'users'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $post = Post::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'user_id' => ['bail', 'required', 'exists:users,id'],
            'title' => ['bail', 'required', 'string', 'min:2', 'max:255', Rule::unique('posts', 'title')->ignore($post->id)],
            'content' => ['bail', 'required', 'string', 'max:2000'],
        ], [
            'user_id.required' => 'User is required.',
            'title.required' => 'Post title is required.',
            'title.min' => 'Post title must be at least 2 characters.',
            'content.required' => 'Post content is required.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();

        $post->update($validated);

        return redirect()->route('posts.show', $post->id)->with('success', 'Post updated successfully.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Post deleted successfully.');
    }
}

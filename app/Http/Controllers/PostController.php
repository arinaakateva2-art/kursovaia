<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with('user')->where('status', 'published');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('tags', function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%");
            });
        }

        $posts = $query->latest()->get();
        return view('posts.index', compact('posts'));
    }

    public function myPosts()
    {
        $posts = Post::with('tags')->where('user_id', Auth::id())->latest()->get();
        return view('posts.my', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|max:5120', 
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imageName = time() . '_' . uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('uploads'), $imageName);
            $imagePath = $imageName;
        }

        $status = $request->input('action') === 'draft' ? 'draft' : 'pending';

        $post = Auth::user()->posts()->create([
            'title' => $request->title,
            'content' => $request->content,
            'image' => $imagePath,
            'status' => $status,
        ]);

        if ($request->has('tags')) {
            $tagIds = [];
            $tags = explode(',', $request->tags);
            foreach ($tags as $tagName) {
                $tagName = trim($tagName);
                if ($tagName != '') {
                    $tag = Tag::firstOrCreate(['name' => $tagName]);
                    $tagIds[] = $tag->id;
                }
            }
            $post->tags()->sync($tagIds);
        }

        $message = $status === 'draft' ? 'Черновик сохранен!' : 'Новость отправлена на модерацию!';
        return redirect()->route('posts.my')->with('success', $message);
    }

    public function edit(Post $post)
    {
        if (Auth::id() !== $post->user_id && !in_array(Auth::user()->role, ['admin', 'manager'])) {
            abort(403);
        }
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        if (Auth::id() !== $post->user_id && !in_array(Auth::user()->role, ['admin', 'manager'])) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|max:5120',
        ]);

        $imagePath = $post->image;
        
        if ($request->hasFile('image')) {
            $imageName = time() . '_' . uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('uploads'), $imageName);
            $imagePath = $imageName;
        }

        $status = $post->status;
        if ($request->input('action') === 'pending') {
            $status = 'pending';
        }

        $post->update([
            'title' => $request->title,
            'content' => $request->content,
            'image' => $imagePath,
            'status' => $status,
        ]);

        if ($request->has('tags')) {
            $tagIds = [];
            $tags = explode(',', $request->tags);
            foreach ($tags as $tagName) {
                $tagName = trim($tagName);
                if ($tagName != '') {
                    $tag = Tag::firstOrCreate(['name' => $tagName]);
                    $tagIds[] = $tag->id;
                }
            }
            $post->tags()->sync($tagIds);
        }

        $message = ($status === 'pending') ? 'Новость отправлена на модерацию!' : 'Новость обновлена!';
        return redirect()->route('posts.my')->with('success', $message);
    }

    public function moderation()
    {
        if (!in_array(Auth::user()->role, ['admin', 'manager'])) {
            abort(403);
        }
        $posts = Post::with('user')->where('status', 'pending')->latest()->get();
        return view('posts.moderation', compact('posts'));
    }

    public function approve(Post $post)
    {
        if (!in_array(Auth::user()->role, ['admin', 'manager'])) {
            abort(403);
        }
        $post->update(['status' => 'published']);
        return back()->with('success', 'Новость опубликована!');
    }

    public function reject(Post $post)
    {
        if (!in_array(Auth::user()->role, ['admin', 'manager'])) {
            abort(403);
        }
        $post->update(['status' => 'rejected']);
        return back()->with('success', 'Новость отклонена.');
    }

    public function destroy(Post $post)
    {
        if (Auth::id() !== $post->user_id && Auth::user()->role !== 'admin') {
            abort(403);
        }
        if ($post->image && file_exists(public_path('uploads/' . $post->image))) {
            unlink(public_path('uploads/' . $post->image));
        }
        $post->delete();
        return back()->with('success', 'Новость удалена!');
    }

    public function show(Post $post)
    {
        if ($post->status !== 'published') {
            if (!auth()->check() || (auth()->id() !== $post->user_id && !in_array(auth()->user()->role, ['admin', 'manager']))) {
                abort(404); 
            }
        }

        return view('posts.show', compact('post'));
    }
}
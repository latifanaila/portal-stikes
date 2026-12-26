<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImages;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    use HandlesImages;

    public function index(Request $request): View
    {
        $type = in_array($request->query('type'), [Post::TYPE_BERITA, Post::TYPE_PENGUMUMAN], true)
            ? (string) $request->query('type')
            : null;

        $posts = Post::query()
            ->with('user')
            ->when($type, fn ($query) => $query->where('type', $type))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(8)
            ->withQueryString();

        return view('admin.posts.index', [
            'posts' => $posts,
            'type' => $type,
        ]);
    }

    public function create(Request $request): View
    {
        $type = in_array($request->query('type'), [Post::TYPE_BERITA, Post::TYPE_PENGUMUMAN], true)
            ? (string) $request->query('type')
            : Post::TYPE_BERITA;

        $post = new Post([
            'type' => $type,
            'author' => $request->user()->name,
            'published_at' => now(),
        ]);

        return view('admin.posts.form', [
            'post' => $post,
        ]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request->file('image'), 'posts');
        } else {
            unset($data['image']);
        }

        $data['user_id'] = $request->user()->id;
        $data['author'] = $data['author'] ?? $request->user()->name;
        $data['published_at'] = $data['published_at'] ?? now();

        $post = Post::query()->create($data);

        return redirect()
            ->route('admin.posts.index', ['type' => $post->type])
            ->with('status', 'Konten berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', [
            'post' => $post,
        ]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $newPath = $this->storeImage($request->file('image'), 'posts');
            $this->deleteImage($post->image);
            $data['image'] = $newPath;
        }

        if (blank($data['author'] ?? null)) {
            $data['author'] = $post->author ?: $request->user()->name;
        }

        $post->update($data);

        return redirect()
            ->route('admin.posts.index', ['type' => $post->type])
            ->with('status', 'Konten berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $type = $post->type;
        $this->deleteImage($post->image);
        $post->delete();

        return redirect()
            ->route('admin.posts.index', ['type' => $type])
            ->with('status', 'Konten berhasil dihapus.');
    }
}

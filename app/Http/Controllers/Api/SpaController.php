<?php

namespace App\Http\Controllers\Api;

use App\Events\{CommentCreated, LikeChanged, PostCreated};
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Models\{Comment, Post, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Storage};

class SpaController extends Controller
{
    private function user(User $u): array
    {
        return [
            'id' => $u->id,
            'name' => $u->name,
            'bio' => $u->bio,
            'avatar_url' => $u->avatar ? asset('storage/'.$u->avatar) : null,
        ];
    }

    private function query()
    {
        return Post::with(['user', 'comments.user'])
            ->withCount('likes')
            ->withExists([
                'likes as liked' => fn ($q) => $q->where('users.id', Auth::id())
            ]);
    }

    private function data(Post $p): array
    {
        return [
            'id' => $p->id,
            'body' => $p->body,
            'created_human' => $p->created_at->locale('es')->diffForHumans(),
            'image_url' => $p->image ? asset('storage/'.$p->image) : null,
            'author' => $this->user($p->user),
            'likes_count' => $p->likes_count,
            'liked_by_me' => (bool) $p->liked,
            'comments_count' => $p->comments->count(),
            'comments' => $p->comments->map(fn ($c) => [
                'id' => $c->id,
                'body' => $c->body,
                'author' => $this->user($c->user),
            ]),
        ];
    }

    private function page($query)
    {
        return $query->latest()->latest('id')
            ->paginate(10)
            ->through(fn ($p) => $this->data($p));
    }

    // Si Reverb no está encendido, la petición no falla.
    private function emit(object $event): void
    {
        rescue(fn () => event($event));
    }

    public function feed()
    {
        return $this->page($this->query());
    }

    public function show(Post $post)
    {
        return $this->data($this->query()->findOrFail($post->id));
    }

    public function store(StorePostRequest $r)
    {
        $post = Post::create([
            'user_id' => Auth::id(),
            'body' => $r->validated()['body'],
            'image' => $r->file('image')?->store('posts', 'public'),
        ]);

        $data = $this->show($post);
        $this->emit(new PostCreated($data));

        return $data;
    }

    public function destroy(Post $post)
    {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return response()->noContent();
    }

    public function like(Post $post)
    {
        $post->likes()->syncWithoutDetaching([Auth::id()]);

        $this->emit(new LikeChanged(
            $post->id,
            $post->likes()->count()
        ));

        return $this->show($post);
    }

    public function unlike(Post $post)
    {
        $post->likes()->detach(Auth::id());

        $this->emit(new LikeChanged(
            $post->id,
            $post->likes()->count()
        ));

        return $this->show($post);
    }

    public function comment(Request $r, Post $post)
    {
        $d = $r->validate([
            'body' => 'required|string|max:300'
        ]);

        $c = $post->comments()->create(
            $d + ['user_id' => Auth::id()]
        );

        $this->emit(new CommentCreated($post->id, [
            'id' => $c->id,
            'body' => $c->body,
            'author' => $this->user(Auth::user()),
        ]));

        return $this->show($post);
    }

    public function uncomment(Comment $comment)
    {
        abort_unless($comment->user_id === Auth::id(), 403);

        $post = $comment->post;
        $comment->delete();

        return $this->show($post);
    }

    public function profile(User $user)
    {
        return [
            'user' => $this->user($user),
            'followers' => $user->followers()->count(),
            'following' => $user->following()->count(),
            'is_following' => Auth::user()->following()
                ->whereKey($user->id)->exists(),
            'posts' => $this->page(
                $this->query()->where('user_id', $user->id)
            ),
        ];
    }

    public function follow(User $user)
    {
        abort_if(
            $user->is(Auth::user()),
            422,
            'No puedes seguirte a ti mismo.'
        );

        Auth::user()->following()->syncWithoutDetaching([$user->id]);

        return $this->profile($user);
    }

    public function unfollow(User $user)
    {
        Auth::user()->following()->detach($user->id);

        return $this->profile($user);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\CommentLike;
use App\Models\ContactMessage;
use App\Models\Item;
use App\Models\Profile;
use App\Support\PortfolioPresenter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(Request $request): View
    {
        $profile = Profile::first() ?? new Profile([
            'name' => 'Nama Kamu',
            'headline' => 'Web Developer',
            'bio' => 'Ubah profil ini lewat halaman admin.',
        ]);

        $items = Item::orderBy('sort')->latest('id')->get()->groupBy('type');
        $comments = Comment::latest('id')->limit(50)->get();

        $sessionToken = $this->sessionToken($request);
        $likedCommentIds = CommentLike::where('session_token', $sessionToken)
            ->pluck('comment_id')
            ->all();

        return view('home', [
            'profile' => $profile,
            'items' => $items,
            'fallbacks' => PortfolioPresenter::showcaseFallbacks($items),
            'comments' => $comments,
            'likedCommentIds' => $likedCommentIds,
        ]);
    }

    public function showProject(Item $item): View
    {
        abort_unless($item->type === 'projects', 404);

        $profile = Profile::first() ?? new Profile(['name' => 'Portfolio']);

        return view('project', [
            'profile' => $profile,
            'project' => $item,
        ]);
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::create($data);

        return back()->with('contact_ok', 'Pesan berhasil dikirim. Terima kasih!');
    }

    public function storeComment(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'comment_name' => ['required', 'string', 'max:50'],
            'comment_message' => ['required', 'string', 'max:500'],
            'avatar' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', (string) config('filesystems.uploads_disk', 'public'));
        }

        Comment::create([
            'name' => $data['comment_name'],
            'message' => $data['comment_message'],
            'avatar' => $avatarPath,
        ]);

        return back()->with('comment_ok', 'Komentar berhasil dikirim!');
    }

    public function toggleCommentLike(Request $request, Comment $comment): JsonResponse
    {
        $sessionToken = $this->sessionToken($request);

        $liked = DB::transaction(function () use ($comment, $sessionToken): bool {
            $existing = CommentLike::where('comment_id', $comment->id)
                ->where('session_token', $sessionToken)
                ->first();

            if ($existing) {
                $existing->delete();
                $comment->decrement('likes_count');

                return false;
            }

            CommentLike::create([
                'comment_id' => $comment->id,
                'session_token' => $sessionToken,
            ]);
            $comment->increment('likes_count');

            return true;
        });

        $comment->refresh();
        if ($comment->likes_count < 0) {
            $comment->update(['likes_count' => 0]);
        }

        return response()->json([
            'liked' => $liked,
            'likes_count' => max(0, $comment->likes_count),
        ]);
    }

    private function sessionToken(Request $request): string
    {
        $token = $request->session()->get('comment_session_token');
        if (! is_string($token) || $token === '') {
            $token = bin2hex(random_bytes(16));
            $request->session()->put('comment_session_token', $token);
        }

        return $token;
    }
}

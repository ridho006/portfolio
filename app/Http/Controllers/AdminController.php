<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\Item;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'counts' => Item::selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type'),
            'unreadMessagesCount' => ContactMessage::where('is_read', false)->count(),
            'messagesCount' => ContactMessage::count(),
            'commentsCount' => Comment::count(),
        ]);
    }

    public function index(string $type): View
    {
        return view('admin.index', [
            'type' => $type,
            'items' => Item::where('type', $type)->orderBy('sort')->latest('id')->get(),
        ]);
    }

    public function create(string $type): View
    {
        return view('admin.form', ['type' => $type, 'item' => new Item]);
    }

    public function edit(string $type, Item $item): View
    {
        abort_unless($item->type === $type, 404);

        return view('admin.form', compact('type', 'item'));
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        return $this->save($request, $type, new Item(['type' => $type]));
    }

    public function update(Request $request, string $type, Item $item): RedirectResponse
    {
        abort_unless($item->type === $type, 404);

        return $this->save($request, $type, $item);
    }

    public function destroy(string $type, Item $item): RedirectResponse
    {
        abort_unless($item->type === $type, 404);
        if ($item->file) {
            Storage::disk($this->uploadsDisk())->delete($item->file);
        }
        $item->delete();

        return back()->with('ok', 'Data dihapus.');
    }

    public function profile(): View
    {
        return view('admin.profile', ['profile' => Profile::firstOrFail()]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'brand_name' => ['nullable', 'string', 'max:60'],
            'headline' => ['nullable', 'string', 'max:150'],
            'bio' => ['nullable', 'string', 'max:500'],
            'about' => ['nullable', 'string', 'max:3000'],
            'location' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'github' => ['nullable', 'url:http,https', 'max:255'],
            'linkedin' => ['nullable', 'url:http,https', 'max:255'],
            'instagram' => ['nullable', 'url:http,https', 'max:255'],
            'tiktok' => ['nullable', 'url:http,https', 'max:255'],
            'spotify_url' => ['nullable', 'url:http,https', 'max:255'],
            'photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $profile = Profile::firstOrFail();
        $profile->update($this->upload($request, $data, 'photo', $profile->photo));

        return back()->with('ok', 'Profil disimpan.');
    }

    public function messages(): View
    {
        $messages = ContactMessage::latest('id')->get();
        ContactMessage::where('is_read', false)->update(['is_read' => true]);

        return view('admin.messages', compact('messages'));
    }

    public function destroyMessage(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return back()->with('ok', 'Pesan dihapus.');
    }

    public function comments(): View
    {
        $comments = Comment::latest('id')->get();

        return view('admin.comments', compact('comments'));
    }

    public function toggleCommentAdminLike(Comment $comment): RedirectResponse
    {
        $comment->update(['admin_liked' => ! $comment->admin_liked]);

        return back()->with('ok', 'Status suka admin diperbarui.');
    }

    public function destroyComment(Comment $comment): RedirectResponse
    {
        if ($comment->avatar) {
            Storage::disk($this->uploadsDisk())->delete($comment->avatar);
        }
        $comment->delete();

        return back()->with('ok', 'Komentar dihapus.');
    }

    private function save(Request $request, string $type, Item $item): RedirectResponse
    {
        $config = config("portfolio.types.{$type}");
        $rules = [
            'title' => ['required', 'string', 'max:150'],
            'subtitle' => ['nullable', 'string', 'max:150'],
            'period' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:2000'],
            'link' => ['nullable', 'url:http,https', 'max:255'],
            'file' => ['nullable', 'file', 'mimes:'.($config['mimes'] ?? 'jpg'), 'max:2048'],
        ];
        $data = $request->validate(
            array_intersect_key($rules, $config['fields']) + ['sort' => ['nullable', 'integer', 'min:0', 'max:9999']]
        );
        $data['sort'] ??= 0;

        $item->fill($this->upload($request, $data, 'file', $item->file))->save();

        return redirect()->route('items.index', $type)->with('ok', 'Data disimpan.');
    }

    /**
     * Store uploaded file and remove old file if replaced.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    private function upload(Request $request, array $data, string $key, ?string $old): array
    {
        $valid = isset($data[$key]);
        unset($data[$key]);
        if ($valid) {
            $disk = $this->uploadsDisk();

            try {
                $stored = $request->file($key)->store('uploads', $disk);
            } catch (Throwable $e) {
                report($e);
                $details = collect([$e->getMessage(), $e->getPrevious()?->getMessage(), $e->getPrevious()?->getPrevious()?->getMessage()])
                    ->filter()
                    ->unique()
                    ->implode(' | ');

                throw ValidationException::withMessages([
                    $key => 'Gagal mengunggah file ke storage ('.$disk.'): '.$details,
                ]);
            }

            if ($stored === false) {
                throw ValidationException::withMessages([
                    $key => 'Gagal menyimpan file ke storage ('.$disk.'). Periksa konfigurasi environment storage.',
                ]);
            }

            $data[$key] = $stored;

            if ($old) {
                try {
                    Storage::disk($disk)->delete($old);
                } catch (Throwable $e) {
                    report($e);
                }
            }
        }

        return $data;
    }

    private function uploadsDisk(): string
    {
        return (string) config('filesystems.uploads_disk', 'public');
    }
}

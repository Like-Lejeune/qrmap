<?php
// app/Http/Controllers/Admin/PostController.php
//
// Gestion du blog — réservée aux super administrateurs (users.role = super_admin).
//   /admin/blog                 liste
//   /admin/blog/create, /{post}/edit
//   POST /admin/blog/preview    aperçu Markdown → HTML
//   POST /admin/blog/upload     envoi d'une image (couverture ou dans le texte)

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $posts = Post::query()
            ->when($request->query('q'), fn ($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->orderByRaw("CASE WHEN status = 'draft' THEN 0 ELSE 1 END")
            ->orderByDesc('published_at')->orderByDesc('updated_at')
            ->paginate(20)->withQueryString();

        return view('admin.blog.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.blog.form', ['post' => new Post(['author' => auth()->user()->name ?? 'Équipe QRMap', 'status' => 'draft']), 'candidates' => $this->candidates()]);
    }

    public function store(Request $request)
    {
        $post = new Post();
        $this->fill($post, $request);
        $post->save();
        $this->link($post, $request);

        return redirect()->route('admin.blog.edit', $post)->with('success', $this->message($post));
    }

    public function edit(Post $post)
    {
        return view('admin.blog.form', ['post' => $post, 'candidates' => $this->candidates($post)]);
    }

    public function update(Request $request, Post $post)
    {
        $this->fill($post, $request);
        $post->save();
        $this->link($post, $request);

        return redirect()->route('admin.blog.edit', $post)->with('success', $this->message($post));
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('admin.blog.index')->with('success', 'Article supprimé.');
    }

    public function preview(Request $request)
    {
        $html = Str::markdown((string) $request->input('body', ''), ['html_input' => 'strip', 'allow_unsafe_links' => false]);
        return response()->json(['html' => $html]);
    }

    public function upload(Request $request)
    {
        $request->validate(['image' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:4096'], [
            'image.max'   => 'Image trop lourde (4 Mo maximum).',
            'image.image' => 'Ce fichier n\'est pas une image.',
        ]);

        $file = $request->file('image');
        $sub  = 'uploads/blog/' . now()->format('Y/m');
        $dir  = rtrim(config('qrmap.public_dir'), '/') . '/' . $sub;
        File::ensureDirectoryExists($dir, 0755);

        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'image';
        $name = Str::limit($name, 60, '') . '-' . Str::random(6) . '.' . strtolower($file->getClientOriginalExtension());
        $file->move($dir, $name);

        return response()->json(['url' => '/' . $sub . '/' . $name]);
    }

    /** Articles que l'on peut désigner comme traduction. */
    private function candidates(?Post $post = null)
    {
        return Post::when($post, fn ($q) => $q->where('id', '!=', $post->id))->orderByDesc('published_at')->get(['id', 'title', 'locale', 'translation_key']);
    }

    private function link(Post $post, Request $request): void
    {
        if (!$request->has('translation')) return;
        $id = (string) $request->input('translation');
        $post->linkTranslation($id === '' ? null : Post::findByPublicId($id));
    }

    private function fill(Post $post, Request $request): void
    {
        $data = $request->validate([
            'title'            => 'required|string|max:200',
            'locale'           => 'required|in:fr,en',
            'slug'             => 'nullable|string|max:200|regex:/^[a-z0-9-]*$/',
            'excerpt'          => 'nullable|string|max:400',
            'body'             => 'nullable|string',
            'cover'            => 'nullable|string|max:255',
            'author'           => 'nullable|string|max:120',
            'meta_description' => 'nullable|string|max:300',
            'action'           => 'required|in:draft,publish',
            'published_at'     => 'nullable|date',
        ], [
            'title.required' => 'Le titre est obligatoire.',
            'slug.regex'     => 'L\'adresse ne doit contenir que des minuscules, des chiffres et des tirets.',
        ]);

        $post->title            = $data['title'];
        $post->locale           = $data['locale'];
        $post->slug             = Post::uniqueSlug($data['slug'] ?: $data['title'], $post->id);
        $post->excerpt          = $data['excerpt'] ?? null;
        $post->body             = $data['body'] ?? '';
        $post->cover            = $data['cover'] ?? null;
        $post->author           = ($data['author'] ?? null) ?: ($data['locale'] === 'en' ? 'QRMap team' : 'Équipe QRMap');
        $post->meta_description = $data['meta_description'] ?? null;

        if ($data['action'] === 'publish') {
            $post->status = 'published';
            $post->published_at = !empty($data['published_at'])
                ? Carbon::parse($data['published_at'], config('qrmap.timezone'))->utc()
                : ($post->published_at ?? now());
        } else {
            $post->status = 'draft';
            $post->published_at = !empty($data['published_at']) ? Carbon::parse($data['published_at'], config('qrmap.timezone'))->utc() : null;
        }
    }

    private function message(Post $post): string
    {
        return match ($post->state) {
            'Publié'    => 'Article publié.',
            'Programmé' => 'Article programmé pour le ' . $post->published_at->copy()->setTimezone(config('qrmap.timezone'))->locale('fr')->translatedFormat('j F Y à H:i') . '.',
            default     => 'Brouillon enregistré.',
        };
    }
}

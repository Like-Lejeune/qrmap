<?php
// app/Models/Post.php — article du blog
namespace App\Models;

use App\Traits\HasPublicId;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasPublicId;

    protected $fillable = [
        'title', 'slug', 'locale', 'excerpt', 'body', 'cover', 'author',
        'status', 'published_at', 'meta_description',
    ];

    protected $casts = ['published_at' => 'datetime'];

    /** Articles visibles : publiés et dont la date est passée. */
    public function scopePublished(Builder $q): Builder
    {
        return $q->where('status', 'published')->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    /** Articles d'une langue ('fr' ou 'en'). */
    public function scopeLocale(Builder $q, string $locale): Builder
    {
        return $q->where('locale', $locale === 'en' ? 'en' : 'fr');
    }

    /** Adresse publique de l'article (/blog/… ou /en/blog/…). */
    public function getUrlAttribute(): string
    {
        return route(($this->locale === 'en' ? 'en.' : '') . 'blog.show', $this->slug);
    }

    public function getIsLiveAttribute(): bool
    {
        return $this->status === 'published' && $this->published_at && $this->published_at->lte(now());
    }

    /** Libellé d'état pour l'administration. */
    public function getStateAttribute(): string
    {
        if ($this->status !== 'published') return 'Brouillon';
        return $this->is_live ? 'Publié' : 'Programmé';
    }

    public function getHtmlAttribute(): string
    {
        return Str::markdown((string) $this->body, ['html_input' => 'strip', 'allow_unsafe_links' => false]);
    }

    public function getReadingMinutesAttribute(): int
    {
        return max(1, (int) round(count(preg_split('/\s+/u', strip_tags((string) $this->body))) / 200));
    }

    public function getSummaryAttribute(): string
    {
        return $this->excerpt ?: Str::limit(trim(strip_tags($this->html)), 180);
    }

    /** Slug unique à partir d'un titre. */
    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'article';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }
}

<?php

namespace App\Models;

use App\Services\HtmlSanitizer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use LogicException;

class Page extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'key',
        'status',
        'title_ar',
        'title_en',
        'slug_ar',
        'slug_en',
        'excerpt_ar',
        'excerpt_en',
        'content_ar',
        'content_en',
        'seo_title_ar',
        'seo_title_en',
        'seo_description_ar',
        'seo_description_en',
        'template',
        'show_in_navigation',
        'sort_order',
        'published_at',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'is_system' => 'boolean',
            'show_in_navigation' => 'boolean',
            'sort_order' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Page $page): void {
            if (! in_array($page->status, ['draft', 'published'], true)) {
                throw ValidationException::withMessages(['status' => __('pages.errors.invalid_status')]);
            }

            $page->template = trim((string) ($page->template ?: 'default'));

            if (! in_array($page->template, ['default', 'wide'], true)) {
                throw ValidationException::withMessages(['template' => __('pages.errors.invalid_template')]);
            }

            foreach (['slug_ar', 'slug_en'] as $field) {
                $slug = trim((string) $page->{$field});

                if ($slug === '' || preg_match('/^[\pL\pN]+(?:[-_][\pL\pN]+)*$/u', $slug) !== 1) {
                    throw ValidationException::withMessages([$field => __('pages.errors.invalid_slug')]);
                }

                $page->{$field} = Str::lower($slug);
            }

            if ($page->status === 'published' && ! $page->published_at) {
                $page->published_at = now();
            }

            $sanitizer = app(HtmlSanitizer::class);
            $page->content_ar = $sanitizer->sanitize($page->content_ar);
            $page->content_en = $sanitizer->sanitize($page->content_en);
        });

        static::deleting(function (Page $page): void {
            if ($page->is_system) {
                throw new LogicException(__('pages.errors.system_page_delete'));
            }
        });
    }

    public function getLocalizedTitle(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en'
            ? ($this->title_en ?: $this->title_ar)
            : ($this->title_ar ?: $this->title_en);
    }

    public function getLocalizedSlug(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en'
            ? ($this->slug_en ?: $this->slug_ar)
            : ($this->slug_ar ?: $this->slug_en);
    }

    public function getLocalizedExcerpt(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en'
            ? ($this->excerpt_en ?: $this->excerpt_ar)
            : ($this->excerpt_ar ?: $this->excerpt_en);
    }

    public function getLocalizedContent(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en'
            ? ($this->content_en ?: $this->content_ar)
            : ($this->content_ar ?: $this->content_en);
    }

    public function getLocalizedSeoTitle(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en'
            ? ($this->seo_title_en ?: $this->seo_title_ar)
            : ($this->seo_title_ar ?: $this->seo_title_en);
    }

    public function getLocalizedSeoDescription(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en'
            ? ($this->seo_description_en ?: $this->seo_description_ar)
            : ($this->seo_description_ar ?: $this->seo_description_en);
    }

    public function isPublished(): bool
    {
        return $this->status === 'published'
            && ($this->published_at === null || $this->published_at->isPast());
    }

    public function scopePublished($query)
    {
        return $query
            ->where('status', 'published')
            ->where(function ($query): void {
                $query->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}

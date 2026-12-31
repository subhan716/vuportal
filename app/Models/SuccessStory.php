<?php

namespace App\Models;

use App\Services\TextLines;
use App\Services\TextRepair;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * A graduate shown on the homepage. One with an article also has a page of their own.
 */
class SuccessStory extends Model
{
    use SoftDeletes;

    /** Where a graduate without an article can lead. */
    public const array LINKS = [
        '' => 'Nowhere, show the photo only',
        '/campus-life/gold-medalists' => 'The gold medalists page',
        '/campus-life/position-holders' => 'The position holders page',
    ];

    protected $fillable = ['name', 'slug', 'subtitle', 'image_path', 'image_focus', 'photo_path', 'photo_focus', 'feature_focus', 'target_url', 'content', 'sort_order', 'is_active', 'is_featured'];

    protected $casts = ['is_active' => 'boolean', 'is_featured' => 'boolean'];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function scopeWithArticle(Builder $query): Builder
    {
        return $query->whereNotNull('content')->where('content', '!=', '');
    }

    public function hasArticle(): bool
    {
        return filled($this->content);
    }

    /**
     * How the homepage shows this graduate, in words for the admin panel.
     */
    public function kind(): string
    {
        return ! $this->hasArticle() ? 'Photo only' : ($this->is_featured ? 'Featured story' : 'Full story');
    }

    /**
     * Address of the graduate's own story, or of the page chosen for a graduate without one.
     */
    public function link(): ?string
    {
        return $this->hasArticle() ? route('success-stories.show', $this->slug, false) : ($this->target_url ?: null);
    }

    /**
     * The large photo, used on the story page and when the story is featured.
     */
    public function largePhoto(): string
    {
        return $this->photo_path ?: $this->image_path;
    }

    /**
     * @return list<string>
     */
    public function paragraphs(): array
    {
        return TextLines::items($this->content);
    }

    public function excerpt(): string
    {
        return TextRepair::excerpt($this->paragraphs()[0] ?? '', 240);
    }
}

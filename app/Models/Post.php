<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')->where('published_at', '<=', now());
    }

    /** The shape the React blog pages read. */
    public function toSiteJson(bool $withBody): array
    {
        $out = [
            'slug' => $this->slug,
            'title' => $this->title,
            'description' => $this->description,
            'tags' => array_values(array_filter(array_map('trim', explode(',', (string) $this->tags)))),
            'cover' => $this->cover_image,
            'readMinutes' => (int) $this->read_minutes,
            'date' => substr((string) $this->getRawOriginal('published_at'), 0, 10),
            'updated' => substr((string) $this->getRawOriginal('updated_at'), 0, 10),
        ];
        if ($withBody) {
            $out['html'] = $this->body_html;
        }

        return $out;
    }
}

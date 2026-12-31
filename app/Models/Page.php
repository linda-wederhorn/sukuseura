<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    public const HOME = '/';

    /** First path segments that belong to the application itself. */
    public const RESERVED = ['admin', 'media', 'livewire', 'up', 'jasenet'];

    protected $guarded = ['id'];

    protected $attributes = ['lang' => 'fi', 'template' => 'page', 'published' => true, 'sort' => 0];

    protected function casts(): array
    {
        return ['published' => 'boolean', 'home_card' => 'boolean', 'footer_link' => 'boolean'];
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('published', true);
    }

    public function isHome(): bool
    {
        return $this->path === self::HOME;
    }

    public function url(): string
    {
        return $this->isHome() ? url('/') : url($this->path);
    }

    public function href(): string
    {
        return $this->isHome() ? '/' : '/'.$this->path;
    }

    /** Body HTML as it is safe to show to visitors. */
    public function safeBody(): string
    {
        return (string) str($this->body ?? '')->sanitizeHtml();
    }
}

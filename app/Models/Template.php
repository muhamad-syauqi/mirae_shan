<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Template extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['default_config' => 'array', 'is_active' => 'boolean', 'is_premium' => 'boolean'];
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class);
    }

    public function getCategoryLabelAttribute(): string
    {
        return config('mirae.categories')[$this->category] ?? ucfirst($this->category);
    }

    public function getSectionCountAttribute(): int
    {
        $sections = $this->default_config['sections'] ?? [];

        return count(array_filter($sections, fn ($s) => $s['enabled'] ?? true));
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->thumbnail ? Storage::disk('public')->url($this->thumbnail) : null;
    }

    public function getPaletteAttribute(): string
    {
        return $this->default_config['theme']['color'] ?? '#A98538';
    }
}

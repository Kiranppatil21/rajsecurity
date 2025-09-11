<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'meta_description',
        'meta_keywords',
        'is_active',
        'sort_order',
        'show_in_header',
        'show_in_footer_links',
        'show_in_footer_services',
        'footer_order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Generate slug automatically
    public function setTitleAttribute($value)
    {
        $this->attributes['title'] = $value;
        $this->attributes['slug'] = \Str::slug($value);
    }

    // Scope for active pages
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scope for ordered pages
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}

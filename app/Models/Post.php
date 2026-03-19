<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Laravel\Scout\Searchable;

class Post extends Model
{
    use Searchable, SoftDeletes;
    //
    protected $fillable = ['title', 'content', 'slug', 'category_id', 'view_count'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
        });
    }

    public function incrementView()
    {
        $ip = request()->ip();
        $sessionId = session()->getID();
        $cacheKey = "post-{$this->id}-{$ip}-{$sessionId}";

        if (! Cache::has($cacheKey)) {
            $this->increment('view_count');
            Cache::put($cacheKey, true, now()->addHours(24));
        }
    }

}

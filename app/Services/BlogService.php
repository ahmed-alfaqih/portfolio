<?php

namespace App\Services;

use App\Models\BlogPost;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class BlogService
{
    public function getPublishedPosts(?string $search = null, ?string $category = null): Collection
    {
        $query = BlogPost::orderBy('published_at', 'desc');

        if ($category && $category !== 'All') {
            $query->where('category', $category);
        }

        if ($search) {
            $q = strtolower($search);
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('summary', 'like', "%{$q}%")
                    ->orWhere('content', 'like', "%{$q}%");
            });
        }

        return $query->get();
    }

    public function createPost(array $data): BlogPost
    {
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }
        if (empty($data['published_at'])) {
            $data['published_at'] = now();
        }
        return BlogPost::create($data);
    }

    public function deletePost(BlogPost $post): bool
    {
        return $post->delete();
    }
}

<?php

namespace App\Services\Post;

use App\Models\Post;
use Illuminate\Support\Facades\DB;

class Service
{
    public function store(array $data): Post
    {
        $tagIds = $data['tag_ids'];
        unset($data['tag_ids']);

        if (isset($data['preview_image'])) {
            $data['preview_image'] = $data['preview_image']->store('posts', 'public');
        }

        return DB::transaction(function () use ($data, $tagIds) {
            $post = Post::firstOrCreate($data);
            $post->tags()->attach($tagIds);

            return $post;
        });
    }

    public function update(Post $post, array $data): Post
    {
        $tagIds = $data['tag_ids'];
        unset($data['tag_ids']);

        if (isset($data['preview_image'])) {
            $data['preview_image'] = $data['preview_image']->store('posts', 'public');
        }

        DB::transaction(function () use ($post, $data, $tagIds) {
            $post->update($data);
            $post->tags()->sync($tagIds);
        });

        return $post;
    }
}

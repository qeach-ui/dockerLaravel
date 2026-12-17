<?php

namespace App\Http\Controllers\Admin\Post;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Post\UpdateRequest;
use App\Models\Post;
use Illuminate\Support\Facades\DB;

class UpdateController extends Controller
{
    public function __invoke(UpdateRequest $request, Post $post)
    {
        $data = $request->validated();
        $tagIds = $data['tag_ids'];
        unset($data['tag_ids']);

        if ($request->hasFile('preview_image')) {
            $data['preview_image'] = $request->file('preview_image')->store('posts', 'public');
        }

        DB::transaction(function () use ($post, $data, $tagIds) {
            $post->update($data);
            $post->tags()->sync($tagIds);
        });

        return redirect()->route('admin.post.show', $post->id);
    }
}

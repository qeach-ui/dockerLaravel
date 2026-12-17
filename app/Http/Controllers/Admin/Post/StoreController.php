<?php

namespace App\Http\Controllers\Admin\Post;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Post\StoreRequest;
use App\Models\Post;
use Illuminate\Support\Facades\DB;

class StoreController extends Controller
{
    public function __invoke(StoreRequest $request)
    {
        $data = $request->validated();
        $tagIds = $data['tag_ids'];
        unset($data['tag_ids']);

        if ($request->hasFile('preview_image')) {
            $data['preview_image'] = $request->file('preview_image')->store('posts', 'public');
        }

        DB::transaction(function () use ($data, $tagIds) {
            $post = Post::firstOrCreate($data);
            $post->tags()->attach($tagIds);
        });

        return redirect()->route('admin.post.index');
    }
}

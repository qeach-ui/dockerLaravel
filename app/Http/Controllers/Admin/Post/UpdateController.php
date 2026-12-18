<?php

namespace App\Http\Controllers\Admin\Post;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Post\UpdateRequest;
use App\Models\Post;
use App\Services\Post\Service;

class UpdateController extends Controller
{
    public function __invoke(UpdateRequest $request, Post $post, Service $service)
    {
        $service->update($post, $request->validated());

        return redirect()->route('admin.post.show', $post->id);
    }
}

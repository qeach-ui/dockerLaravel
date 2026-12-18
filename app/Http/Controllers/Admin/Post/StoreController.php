<?php

namespace App\Http\Controllers\Admin\Post;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Post\StoreRequest;
use App\Services\Post\Service;

class StoreController extends Controller
{
    public function __invoke(StoreRequest $request, Service $service)
    {
        $service->store($request->validated());

        return redirect()->route('admin.post.index');
    }
}

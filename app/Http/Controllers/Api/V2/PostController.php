<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Models\post;
use Illuminate\Http\Request;

use App\Http\Resources\V2\PostResource;
use App\Http\Resources\V2\PostCollection;

class PostController extends Controller
{
    public function index()
    {
        return new PostCollection(post::latest()->paginate());
    }
    public function show(post $post)
    {
        return new PostResource($post);
    }
}

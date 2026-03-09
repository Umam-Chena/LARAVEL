<?php

namespace App\Http\Controllers\Api;

// import Model "Post"
use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
// import Resource "PostResource"
use App\Models\Post;

class PostController extends Controller
{
    /**
     * index
     *
     * @return void
     */
    public function index()
    {
        // get all posts
        $posts = Post::latest()->paginate(5);

        // return collection of posts as a resource
        return new PostResource(true, 'List Data Posts', $posts);
    }
}

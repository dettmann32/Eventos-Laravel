<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Http\Requests\PostRequest;

class PostsController extends Controller
{

    public function index()
    {
        $posts = Post::paginate(2);
        return response()->json([
            'status' => 'success',  
            'posts' => $posts,
        ], 200);
    }

    public function show($id)
    {
        $post = Post::find($id);
        if (!$post) {
            return response()->json([
                'status' => 'error',
                'message' => 'Post not found',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'post' => $post,
        ], 200);
    }

    public function store(PostRequest $request)
    {
       
        try{
            $post = Post::create(
                [
                    'title' => $request->input('title'),
                    'body' => $request->input('body'),
                    'user_id' => auth()->id(),
                ]);

            return response()->json([
                'status' => 'success',
                'post' => $post,
            ], 201);
            
        }catch(\Exception $e){
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create post',
            ], 500);
            
        }
    }

    public function showOwnPosts()
    {
        $userId = auth()->id();
        $posts = Post::where('user_id', $userId)->paginate(2);

        return response()->json([
            'status' => 'success',
            'posts' => $posts,
        ], 200);
    }

    public function userUpdateOwnPosts(PostRequest $request, $id)
    {
        $userId = auth()->id();
        $post = Post::where('id', $id)->where('user_id', $userId)->first();

        if (!$post) {
            return response()->json([
                'status' => 'error',
                'message' => 'Post not found or you do not have permission to update this post',
            ], 403);
        }

        $post->update([
            'title' => $request->input('title', $post->title),
            'body' => $request->input('body', $post->body),
        ]);

        return response()->json([
            'status' => 'success',
            'post' => $post,
        ], 200);
    }

    public function userDestroyOwnPosts($id)
    {
        $userId = auth()->id();
        $post = Post::where('id', $id)->where('user_id', $userId)->first();

        if (!$post) {
            return response()->json([
                'status' => 'error',
                'message' => 'Post not found or you do not have permission to delete this post',
            ], 403);
        }

        $post->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Post deleted successfully',
        ], 200);
    }

}
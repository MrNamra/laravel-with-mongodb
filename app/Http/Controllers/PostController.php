<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index()
    {
        try {
            $posts = Post::with('user')->where('user_id', Auth::id())->get();
            return response()->json([
                'data'=>$posts
            ]);
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'status' => 'required|in:0,1'
        ]);
        try {
            $data = [
                'title' => $request->title,
                'description' => $request->description,
                'status' => $request->status,
                'user_id' => Auth::id()
            ];
            $post = Post::create($data);
    
            return response()->json(['data' => $post]);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }
    public function show(Post $post)
    {
        return response()->json(['data' => $post]);
    }
    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'status' => 'required|in:0,1'
        ]);
        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status
        ];

        $post->where('user_id', Auth::id())->update($data);

        return response()->json(['data'=>$post]);
    }
    public function destroy(Post $post)
    {
        $post = $post->where('user_id', Auth::id())->delete();

        return response()->json(['message'=>'delete success']);
    }
}

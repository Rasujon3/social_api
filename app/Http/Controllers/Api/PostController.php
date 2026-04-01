<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PostController extends Controller
{
    public function index(Request $req)
    {
        try {
            $user = $req->user();

            return Post::with(['user','comments.replies','likes'])
                ->where(function($q) use ($user) {
                    $q->where('privacy','public')
                        ->orWhere('user_id',$user->id);
                })
                ->latest()
                ->get();
        } catch (Exception $e) {
            // Log the error
            Log::error('Error in storing User: ', [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'status' => false,
                'statusCode' => 500,
                'message' => 'Something went wrong!!!',
                'data' => []
            ], 500);
        }
    }

    public function store(Request $req)
    {
        try {
            $path = null;

            if ($req->hasFile('image')) {
                $path = storeFile($req->file('image'), 'post', 'post_');
            }

            return Post::create([
                'user_id'=>auth()->id(),
                'content'=>$req->content,
                'image'=>$path,
                'privacy'=>$req->privacy ?? 'public'
            ]);
        } catch (Exception $e) {
            // Log the error
            Log::error('Error in storing Post: ', [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'status' => false,
                'statusCode' => 500,
                'message' => 'Something went wrong!!!',
                'data' => []
            ], 500);
        }
    }
}

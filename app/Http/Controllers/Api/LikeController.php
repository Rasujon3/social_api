<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Reply;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LikeController extends Controller
{
    public function toggle(Request $req)
    {
        $req->validate([
            'id'=>'required',
            'type'=>'required' // post/comment/reply
        ]);

        try {
            $model = match($req->type) {
                'post' => Post::class,
                'comment' => Comment::class,
                'reply' => Reply::class,
            };

            $item = $model::findOrFail($req->id);

            $like = $item->likes()->where('user_id',auth()->id())->first();

            if ($like) {
                $like->delete();
                return ['status'=>'unliked'];
            }

            $item->likes()->create([
                'user_id'=>auth()->id()
            ]);

            return ['status'=>'liked'];
        } catch (Exception $e) {
            // Log the error
            Log::error('Error in storing Like: ', [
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

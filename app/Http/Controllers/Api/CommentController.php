<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CommentController extends Controller
{
    public function store(Request $req)
    {
        $req->validate([
            'post_id'=>'required|exists:posts,id',
            'content'=>'required'
        ]);

        try {
            DB::beginTransaction();

            $data = Comment::create([
                'user_id' => auth()->id(),
                'post_id'=>$req->post_id,
                'content'=>$req->content
            ]);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Commend added successfully.',
                'data' => $data
            ], 201);
        } catch (Exception $e) {
            DB::rollback();

            // Log the error
            Log::error('Error in storing Comment: ', [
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

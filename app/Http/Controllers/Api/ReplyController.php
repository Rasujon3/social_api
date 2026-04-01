<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reply;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReplyController extends Controller
{
    public function store(Request $req)
    {
        $req->validate([
            'comment_id'=>'required|exists:comments,id',
            'content'=>'required'
        ]);
        try {

            $data = Reply::create([
                'user_id'=>auth()->id(),
                'comment_id'=>$req->comment_id,
                'content'=>$req->content
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Reply added successfully.',
                'data' => $data
            ], 201);
        } catch (Exception $e) {

            // Log the error
            Log::error('Error in storing Reply: ', [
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

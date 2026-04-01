<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function register(Request $req)
    {
        $data = $req->validate([
            'first_name'=>'required',
            'last_name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:6'
        ]);

        try {
            $data['password'] = bcrypt($data['password']);

            DB::beginTransaction();
            $user = User::create($data);

            $token = $user->createToken('token')->plainTextToken;

            DB::commit();

            return response()->json(compact('user','token'));
        } catch (Exception $e) {
            DB::rollback();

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

    public function login(Request $req)
    {
        try {
            if (!Auth::attempt($req->only('email','password'))) {
                return response()->json(['message'=>'Invalid'], 401);
            }

            $user = Auth::user();
            $token = $user->createToken('token')->plainTextToken;

            return response()->json(compact('user','token'));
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

    public function user(Request $req)
    {
        try {
            return $req->user();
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
}

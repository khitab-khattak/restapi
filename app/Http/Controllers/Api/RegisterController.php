<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class RegisterController extends Controller
{


    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:5',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = new User();
        $user->name     = $request->name;
        $user->email    = $request->email;
        $user->password = bcrypt($request->password); // ✅ Password hashing
        $user->save();

        return response()->json(['message' => 'User registered successfully'], 201);
    }
    public function show()
    {
        $user = User::all();
        return response([
            'message' => 'success',
            'user' => $user,
        ]);
    }

    public function edit(Request $request, $id)
    {
        $user = User::find($id);
        $user->name = $request->name;
        $user->email    = $request->email;
        $user->password = bcrypt($request->password); // ✅ Password hashing
        $user->save();
        return response()->json([
            'message' => 'User updated successfully',
            'post' => $user
        ]);
    }
    public function destroy($id){
        $user = User::find($id);
        $user->delete();
        return response()->json([
            'message' => 'User Deleted successfully',
            'user' => $user
        ]);
    }
}

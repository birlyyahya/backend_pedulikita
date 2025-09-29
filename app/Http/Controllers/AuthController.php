<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Http\Requests\AuthRegisterRequest;

class AuthController extends Controller
{


    public function index()
    {
        try {
            $users = \App\Models\User::all();
            return response()->json([
                'message' => 'Users retrieved successfully',
                'data' => UserResource::collection($users),
                'error' => null
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve users',
                'data' => null,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(User $user)
    {
        Gate::authorize('view', $user);

        return response()->json([
            'message' => 'User retrieved successfully',
            'data' => new UserResource($user),
            'error' => null
        ], 200);
    }

    public function update(Request $request, User $user)
    {
        Gate::authorize('update', $user);

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'sometimes|required|string|min:8|confirmed',
        ]);

        DB::beginTransaction();
        try {
            if ($request->has('name')) {
                $user->name = $request->name;
            }
            if ($request->has('email')) {
                $user->email = $request->email;
            }
            if ($request->has('password')) {
                $user->password = bcrypt($request->password);
            }
            $user->save();
            DB::commit();
            return response()->json([
                'message' => 'User updated successfully',
                'data' => new UserResource($user),
                'error' => null
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to update user',
                'data' => null,
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function delete(User $user){
        Gate::authorize('delete', $user);

        DB::beginTransaction();
        try {
            $user->delete();
            DB::commit();
            return response()->json([
                'message' => 'User deleted successfully',
                'data' => null,
                'error' => null
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to delete user',
                'data' => null,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|string|email',
                'password' => 'required|string',
            ]);

            $credentials = $request->only('email', 'password');
            if (Auth::attempt($credentials)) {
                $user = Auth::user();
                $token = $user->createToken('auth_token')->plainTextToken;
                $token = $user->createToken('auth_token')->plainTextToken;

                return response()->json([
                    'message' => 'Login successful',
                    'data' => [
                        'user' => new UserResource($user),
                        'access_token' => $token,
                        'token_type' => 'Bearer',
                    ],
                    'error' => null
                ], 200);
            }

            return response()->json([
                'message' => 'Invalid credentials',
                'data' => null,
                'error' => null
            ], 401);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Login failed',
                'data' => null,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function register(AuthRegisterRequest $request)
    {
        $data = $request->validated();

        DB::beginTransaction();
        try {
            $data['password'] = bcrypt($data['password']);
            $user = \App\Models\User::create($data);
            $token = $user->createToken('auth_token')->plainTextToken;
            DB::commit();
            return response()->json([
                'message' => 'Registration successful',
                'data' => [
                    'user' => new UserResource($user),
                    'access_token' => $token,
                    'token_type' => 'Bearer',
                ],
                'error' => null
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Registration failed',
                'data' => null,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Successfully logged out']);
    }
}

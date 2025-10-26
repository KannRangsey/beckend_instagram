<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Validator;
use Illuminate\Support\Facades\Auth;
class UserController extends Controller
{
    // Show all users
    public function store(Request $request) {
    $validated = $request->validate([
        'full_name' => 'required|string|max:255',
        'phone'     => 'required|string|max:255',
        'email'     => 'required|email|max:255|unique:users',
        'profile' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'bio'       => 'nullable|string|max:255',
        'password'  => 'required|string|min:8',
    ]);

    $input = $request->all();

    // Upload image
   if ($request->hasFile('profile')) {
    $image = $request->file('profile');
    $name = time().'.'.$image->getClientOriginalExtension();
    $destinationPath = public_path('/images');
    $image->move($destinationPath, $name);
    $input['profile'] = '/images/' . $name; // ✅ store relative path
 }


    $input['password'] = Hash::make($input['password']);

    $user = User::create($input);

    return response()->json([
        'message' => 'User created successfully',
        'user'    => $user
    ], 200);
}

    public function login(Request $request) {
        $validated = $request->validate([
            'email'    => 'required|string|email|max:255',
            'password' => 'required|string|min:8',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'message' => 'User login successfully',
                'user'    => $user,
                'token'   => $token
            ], 200);
        }

        return response()->json([
            'message' => 'User login failed',
        ], 401);
    }
    public function showall() {
        $users = User::all();
        return response()->json($users);
    }
    public function update(Request $request, $id)
{
    // Find user or return error if not found
    $user = User::find($id);
    if (!$user) {
        return response()->json(['message' => 'User not found'], 404);
    }

    // Validate input fields (adjust rules as needed)
    $validated = $request->validate([
        'full_name' => 'sometimes|string|max:255',
        'email' => 'sometimes|email|unique:users,email,' . $id,
        'phone' => 'sometimes|string|max:255',
        'bio' => 'sometimes|string|max:255',
        'profile' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // Handle profile image upload
    if ($request->hasFile('profile')) {
        $image = $request->file('profile');
        $name = time() . '.' . $image->getClientOriginalExtension();
        $destinationPath = public_path('images');
        $image->move($destinationPath, $name);

        // Delete old image if it exists
        if ($user->profile && file_exists(public_path($user->profile))) {
            unlink(public_path($user->profile));
        }

        $validated['profile'] = '/images/' . $name; // Store relative path
    }

    // Update user
    $user->update($validated);

    return response()->json([
        'message' => 'User updated successfully',
        'user'    => $user,
    ], 200);
}

    public function sigout(Request $request){
        $user = $request->user();

        if ($user) {
            $user->tokens()->delete(); // revoke all tokens
            return response()->json([
                'message' => 'User logout successfully',
            ], 200);
        }

        return response()->json([
            'message' => 'No authenticated user found',
        ], 401);
    }

    public function destroy($id) {
        $user = User::find($id);
        $user->delete();
        return response()->json([
            'message' => 'User deleted successfully',
        ], 200);
    }

    public function user(){
        $user = Auth::user();
        return response()->json($user);
    }
}

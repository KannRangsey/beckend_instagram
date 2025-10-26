<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FollowingModel;
use App\Models\FollowerModel;
use App\Models\User;

class FollowingController extends Controller{
    // Show all follow relationships
    public function followerOrUnfollow(Request $request, $id){
        $user = auth()->user(); // logged-in user
        $target_user = User::findOrFail($id);

        if ($user->id === $target_user->id) {
            return response()->json([
                'message' => "You can't follow yourself"
            ], 400);
        }

        // Check if already following
        $existingFollow = FollowingModel::where('user_id', $user->id)
                                    ->where('following_id', $target_user->id)
                                    ->first();

        if ($existingFollow) {
            // Unfollow (delete by composite keys, not model instance)
            FollowingModel::where('user_id', $user->id)
                        ->where('following_id', $target_user->id)
                        ->delete();

            return response()->json([
                'message' => "You are no longer following {$target_user->full_name}"
            ]);
        } else if (!$existingFollow) {
            // Follow
            FollowingModel::create([
                'user_id' => $user->id,
                'following_id' => $target_user->id
            ]);

            return response()->json([
                'message' => "You are now following {$target_user->full_name}"
            ]);
        }
        return response()->json([
            'message' => 'not found user.'
        ], 500);
    }
    public function showAll(){
        $followings = FollowingModel::with('following:id,full_name,email,profile')->get();
        $followings = $followings->unique('user_id')->values();
        return response()->json([
            'followings' => $followings
        ]);
    }


    // Show who the logged-in user is following
    public function me() {
        $followings = FollowingModel::with('following')
            ->where('user_id', auth()->user()->id)
            ->get();

        return response()->json($followings);
    }
    public function countfollowing() {
        $count = FollowingModel::where('user_id', auth()->user()->id)->count();
        return response()->json([
            'count' => $count
        ]);
    }
}

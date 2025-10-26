<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FollowerModel;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
class FollowerController extends Controller
{
    public function ShowAll(){
        $followers = FollowerModel::with('user:id,full_name,email,profile')->get();
        return response()->json([
            'followers' => $followers
        ]);
     }
     //count followers
        public function countfollowers(){
            $user = Auth::user();
            $followerCount = FollowerModel::where('follower_id', $user->id)->count();
            return response()->json([
                'follower_count' => $followerCount
            ]);
        }
    //my followers
    public function me() {
        $followers = FollowerModel::with('user')
            ->where('follower_id', auth()->user()->id)
            ->get();    
        return response()->json($followers);
    }
}



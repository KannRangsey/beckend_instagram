<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PostsModel;
use App\Models\LikesModel;
class LikesController extends Controller{
    //
    public function likeorunlike($id){
        $post = PostsModel::find($id);// $id = post_id

        if(!$post)//
        {
            return response([
                'message' => 'Post not found.'
            ], 403);
        }

        // check if already liked
        $like = $post->likes()->where('user_id', auth()->user()->id)->first();

        // if not liked then like
        if(!$like)
        {
            LikesModel::create([
                'post_id' => $id,
                'user_id' => auth()->user()->id
            ]);

            return response([
                'message' => 'Liked'
            ], 200);
        }
        // else dislike it
        $like->delete();

        return response([
            'message' => 'Disliked'
        ], 200);

    }
    public function showall() {
        $likes = LikesModel::all();
        return response()->json($likes);
    }

}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PostsModel;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\LikesModel;
use App\Models\CommentModel;
class PostsController extends Controller
{
    

    // Store new post
    public function store(Request $request){
        $data=$request->all();
        $user=Auth::user();
        // Upload image
       if ($request->hasFile('media')) {
            $image = $request->file('media');
            $name = time().'.'.$image->getClientOriginalExtension();
            $destinationPath = public_path('/images');
            $image->move($destinationPath, $name);
            $input['media'] = '/images/' . $name; // ✅ store relative path
        }

        $data['user_id']=$user->id;
        $data['media']=$input['media'];
        $post=PostsModel::create($data);
        return response()->json([
            'message' => 'Post created successfully',
            'post'    => $post
        ], 200);

    }
    public function showall(){
        $posts = PostsModel::with(['user', 'likes', 'comments'])
            ->withCount(['likes', 'comments'])
            ->get();

        foreach ($posts as $post) {
            $post->isliked = $post->likes->contains('user_id', Auth::id());
        }

        return response()->json([
            'posts' => $posts
        ]);
    }

    public function destroy($id) {
        $post = PostsModel::find($id);
        $post->delete();
        return response()->json([
            'message' => 'Post deleted successfully',
        ], 200);
    }
    public function update(Request $request, $id){
        $validated = $request->validate([
            'caption' => 'required|string|max:255',
            'media'   => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $post = PostsModel::findOrFail($id);

        // Prepare data for update
        $data = [
            'caption' => $validated['caption'],
        ];

        if ($request->hasFile('media')) {
            $image = $request->file('media');
            $name = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('/images');
            $image->move($destinationPath, $name);

            $data['media'] = '/images/' . $name; // ✅ correct relative path
        }

        $post->update($data);

        return response()->json([
            'message' => 'Post updated successfully',
            'post'    => $post
        ], 200);
    }



    public function me() {
        $posts = PostsModel::where('user_id', auth()->user()->id)->get();
        return response()->json($posts);
    }
    public function countposts() {
        $posts = PostsModel::where('user_id', auth()->user()->id)->count();
        return response()->json([
            'count' => $posts
        ]);
    }
    public function userPosts($id) {
    $posts = PostsModel::where('user_id', $id)->with('user')->get();
    return response()->json([
        'success' => true,
        'posts'   => $posts
    ]);
}

    
}

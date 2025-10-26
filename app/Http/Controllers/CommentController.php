<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CommentModel;
use App\Models\PostsModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CommentController extends Controller
{
    /**
     * Store new comment
     */
    public function store(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'text'    => 'required|string|max:255',
            'post_id' => 'required|exists:posts,post_id',
        ]);

        if ($validated->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors'  => $validated->errors()
            ], 422);
        }

        $user = Auth::user();
        $post = PostsModel::find($request->post_id);

        $comment = CommentModel::create([
            'text'    => $request->text,
            'user_id' => $user->id,
            'post_id' => $post->post_id,
        ]);

        // load user relation for frontend
        $comment->load('user');

        return response()->json([
            'message' => 'Comment created successfully',
            'comment' => $comment
        ], 201);
    }

    /**
     * Update comment
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'text' => 'required|string|max:255',
        ]);

        $comment = CommentModel::findOrFail($id);

        $comment->update([
            'text' => $request->text
        ]);

        // reload user relation
        $comment->load('user');

        return response()->json([
            'message' => 'Comment updated successfully',
            'comment' => $comment
        ], 200);
    }

    /**
     * Delete comment
     */
    public function destroy($id)
    {
        $comment = CommentModel::find($id);

        if (!$comment) {
            return response()->json([
                'message' => 'Comment not found',
            ], 404);
        }

        $comment->delete();

        return response()->json([
            'message' => 'Comment deleted successfully',
        ], 200);
    }

    /**
     * Get comments by post_id
     */
    public function show($postId)
    {
        $post = PostsModel::find($postId);

        if (!$post) {
            return response()->json([
                'message' => 'Post not found'
            ], 404);
        }

        // fetch comments with user data
        $comments = CommentModel::where('post_id', $postId)
            ->with('user')
            ->latest()
            ->get();

        return response()->json([
            'comments' => $comments
        ], 200);
    }

    /**
     * Get all comments from all posts
     */
    public function allcomments()
    {
        $comments = CommentModel::with(['user', 'post'])->latest()->get();

        return response()->json([
            'comments' => $comments
        ], 200);
    }
}

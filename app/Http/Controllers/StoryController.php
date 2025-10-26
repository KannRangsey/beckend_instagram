<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StoreModel as Story;   // ✅ import the model

class StoryController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'caption' => 'nullable|max:255',
            'media_url' => 'required|image:jpg,jpeg,png',   // or change to "file" if you're uploading
            'expires_at' => 'nullable|date',
        ]);
        if ($request->hasFile('media_url')) {
            $validated['media_url'] = $request->file('media_url')->store('public/stories');
        }
        $story = Story::create([
            'user_id'   => auth()->id(),  // ✅ secure, use logged-in user
            'caption'   => $validated['caption'] ?? null,
            'media_url' => $validated['media_url'],
            'expires_at'=> $validated['expires_at'] ?? now()->addDay(), // default 24h
        ]);

        return response()->json([
            'message' => 'Story created successfully',
            'story' => $story,
        ]);
    }
    public function showall() {
        $stories = Story::all();
        return response()->json($stories);
    }
    public function destory($id) {
        $story = Story::findOrFail($id);
        $story->delete();
        return response()->json([
            'message' => 'Story deleted successfully',
        ]);
    }
}

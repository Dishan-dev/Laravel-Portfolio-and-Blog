<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
class CommentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'commentable_id' => 'required',
            'commentable_type' => 'required',
            'name' => 'required|string|max:255',
            'comment' => 'required|string|max:1000',
        ]);

        Comment::create([
            'commentable_id' => $request->commentable_id,
            'commentable_type' => $request->commentable_type,
            'name' => $request->name,
            'comment' => $request->comment,
            'user_id' => auth()->check() ? auth()->id() : null,
        ]);

        return redirect()->back()->with('status', 'Comment added successfully!');
    }

    public function show()
    {
        $comments = Comment::all();
        return view('admin.comments',compact('comments'));
    }

    public function delete($id)
    {
        Comment::findOrFail($id)->delete();
        return back();
    }
}

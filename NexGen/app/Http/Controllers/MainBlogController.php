<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mainblog;
use Illuminate\Support\Facades\Validator;
use App\Models\blog; 

class MainBlogController extends Controller
{
    public function store(Request $request)
    {
        // Validate incoming request data
        $validator = Validator::make($request->all(), [
            'title' => 'required|string',
            'content1' => 'required|string',
            'subtitle1' => 'required|string',
            'content2' => 'required|string',
            'content3' => 'required|string',
            'subtitle2' => 'required|string',
            'content4' => 'required|string',
            'author' => 'required|string',
            'image' => 'required|image'  // Ensure 'image' is validated as an image file
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Process file upload
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $imageName = date("Y-m-d") . "_" . time() . "." . $request->image->extension();  // Use extension() method to get file extension

            // Move uploaded file to desired location
            $request->image->move(public_path('mainimages'), $imageName);

            // Create new Mainblog entry in database
            Mainblog::create([
                'title' => $request->title,
                'content1' => $request->content1,
                'subtitle1' => $request->subtitle1,
                'content2' => $request->content2,
                'content3' => $request->content3,
                'subtitle2' => $request->subtitle2,
                'content4' => $request->content4,
                'author' => $request->author,
                'image' => $imageName
            ]);

            return back()->with('status', 'Blog uploaded successfully!');
        } else {
            // Handle case where no valid file was uploaded
            return back()->with('status', 'Failed to upload blog. Please select a valid image file.');
        }
    }

    public function mainblog(){
        $latestBlog = Mainblog::latest()->first();
        $blogs = blog::latest()->get();
        $recentBlogs = blog::orderBy('created_at', 'desc')->take(3)->get(); // Fetch all other blogs from the Blog model
        return view('blog', compact('latestBlog', 'blogs','recentBlogs'));
    }

    public function show()
    {   
        $latestMainBlog = Mainblog::latest()->first();
        return view('mainview', compact('latestMainBlog'));
    }

    public function like($id)
    {
        $latestMainBlog = Mainblog::findOrFail($id);
        $latestMainBlog->increment('likes');
        return redirect()->back();
    }

    public function dislike($id)
    {
        $latestMainBlog = Mainblog::findOrFail($id);
        $latestMainBlog->increment('dislikes');
        return redirect()->back();
    }
}

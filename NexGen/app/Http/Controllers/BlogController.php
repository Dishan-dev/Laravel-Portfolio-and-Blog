<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\blog; // Ensure your model name matches your actual model class name

class BlogController extends Controller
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
            'image' => 'required|image' // Ensure 'image' is validated as an image file
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Process file upload
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $imageName = date("Y-m-d") . "_" . time() . "." . $request->file('image')->getClientOriginalExtension();

            // Move uploaded file to desired location
            $request->file('image')->move(public_path('uploadimages'), $imageName);

            // Create new Blog entry in database
            Blog::create([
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

    public function blog()
    {
        $blogs = blog::all();
        return view('admin.managePost', compact('blogs'));
    }



    public function show($id)
    {
        $blog = blog::findOrFail($id); // Fetch a single blog post by ID
        return view('view', compact('blog'));
    }



    public function edit($id) {
        $blog = blog::findOrFail($id);
        return view('admin.editPost', compact('blog'));
    }

    public function update($id, Request $request) {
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
            'image' => 'nullable|image' // Allow 'image' to be nullable for updating without changing the image
        ]);
    
        // Check if validation fails
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
    
        // Find the blog post by ID
        $blog = Blog::findOrFail($id);
    
        // Process file upload if a new image is provided
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            // Delete the old image if it exists
            if ($blog->image && file_exists(public_path('uploadimages/' . $blog->image))) {
                unlink(public_path('uploadimages/' . $blog->image));
            }
    
            // Upload the new image
            $imageName = date("Y-m-d") . "_" . time() . "." . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('uploadimages'), $imageName);
    
            // Update the blog post with new image name
            $blog->update([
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
        } else {
            // Update the blog post without changing the image
            $blog->update([
                'title' => $request->title,
                'content1' => $request->content1,
                'subtitle1' => $request->subtitle1,
                'content2' => $request->content2,
                'content3' => $request->content3,
                'subtitle2' => $request->subtitle2,
                'content4' => $request->content4,
                'author' => $request->author
            ]);
        }
    
        return back()->with('status', 'Post updated!');
    }
    

    public function delete($id) {
        blog::findOrFail($id)->delete();
        return back()->with('status', 'Post deleted!');

    }

    public function like($id)
    {
        $blog = blog::findOrFail($id);
        $blog->increment('likes');
        return redirect()->back();
    }

    public function dislike($id)
    {
        $blog = blog::findOrFail($id);
        $blog->increment('dislikes');
        return redirect()->back();
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class BlogController extends Controller
{
    public function create()
    {
        return view('blogs');
    }

    public function store(Request $request)
    {
        $request->validate([
            'blog_name' => 'required',
            'description' => 'required',
            'file' => 'nullable|mimes:jpeg,png,pdf|max:2048', // Example file types
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('blogs', 'public');
        }

        Blog::create([
            'user_id' => Session::get('user_id'),
            'blog_name' => $request->blog_name,
            'description' => $request->description,
            'file_path' => $filePath,
        ]);

        return redirect()->route('dashboard')->with('success', 'Blog created successfully!');
    }
    public function index()
    {
        $userId = Session::get('user_id');

        if (Session::has('user_id')) {
            $blogs = Blog::where('user_id', $userId)->get();
        } else {
            $blogs = Blog::all();
        }

        return view('dashboard', compact('blogs'));
    }
    public function edit($id)
    {
        $blog = Blog::find($id);
        if (! $blog) {
            return redirect()->route('dashboard')->with('error', 'Blog not found.');
        }

        // only owner can edit
        if (Session::get('user_id') != $blog->user_id) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized action.');
        }

        return view('blogs.edit', compact('blog'));
    }

    public function update(Request $request, $id)
    {
        $blog = Blog::find($id);
        if (! $blog) {
            return redirect()->route('dashboard')->with('error', 'Blog not found.');
        }

        // only owner can update
        if (Session::get('user_id') != $blog->user_id) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized action.');
        }

        $request->validate([
            'blog_name' => 'required|string|max:255',
            'description' => 'required|string',
            'file' => 'nullable|mimes:jpeg,png,pdf|max:2048',
        ]);

        $blog->blog_name = $request->blog_name;
        $blog->description = $request->description;

        if ($request->hasFile('file')) {
            // delete old file if exists
            if ($blog->file_path) {
                Storage::disk('public')->delete($blog->file_path);
            }
            $blog->file_path = $request->file('file')->store('blogs', 'public');
        }

        $blog->save();

        return redirect()->route('dashboard')->with('success', 'Blog updated successfully!');
    }

    public function destroy($id)
    {
        $blog = Blog::find($id);
        if (! $blog) {
            return redirect()->route('dashboard')->with('error', 'Blog not found.');
        }

        // only owner can delete
        if (Session::get('user_id') != $blog->user_id) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized action.');
        }

        // delete stored file if exists
        if ($blog->file_path) {
            Storage::disk('public')->delete($blog->file_path);
        }

        $blog->delete();

        return redirect()->route('dashboard')->with('success', 'Blog deleted successfully!');
    }
}

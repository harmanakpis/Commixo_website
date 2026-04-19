<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
class BlogController extends Controller
{
    // 🔥 Frontend - All Blogs
    public function index()
    {
        $blogs = Blog::where('status', 1)->latest()->paginate(6);
        return view('blogs.index', compact('blogs'));
    }

    // 🔥 Single Blog
    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)->where('status', 1)->firstOrFail();
        return view('blogs.show', compact('blog'));
    }

    // 🔥 Admin - Create
    public function create()
    {
        return view('admin.blogs.create');
    }

    // 🔥 Store Blog
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        // $imagePath = null;

        // if ($request->hasFile('image')) {
        //     $file = $request->file('image');
        //     $filename = time().'_'.$file->getClientOriginalName();
        //     $file->move(public_path('uploads/blogs'), $filename);
        //     $imagePath = 'uploads/blogs/'.$filename;
        // }
            $imagePath = null;

        // 🔥 Upload like your provider image (public_html)
        if ($request->hasFile('image')) {

            $file = $request->file('image');

            $destinationPath = $_SERVER['DOCUMENT_ROOT'] . '/uploads/blogs';

            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());

            $file->move($destinationPath, $filename);

            $imagePath = 'uploads/blogs/' . $filename;
        }


        Blog::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'image' => $imagePath,
            'status' => 1,
        ]);

        // return redirect()->back()->with('success', 'Blog created successfully');
         return redirect()->route('admin.blogs')->with('success', 'Blog created successfully!');
    }
    public function adminIndex()
    {
        $blogs = Blog::latest()->paginate(10);
        return view('admin.blogs.index', compact('blogs'));
    }

        // Edit
    public function edit($id)
        {
            $blog = \App\Models\Blog::findOrFail($id);
            return view('admin.blogs.edit', compact('blog'));
        }

        public function update(Request $request, $id)
        {
            $blog = \App\Models\Blog::findOrFail($id);

            $data = $request->only(['title', 'excerpt', 'content', 'status']);

            // 🔥 Image upload (same logic)
            if ($request->hasFile('image')) {

                $file = $request->file('image');

                $destinationPath = $_SERVER['DOCUMENT_ROOT'] . '/uploads/blogs';

                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0755, true);
                }

                $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());

                $file->move($destinationPath, $filename);

                $data['image'] = 'uploads/blogs/' . $filename;
            }

            $blog->update($data);

            return redirect()->route('admin.blogs')->with('success', 'Blog updated!');
        }

    // Delete
    public function destroy($id)
    {
        Blog::findOrFail($id)->delete();
        return back()->with('success', 'Deleted!');
    }
}

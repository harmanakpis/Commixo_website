<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('children')
            ->whereNull('parent_id')
            ->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }
     public function create()
    {
        $parents = Category::whereNull('parent_id')->get();
        return view('admin.categories.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

          Category::create([
                'name'      => $request->name,
                'slug'      => Str::slug($request->name), // ⭐ AUTO SLUG
                'parent_id' => $request->parent_id,
                'icon'      => $request->icon,
                'status'    => $request->status ?? 1
            ]);

        return redirect()->route('admin.categories.index')
            ->with('success','Category created successfully');
    }

    public function edit(Category $category)
    {
        $parents = Category::whereNull('parent_id')->get();
        return view('admin.categories.edit', compact('category','parents'));
    }

    public function update(Request $request, Category $category)
    {
        $category->update([
            'name' => $request->name,
            'parent_id' => $request->parent_id,
            'icon' => $request->icon,
            'status' => $request->status ?? 1,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success','Category updated successfully');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return back()->with('success','Deleted successfully');
    }
}
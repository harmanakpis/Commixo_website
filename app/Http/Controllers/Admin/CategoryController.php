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
       $categories = Category::latest()->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }
     public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::create([
            'name'   => $request->name,
            'slug'   => Str::slug($request->name),
            'icon'   => $request->icon,
            'class'  => $request->class,
            'status' => $request->status ?? 1
        ]);
        return redirect()->route('admin.categories.index')
            ->with('success','Category created successfully');
    }

    public function edit(Category $category)
    {
       return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
            $category->update([
            'name'   => $request->name,
            'icon'   => $request->icon,
            'class'  => $request->class,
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


     public function pricing()
    {
        // $categories = Category::whereNull('parent_id')->get();
         $categories = Category::latest()->get();

        return view('admin.categories.pricing', compact('categories'));
    }

    // 💾 Update price
    public function updatePricing(Request $request)
    {
        foreach ($request->prices as $id => $price) {

            Category::where('id', $id)->update([
                'default_price' => $price
            ]);
        }

        return back()->with('success', '✅ Prices updated successfully!');
    }
}
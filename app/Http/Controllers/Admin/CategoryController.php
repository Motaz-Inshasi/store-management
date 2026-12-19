<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:2|max:50|unique:categories,name',
        ]);

        $category = new Category;
        $category->name = $request->name;
        $category->save();

        return redirect('admin/categories')->with('success', 'تمت إضافة الصنف');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|min:2|max:50|unique:categories,name,'.$id,
        ]);

        $category = Category::findOrFail($id);
        $category->name = $request->name;
        $category->save();

        return redirect('admin/categories')->with('success', 'تم تعديل الصنف');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        if ($category->products()->count() > 0) {
            return redirect('admin/categories')->with('error', 'لا يمكن حذف صنف يحتوي على منتجات');
        }

        $category->delete();

        return redirect('admin/categories')->with('success', 'تم حذف الصنف');
    }
}

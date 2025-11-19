<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //

    public function coursesCategory(){
        $categories = Category::with('courses')
            ->latest()
            ->get();

        return view('dashboards.admin.category.categories', compact('categories'));
    }
    
   public function createCategory(Request $request){
    // dd($request->all());
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::create([
            'name' => $request->name,
        ]);

        return redirect()->back()->with('success', 'Category created successfully.');
    }

}

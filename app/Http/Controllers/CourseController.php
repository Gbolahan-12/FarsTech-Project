<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    //

    // This method is responsible for displaying the list of courses
    // to the student dashboard.
    public function index()
    {
        $courses = Course::with('category')->latest()->get();
        return view('dashboards.student', compact('courses'));
    }

  

    // This method is responsible for displaying the list of courses
    // to the admin dashboard.
    public function courselist(){
        $courses = Course::paginate(5);
        return view('dashboards.admin.courses.course', compact('courses'));
    }

    public function createCourseView(){
        $categories = Category::all();
        return view('dashboards.admin.courses.create-course', compact('categories'));
    }

 
    public function createCourse(Request $request)
{
    // dd($request->all());
    $request->validate([
        'category_id' => 'required|integer|exists:categories,id',
        'title' => 'required|string',
        'description' => 'required|string',
        'selling_price' => 'required|numeric',
        'cost_price' => 'required|numeric',
        'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // Create a new category
    // $category = Category::create([
    //     'name' => $request->name,
    // ]);

    // Create the course
    $course = new Course();
    $course->category_id = $request->category_id; 
    $course->title = $request->title;
    $course->description = $request->description;
    $course->selling_price = $request->selling_price;
    $course->cost_price = $request->cost_price;

    if ($request->hasFile('image')) {
        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('courses'), $imageName);
        $course->image = '/courses/' . $imageName;
    }

    $course->save();

    return redirect()->route('admin.dashboard.course')->with('success', 'Course created successfully.');
}

public function editCourse($id){
    $course = Course::findOrFail($id);
    return view('dashboards.admin.courses.edit-course', compact('course'));

}



public function updateCourse(Request $request, $id)
{
    $course = Course::findOrFail($id);

    $request->validate([
        'name' => 'required|string',
        'title' => 'required|string',
        'description' => 'required|string',
        'selling_price' => 'required|numeric',
        'cost_price' => 'required|numeric',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // Update category name
    $category = Category::findOrFail($course->category_id);
    $category->name = $request->name;
    $category->save();

    // Update course details
    $course->title = $request->title;
    $course->description = $request->description;
    $course->selling_price = $request->selling_price;
    $course->cost_price = $request->cost_price;

    if ($request->hasFile('image')) {
    // Delete the old image if it exists
    if ($course->image && file_exists(public_path($course->image))) {
        unlink(public_path($course->image));
    }
    // Upload the new image
    $imageName = time() . '.' . $request->image->extension();
    $request->image->move(public_path('images'), $imageName);
    $course->image = '/images/' . $imageName;
    }


    $course->save();

    return redirect()->route('admin.dashboard.course')->with('success', 'Course updated successfully.');
}

public function destroy($id)
{
    $course = Course::findOrFail($id);
    $course->delete();

    return redirect()->route('admin.dashboard.course')->with('success', 'Course deleted successfully.');

}

}

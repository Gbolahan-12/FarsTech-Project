<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseContent;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseContentController extends Controller
{
    //
    public function instructorCourses()
    {
        $courses = Course::with('category')
            ->withCount('payments')
            ->latest()
            ->get();

        return view('dashboards.instructors.courses.course', compact('courses'));
    }

    // public function instructorUserView(Request $request)
    // {
    //     $users = User::with(['profile','courses'])->where('access', 'student')
    //         ->when($request->search, function ($query) use ($request) {
    //             $query->where('name', 'like', '%' . $request->search . '%');
    //             $query->orWhere('courses.title', 'like', '%' . $request->search . '%');
    //         })->paginate(10);
    //     $courses = Course::with('category')->latest()->get();
    //     if ($users->isEmpty()) {
    //         return redirect()->back()->with('error', 'No users found.');
    //     }
    //     return view('dashboards.instructors.users.userlist', compact('users', 'courses'));
    // }

    
    
    public function instructorUserView(Request $request)
    {
        $users = User::with([
            'profile',
            'courses' => function ($q) {
                $q->select('courses.id', 'title');
            }
        ])
            ->where('access', 'student')
            ->when($request->filter, function ($query) use ($request) {
                $term = $request->filter;

                $query->where(function ($q) use ($term) {
                    $q->where('name', 'like', '%' . $term . '%')
                        ->orWhereHas('courses', function ($cq) use ($term) {
                            $cq->where('title', 'like', '%' . $term . '%');
                        });
                });
            })
            ->paginate(10);
        $courses = Course::with('category')->latest()->get();

        if ($users->isEmpty()) {
            return redirect()->back()->with('error', 'No user found for this course.');
        }

        return view('dashboards.instructors.users.userlist', compact('users', 'courses'));
    }



    public function createCourseContentView()
    {
        $courses = Course::with('category')->latest()->get();

        return view('dashboards.instructors.courses.create-course-content', compact('courses'));
    }
    public function createCourseContentStore(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'title' => 'required|string|max:255',
            'course_id' => 'required|exists:courses,id',
            'description' => 'nullable|string',
            'course_url' => 'required|url',
            'user_id' => 'required|exists:users,id'
        ]);

        CourseContent::create([
            'course_id' => $request->course_id,
            'title' => $request->title,
            'description' => $request->description,
            'course_url' => $request->course_url,
            'user_id' => $request->user_id,
        ]);

        return redirect()->back()->with('success', 'Content added successfully!');
    }


    public function showAllContent(Request $request)
    {
        $instructor = Auth::user();

        $contents = CourseContent::with('course')->where('user_id', $instructor->id)->
            when($request->search, function ($query) use ($request) {
                $query->where('title', 'like', '%' . $request->search . '%');


            })->paginate(8);

        if (!$contents) {
            return redirect()->back()->with('error', 'No content found.');
        }
        return view('dashboards.instructors.courses.course-contents', compact('contents'));
    }

    public function showUserContent()
    {
        $user = Auth::user();
        $user->load('payments');
        $paidCourseId = $user->payments->pluck('course_id')->toArray();

        $courseContent = CourseContent::whereIn('course_id', $paidCourseId)->get();
        if (!$user->payments->isNotEmpty()) {
            return redirect()->back()->with('error', 'You have not purchased any courses yet.');

        }
        return view('dashboards.students.course-content.contents', compact('courseContent'));

    }

    public function editContent($id)
    {
        $content = CourseContent::findOrFail($id);
        $courses = Course::with('category')->latest()->get();
        return view('dashboards.instructors.courses.edit-course-content', compact('content', 'courses'));
    }

    public function updateContent(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'course_url' => 'required|url',
        ]);

        // dd($request->all());

        $content = CourseContent::findOrFail($id);
        $content->update([
            'title' => $request->title,
            'description' => $request->description,
            'course_url' => $request->course_url,
        ]);

        return redirect()->route('content.lists')->with('success', 'Content updated successfully!');
    }
    public function deleteContent($id)
    {
        $content = CourseContent::findOrFail($id);
        $content->delete();

        return redirect()->back()->with('success', 'Content deleted successfully!');
    }

}

<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Payment;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Request as FacadesRequest;

class DashboardController extends Controller
{
    public function admin()
    {
        $user = Auth::user();
        $users = User::with('profile')->whereIn('access', ['student', 'instructor'])->get();
        $students = User::where('access', 'student')->get();
        $instructors = User::where('access', 'instructor')->get();
        $sales = Payment::where('status', 'approved')->first();
        $userImage = $user->profile;
        $courses = Course::paginate(5);
        return view('dashboards.admin', compact('students', 'instructors','users','courses','sales','userImage'));
    }

    public function student()
    {
        $user = Auth::user();
        $students = User::paginate(10);
        $courses = Course::with('category')->latest()->get();
        $userImage = $user->profile;
        $payments = $user->payments()
                        ->where('status', 'approved')
                        ->with('course')
                        ->get();

                        
        return view('dashboards.student', compact('students','payments','courses','userImage'));

    }

    public function instructor(){
        $payments = Payment::with('course');
        return view('dashboards.instructor', compact('payments'));
    }

    // public function userList(Request $request)
    // {
    //     $query = User::select(
    //         'users.*',
    //         'profiles.image as profile_image',
    //         'profiles.first_name as first_name',
    //         'profiles.last_name as last_name',
    //         'payments.amount as payment_amount',
    //         'payments.status as payment_status',
    //         'courses.title as course_title',
    //     )
    //         ->leftJoin('profiles', 'users.id', '=', 'profiles.user_id')
    //         ->leftJoin('payments', 'users.id', '=', 'payments.user_id')
    //         ->leftJoin('courses', 'payments.course_id', '=', 'courses.id')
    //         ->whereIn('users.access', ['student'])
    //         ->whereIn('access', ['student'])
    //         ->when($request->filter, function($query) use ($request){
    //             where('users.course.title' . '%' . 'like' . '%' . $request->filter);
    //         })
    //         ->latest('users.created_at');
    //     $students = $query->paginate(10);

    //     return view('dashboards.students.student-list', compact('students'));
    // }



    public function userList(Request $request)
{
    // Start building the user query with joins
    // $query = User::select(
    //         'users.*',
    //         'profiles.image as profile_image',
    //         'profiles.first_name as first_name',
    //         'profiles.last_name as last_name',
    //         'payments.amount as payment_amount',
    //         'payments.status as payment_status',
    //         'courses.title as course_title'
    //     )
    //     ->leftJoin('profiles', 'users.id', '=', 'profiles.user_id')
    //     ->leftJoin('payments', 'users.id', '=', 'payments.user_id')
    //     ->leftJoin('courses', 'payments.course_id', '=', 'courses.id')
    //     ->where('users.access', 'student') // only students
    //     ->when($request->filter, function ($query) use ($request) {
    //         // Filter by course title
    //         $query->where('courses.title', 'like', '%' . $request->filter . '%');
    //     })
    //     ->latest('users.created_at'); // sort by most recent

    // Paginate students
    $students = User::studentSearchQuery($request->filter)->paginate(10)->withQueryString();
   
    // maintain query in pagination links

    // Get all courses for the filter dropdown
    $courses = Course::select('id', 'title')->orderBy('title')->get();

    // Pass both students and courses to view
    return view('dashboards.students.student-list', compact('students', 'courses'));
}

    public function adminList()
    {
        $query = User::select(
            'users.*',
            'profiles.image as profile_image',
            'profiles.first_name as first_name',
            'profiles.last_name as last_name'
        )
            ->leftJoin('profiles', 'users.id', '=', 'profiles.user_id')
            ->where('users.access', 'admin')
            ->latest('users.created_at');
        $admins = $query->paginate(10);

        return view('dashboards.admin.admin-list', compact('admins'));
    }

    public function createAdminView(){

        return view('dashboards.admin.create-admin');
    }

    public function createAdmin(Request $request){
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'access' => 'required',
            'password' => 'required|confirmed|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'access' => $request->access,
            'password' => Hash::make($request->password),
            'status' => 'inactive',
        ]);

        return redirect()->route('admin.dashboard.admin')->with('success','Account created successfully');
    }
    public function instructorList(){
        $instructors = User::where('access', 'instructor')->paginate(10);
        return view('dashboards.instructors.instructor-list', compact('instructors'));
    }

    public function welcomeCourseView(){
        $courses = Course::with('category')->get();
        
        return view('welcome', compact('courses'));
    }

    public function fallback(){

        return view('fall-back');
    }

}

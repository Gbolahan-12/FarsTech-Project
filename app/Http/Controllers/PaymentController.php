<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Payment;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use League\CommonMark\Extension\CommonMark\Node\Inline\Code;

class PaymentController extends Controller
{
    public function makePayment(Request $request)
    {

        $validated = Validator::make($request->all(), [
            'course_id' => 'required|exists:courses,id',
            'course_title' => 'required|exists:courses,title',
            'amount' => 'required|numeric|min:0',
            'ref' => 'required|string|max:255',
            'class_type' => 'required|string|in:online,physical',
        ]);




        if ($validated->fails()) {
            return back()->withErrors($validated)->withInput();
        }


        $userId = Auth::user()->id;

        // $existing = Payment::where('user_id', $userId)
        //             ->where('course_id', $request->course_id)
        //             ->first();

        $existing = Payment::where('user_id', $userId)->exists();

        if ($existing) {
            return back()->with('error', 'You have already paid for a course and cannot pay for another.');
        }

        if ($existing) {
            return back()->with('error', 'You already submitted a payment for this course.');
        }
        $profile = Profile::where(['user_id' => $userId, 'code' => $request->ref])->first();
        if (!$profile) {
            return back()->with('error', 'Invalid payment code.');
        }

        $course = Course::where('id', $request->course_id)->first();

        Payment::when(['ref' => $request->ref])->first();
        Payment::create([
            'user_id' => $userId,
            'course_id' => $request->course_id,
            'ref' => $profile->code,
            'class_type' => $request->class_type,
            'amount' => $request->amount,
            'paid_at' => now(),
            'status' => 'approved',
        ]);

        return back()->with('success', 'Payment code submitted successfully. You can now begin your course' . $course->title);


    }


    public function showPayments(Request $request)
    {
        $payments = Payment::with(['user', 'course'])
            ->when($request->search, function ($query) use ($request) {
                $query->where('amount', 'like', '%' . $request->search . '%')
                    ->orWhere('id', 'like', '%' . $request->search . '%')
                    ->orWhere('course_id', 'like', '%' . $request->search . '%')
                    ->orWhere('status', 'like', '%' . $request->search . '%')
                    ->orWhere('class_type', 'like', '%' . $request->search . '%')
                    ->orWhere('ref', 'like', '%' . $request->search . '%')

                    // 🔥 Now search related tables using `orWhereHas`
                    ->orWhereHas('user', function ($q) use ($request) {
                        $q->where('name', 'like', '%' . $request->search . '%');
                    })
                    ->orWhereHas('course', function ($q) use ($request) {
                        $q->where('title', 'like', '%' . $request->search . '%');
                    });
            })
            ->paginate(10);

        return view('dashboards.admin.payments.payment', compact('payments'));
    }

}

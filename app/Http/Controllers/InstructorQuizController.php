<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Payment;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class InstructorQuizController extends Controller
{
    //

    public function createQuizView()
    {
        $courses = Course::all();

        return view('dashboards.instructors.quiz.create-quiz', compact('courses'));
    }

    public function createQuizStore(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'duration' => 'required|integer',
            'description' => 'nullable|string|max:1000',
            'level' => 'nullable|in:medium,hard',
            'due_date' => 'required|date',
        ]);


        Quiz::create([
            'course_id' => $request->course_id,
            'title' => $request->title,
            'duration' => $request->duration,
            'description' => $request->description,
            'level' => $request->level,
            'due_date' => $request->due_date, // This can be null if not
        ]);

        return redirect()->back()->with('success', 'Quiz created successfully!');
    }

    public function allQuizzes()
    {
        $quizzes = Quiz::with('course')->get();

        return view('dashboards.instructors.quiz.all-quizzes', compact('quizzes'));
    }
    public function editQuiz($id)
    {
        $quiz = Quiz::findOrFail($id);
        $courses = Course::all();

        return view('dashboards.instructors.quiz.edit-quiz', compact('quiz', 'courses'));
    }
    public function quizQuestions($id)
    {
        $quiz = Quiz::findOrFail($id);
        $questions = Question::where('quiz_id', $quiz->id)->get();

        return view('dashboards.instructors.questions.all-questions', compact('quiz', 'questions'));
    }
    public function updateQuiz(Request $request, $id)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'duration' => 'required|integer'
        ]);

        $quiz = Quiz::findOrFail($id);
        $quiz->course_id = $request->course_id;
        $quiz->title = $request->title;
        $quiz->duration = $request->duration;
        $quiz->save();

        return redirect()->back()->with('success', 'Quiz updated successfully!');
    }

    public function deleteQuiz($id)
    {
        $quiz = Quiz::findOrFail($id);
        $quiz->delete();

        return redirect()->back()->with('success', 'Quiz deleted successfully!');
    }
    public function addQuestionView()
    {
        $quizzes = Quiz::all();

        return view('dashboards.instructors.questions.create-question', compact('quizzes'));
    }

    public function addQuestionStore(Request $request)
    {
        $request->validate([
            'quiz_id' => 'required|exists:quizzes,id',
            'question_text' => 'required|string|max:255',
            'option_a' => 'required|string|max:255',
            'option_b' => 'required|string|max:255',
            'option_c' => 'nullable|string|max:255',
            'option_d' => 'nullable|string|max:255',
            'correct_option' => 'required|in:a,b,c,d'
        ]);

        // dd($request);

        // Create the question
        Question::create([
            'quiz_id' => $request->quiz_id,
            'question_text' => $request->question_text,
            'option_a' => $request->option_a,
            'option_b' => $request->option_b,
            'option_c' => $request->option_c,
            'option_d' => $request->option_d,
            'correct_option' => $request->correct_option
        ]);

        return redirect()->back()->with('success', 'Question added successfully!');
    }

    public function studentQuestionView()
    {
        $user = Auth::user();
        $payments = Payment::where('user_id', $user->id)
            ->where('status', 'approved')
            ->with('course')
            ->first();

        if (!$payments) {
            return redirect()->back()->with('error', 'No approved payment found for this user.');
        }

        $course = Course::where('id', $payments->course_id)->first();
        if (!$course) {
            return redirect()->back()->with('error', 'Course not found.');
        }

        $quiz = Quiz::where('course_id', $course->id)->first();
        // latest change
        if (!$quiz) {
            return redirect()->back()->with('error', 'No quiz found for this course.');
        }
        // dd($quiz);
        $questions = Question::where('quiz_id', $quiz->id)
            ->get();
            


        // dd( $questions);
        return view('dashboards.students.quiz.my-question', compact('questions', 'quiz', 'course'));
    }

    public function studentQuizSubmission(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'answers' => 'required|array',
            'answers.*' => 'required|in:a,b,c,d',
            'quiz_id' => 'required|exists:quizzes,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $userId = auth()->id();
        $quizId = $request->quiz_id;

        if (QuizSubmission::where('user_id', $userId)->where('quiz_id', $quizId)->exists()) {
            return redirect()->back()->with('error', 'You have already submitted this quiz.');
        }

        $totalQuestions = Question::where('quiz_id', $quizId)->count();
        $scorePerQuestion = $totalQuestions > 0 ? round(100 / $totalQuestions, 2) : 0;
        $totalScore = 0;


        foreach ($request->answers as $questionId => $selectedOption) {
            $question = Question::find($questionId);

            if (!$question) {
                continue;
            }

            $isCorrect = strtolower(trim($selectedOption)) === strtolower(trim($question->correct_option));
            $earnedScore = $isCorrect ? $scorePerQuestion : 0;
            $totalScore += $earnedScore;


            QuizSubmission::create([
                'user_id' => $userId,
                'quiz_id' => $quizId,
                'question_id' => $questionId,
                'selected_option' => $selectedOption,
                'is_correct' => $isCorrect,
                'score' => $earnedScore,
            ]);
        }



        return redirect()->back()->with('success', 'Quiz submitted successfully! You scored ' . round($totalScore, 2) . '%');
    }



    public function editQuestion($id)
    {
        $question = Question::findOrFail($id);
        return view('dashboards.instructors.questions.edit-question', compact('question'));

    }

    public function updateQuestion(Request $request, $id)
    {
        $request->validate([
            'question_text' => 'required|string|max:255',
            'option_a' => 'required|string|max:255',
            'option_b' => 'required|string|max:255',
            'option_c' => 'nullable|string|max:255',
            'option_d' => 'nullable|string|max:255',
            'correct_option' => 'required|in:a,b,c,d'
        ]);

        $question = Question::findOrFail($id);
        $question->update([
            'question_text' => $request->question_text,
            'option_a' => $request->option_a,
            'option_b' => $request->option_b,
            'option_c' => $request->option_c,
            'option_d' => $request->option_d,
            'correct_option' => $request->correct_option
        ]);

        return redirect()->back()->with('success', 'Question updated successfully!');
    }

    public function deleteQuestion($id)
    {
        $question = Question::findOrFail($id);
        $question->delete();

        return redirect()->back()->with('success', 'Question deleted successfully!');
    }


    public function studentResultView()
    {
        $user = Auth::user();

        // Fetch all quiz submissions by the student with related question
        $studentSubmissions = QuizSubmission::where('user_id', $user->id)
            ->with('question')
            ->get();

            // if(!$studentSubmissions){
            //     return redirect()->back()->with('error', 'No quiz submissions found for this user.');
            // }

        $correctCount = 0;
        $totalScore = 0;
        $totalQuestions = $studentSubmissions->count();

        foreach ($studentSubmissions as $submission) {
            if (
                strtolower($submission->selected_option) ===
                strtolower(optional($submission->question)->correct_option)
            ) {
                $correctCount++;
                $totalScore += $submission->score;
            }
        }

        $wrongCount = $totalQuestions - $correctCount;

        return view('dashboards.students.quiz.my-result', compact(
            'user',
            'studentSubmissions',
            'correctCount',
            'wrongCount',
            'totalScore'
        ));
    }



}

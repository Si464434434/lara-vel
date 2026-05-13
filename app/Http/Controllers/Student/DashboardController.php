<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $student = Auth::user()->studentProfile;

        $history = Attendance::with(['subject', 'teacher.user'])
            ->where('student_id', $student->id)
            ->when($request->filled('month'), function ($q) use ($request) {
                $month = $request->string('month')->toString();
                $q->whereMonth('date', date('m', strtotime($month . '-01')))
                    ->whereYear('date', date('Y', strtotime($month . '-01')));
            })
            ->orderByDesc('date')
            ->paginate(15)
            ->withQueryString();

        return view('student.dashboard', [
            'student' => $student->load('user', 'classRoom'),
            'history' => $history,
            'percentage' => $student->attendance_percentage,
        ]);
    }
}

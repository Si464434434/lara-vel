<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Subject;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $teacher = Auth::user()->teacherProfile;

        $subjects = Subject::where('teacher_id', $teacher->id)->with('classRoom')->get();
        $todayMarked = Attendance::where('teacher_id', $teacher->id)
            ->whereDate('date', today())
            ->count();

        return view('teacher.dashboard', [
            'subjects' => $subjects,
            'todayMarked' => $todayMarked,
        ]);
    }
}

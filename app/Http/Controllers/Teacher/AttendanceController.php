<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $teacher = Auth::user()->teacherProfile;

        $subjects = Subject::where('teacher_id', $teacher->id)->with('classRoom')->get();
        $selectedSubjectId = $request->integer('subject_id');
        $selectedDate = $request->input('date', now()->toDateString());

        $students = collect();
        $existing = collect();

        if ($selectedSubjectId) {
            $subject = Subject::where('teacher_id', $teacher->id)->findOrFail($selectedSubjectId);
            $students = Student::with('user')->where('class_id', $subject->class_id)->orderBy('roll_no')->get();

            $existing = Attendance::where('subject_id', $selectedSubjectId)
                ->whereDate('date', $selectedDate)
                ->get()
                ->keyBy('student_id');
        }

        return view('teacher.attendance.index', [
            'subjects' => $subjects,
            'students' => $students,
            'existing' => $existing,
            'selectedSubjectId' => $selectedSubjectId,
            'selectedDate' => $selectedDate,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'date' => 'required|date',
            'attendance' => 'required|array',
            'attendance.*.status' => 'required|in:present,absent,late',
            'attendance.*.remarks' => 'nullable|string|max:255',
        ]);

        $teacher = Auth::user()->teacherProfile;
        $subject = Subject::where('teacher_id', $teacher->id)->findOrFail($validated['subject_id']);

        foreach ($validated['attendance'] as $studentId => $row) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'subject_id' => $subject->id,
                    'date' => $validated['date'],
                ],
                [
                    'class_id' => $subject->class_id,
                    'teacher_id' => $teacher->id,
                    'status' => $row['status'],
                    'remarks' => $row['remarks'] ?? null,
                ]
            );
        }

        return back()->with('success', 'Attendance saved successfully.');
    }

    public function history(Request $request): View
    {
        $teacher = Auth::user()->teacherProfile;

        $records = Attendance::with(['student.user', 'subject', 'classRoom'])
            ->where('teacher_id', $teacher->id)
            ->when($request->filled('month'), function ($q) use ($request) {
                $month = $request->string('month')->toString();
                $q->whereMonth('date', date('m', strtotime($month . '-01')))
                    ->whereYear('date', date('Y', strtotime($month . '-01')));
            })
            ->orderByDesc('date')
            ->paginate(20)
            ->withQueryString();

        return view('teacher.attendance.history', [
            'records' => $records,
        ]);
    }
}

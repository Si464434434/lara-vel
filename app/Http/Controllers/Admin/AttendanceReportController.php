<?php

namespace App\Http\Controllers\Admin;

use App\Exports\AttendanceExport;
use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Subject;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttendanceReportController extends Controller
{
    public function index(Request $request): View
    {
        $attendance = Attendance::with(['student.user', 'classRoom', 'subject', 'teacher.user'])
            ->when($request->filled('class_id'), fn ($q) => $q->where('class_id', $request->integer('class_id')))
            ->when($request->filled('subject_id'), fn ($q) => $q->where('subject_id', $request->integer('subject_id')))
            ->when($request->filled('month'), function ($q) use ($request) {
                $month = $request->string('month')->toString();
                $q->whereMonth('date', date('m', strtotime($month . '-01')))
                    ->whereYear('date', date('Y', strtotime($month . '-01')));
            })
            ->orderByDesc('date')
            ->paginate(15)
            ->withQueryString();

        return view('admin.attendance.reports', [
            'attendance' => $attendance,
            'classes' => SchoolClass::orderBy('name')->get(),
            'subjects' => Subject::orderBy('name')->get(),
        ]);
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(new AttendanceExport($request->only(['class_id', 'subject_id', 'month'])), 'attendance-report.xlsx');
    }

    public function exportPdf(Request $request): StreamedResponse
    {
        $filters = $request->only(['class_id', 'subject_id', 'month']);
        $records = (new AttendanceExport($filters))->collection();

        $pdf = Pdf::loadView('admin.attendance.pdf', [
            'records' => $records,
        ]);

        return $pdf->download('attendance-report.pdf');
    }
}

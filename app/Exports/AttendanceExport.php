<?php

namespace App\Exports;

use App\Models\Attendance;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AttendanceExport implements FromCollection, WithHeadings
{
    public function __construct(private readonly array $filters = [])
    {
    }

    public function collection()
    {
        return $this->query()
            ->get()
            ->map(fn (Attendance $attendance) => [
                'Date' => $attendance->date->format('Y-m-d'),
                'Student' => $attendance->student->user->name,
                'Class' => $attendance->classRoom->name . ' ' . ($attendance->classRoom->section ?? ''),
                'Subject' => $attendance->subject->name,
                'Teacher' => $attendance->teacher->user->name,
                'Status' => ucfirst($attendance->status),
                'Remarks' => $attendance->remarks,
            ]);
    }

    public function headings(): array
    {
        return ['Date', 'Student', 'Class', 'Subject', 'Teacher', 'Status', 'Remarks'];
    }

    private function query(): Builder
    {
        $query = Attendance::with(['student.user', 'classRoom', 'subject', 'teacher.user']);

        if (! empty($this->filters['class_id'])) {
            $query->where('class_id', $this->filters['class_id']);
        }
        if (! empty($this->filters['subject_id'])) {
            $query->where('subject_id', $this->filters['subject_id']);
        }
        if (! empty($this->filters['month'])) {
            $query->whereMonth('date', date('m', strtotime($this->filters['month'] . '-01')))
                ->whereYear('date', date('Y', strtotime($this->filters['month'] . '-01')));
        }

        return $query->orderByDesc('date');
    }
}

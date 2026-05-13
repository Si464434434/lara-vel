@extends('layouts.app')

@section('content')
<h2 class="mb-3">Mark Attendance</h2>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
        <select name="subject_id" class="form-select" required>
            <option value="">Select Subject</option>
            @foreach($subjects as $subject)
                <option value="{{ $subject->id }}" @selected($selectedSubjectId === $subject->id)>{{ $subject->name }} ({{ $subject->classRoom->name }} {{ $subject->classRoom->section }})</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4"><input type="date" name="date" value="{{ $selectedDate }}" class="form-control" required></div>
    <div class="col-md-2 d-grid"><button class="btn btn-outline-primary">Load</button></div>
</form>

@if($students->count())
<form method="POST" action="{{ route('teacher.attendance.store') }}">
    @csrf
    <input type="hidden" name="subject_id" value="{{ $selectedSubjectId }}">
    <input type="hidden" name="date" value="{{ $selectedDate }}">

    <div class="card"><div class="table-responsive"><table class="table mb-0 align-middle">
        <thead><tr><th>Student</th><th>Roll No</th><th>Status</th><th>Remarks</th></tr></thead>
        <tbody>
            @foreach($students as $student)
                @php($oldStatus = $existing[$student->id]->status ?? 'present')
                <tr>
                    <td>{{ $student->user->name }}</td>
                    <td>{{ $student->roll_no }}</td>
                    <td>
                        <select class="form-select" name="attendance[{{ $student->id }}][status]">
                            <option value="present" @selected($oldStatus==='present')>Present</option>
                            <option value="absent" @selected($oldStatus==='absent')>Absent</option>
                            <option value="late" @selected($oldStatus==='late')>Late</option>
                        </select>
                    </td>
                    <td><input class="form-control" name="attendance[{{ $student->id }}][remarks]" value="{{ $existing[$student->id]->remarks ?? '' }}"></td>
                </tr>
            @endforeach
        </tbody>
    </table></div></div>

    <button class="btn btn-primary mt-3">Save Attendance</button>
</form>
@endif
@endsection

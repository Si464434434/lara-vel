@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h2 class="mb-0">Attendance Reports</h2>
    <div class="d-flex gap-2">
        <a class="btn btn-success" href="{{ route('admin.attendance.export.excel', request()->query()) }}">Export Excel</a>
        <a class="btn btn-danger" href="{{ route('admin.attendance.export.pdf', request()->query()) }}">Export PDF</a>
    </div>
</div>

<form class="row g-2 mb-3" method="GET">
    <div class="col-md-4"><select name="class_id" class="form-select"><option value="">All Classes</option>@foreach($classes as $class)<option value="{{ $class->id }}" @selected((int)request('class_id')===$class->id)>{{ $class->name }} {{ $class->section }}</option>@endforeach</select></div>
    <div class="col-md-4"><select name="subject_id" class="form-select"><option value="">All Subjects</option>@foreach($subjects as $subject)<option value="{{ $subject->id }}" @selected((int)request('subject_id')===$subject->id)>{{ $subject->name }}</option>@endforeach</select></div>
    <div class="col-md-3"><input type="month" name="month" class="form-control" value="{{ request('month') }}"></div>
    <div class="col-md-1 d-grid"><button class="btn btn-outline-primary">Go</button></div>
</form>

<div class="card"><div class="table-responsive"><table class="table mb-0">
<thead><tr><th>Date</th><th>Student</th><th>Class</th><th>Subject</th><th>Teacher</th><th>Status</th><th>Remarks</th></tr></thead>
<tbody>
@forelse($attendance as $row)
<tr>
<td>{{ $row->date->format('d M Y') }}</td>
<td>{{ $row->student->user->name }}</td>
<td>{{ $row->classRoom->name }} {{ $row->classRoom->section }}</td>
<td>{{ $row->subject->name }}</td>
<td>{{ $row->teacher->user->name }}</td>
<td><span class="badge text-bg-{{ $row->status === 'present' ? 'success' : ($row->status === 'late' ? 'warning' : 'danger') }}">{{ ucfirst($row->status) }}</span></td>
<td>{{ $row->remarks }}</td>
</tr>
@empty <tr><td colspan="7" class="text-center py-3">No records found.</td></tr> @endforelse
</tbody>
</table></div></div>
<div class="mt-3">{{ $attendance->links() }}</div>
@endsection

@extends('layouts.app')

@section('content')
<h2 class="mb-3">Student Dashboard</h2>
<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="card stats-card"><div class="card-body"><small>Attendance Percentage</small><h4>{{ $percentage }}%</h4></div></div></div>
    <div class="col-md-4"><div class="card stats-card"><div class="card-body"><small>Class</small><h4>{{ $student->classRoom->name }} {{ $student->classRoom->section }}</h4></div></div></div>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4"><input type="month" name="month" class="form-control" value="{{ request('month') }}"></div>
    <div class="col-md-2 d-grid"><button class="btn btn-outline-primary">Filter</button></div>
</form>

<div class="card"><div class="table-responsive"><table class="table mb-0">
<thead><tr><th>Date</th><th>Subject</th><th>Teacher</th><th>Status</th><th>Remarks</th></tr></thead>
<tbody>
@forelse($history as $row)
<tr><td>{{ $row->date->format('d M Y') }}</td><td>{{ $row->subject->name }}</td><td>{{ $row->teacher->user->name }}</td><td>{{ ucfirst($row->status) }}</td><td>{{ $row->remarks }}</td></tr>
@empty <tr><td colspan="5" class="text-center py-3">No attendance history yet.</td></tr> @endforelse
</tbody>
</table></div></div>
<div class="mt-3">{{ $history->links() }}</div>
@endsection

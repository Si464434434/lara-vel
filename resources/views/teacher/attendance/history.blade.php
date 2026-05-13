@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Attendance History</h2>
    <form method="GET" class="d-flex gap-2">
        <input type="month" name="month" value="{{ request('month') }}" class="form-control">
        <button class="btn btn-outline-primary">Filter</button>
    </form>
</div>

<div class="card"><div class="table-responsive"><table class="table mb-0">
<thead><tr><th>Date</th><th>Student</th><th>Class</th><th>Subject</th><th>Status</th></tr></thead>
<tbody>
@forelse($records as $row)
<tr>
<td>{{ $row->date->format('d M Y') }}</td>
<td>{{ $row->student->user->name }}</td>
<td>{{ $row->classRoom->name }} {{ $row->classRoom->section }}</td>
<td>{{ $row->subject->name }}</td>
<td>{{ ucfirst($row->status) }}</td>
</tr>
@empty <tr><td colspan="5" class="text-center py-3">No records found.</td></tr> @endforelse
</tbody>
</table></div></div>
<div class="mt-3">{{ $records->links() }}</div>
@endsection

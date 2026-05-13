@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Teachers</h2>
    <a href="{{ route('admin.teachers.create') }}" class="btn btn-primary">Add Teacher</a>
</div>
<form class="row g-2 mb-3" method="GET">
    <div class="col-md-9"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by name/email/employee ID"></div>
    <div class="col-md-3 d-grid"><button class="btn btn-outline-primary">Search</button></div>
</form>
<div class="card"><div class="table-responsive"><table class="table mb-0">
<thead><tr><th>Name</th><th>Email</th><th>Employee ID</th><th>Specialization</th><th>Actions</th></tr></thead>
<tbody>
@forelse($teachers as $teacher)
<tr>
<td>{{ $teacher->user->name }}</td><td>{{ $teacher->user->email }}</td><td>{{ $teacher->employee_id }}</td><td>{{ $teacher->specialization }}</td>
<td class="d-flex gap-2"><a href="{{ route('admin.teachers.edit', $teacher) }}" class="btn btn-sm btn-warning">Edit</a>
<form method="POST" action="{{ route('admin.teachers.destroy', $teacher) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger" onclick="return confirm('Delete this teacher?')">Delete</button></form></td>
</tr>
@empty <tr><td colspan="5" class="text-center py-3">No teachers found.</td></tr> @endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $teachers->links() }}</div>
@endsection

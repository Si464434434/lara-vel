@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h2>Subjects</h2><a href="{{ route('admin.subjects.create') }}" class="btn btn-primary">Add Subject</a></div>
<form class="row g-2 mb-3" method="GET">
<div class="col-md-9"><select name="class_id" class="form-select"><option value="">All Classes</option>@foreach($classes as $class)<option value="{{ $class->id }}" @selected((int)request('class_id')===$class->id)>{{ $class->name }} {{ $class->section }}</option>@endforeach</select></div>
<div class="col-md-3 d-grid"><button class="btn btn-outline-primary">Filter</button></div>
</form>
<div class="card"><div class="table-responsive"><table class="table mb-0">
<thead><tr><th>Name</th><th>Code</th><th>Class</th><th>Teacher</th><th>Actions</th></tr></thead>
<tbody>@forelse($subjects as $subject)
<tr><td>{{ $subject->name }}</td><td>{{ $subject->code }}</td><td>{{ $subject->classRoom->name }} {{ $subject->classRoom->section }}</td><td>{{ $subject->teacher?->user?->name ?? 'N/A' }}</td>
<td class="d-flex gap-2"><a href="{{ route('admin.subjects.edit', $subject) }}" class="btn btn-sm btn-warning">Edit</a><form method="POST" action="{{ route('admin.subjects.destroy', $subject) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger" onclick="return confirm('Delete this subject?')">Delete</button></form></td></tr>
@empty <tr><td colspan="5" class="text-center py-3">No subjects found.</td></tr> @endforelse</tbody></table></div></div>
<div class="mt-3">{{ $subjects->links() }}</div>
@endsection

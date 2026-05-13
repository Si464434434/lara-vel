@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Classes</h2>
    <a href="{{ route('admin.classes.create') }}" class="btn btn-primary">Add Class</a>
</div>
<div class="card"><div class="table-responsive"><table class="table mb-0">
<thead><tr><th>Name</th><th>Section</th><th>Academic Year</th><th>Students</th><th>Subjects</th><th>Actions</th></tr></thead>
<tbody>
@forelse($classes as $class)
<tr>
<td>{{ $class->name }}</td><td>{{ $class->section }}</td><td>{{ $class->academic_year }}</td><td>{{ $class->students_count }}</td><td>{{ $class->subjects_count }}</td>
<td class="d-flex gap-2"><a class="btn btn-sm btn-warning" href="{{ route('admin.classes.edit', $class) }}">Edit</a>
<form method="POST" action="{{ route('admin.classes.destroy', $class) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger" onclick="return confirm('Delete this class?')">Delete</button></form></td>
</tr>
@empty <tr><td colspan="6" class="text-center py-3">No classes found.</td></tr> @endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $classes->links() }}</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Students</h2>
    <a href="{{ route('admin.students.create') }}" class="btn btn-primary">Add Student</a>
</div>

<form class="row g-2 mb-3" method="GET">
    <div class="col-md-5">
        <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Search by name, email, roll, admission">
    </div>
    <div class="col-md-4">
        <select name="class_id" class="form-select">
            <option value="">All Classes</option>
            @foreach($classes as $class)
                <option value="{{ $class->id }}" @selected((int) request('class_id') === $class->id)>{{ $class->name }} {{ $class->section }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3 d-grid">
        <button class="btn btn-outline-primary">Filter</button>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Name</th><th>Email</th><th>Class</th><th>Roll</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $student->user->name }}</td>
                    <td>{{ $student->user->email }}</td>
                    <td>{{ $student->classRoom->name }} {{ $student->classRoom->section }}</td>
                    <td>{{ $student->roll_no }}</td>
                    <td class="d-flex gap-2">
                        <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.students.destroy', $student) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this student?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center py-3">No students found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $students->links() }}</div>
@endsection

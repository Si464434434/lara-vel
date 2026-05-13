@extends('layouts.app')

@section('content')
<h2 class="mb-3">Edit Subject</h2>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('admin.subjects.update', $subject) }}" class="row g-3">
@csrf @method('PUT')
<div class="col-md-6"><label class="form-label">Subject Name</label><input name="name" class="form-control" value="{{ old('name', $subject->name) }}" required></div>
<div class="col-md-6"><label class="form-label">Code</label><input name="code" class="form-control" value="{{ old('code', $subject->code) }}" required></div>
<div class="col-md-6"><label class="form-label">Class</label><select name="class_id" class="form-select" required>@foreach($classes as $class)<option value="{{ $class->id }}" @selected($subject->class_id===$class->id)>{{ $class->name }} {{ $class->section }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Teacher</label><select name="teacher_id" class="form-select"><option value="">Not Assigned</option>@foreach($teachers as $teacher)<option value="{{ $teacher->id }}" @selected($subject->teacher_id===$teacher->id)>{{ $teacher->user->name }}</option>@endforeach</select></div>
<div class="col-12"><button class="btn btn-primary">Update</button></div>
</form>
</div></div>
@endsection

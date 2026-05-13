@extends('layouts.app')

@section('content')
<h2 class="mb-3">Add Subject</h2>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('admin.subjects.store') }}" class="row g-3">
@csrf
<div class="col-md-6"><label class="form-label">Subject Name</label><input name="name" class="form-control" value="{{ old('name') }}" required></div>
<div class="col-md-6"><label class="form-label">Code</label><input name="code" class="form-control" value="{{ old('code') }}" required></div>
<div class="col-md-6"><label class="form-label">Class</label><select name="class_id" class="form-select" required>@foreach($classes as $class)<option value="{{ $class->id }}">{{ $class->name }} {{ $class->section }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Teacher</label><select name="teacher_id" class="form-select"><option value="">Not Assigned</option>@foreach($teachers as $teacher)<option value="{{ $teacher->id }}">{{ $teacher->user->name }}</option>@endforeach</select></div>
<div class="col-12"><button class="btn btn-primary">Save</button></div>
</form>
</div></div>
@endsection

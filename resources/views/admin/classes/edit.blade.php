@extends('layouts.app')

@section('content')
<h2 class="mb-3">Edit Class</h2>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('admin.classes.update', $classRoom) }}" class="row g-3">
@csrf @method('PUT')
<div class="col-md-4"><label class="form-label">Class Name</label><input name="name" class="form-control" value="{{ old('name', $classRoom->name) }}" required></div>
<div class="col-md-4"><label class="form-label">Section</label><input name="section" class="form-control" value="{{ old('section', $classRoom->section) }}"></div>
<div class="col-md-4"><label class="form-label">Academic Year</label><input name="academic_year" class="form-control" value="{{ old('academic_year', $classRoom->academic_year) }}" required></div>
<div class="col-12"><button class="btn btn-primary">Update</button></div>
</form></div></div>
@endsection

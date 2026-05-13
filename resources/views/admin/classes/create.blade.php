@extends('layouts.app')

@section('content')
<h2 class="mb-3">Add Class</h2>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('admin.classes.store') }}" class="row g-3">
@csrf
<div class="col-md-4"><label class="form-label">Class Name</label><input name="name" class="form-control" value="{{ old('name') }}" required></div>
<div class="col-md-4"><label class="form-label">Section</label><input name="section" class="form-control" value="{{ old('section') }}"></div>
<div class="col-md-4"><label class="form-label">Academic Year</label><input name="academic_year" class="form-control" value="{{ old('academic_year', date('Y').'-'.(date('Y')+1)) }}" required></div>
<div class="col-12"><button class="btn btn-primary">Save</button></div>
</form></div></div>
@endsection

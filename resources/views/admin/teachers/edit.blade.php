@extends('layouts.app')

@section('content')
<h2 class="mb-3">Edit Teacher</h2>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('admin.teachers.update', $teacher) }}" class="row g-3">
@csrf @method('PUT')
<div class="col-md-6"><label class="form-label">Name</label><input name="name" class="form-control" value="{{ old('name', $teacher->user->name) }}" required></div>
<div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $teacher->user->email) }}" required></div>
<div class="col-md-6"><label class="form-label">New Password (optional)</label><input type="password" name="password" class="form-control"></div>
<div class="col-md-6"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control"></div>
<div class="col-md-4"><label class="form-label">Employee ID</label><input name="employee_id" class="form-control" value="{{ old('employee_id', $teacher->employee_id) }}" required></div>
<div class="col-md-4"><label class="form-label">Phone</label><input name="phone" class="form-control" value="{{ old('phone', $teacher->phone) }}"></div>
<div class="col-md-4"><label class="form-label">Specialization</label><input name="specialization" class="form-control" value="{{ old('specialization', $teacher->specialization) }}"></div>
<div class="col-12"><button class="btn btn-primary">Update</button></div>
</form>
</div></div>
@endsection

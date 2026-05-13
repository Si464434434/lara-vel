@extends('layouts.app')

@section('content')
<h2 class="mb-3">Edit Student</h2>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('admin.students.update', $student) }}" class="row g-3">
    @csrf @method('PUT')
    <div class="col-md-6"><label class="form-label">Name</label><input name="name" class="form-control" value="{{ old('name', $student->user->name) }}" required></div>
    <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $student->user->email) }}" required></div>
    <div class="col-md-6"><label class="form-label">New Password (optional)</label><input type="password" name="password" class="form-control"></div>
    <div class="col-md-6"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control"></div>
    <div class="col-md-4"><label class="form-label">Class</label>
        <select name="class_id" class="form-select" required>
            @foreach($classes as $class)
                <option value="{{ $class->id }}" @selected($student->class_id === $class->id)>{{ $class->name }} {{ $class->section }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4"><label class="form-label">Roll No</label><input name="roll_no" class="form-control" value="{{ old('roll_no', $student->roll_no) }}" required></div>
    <div class="col-md-4"><label class="form-label">Admission No</label><input name="admission_no" class="form-control" value="{{ old('admission_no', $student->admission_no) }}" required></div>
    <div class="col-md-6"><label class="form-label">Phone</label><input name="phone" class="form-control" value="{{ old('phone', $student->phone) }}"></div>
    <div class="col-md-6"><label class="form-label">Address</label><input name="address" class="form-control" value="{{ old('address', $student->address) }}"></div>
    <div class="col-12 d-flex gap-2">
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
</div></div>
@endsection

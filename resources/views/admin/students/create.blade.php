@extends('layouts.app')

@section('content')
<h2 class="mb-3">Add Student</h2>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('admin.students.store') }}" class="row g-3">
    @csrf
    <div class="col-md-6"><label class="form-label">Name</label><input name="name" class="form-control" value="{{ old('name') }}" required></div>
    <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
    <div class="col-md-6"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control" required></div>
    <div class="col-md-4"><label class="form-label">Class</label>
        <select name="class_id" class="form-select" required>
            <option value="">Choose...</option>
            @foreach($classes as $class)
                <option value="{{ $class->id }}">{{ $class->name }} {{ $class->section }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4"><label class="form-label">Roll No</label><input name="roll_no" class="form-control" value="{{ old('roll_no') }}" required></div>
    <div class="col-md-4"><label class="form-label">Admission No</label><input name="admission_no" class="form-control" value="{{ old('admission_no') }}" required></div>
    <div class="col-md-6"><label class="form-label">Phone</label><input name="phone" class="form-control" value="{{ old('phone') }}"></div>
    <div class="col-md-6"><label class="form-label">Address</label><input name="address" class="form-control" value="{{ old('address') }}"></div>
    <div class="col-12 d-flex gap-2">
        <button class="btn btn-primary">Save</button>
        <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
</div></div>
@endsection

@extends('layouts.app')

@section('content')
<h2 class="mb-3">My Profile</h2>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('student.profile.update') }}" class="row g-3">
@csrf
<div class="col-md-6"><label class="form-label">Name</label><input name="name" class="form-control" value="{{ old('name', $student->user->name) }}" required></div>
<div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $student->user->email) }}" required></div>
<div class="col-md-6"><label class="form-label">Phone</label><input name="phone" class="form-control" value="{{ old('phone', $student->phone) }}"></div>
<div class="col-md-6"><label class="form-label">Address</label><input name="address" class="form-control" value="{{ old('address', $student->address) }}"></div>
<div class="col-md-6"><label class="form-label">New Password (optional)</label><input type="password" name="password" class="form-control"></div>
<div class="col-md-6"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control"></div>
<div class="col-12"><button class="btn btn-primary">Update Profile</button></div>
</form>
</div></div>
@endsection

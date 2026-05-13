@extends('layouts.app')

@section('content')
<h2 class="mb-3">Teacher Dashboard</h2>
<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="card stats-card"><div class="card-body"><small>Assigned Subjects</small><h4>{{ $subjects->count() }}</h4></div></div></div>
    <div class="col-md-4"><div class="card stats-card"><div class="card-body"><small>Attendance Marked Today</small><h4>{{ $todayMarked }}</h4></div></div></div>
</div>
<div class="card">
    <div class="card-body">
        <h5>Your Subjects</h5>
        <ul class="mb-0">
            @forelse($subjects as $subject)
                <li>{{ $subject->name }} ({{ $subject->classRoom->name }} {{ $subject->classRoom->section }})</li>
            @empty
                <li>No subject assigned yet.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection

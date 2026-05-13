@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Admin Dashboard</h2>
    <span class="text-secondary">{{ now()->format('d M Y') }}</span>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card stats-card"><div class="card-body"><small>Total Students</small><h4>{{ $stats['students'] }}</h4></div></div></div>
    <div class="col-md-3"><div class="card stats-card"><div class="card-body"><small>Total Teachers</small><h4>{{ $stats['teachers'] }}</h4></div></div></div>
    <div class="col-md-3"><div class="card stats-card"><div class="card-body"><small>Total Classes</small><h4>{{ $stats['classes'] }}</h4></div></div></div>
    <div class="col-md-3"><div class="card stats-card"><div class="card-body"><small>Attendance Today</small><h4>{{ $stats['attendance_today'] }}</h4></div></div></div>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="mb-3">Monthly Attendance Trend</h5>
        <canvas id="attendanceChart" height="90"></canvas>
    </div>
</div>
@endsection

@push('scripts')
<script>
const ctx = document.getElementById('attendanceChart');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: @json($chartLabels),
        datasets: [{
            label: 'Attendance Entries',
            data: @json($chartValues),
            borderWidth: 1
        }]
    },
    options: { responsive: true, maintainAspectRatio: false }
});
</script>
@endpush

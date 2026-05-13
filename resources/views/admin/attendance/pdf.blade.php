<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Attendance PDF Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 6px; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>
<h3>Attendance Report</h3>
<table>
    <thead>
        <tr>
            <th>Date</th>
            <th>Student</th>
            <th>Class</th>
            <th>Subject</th>
            <th>Teacher</th>
            <th>Status</th>
            <th>Remarks</th>
        </tr>
    </thead>
    <tbody>
        @foreach($records as $row)
            <tr>
                <td>{{ $row['Date'] }}</td>
                <td>{{ $row['Student'] }}</td>
                <td>{{ $row['Class'] }}</td>
                <td>{{ $row['Subject'] }}</td>
                <td>{{ $row['Teacher'] }}</td>
                <td>{{ $row['Status'] }}</td>
                <td>{{ $row['Remarks'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
</body>
</html>

{{-- ================================================
resources/views/exports/student-attendance.blade.php
================================================ --}}
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1a1a1a; }
    .header { background: #1d4ed8; color: white; padding: 14px 20px; margin-bottom: 12px; }
    .header h1 { font-size: 14px; font-weight: bold; }
    .header p  { font-size: 9px; margin-top: 3px; opacity: 0.85; }
    .student-card { margin: 0 20px 16px; padding: 10px 14px;
                    background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 6px; }
    .student-card h2 { font-size: 12px; font-weight: bold; color: #1e40af; }
    .student-card p  { font-size: 9px; color: #3b82f6; margin-top: 2px; }
    .meta { padding: 0 20px 12px; }
    .meta span { font-size: 9px; color: #555; margin-right: 20px; }
    table { width: calc(100% - 40px); border-collapse: collapse; margin: 0 20px; }
    th { background: #eff6ff; color: #1d4ed8; font-size: 8.5px; font-weight: bold;
         text-transform: uppercase; padding: 6px 8px; text-align: left;
         border-bottom: 2px solid #bfdbfe; }
    td { padding: 6px 8px; font-size: 9px; border-bottom: 1px solid #f1f5f9; }
    tr:nth-child(even) td { background: #f8fafc; }
    .num { text-align: center; }
    .bold { font-weight: bold; }
    .teal { color: #0f766e; font-weight: bold; }
    .amber { color: #b45309; font-weight: bold; }
    .red { color: #dc2626; font-weight: bold; }
    .footer { margin-top: 16px; padding: 8px 20px; border-top: 1px solid #e2e8f0;
              font-size: 8px; color: #94a3b8; text-align: right; }
</style>
</head>
<body>

<div class="header">
    <h1>{{ $institute }}</h1>
    <p>Student Attendance Record &nbsp;·&nbsp; {{ $period }}</p>
</div>

<div class="student-card">
    <h2>{{ $student->name }}</h2>
    <p>{{ $student->registration_number }} &nbsp;·&nbsp; {{ $student->programme->name }}</p>
</div>

<div class="meta">
    <span>Generated: <strong>{{ $generated_at }}</strong></span>
    <span>Units: <strong>{{ $rows->count() }}</strong></span>
</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Course Unit</th>
            <th>Programme</th>
            <th>Period</th>
            <th>Type</th>
            <th class="num">Present</th>
            <th class="num">Absent</th>
            <th class="num">Late</th>
            <th class="num">Excused</th>
            <th class="num">Sessions</th>
            <th class="num">%</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rows as $i => $row)
        @php
            $pct = $row->percentage;
            $cls = $pct >= 75 ? 'teal' : ($pct >= 50 ? 'amber' : 'red');
        @endphp
        <tr>
            <td class="num">{{ $i + 1 }}</td>
            <td class="bold">{{ $row->unit_name }}</td>
            <td>{{ $row->programme }}</td>
            <td>{{ $row->academic_year }}<br><small>{{ $row->semester }}</small></td>
            <td>{{ $row->type }}</td>
            <td class="num teal">{{ $row->present }}</td>
            <td class="num red">{{ $row->absent }}</td>
            <td class="num amber">{{ $row->late }}</td>
            <td class="num">{{ $row->excused }}</td>
            <td class="num">{{ $row->total_sessions }}</td>
            <td class="num {{ $cls }}">{{ $pct }}%</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">{{ $institute }} &nbsp;·&nbsp; Attendance Management System</div>
</body>
</html>

{{-- ================================================
resources/views/exports/cross-programme.blade.php
================================================ --}}
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1a1a1a; }
    .header { background: #1d4ed8; color: white; padding: 14px 20px; margin-bottom: 16px; }
    .header h1 { font-size: 14px; font-weight: bold; }
    .header p  { font-size: 9px; margin-top: 3px; opacity: 0.85; }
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
    <p>Cross-Programme Attendance Comparison &nbsp;·&nbsp; {{ $period }}</p>
</div>

<div class="meta">
    <span>Generated: <strong>{{ $generated_at }}</strong></span>
    <span>Programmes: <strong>{{ $rows->count() }}</strong></span>
</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Code</th>
            <th>Programme</th>
            <th>Department</th>
            <th>Level</th>
            <th class="num">Enrolled</th>
            <th class="num">Sessions</th>
            <th class="num">Closed</th>
            <th class="num">Avg Attendance</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rows as $i => $row)
        @php
            $pct = $row->avg_attendance;
            $cls = is_null($pct) ? '' : ($pct >= 75 ? 'teal' : ($pct >= 50 ? 'amber' : 'red'));
        @endphp
        <tr>
            <td class="num">{{ $i + 1 }}</td>
            <td class="bold">{{ $row->code }}</td>
            <td>{{ $row->name }}</td>
            <td>{{ $row->department }}</td>
            <td>{{ $row->level }}</td>
            <td class="num">{{ $row->enrolled }}</td>
            <td class="num">{{ $row->total_sessions }}</td>
            <td class="num">{{ $row->closed_sessions }}</td>
            <td class="num {{ $cls }}">{{ is_null($pct) ? '—' : $pct . '%' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">{{ $institute }} &nbsp;·&nbsp; Attendance Management System</div>
</body>
</html>

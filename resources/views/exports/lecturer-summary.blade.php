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
    .meta { padding: 0 20px 12px; display: flex; gap: 24px; }
    .meta span { font-size: 9px; color: #555; }
    .meta strong { color: #1a1a1a; }
    table { width: 100%; border-collapse: collapse; margin: 0 20px; width: calc(100% - 40px); }
    th { background: #eff6ff; color: #1d4ed8; font-size: 8.5px; font-weight: bold;
         text-transform: uppercase; padding: 6px 8px; text-align: left;
         border-bottom: 2px solid #bfdbfe; }
    td { padding: 6px 8px; font-size: 9px; border-bottom: 1px solid #f1f5f9; vertical-align: top; }
    tr:nth-child(even) td { background: #f8fafc; }
    .num { text-align: center; }
    .bold { font-weight: bold; }
    .blue { color: #1d4ed8; }
    .footer { margin-top: 16px; padding: 8px 20px; border-top: 1px solid #e2e8f0;
              font-size: 8px; color: #94a3b8; text-align: right; }
</style>
</head>
<body>

<div class="header">
    <h1>{{ $institute }}</h1>
    <p>Lecturer Teaching Summary &nbsp;·&nbsp; {{ $period }}</p>
</div>

<div class="meta">
    <span>Generated: <strong>{{ $generated_at }}</strong></span>
    <span>Total Lecturers: <strong>{{ $rows->count() }}</strong></span>
</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Lecturer</th>
            <th>Staff No.</th>
            <th>Department</th>
            <th class="num">Sessions</th>
            <th class="num">Closed</th>
            <th class="num">Hours</th>
            <th class="num">Units</th>
            <th>Programmes</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rows as $i => $row)
        <tr>
            <td class="num">{{ $i + 1 }}</td>
            <td class="bold">{{ $row->name }}</td>
            <td>{{ $row->staff_number }}</td>
            <td>{{ $row->department }}</td>
            <td class="num">{{ $row->total_sessions }}</td>
            <td class="num">{{ $row->closed_sessions }}</td>
            <td class="num blue bold">{{ $row->total_hours }}h</td>
            <td class="num">{{ $row->units_taught }}</td>
            <td>{{ $row->programmes }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">{{ $institute }} &nbsp;·&nbsp; Attendance Management System</div>
</body>
</html>






<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <style>
        @page {
            margin: 28px 32px 38px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #334155;
            line-height: 1.45;
        }

        * {
            box-sizing: border-box;
        }

        /* HEADER */

        .header {
            background: #172b4d;
            color: #ffffff;
            padding: 17px 19px;
            margin-bottom: 17px;
        }

        .header-top {
            color: #b8c8df;
            font-size: 8px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .header h1 {
            font-size: 21px;
            margin: 7px 0 4px;
            color: #ffffff;
        }

        .header-description {
            color: #d2dbea;
            font-size: 9px;
        }

        .header-meta {
            margin-top: 13px;
            padding-top: 9px;
            border-top: 1px solid #405572;
            color: #d2dbea;
            font-size: 8px;
        }

        /* SECTION */

        .section {
            margin-bottom: 17px;
        }

        .section-header {
            border-bottom: 1px solid #dce3ec;
            padding-bottom: 6px;
            margin-bottom: 9px;
        }

        .section-title {
            color: #172b4d;
            font-size: 11px;
            font-weight: bold;
        }

        .section-subtitle {
            color: #94a3b8;
            font-size: 8px;
            margin-top: 2px;
        }

        /* OVERVIEW */

        .overview {
            width: 100%;
            border-collapse: collapse;
        }

        .overview td {
            width: 50%;
            padding: 6px 10px 6px 0;
            border-bottom: 1px solid #edf1f5;
        }

        .field-label {
            color: #94a3b8;
            font-size: 8px;
            display: block;
        }

        .field-value {
            color: #26364a;
            font-weight: bold;
            font-size: 9px;
        }

        /* PERFORMANCE */

        .performance {
            width: 100%;
            border-collapse: separate;
            border-spacing: 5px 0;
            margin: 0 -5px;
        }

        .performance td {
            width: 25%;
            padding: 9px;
            background: #f4f7fb;
            border: 1px solid #e8edf4;
        }

        .number {
            color: #172b4d;
            font-size: 19px;
            font-weight: bold;
        }

        .metric-label {
            color: #8492a6;
            font-size: 7px;
            text-transform: uppercase;
        }

        .progress-row {
            margin-top: 11px;
        }

        .progress-info {
            margin-bottom: 5px;
        }

        .progress-track {
            background: #e8edf4;
            height: 7px;
            width: 100%;
        }

        .progress-fill {
            height: 7px;
            background: #4569a5;
        }

        /* TABLES */

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table thead {
            display: table-header-group;
        }

        .data-table th {
            background: #f0f3f8;
            color: #64748b;
            text-align: left;
            padding: 8px 7px;
            font-size: 7px;
            text-transform: uppercase;
            border-bottom: 1px solid #dce3ec;
        }

        .data-table td {
            padding: 8px 7px;
            border-bottom: 1px solid #e9edf2;
            font-size: 8px;
        }

        .data-table tr {
            page-break-inside: avoid;
        }

        /* STATUS */

        .status {
            font-weight: bold;
        }

        .status-completed {
            color: #16845b;
        }

        .status-pending {
            color: #b7791f;
        }

        .status-progress {
            color: #3477bd;
        }

        .status-other {
            color: #64748b;
        }

        .empty {
            padding: 10px;
            background: #f8fafc;
            color: #94a3b8;
        }

        /* FOOTER */

        .footer {
            position: fixed;
            bottom: -25px;
            left: 0;
            right: 0;
            border-top: 1px solid #e2e8f0;
            padding-top: 6px;
            color: #94a3b8;
            font-size: 7px;
        }
    </style>
</head>

<body>

@php
    $tasks = $project->tasks;

    $totalTasks = $tasks->count();

    $completedTasks = $tasks->where('status', 'completed')->count();

    $pendingTasks = $tasks->where('status', 'pending')->count();

    $inProgressTasks = $tasks->where('status', 'in_progress')->count();

    $progress = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
@endphp

{{-- PROJECT HEADER --}}

<div class="header">
    <div class="header-top">
        Project Management System / Project Report
    </div>

    <h1>{{ $project->name }}</h1>

    <div class="header-description">
        {{ $project->description ?? 'No project description available.' }}
    </div>

    <div class="header-meta">
        PROJECT #{{ $project->id }}
        &nbsp;&nbsp; | &nbsp;&nbsp;
        GENERATED {{ now()->format('d M Y') }}
        &nbsp;&nbsp; | &nbsp;&nbsp;
        {{ strtoupper($project->status ?? 'N/A') }}
    </div>
</div>


{{-- PROJECT OVERVIEW --}}

<div class="section">

    <div class="section-header">
        <div class="section-title">Project Overview</div>
        <div class="section-subtitle">
            General project information and ownership
        </div>
    </div>

    <table class="overview">
        <tr>
            <td>
                <span class="field-label">Project Manager</span>
                <span class="field-value">
                    {{ $project->manager->name ?? 'Not assigned' }}
                </span>
            </td>

            <td>
                <span class="field-label">Manager Email</span>
                <span class="field-value">
                    {{ $project->manager->email ?? 'N/A' }}
                </span>
            </td>
        </tr>

        <tr>
            <td>
                <span class="field-label">Start Date</span>
                <span class="field-value">
                    {{ $project->start_date?->format('d M Y') ?? 'N/A' }}
                </span>
            </td>

            <td>
                <span class="field-label">End Date</span>
                <span class="field-value">
                    {{ $project->end_date?->format('d M Y') ?? 'N/A' }}
                </span>
            </td>
        </tr>

        <tr>
            <td>
                <span class="field-label">Team Members</span>
                <span class="field-value">
                    {{ $project->employees->count() }} Employees
                </span>
            </td>

            <td>
                <span class="field-label">Total Tasks</span>
                <span class="field-value">
                    {{ $totalTasks }} Tasks
                </span>
            </td>
        </tr>
    </table>

</div>


{{-- PERFORMANCE --}}

<div class="section">

    <div class="section-header">
        <div class="section-title">Project Performance</div>
        <div class="section-subtitle">
            Task completion and current workload
        </div>
    </div>

    <table class="performance">
        <tr>
            <td>
                <div class="number">{{ $totalTasks }}</div>
                <div class="metric-label">Total Tasks</div>
            </td>

            <td>
                <div class="number">{{ $completedTasks }}</div>
                <div class="metric-label">Completed</div>
            </td>

            <td>
                <div class="number">{{ $inProgressTasks }}</div>
                <div class="metric-label">In Progress</div>
            </td>

            <td>
                <div class="number">{{ $pendingTasks }}</div>
                <div class="metric-label">Pending</div>
            </td>
        </tr>
    </table>

    <div class="progress-row">
        <table width="100%">
            <tr>
                <td>
                    <strong>Completion Rate</strong>
                </td>
                <td align="right">
                    <strong>{{ $progress }}%</strong>
                </td>
            </tr>
        </table>

        <div class="progress-track">
            <div class="progress-fill"
                 style="width: {{ $progress }}%;">
            </div>
        </div>
    </div>

</div>


{{-- TEAM --}}

<div class="section">

    <div class="section-header">
        <div class="section-title">Project Team</div>
        <div class="section-subtitle">
            Employees assigned to this project
        </div>
    </div>

    @if($project->employees->count() > 0)

        <table class="data-table">
            <thead>
                <tr>
                    <th width="8%">#</th>
                    <th width="42%">Employee Name</th>
                    <th width="50%">Email Address</th>
                </tr>
            </thead>

            <tbody>
                @foreach($project->employees as $index => $employee)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $employee->name }}</strong></td>
                        <td>{{ $employee->email }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @else
        <div class="empty">No employees assigned to this project.</div>
    @endif

</div>


{{-- TASKS --}}

<div class="section">

    <div class="section-header">
        <div class="section-title">Task Register</div>
        <div class="section-subtitle">
            Task assignments, priorities and deadlines
        </div>
    </div>

    @if($tasks->count() > 0)

        <table class="data-table">
            <thead>
                <tr>
                    <th width="7%">#</th>
                    <th width="33%">Task Name</th>
                    <th width="25%">Assigned To</th>
                    <th width="19%">Status</th>
                    <th width="16%">End Date</th>
                </tr>
            </thead>

            <tbody>
                @foreach($tasks as $index => $task)
                    @php
                        $statusClass = match ($task->status) {
                            'completed' => 'status-completed',
                            'pending' => 'status-pending',
                            'in_progress' => 'status-progress',
                            default => 'status-other',
                        };
                    @endphp

                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $task->name }}</strong>
                        </td>
                        <td>
                            {{ $task->employee->name ?? 'Unassigned' }}
                        </td>
                        <td>
                            <span class="status {{ $statusClass }}">
                                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                            </span>
                        </td>
                        <td>
                            {{ $task->end_date?->format('d M Y') ?? 'N/A' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @else
        <div class="empty">No tasks available for this project.</div>
    @endif

</div>


<div class="footer">
    PROJECT MANAGEMENT SYSTEM
    &nbsp; | &nbsp;
    CONFIDENTIAL DOCUMENT
    &nbsp; | &nbsp;
    PR-{{ $project->id }}
</div>

</body>
</html>

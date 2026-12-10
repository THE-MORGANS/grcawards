@extends('layouts.admin.master')

@section('title', 'Judge Audit Log')

@section('style')
<style>
    .audit-wrapper { max-width: 1200px; }
    .audit-header { margin-bottom: 1.5rem; }
    .audit-header h1 { font-size: 22px; font-weight: 700; color: #1a1a1a; margin-bottom: 4px; }
    .audit-header p { color: #5c5443; font-size: 13.5px; margin: 0; }

    .audit-card { background: #fff; border-radius: 0; box-shadow: none; border: 1px solid #e4ddcd; }
    .audit-filter-bar { padding: 16px 20px; border-bottom: 1px solid #e4ddcd; display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .audit-filter-bar select { max-width: 220px; }

    .audit-table { width: 100%; border-collapse: collapse; }
    .audit-table thead th {
        background: #faf7f0; font-size: 11px; font-weight: 700;  
        color: #5c5443; padding: 12px 20px; text-align: left; border-bottom: 1px solid #e4ddcd;
    }
    .audit-table tbody td { padding: 14px 20px; border-bottom: 1px solid #faf7f0; font-size: 13.5px; vertical-align: middle; }
    .audit-table tbody tr:last-child td { border-bottom: none; }
    .audit-table tbody tr:hover { background: #faf7f0; }

    .judge-cell { display: flex; align-items: center; gap: 10px; }
    .judge-avatar {
        width: 34px; height: 34px; border-radius: 0; background: #faf7f0; color: #8a5c05;
        display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; flex-shrink: 0;
    }
    .judge-name { font-weight: 600; color: #1a1a1a; }
    .judge-email { font-size: 12px; color: #5c5443; }

    .event-badge {
        display: inline-flex; align-items: center; gap: 5px; font-size: 11px; font-weight: 700;
          padding: 4px 11px; border-radius: 0;
    }
    .event-badge.login { background: rgba(31,122,77,.1); color: #1f7a4d; }
    .event-badge.logout { background: rgba(224,181,91,.15); color: #5c5443; }
    .event-badge.vote { background: rgba(224,181,91,0.18); color: #8a5c05; }

    .audit-award { color: #1a1a1a; }
    .audit-award small { display: block; color: #5c5443; font-size: 11.5px; }
    .audit-muted { color: #5c5443; }

    .audit-empty { padding: 60px 20px; text-align: center; color: #5c5443; }
    .audit-empty i { font-size: 40px; display: block; margin-bottom: 10px; opacity: .5; }

    .audit-pagination { padding: 16px 20px; }
</style>
@endsection

@section('content')
<div class="audit-wrapper">
    <div class="audit-header">
        <h1>Judge Audit Log</h1>
        <p>Login, logout and voting activity for judges — vote entries record which award was voted on, not the scores given.</p>
    </div>

    <div class="audit-card">
        <form method="GET" class="audit-filter-bar">
            <label for="event" class="mb-0 fw-semibold" style="font-size: 13px; color: #5c5443;">Event</label>
            <select name="event" id="event" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="" {{ !$eventFilter ? 'selected' : '' }}>All events</option>
                <option value="login" {{ $eventFilter === 'login' ? 'selected' : '' }}>Login</option>
                <option value="logout" {{ $eventFilter === 'logout' ? 'selected' : '' }}>Logout</option>
                <option value="vote" {{ $eventFilter === 'vote' ? 'selected' : '' }}>Vote</option>
            </select>
            @if($eventFilter)
            <a href="{{ route('admin.audit_logs', $award_program) }}" class="btn btn-sm btn-light">Clear</a>
            @endif
        </form>

        @if($logs->isEmpty())
        <div class="audit-empty">
            <i class="mdi mdi-shield-search"></i>
            No audit activity recorded yet.
        </div>
        @else
        <div class="table-responsive">
            <table class="audit-table">
                <thead>
                    <tr>
                        <th>Judge</th>
                        <th>Event</th>
                        <th>Award</th>
                        <th>Date &amp; Time</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                    <tr>
                        <td>
                            <div class="judge-cell">
                                <div class="judge-avatar">{{ $log->judge?->initials ?? '?' }}</div>
                                <div>
                                    <div class="judge-name">{{ $log->judge?->fullname ?? 'Unknown judge' }}</div>
                                    <div class="judge-email">{{ $log->judge?->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="event-badge {{ $log->event }}">
                                <i class="mdi mdi-{{ $log->event === 'login' ? 'login' : ($log->event === 'logout' ? 'logout' : 'check-decagram-outline') }}"></i>
                                {{ $log->event }}
                            </span>
                        </td>
                        <td>
                            @if($log->award)
                            <div class="audit-award">
                                {{ $log->award->name }}
                                <small>{{ $log->award->sector?->name }}</small>
                            </div>
                            @else
                            <span class="audit-muted">&mdash;</span>
                            @endif
                        </td>
                        <td>{{ $log->created_at->format('d M Y, h:i A') }}</td>
                        <td class="audit-muted">{{ $log->ip_address ?: '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="audit-pagination">
            {{ $logs->links('pagination::bootstrap-4') }}
        </div>
        @endif
    </div>
</div>
@endsection

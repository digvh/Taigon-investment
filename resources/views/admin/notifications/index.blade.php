@extends('layouts.app')

@section('title', 'Notifications & Channels - Admin')

@section('content')
<div class="admin-page" style="padding: 1rem 0;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
        <div>
            <h1 style="font-size:1.8rem; font-weight:800;"><i class="fas fa-bell" style="color:var(--emerald-bright);"></i> Notification Channels &amp; Logs</h1>
            <p style="color:var(--text-light);">Configure Email, SMS, and WhatsApp notifications, inspect provider readiness, and review delivery logs</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn-secondary">Dashboard</a>
    </div>

    <!-- Real Channel Readiness Cards -->
    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap:1rem; margin-bottom:1.5rem;">
        @foreach($channels as $chKey => $ch)
            <div class="card">
                <div class="card-body">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.45rem;">
                        <strong>{{ $ch['label'] }}</strong>
                        @if($ch['configured'] && $ch['enabled'])
                            <span style="padding:0.2rem 0.6rem; border-radius:999px; font-size:0.75rem; background:rgba(16,185,129,0.2); color:#6ee7b7; font-weight:700;">Ready</span>
                        @elseif(!$ch['configured'])
                            <span style="padding:0.2rem 0.6rem; border-radius:999px; font-size:0.75rem; background:rgba(245,158,11,0.2); color:#fcd34d; font-weight:700;">Not Configured</span>
                        @else
                            <span style="padding:0.2rem 0.6rem; border-radius:999px; font-size:0.75rem; background:rgba(148,163,184,0.2); color:#cbd5e1; font-weight:700;">Disabled</span>
                        @endif
                    </div>
                    <div style="font-size:0.8rem; color:var(--text-light);">
                        Driver: <code>{{ $ch['driver'] }}</code>
                        @if(!$ch['configured'])
                            <div style="margin-top:0.35rem; color:#fde68a;">External API credentials are not configured yet. Messages on this channel are logged as skipped rather than falsely sent.</div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Settings Toggles -->
    <div class="card" style="margin-bottom:1.5rem;">
        <div class="card-body">
            <h2 style="font-size:1.1rem; font-weight:700; color:var(--emerald-bright); margin-bottom:1rem;">Channel &amp; Event Notification Settings</h2>
            <form action="{{ route('admin.notifications.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap:1.5rem; margin-bottom:1.25rem;">
                    <div>
                        <h3 style="font-size:0.95rem; margin-bottom:0.75rem; color:#f8fafc;">Delivery Channels</h3>
                        <div style="display:grid; gap:0.65rem;">
                            @foreach($channelSettings as $s)
                                <label style="display:flex; align-items:flex-start; gap:0.65rem; padding:0.7rem; border-radius:0.65rem; background:rgba(255,255,255,0.03); border:1px solid rgba(255,255,255,0.08); cursor:pointer;">
                                    <input type="checkbox" name="settings[{{ $s->key }}]" value="1" {{ $s->enabled ? 'checked' : '' }} style="margin-top:0.2rem;">
                                    <span>
                                        <strong>{{ $s->label }}</strong>
                                        @if($s->description)
                                            <div style="font-size:0.78rem; color:var(--text-light);">{{ $s->description }}</div>
                                        @endif
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <h3 style="font-size:0.95rem; margin-bottom:0.75rem; color:#f8fafc;">Customer Lifecycle Events</h3>
                        <div style="display:grid; gap:0.55rem;">
                            @foreach($eventSettings as $s)
                                <label style="display:flex; align-items:flex-start; gap:0.65rem; padding:0.6rem 0.75rem; border-radius:0.65rem; background:rgba(255,255,255,0.03); border:1px solid rgba(255,255,255,0.08); cursor:pointer;">
                                    <input type="checkbox" name="settings[{{ $s->key }}]" value="1" {{ $s->enabled ? 'checked' : '' }} style="margin-top:0.2rem;">
                                    <span>
                                        <strong>{{ $s->label }}</strong>
                                        @if($s->description)
                                            <div style="font-size:0.76rem; color:var(--text-light);">{{ $s->description }}</div>
                                        @endif
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn-primary">Save Notification Settings</button>
            </form>
        </div>
    </div>

    <!-- Deduplication & Dispatch Audit Log -->
    <div class="card">
        <div class="card-body" style="overflow-x:auto;">
            <h2 style="font-size:1.1rem; font-weight:700; color:var(--emerald-bright); margin-bottom:1rem;">Recent Notification Log</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Channel</th>
                        <th>Recipient</th>
                        <th>Status</th>
                        <th>Summary / Error</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>
                                <strong>{{ ucwords(str_replace('_', ' ', $log->event_type)) }}</strong>
                                <div style="font-size:0.72rem; color:var(--text-light);">{{ $log->dedup_key }}</div>
                            </td>
                            <td>{{ strtoupper($log->channel) }}</td>
                            <td>{{ $log->recipient }}</td>
                            <td>
                                <span style="font-weight:700; color:{{ in_array($log->status, ['sent', 'queued'], true) ? '#6ee7b7' : ($log->status === 'skipped_unconfigured' ? '#fcd34d' : '#fca5a5') }};">
                                    {{ ucwords(str_replace('_', ' ', $log->status)) }}
                                </span>
                            </td>
                            <td style="font-size:0.82rem; max-width:340px;">
                                {{ \Illuminate\Support\Str::limit($log->message, 100) }}
                                @if($log->error_message)
                                    <div style="color:#fcd34d; font-size:0.75rem;">{{ $log->error_message }}</div>
                                @endif
                            </td>
                            <td style="font-size:0.8rem; color:var(--text-light);">{{ $log->created_at->format('M d, H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center; color:var(--text-light); padding:2rem 0;">No notifications recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div style="margin-top:1.25rem;">
                {{ $logs->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

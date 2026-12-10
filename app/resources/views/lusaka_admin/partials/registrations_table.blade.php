@if($registrations->count() > 0)
    <table>
        <thead>
            <tr>
                <th>Reg ID</th>
                <th>Ticket #</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Organization</th>
                <th>Attendance</th>
                <th>Delegates</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($registrations as $reg)
            <tr>
                <td><strong>{{ $reg->registration_id }}</strong></td>
                <td>{{ $reg->ticket_number ?? 'N/A' }}</td>
                <td>{{ $reg->name }}</td>
                <td>{{ $reg->email }}</td>
                <td>{{ $reg->phone ?? 'N/A' }}</td>
                <td>{{ $reg->organization ?? 'N/A' }}</td>
                <td>{{ $reg->attendance_option }}</td>
                <td>
                    <button type="button" class="delegate-link" onclick="showDelegates('{{ $reg->registration_id }}', {{ json_encode($reg->delegates_data) }})">{{ $reg->delegate_count }}</button>
                </td>
                <td>
                    {{ $reg->currency }} {{ number_format($reg->amount, 2) }}
                    @if($reg->created_at->between('2026-03-02 00:00:00', '2026-03-15 23:59:59'))
                        <br><small class="badge">Early bird</small>
                    @endif
                </td>
                <td>
                    <span class="badge badge-{{ $reg->payment_status }}">
                        {{ ucfirst($reg->payment_status) }}
                    </span>
                </td>
                <td>{{ $reg->created_at->format('M d, Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
@else
    <div class="no-results">
        <p>No registrations found.</p>
    </div>
@endif

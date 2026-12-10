<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delegate Attendance - Lusaka Summit</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="stylesheet" href="{{ asset('assets/css/admin_lusaka.css') }}?v=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <div class="header">
        <h1>Lusaka Summit</h1>
        <div class="header-right">
            <span>Signed in as {{ session('lusaka_admin_username') }}</span>
            <a href="{{ route('lusaka.admin.logout') }}" class="btn btn-logout">Logout</a>
        </div>
    </div>

    <div class="container">
        <!-- Navigation -->
        <div class="admin-nav">
            <a href="{{ route('lusaka.admin.dashboard') }}" class="nav-item {{ request()->routeIs('lusaka.admin.dashboard') ? 'active' : '' }}">Registrations</a>
            <a href="{{ route('lusaka.admin.attendance') }}" class="nav-item {{ request()->routeIs('lusaka.admin.attendance') ? 'active' : '' }}">Attendance</a>
        </div>

        <!-- Search Section -->
        <div class="search-section">
            <input 
                type="text" 
                id="delegateSearch" aria-label="Search delegates" 
                class="search-input" 
                placeholder="Search by Delegate Name, Email, or Registration ID..."
                value="{{ $search ?? '' }}"
            >
        </div>

        <div class="section">
            <div class="section-header">
                <h2>Delegate Attendance List</h2>
                <div class="section-tools">
                    <select id="exportStatus" class="search-input" aria-label="What to export">
                        <option value="all">Export All Delegates</option>
                        <option value="attended">Export Attended Only</option>
                        <option value="not-attended">Export Not Attended Only</option>
                    </select>
                    <button onclick="exportAttendance()" class="btn btn-export">Export to Excel</button>
                </div>
            </div>

            <div id="attendance-container" class="scroll">
                @include('lusaka_admin.partials.attendance_table')
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/js/admin.js') }}?v=1"></script>
    <script src="{{ asset('assets/js/loading.js') }}?v=1" defer></script>
    <script>admStack(document);</script>
    <script>
        function exportAttendance() {
            const status = document.getElementById('exportStatus').value;
            window.location.href = `{{ route('lusaka.admin.attendance.export') }}?status=${status}`;
        }

        // Live Search Debounce
        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }

        const handleSearch = debounce(function(e) {
            const searchQuery = e.target.value;
            const container = document.getElementById('attendance-container');
            
            container.style.opacity = '0.5';
            
            fetch(`{{ route('lusaka.admin.attendance') }}?search=${encodeURIComponent(searchQuery)}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => { if (!response.ok) throw new Error(response.status); return response.text(); })
            .then(html => {
                container.innerHTML = html;
                admStack(container);
                container.style.opacity = '1';
            })
            .catch(error => {
                console.error('Search error:', error);
                container.style.opacity = '1';
            });
        }, 500);

        document.getElementById('delegateSearch').addEventListener('input', handleSearch);

        function toggleAttendance(btn, dbId, delegateIndex) {
            const isAttended = btn.classList.contains('btn-attended');
            const newStatus = !isAttended;
            
            // Visual feedback
            btnLoading.start(btn);

            fetch(`{{ route('lusaka.admin.attendance.toggle') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    reg_id: dbId,
                    delegate_index: delegateIndex,
                    status: newStatus
                })
            })
            .then(response => response.json())
            .then(data => {
                btnLoading.stop(btn);
                if (data.success) {
                    if (newStatus) {
                        btn.classList.remove('btn-mark');
                        btn.classList.add('btn-attended');
                        btn.innerText = 'Attended';
                    } else {
                        btn.classList.remove('btn-attended');
                        btn.classList.add('btn-mark');
                        btn.innerText = 'Mark Attended';
                    }
                } else {
                    alert('Error updating attendance: ' + (data.message || 'Unknown error'));
                    btn.innerText = isAttended ? 'Attended' : 'Mark Attended';
                }
            })
            .catch(error => {
                console.error('Attendance error:', error);
                btnLoading.stop(btn);
                btn.innerText = isAttended ? 'Attended' : 'Mark Attended';
                alert('An error occurred. Please try again.');
            });
        }
    </script>
</body>
</html>

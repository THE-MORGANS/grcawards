<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lusaka Admin Dashboard</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="stylesheet" href="{{ asset('assets/css/admin_lusaka.css') }}?v=1">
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
        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Registrations</h3>
                <div class="value">{{ $stats['total_registrations'] }}</div>
            </div>
            <div class="stat-card">
                <h3>Paid Registrations</h3>
                <div class="value">{{ $stats['paid_registrations'] }}</div>
            </div>
            <div class="stat-card">
                <h3>Pending Payments</h3>
                <div class="value">{{ $stats['pending_registrations'] }}</div>
            </div>
            <div class="stat-card">
                <h3>Total Delegates</h3>
                <div class="value">{{ $stats['total_delegates'] }}</div>
            </div>
            <div class="stat-card">
                <h3>Total Revenue</h3>
                <div class="value">${{ number_format($stats['total_revenue'], 2) }}</div>
            </div>
            <div class="stat-card">
                <h3>PDF Downloads</h3>
                <div class="value">{{ $stats['pdf_downloads'] }}</div>
            </div>
        </div>

        <!-- Search Section -->
        <div class="search-section">
            <div class="search-form">
                <input 
                    type="text" 
                    id="liveSearch" aria-label="Search registrations" 
                    class="search-input" 
                    placeholder="Type to search by Registration ID, Ticket Number, Name, or Email..."
                    value="{{ $search ?? '' }}"
                >
            </div>
        </div>

        <!-- Registrations Table -->
        <div class="section">
            <div class="section-header">
                <h2>Registrations {{ $search ? '(Search Results)' : '(Recent 50)' }}</h2>
                <div class="section-tools">
                    <select id="exportStatus" class="search-input" aria-label="What to export">
                        <option value="all">Export All</option>
                        <option value="paid">Export Paid Only</option>
                        <option value="pending">Export Pending Only</option>
                    </select>
                    <button onclick="exportData()" class="btn btn-export">Export to Excel</button>
                </div>
            </div>

            <script>
                function exportData() {
                    const status = document.getElementById('exportStatus').value;
                    window.location.href = `{{ route('lusaka.admin.export') }}?status=${status}`;
                }
            </script>

            <div id="registrations-container" class="scroll">
                @include('lusaka_admin.partials.registrations_table')
            </div>
        </div>

        <!-- PDF Downloads Section -->
        <div class="section">
            <h2>Sponsorship PDF Downloads</h2>
            
            @if($pdfDownloads->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Download Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pdfDownloads as $download)
                        <tr>
                            <td>{{ $download->full_name }}</td>
                            <td>{{ $download->email }}</td>
                            <td>{{ $download->phone }}</td>
                            <td>{{ $download->created_at->format('M d, Y H:i') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="no-results">
                    <p>No PDF downloads yet.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Delegate Modal -->
    <div id="delegateModal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Delegates for Registration</h2>
                <button class="modal-close" aria-label="Close" onclick="closeModal()">&times;</button>
            </div>
            <div id="modalBody">
                <!-- Table will be injected here -->
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/js/admin.js') }}?v=1"></script>
    <script src="{{ asset('assets/js/loading.js') }}?v=1" defer></script>
    <script>admStack(document);</script>
    <script>
        function showDelegates(regId, delegates) {
            const modal = document.getElementById('delegateModal');
            const modalTitle = document.getElementById('modalTitle');
            const modalBody = document.getElementById('modalBody');

            modalTitle.innerText = `Delegates for ${regId}`;
            
            let tableHtml = `
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Job Title</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            const esc = v => String(v || 'N/A').replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';');

            (delegates || []).forEach((delegate, index) => {
                tableHtml += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${esc(delegate.name)}</td>
                        <td>${esc(delegate.email)}</td>
                        <td>${esc(delegate.jobTitle)}</td>
                    </tr>
                `;
            });

            tableHtml += `
                    </tbody>
                </table>
            `;

            modalBody.innerHTML = tableHtml;
            admStack(modalBody);
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden'; // Prevent background scrolling
        }

        function closeModal() {
            const modal = document.getElementById('delegateModal');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Close on outside click
        window.onclick = function(event) {
            const modal = document.getElementById('delegateModal');
            if (event.target == modal) {
                closeModal();
            }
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
            const container = document.getElementById('registrations-container');
            
            // Add loading opacity
            container.style.opacity = '0.5';
            
            fetch(`{{ route('lusaka.admin.dashboard') }}?search=${encodeURIComponent(searchQuery)}`, {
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

        document.getElementById('liveSearch').addEventListener('input', handleSearch);
    </script>
</body>
</html>

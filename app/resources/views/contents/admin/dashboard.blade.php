@extends('layouts.admin.master')
@section('title', 'Dashboard')

@section('style')
<link href="{{asset('assets/css/dashboard_redesign.css')}}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
<div class="dashboard-wrapper">
    <!-- Hero Section -->
    <div class="row">
        <div class="col-12">
            <div class="hero-section">
                <div class="hero-content">
                    <h1 class="hero-title">Dashboard</h1>
                    <p class="hero-subtitle">Award year {{ $currentYear?->year ?? 'not set' }}</p>
                </div>
            </div>
        </div>
    </div>


    <!-- Statistics Grid -->
    <div class="stat-grid">
        @foreach($stats as [$label, $icon, $value])
        <div class="modern-card">
            <div class="card-icon-container"><i class="mdi mdi-{{ $icon }}"></i></div>
            <h6 class="card-label">{{ $label }}</h6>
            <h2 class="card-value">{{ number_format($value) }}</h2>
        </div>
        @endforeach
    </div>

    @if((int) auth('admin')->user()->role_id === 1)
    <!-- Data Table Section -->
    <div class="row">
        <div class="col-12">
            <div class="table-container">
                <div class="table-header">
                    <h2 class="table-title">Newest voters</h2>
                </div>

                <div class="table-responsive">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>Voter</th>
                                <th>Email address</th>
                                <th>Registered</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($voters_pg as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <span class="text-primary fw-bold">{{strtoupper(substr($item->email, 0, 1))}}</span>
                                        </div>
                                        <div>
                                            <span class="text-muted small">#{{ $item->id }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="email-pill">{{$item->email}}</span>
                                </td>
                                <td>
                                    {{ $item->created_at ? $item->created_at->format('d M Y') : '—' }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="mdi mdi-file-outline d-block mb-2" style="font-size: 2rem;"></i>
                                        No recent voters found
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pagination-wrapper mt-4">
                    {{$voters_pg->links()}}
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@section('scripts')
@endsection
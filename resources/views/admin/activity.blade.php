
@extends('layouts.app-shop')

@section('title', 'Activity Log')

@section('content')

<style>
    /* Activity Log Pagination */
    .admin-activity-log .orders-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 20px;
        overflow-x: auto;
    }

    .pagination-custom {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }

    .pagination-custom a,
    .pagination-custom span {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        min-width: 34px;
        height: 34px;
        padding: 6px 11px;
        font-size: 13px;
        text-decoration: none;
        border-radius: 5px;
        box-sizing: border-box;
    }

    .pagination-custom a {
        color: #2563eb;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        transition: 0.2s;
    }

    .pagination-custom a:hover {
        background: #eff6ff;
        border-color: #2563eb;
    }

    .pagination-custom .active {
        background: #2563eb;
        color: #ffffff;
        border: 1px solid #2563eb;
        font-weight: 600;
    }

    .pagination-custom .disabled {
        color: #9ca3af;
        background: #f3f4f6;
        border: 1px solid #e5e7eb;
        cursor: not-allowed;
    }

    /* Remove any pagination SVG arrows */
    .admin-activity-log .orders-pagination svg {
        display: none !important;
    }
</style>

<div class="seller-dashboard admin-activity-log">

    {{-- Dashboard Heading --}}
    <div class="dashboard-heading">
        <div>
            <p class="eyebrow">ADMIN</p>
            <h1>Activity Log</h1>
            <p>Kasaysayan ng login, logout, page visit, at mga aksyon ng lahat ng user.</p>
        </div>
    </div>

    {{-- Activity Log Table --}}
    <section class="section-panel">

        <div style="overflow-x:auto">

            <table class="orders-table">

                <thead>
                    <tr>
                        <th>User</th>
                        <th>Role</th>
                        <th>Action</th>
                        <th>Details</th>
                        <th>IP Address</th>
                        <th>Date and Time (PHT)</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($activityLogs as $log)

                        <tr>
                            <td>
                                {{ $log->user?->name ?? 'Deleted account' }}
                                <br>
                                <small>
                                    {{ $log->user?->email ?? '—' }}
                                </small>
                            </td>

                            <td>
                                {{ ucfirst($log->user?->role ?? 'unknown') }}
                            </td>

                            <td>
                                {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                            </td>

                            <td>
                                {{ $log->details ?: '—' }}
                            </td>

                            <td>
                                {{ $log->ip_address ?: '—' }}
                            </td>

                            <td>
                                {{ $log->created_at?->timezone('Asia/Manila')->format('M d, Y h:i:s A') ?? 'N/A' }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="orders-empty">
                                Wala pang activity logs.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Custom Pagination --}}
        <div class="orders-pagination">

            @if ($activityLogs->hasPages())

                <div class="pagination-custom">

                    {{-- Previous --}}
                    @if ($activityLogs->onFirstPage())
                        <span class="disabled">Previous</span>
                    @else
                        <a href="{{ $activityLogs->previousPageUrl() }}">
                            Previous
                        </a>
                    @endif

                    {{-- Page Numbers --}}
                    @foreach ($activityLogs->getUrlRange(1, $activityLogs->lastPage()) as $page => $url)

                        @if ($page == $activityLogs->currentPage())
                            <span class="active">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}">
                                {{ $page }}
                            </a>
                        @endif

                    @endforeach

                    {{-- Next --}}
                    @if ($activityLogs->hasMorePages())
                        <a href="{{ $activityLogs->nextPageUrl() }}">
                            Next
                        </a>
                    @else
                        <span class="disabled">Next</span>
                    @endif

                </div>

            @endif

        </div>

    </section>

</div>

@endsection

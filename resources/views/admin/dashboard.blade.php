@extends('layouts.admin')

@section('title', 'Dashboard')

@section('page_heading', 'Dashboard')

@section(
    'page_subheading',
    'Overview of PI-BD participants, volunteers and programs'
)

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="admin-stat-icon">
                    <i class="bi bi-people"></i>
                </div>

                <div>
                    <p class="admin-stat-label">
                        Participants
                    </p>

                    <h3 class="admin-stat-number">
                        {{ number_format($statistics['participants']) }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="admin-stat-icon">
                    <i class="bi bi-person-hearts"></i>
                </div>

                <div>
                    <p class="admin-stat-label">
                        Volunteers
                    </p>

                    <h3 class="admin-stat-number">
                        {{ number_format($statistics['volunteers']) }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="admin-stat-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>

                <div>
                    <p class="admin-stat-label">
                        Pending Applications
                    </p>

                    <h3 class="admin-stat-number">
                        {{ number_format($statistics['pending_volunteers']) }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="admin-stat-icon">
                    <i class="bi bi-person-check"></i>
                </div>

                <div>
                    <p class="admin-stat-label">
                        Approved Volunteers
                    </p>

                    <h3 class="admin-stat-number">
                        {{ number_format($statistics['approved_volunteers']) }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="admin-stat-icon">
                    <i class="bi bi-grid"></i>
                </div>

                <div>
                    <p class="admin-stat-label">
                        Published Programs
                    </p>

                    <h3 class="admin-stat-number">
                        {{ number_format($statistics['programs']) }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="admin-stat-icon">
                    <i class="bi bi-shield-check"></i>
                </div>

                <div>
                    <p class="admin-stat-label">
                        Active Administrators
                    </p>

                    <h3 class="admin-stat-number">
                        {{ number_format($statistics['administrators']) }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <section class="admin-panel-card">
                <div class="admin-panel-header">
                    <div>
                        <h3 class="admin-panel-title">
                            Recent Volunteer Applications
                        </h3>

                        <p class="admin-panel-description">
                            Latest volunteer profiles registered in the system.
                        </p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Volunteer</th>
                                <th>Volunteer ID</th>
                                <th>District</th>
                                <th>Status</th>
                                <th>Registered</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($recentVolunteers as $volunteer)
                                @php
                                    $statusClass = match(
                                        $volunteer->application_status
                                    ) {
                                        'approved' => 'text-bg-success',
                                        'rejected' => 'text-bg-danger',
                                        'submitted' => 'text-bg-primary',
                                        'under_review' => 'text-bg-warning',
                                        'additional_information_required'
                                            => 'text-bg-info',
                                        default => 'text-bg-secondary',
                                    };
                                @endphp

                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="admin-table-avatar">
                                                {{ strtoupper(
                                                    mb_substr(
                                                        $volunteer->user?->name
                                                            ?? 'V',
                                                        0,
                                                        1
                                                    )
                                                ) }}
                                            </span>

                                            <div>
                                                <strong class="d-block">
                                                    {{ $volunteer->user?->name
                                                        ?? 'Unknown Volunteer' }}
                                                </strong>

                                                <small class="text-muted">
                                                    {{ $volunteer->user?->phone
                                                        ?? 'No phone' }}
                                                </small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        {{ $volunteer->unique_id ?? 'Pending' }}
                                    </td>

                                    <td>
                                        {{ $volunteer->district ?? 'Not provided' }}
                                    </td>

                                    <td>
                                        <span class="badge {{ $statusClass }}">
                                            {{ ucwords(
                                                str_replace(
                                                    '_',
                                                    ' ',
                                                    $volunteer->application_status
                                                )
                                            ) }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $volunteer->created_at
                                            ?->format('d M Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td
                                        colspan="5"
                                        class="text-center py-5 text-muted"
                                    >
                                        No volunteer applications found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <div class="col-xl-4">
            <section class="admin-panel-card">
                <div class="admin-panel-header">
                    <div>
                        <h3 class="admin-panel-title">
                            Recent Participants
                        </h3>

                        <p class="admin-panel-description">
                            Recently added participant records.
                        </p>
                    </div>
                </div>

                <div class="admin-recent-list">
                    @forelse($recentParticipants as $participant)
                        <div class="admin-recent-item">
                            <span class="admin-table-avatar">
                                {{ strtoupper(
                                    mb_substr(
                                        $participant->full_name,
                                        0,
                                        1
                                    )
                                ) }}
                            </span>

                            <div class="flex-grow-1">
                                <strong class="d-block">
                                    {{ $participant->full_name }}
                                </strong>

                                <small class="text-muted">
                                    {{ $participant->unique_id ?? 'Pending ID' }}
                                    ·
                                    {{ $participant->district ?? 'No district' }}
                                </small>
                            </div>

                            <small class="text-muted">
                                {{ $participant->created_at
                                    ?->format('d M') }}
                            </small>
                        </div>
                    @empty
                        <div class="text-center text-muted py-5">
                            No participants found.
                        </div>
                    @endforelse
                </div>
            </section>

            <section class="admin-panel-card mt-4">
                <div class="admin-panel-header">
                    <div>
                        <h3 class="admin-panel-title">
                            Development Status
                        </h3>

                        <p class="admin-panel-description">
                            Modules currently being developed.
                        </p>
                    </div>
                </div>

                <div class="d-flex flex-column gap-3">
                    <div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Project Foundation</span>
                            <strong>Completed</strong>
                        </div>

                        <div class="progress">
                            <div
                                class="progress-bar bg-success"
                                style="width: 100%"
                                aria-valuenow="100"
                                aria-valuemin="0"
                                aria-valuemax="100"
                            ></div>
                        </div>
                    </div>

                    <div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Admin Authentication</span>
                            <strong>Completed</strong>
                        </div>

                        <div class="progress">
                            <div
                                class="progress-bar bg-success"
                                style="width: 100%"
                                aria-valuenow="100"
                                aria-valuemin="0"
                                aria-valuemax="100"
                            ></div>
                        </div>
                    </div>

                    <div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Volunteer Authentication</span>
                            <strong>Next</strong>
                        </div>

                        <div class="progress">
                            <div
                                class="progress-bar"
                                style="width: 5%"
                                aria-valuenow="5"
                                aria-valuemin="0"
                                aria-valuemax="100"
                            ></div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
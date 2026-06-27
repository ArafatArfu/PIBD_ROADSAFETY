@extends('layouts.app')

@section('title', 'Road Safety Awareness Program | PI-BD')

@section('content')
    <section class="page-header">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge text-bg-warning mb-3">
                        PI-BD Program
                    </span>

                    <h1 class="display-5 fw-bold">
                        {{ $program?->title ?? 'Road Safety Awareness Program' }}
                    </h1>

                    <p class="lead mb-4">
                        {{ $program?->short_description
                            ?? 'An interactive school-based awareness program designed to help students understand practical road safety.' }}
                    </p>

                    <div class="d-flex flex-wrap gap-3">
                        <a
                            href="{{ route('volunteer.register') }}"
                            class="btn btn-light btn-lg"
                        >
                            Join as Volunteer
                        </a>

                        <a
                            href="{{ route('volunteer.login') }}"
                            class="btn btn-outline-light btn-lg"
                        >
                            Volunteer Login
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 text-center">
                    <i
                        class="bi bi-traffic-cone"
                        style="font-size: 9rem;"
                    ></i>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title">Program Focus</h2>

                <p class="section-description">
                    The program supports practical road safety learning
                    through child-friendly and interactive activities.
                </p>
            </div>

            <div class="row g-4">
                @php
                    $focusAreas = [
                        ['bi-signpost-split', 'Safe Road Crossing'],
                        ['bi-sign-stop', 'Traffic Signs'],
                        ['bi-person-walking', 'Pedestrian Behaviour'],
                        ['bi-shield-check', 'Helmet and Seatbelt Use'],
                        ['bi-exclamation-triangle', 'Emergency Awareness'],
                        ['bi-people', 'Responsible Road Use'],
                    ];
                @endphp

                @foreach($focusAreas as [$icon, $title])
                    <div class="col-md-6 col-lg-4">
                        <div class="info-card text-center">
                            <div class="program-icon">
                                <i class="bi {{ $icon }}"></i>
                            </div>

                            <h3 class="h5 fw-bold">
                                {{ $title }}
                            </h3>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-padding section-light">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title">Volunteer Journey</h2>
            </div>

            <div class="row g-3 justify-content-center">
                @foreach([
                    'Mobile Verification',
                    'Registration',
                    'Admin Approval',
                    'Course Assignment',
                    'Course Completion',
                    'Field Activity',
                    'Points and Hours',
                    'Certificate',
                ] as $index => $step)
                    <div class="col-sm-6 col-md-3">
                        <div class="info-card text-center">
                            <div class="stat-value">
                                {{ $index + 1 }}
                            </div>

                            <strong>{{ $step }}</strong>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
@extends('layouts.app')

@section('title', $title . ' | PI-BD')

@section('content')
    <section class="page-header">
        <div class="container">
            <h1 class="display-6 fw-bold">
                {{ $title }}
            </h1>

            <p class="lead mb-0">
                {{ $description }}
            </p>
        </div>
    </section>

    <section class="status-placeholder">
        <div class="container">
            <div class="program-icon mx-auto">
                <i class="bi bi-person-badge"></i>
            </div>

            <h2 class="h4 fw-bold">
                Volunteer Module
            </h2>

            <p class="text-muted">
                Mobile OTP authentication and registration functionality
                will be connected to this page.
            </p>

            <a href="{{ route('road-safety') }}" class="btn btn-pibd-primary">
                Back to Road Safety
            </a>
        </div>
    </section>
@endsection
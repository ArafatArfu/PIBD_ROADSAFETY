@extends('layouts.app')

@section('title', $title . ' | PI-BD')

@section('content')
    <section class="page-header">
        <div class="container">
            <h1 class="display-5 fw-bold">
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
                <i class="bi bi-tools"></i>
            </div>

            <h2 class="h4 fw-bold">
                This section is being prepared
            </h2>

            <p class="text-muted">
                The frontend and backend functionality for this section
                will be added in its respective development phase.
            </p>

            <a href="{{ route('home') }}" class="btn btn-pibd-primary">
                Return Home
            </a>
        </div>
    </section>
@endsection
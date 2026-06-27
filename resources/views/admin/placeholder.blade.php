@extends('layouts.app')

@section('title', $title . ' | PI-BD Administration')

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
                <i class="bi bi-shield-lock"></i>
            </div>

            <h2 class="h4 fw-bold">
                Administration Module
            </h2>

            <p class="text-muted">
                Only authorized administrators will be able to access
                the completed admin panel.
            </p>

            <a href="{{ route('home') }}" class="btn btn-pibd-primary">
                Return Home
            </a>
        </div>
    </section>
@endsection
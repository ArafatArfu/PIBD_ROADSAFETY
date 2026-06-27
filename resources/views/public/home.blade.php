@extends('layouts.app')

@section('title', 'PI-BD | Education, Innovation and Youth Empowerment')

@section(
    'meta_description',
    'Progress through Innovation Society supports education, technology, digital skills and youth empowerment.'
)

@section('content')
    <section class="hero-section">
        <div class="container position-relative">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="hero-badge">
                        <i class="bi bi-lightbulb"></i>
                        Education, Technology and Innovation
                    </div>

                    <h1 class="hero-title">
                        Empowering Communities through Education and Innovation
                    </h1>

                    <p class="hero-description">
                        PI-BD works to expand access to digital education,
                        practical skills, youth engagement and community-based
                        development opportunities.
                    </p>

                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a
                            href="{{ route('programs.index') }}"
                            class="btn btn-pibd-primary btn-lg"
                        >
                            Explore Our Programs
                        </a>

                        <a
                            href="{{ route('volunteer.register') }}"
                            class="btn btn-outline-success btn-lg"
                        >
                            Join as Volunteer
                        </a>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="hero-visual d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge text-bg-light text-primary mb-3">
                                PI-BD
                            </span>

                            <h2 class="fw-bold">
                                Creating practical opportunities for learning,
                                participation and growth.
                            </h2>
                        </div>

                        <div class="text-end hero-visual-icon">
                            <i class="bi bi-people"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding section-light">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title">Our Growing Impact</h2>

                <p class="section-description">
                    These statistics are loaded directly from the database
                    and will update as records are added or changed.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-sm-6 col-lg-3">
                    <x-public.stat-card
                        icon="bi-people"
                        :value="$statistics['participants']"
                        label="Participants"
                    />
                </div>

                <div class="col-sm-6 col-lg-3">
                    <x-public.stat-card
                        icon="bi-person-hearts"
                        :value="$statistics['volunteers']"
                        label="Registered Volunteers"
                    />
                </div>

                <div class="col-sm-6 col-lg-3">
                    <x-public.stat-card
                        icon="bi-person-check"
                        :value="$statistics['approved_volunteers']"
                        label="Approved Volunteers"
                    />
                </div>

                <div class="col-sm-6 col-lg-3">
                    <x-public.stat-card
                        icon="bi-grid"
                        :value="$statistics['programs']"
                        label="Active Programs"
                    />
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title">Featured Programs</h2>

                <p class="section-description">
                    Our programs focus on education, technology,
                    employability and community awareness.
                </p>
            </div>

            <div class="row g-4">
                @forelse($featuredPrograms as $program)
                    <div class="col-md-6 col-lg-4">
                        <article class="program-card">
                            <div class="program-icon">
                                <i class="bi bi-mortarboard"></i>
                            </div>

                            <h3 class="h5 fw-bold">
                                {{ $program->title }}
                            </h3>

                            <p class="text-muted">
                                {{ $program->short_description }}
                            </p>

                            @if($program->slug === 'road-safety-awareness')
                                <a
                                    href="{{ route('road-safety') }}"
                                    class="fw-bold"
                                >
                                    View Program
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            @endif
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            No published programs are currently available.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section-padding road-safety-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <h2 class="section-title">
                        Road Safety Awareness Program
                    </h2>

                    <p class="lead">
                        Help school students learn safe road crossing,
                        traffic signs, pedestrian behaviour and responsible
                        road use through interactive volunteer-led sessions.
                    </p>

                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a
                            href="{{ route('road-safety') }}"
                            class="btn btn-light btn-lg"
                        >
                            View Road Safety Program
                        </a>

                        <a
                            href="{{ route('volunteer.register') }}"
                            class="btn btn-outline-light btn-lg"
                        >
                            Join Us
                        </a>

                        <a
                            href="{{ route('volunteer.login') }}"
                            class="btn btn-outline-light btn-lg"
                        >
                            Volunteer Login
                        </a>
                    </div>
                </div>

                <div class="col-lg-5 text-center">
                    <i
                        class="bi bi-sign-stop-lights"
                        style="font-size: 9rem;"
                    ></i>
                </div>
            </div>
        </div>
    </section>
@endsection
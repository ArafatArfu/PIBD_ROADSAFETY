<div class="top-bar">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between gap-2">
            <div class="d-flex flex-wrap gap-3">
                <a href="mailto:info@pibd.org">
                    <i class="bi bi-envelope me-1"></i>
                    info@pibd.org
                </a>

                <span>
                    <i class="bi bi-telephone me-1"></i>
                    Contact number
                </span>
            </div>

            <div>
                <i class="bi bi-geo-alt me-1"></i>
                Mohammadpur, Dhaka, Bangladesh
            </div>
        </div>
    </div>
</div>

<nav class="navbar navbar-expand-lg main-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
            <span
                class="d-inline-flex align-items-center justify-content-center rounded-3 text-white"
                style="width: 44px; height: 44px; background: var(--pibd-primary);"
            >
                PI
            </span>

            <span>
                PI-BD
                <small class="d-block text-muted fw-normal" style="font-size: 0.68rem;">
                    Progress through Innovation
                </small>
            </span>
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#publicNavbar"
            aria-controls="publicNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="publicNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                        href="{{ route('home') }}"
                    >
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                        href="{{ route('about') }}"
                    >
                        About Us
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('programs.*') ? 'active' : '' }}"
                        href="{{ route('programs.index') }}"
                    >
                        Programs
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}"
                        href="{{ route('projects.index') }}"
                    >
                        Projects
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('road-safety') ? 'active' : '' }}"
                        href="{{ route('road-safety') }}"
                    >
                        Road Safety
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('news.*') ? 'active' : '' }}"
                        href="{{ route('news.index') }}"
                    >
                        News & Events
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link"
                        href="{{ route('certificates.download') }}"
                    >
                        Certificate
                    </a>
                </li>

                <li class="nav-item ms-lg-3">
                    <a
                        class="btn btn-pibd-secondary"
                        href="{{ route('volunteer.register') }}"
                    >
                        <i class="bi bi-person-plus me-1"></i>
                        Join as Volunteer
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
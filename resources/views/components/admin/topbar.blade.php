@php
    $admin = Auth::guard('admin')->user();
@endphp

<header class="admin-topbar">
    <div class="d-flex align-items-center gap-3">
        <button
            type="button"
            class="btn btn-outline-secondary d-lg-none"
            data-bs-toggle="offcanvas"
            data-bs-target="#adminMobileSidebar"
            aria-controls="adminMobileSidebar"
            aria-label="Open administration menu"
        >
            <i class="bi bi-list"></i>
        </button>

        <div>
            <h2 class="admin-topbar-title">
                @yield('page_heading', 'Dashboard')
            </h2>

            <small class="text-muted">
                @yield('page_subheading', 'PI-BD Administration')
            </small>
        </div>
    </div>

    <div class="dropdown">
        <button
            class="btn admin-profile-button dropdown-toggle"
            type="button"
            data-bs-toggle="dropdown"
            aria-expanded="false"
        >
            <span class="admin-avatar">
                {{ strtoupper(
                    mb_substr($admin?->name ?? 'A', 0, 1)
                ) }}
            </span>

            <span class="d-none d-md-inline text-start">
                <strong class="d-block">
                    {{ $admin?->name ?? 'Administrator' }}
                </strong>

                <small class="text-muted">
                    {{ $admin?->accountTypeLabel() ?? 'Admin' }}
                </small>
            </span>
        </button>

        <ul class="dropdown-menu dropdown-menu-end shadow">
            <li>
                <div class="dropdown-header">
                    Signed in as
                    <strong class="d-block">
                        {{ $admin?->email }}
                    </strong>
                </div>
            </li>

            <li>
                <hr class="dropdown-divider">
            </li>

            <li>
                <a
                    href="{{ route('home') }}"
                    class="dropdown-item"
                    target="_blank"
                    rel="noopener"
                >
                    <i class="bi bi-globe me-2"></i>
                    View Website
                </a>
            </li>

            <li>
                <hr class="dropdown-divider">
            </li>

            <li>
                <form
                    method="POST"
                    action="{{ route('admin.logout') }}"
                >
                    @csrf

                    <button
                        type="submit"
                        class="dropdown-item text-danger"
                    >
                        <i class="bi bi-box-arrow-right me-2"></i>
                        Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
</header>
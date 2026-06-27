@php
    $navigationItems = [
        [
            'label' => 'Dashboard',
            'icon' => 'bi-grid-1x2',
            'route' => 'admin.dashboard',
            'active' => 'admin.dashboard',
            'available' => true,
        ],
        [
            'label' => 'Participants',
            'icon' => 'bi-people',
            'route' => null,
            'active' => null,
            'available' => false,
        ],
        [
            'label' => 'Volunteers',
            'icon' => 'bi-person-hearts',
            'route' => null,
            'active' => null,
            'available' => false,
        ],
        [
            'label' => 'Applications',
            'icon' => 'bi-file-earmark-person',
            'route' => null,
            'active' => null,
            'available' => false,
        ],
        [
            'label' => 'Programs',
            'icon' => 'bi-grid',
            'route' => null,
            'active' => null,
            'available' => false,
        ],
        [
            'label' => 'Courses',
            'icon' => 'bi-mortarboard',
            'route' => null,
            'active' => null,
            'available' => false,
        ],
        [
            'label' => 'Activities',
            'icon' => 'bi-calendar-check',
            'route' => null,
            'active' => null,
            'available' => false,
        ],
        [
            'label' => 'Certificates',
            'icon' => 'bi-award',
            'route' => null,
            'active' => null,
            'available' => false,
        ],
        [
            'label' => 'Website Content',
            'icon' => 'bi-window',
            'route' => null,
            'active' => null,
            'available' => false,
        ],
        [
            'label' => 'Reports',
            'icon' => 'bi-bar-chart',
            'route' => null,
            'active' => null,
            'available' => false,
        ],
        [
            'label' => 'Settings',
            'icon' => 'bi-gear',
            'route' => null,
            'active' => null,
            'available' => false,
        ],
    ];
@endphp

<aside class="admin-sidebar d-none d-lg-flex">
    <div class="admin-sidebar-brand">
        <a href="{{ route('admin.dashboard') }}">
            <span class="admin-brand-icon">PI</span>

            <span>
                <strong>PI-BD</strong>
                <small>Administration</small>
            </span>
        </a>
    </div>

    <nav class="admin-sidebar-nav">
        @foreach($navigationItems as $item)
            @if($item['available'])
                <a
                    href="{{ route($item['route']) }}"
                    class="admin-nav-link {{ request()->routeIs($item['active']) ? 'active' : '' }}"
                >
                    <i class="bi {{ $item['icon'] }}"></i>
                    <span>{{ $item['label'] }}</span>
                </a>
            @else
                <span
                    class="admin-nav-link disabled"
                    title="This module will be added in a later phase"
                >
                    <i class="bi {{ $item['icon'] }}"></i>
                    <span>{{ $item['label'] }}</span>
                    <small class="ms-auto">Soon</small>
                </span>
            @endif
        @endforeach
    </nav>

    <div class="admin-sidebar-bottom">
        <a
            href="{{ route('home') }}"
            target="_blank"
            rel="noopener"
            class="admin-nav-link"
        >
            <i class="bi bi-box-arrow-up-right"></i>
            <span>View Website</span>
        </a>
    </div>
</aside>

<div
    class="offcanvas offcanvas-start admin-mobile-sidebar"
    tabindex="-1"
    id="adminMobileSidebar"
    aria-labelledby="adminMobileSidebarLabel"
>
    <div class="offcanvas-header">
        <div
            class="admin-sidebar-brand p-0"
            id="adminMobileSidebarLabel"
        >
            <a href="{{ route('admin.dashboard') }}">
                <span class="admin-brand-icon">PI</span>

                <span>
                    <strong>PI-BD</strong>
                    <small>Administration</small>
                </span>
            </a>
        </div>

        <button
            type="button"
            class="btn-close btn-close-white"
            data-bs-dismiss="offcanvas"
            aria-label="Close"
        ></button>
    </div>

    <div class="offcanvas-body p-0">
        <nav class="admin-sidebar-nav">
            @foreach($navigationItems as $item)
                @if($item['available'])
                    <a
                        href="{{ route($item['route']) }}"
                        class="admin-nav-link {{ request()->routeIs($item['active']) ? 'active' : '' }}"
                    >
                        <i class="bi {{ $item['icon'] }}"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @else
                    <span class="admin-nav-link disabled">
                        <i class="bi {{ $item['icon'] }}"></i>
                        <span>{{ $item['label'] }}</span>
                        <small class="ms-auto">Soon</small>
                    </span>
                @endif
            @endforeach
        </nav>
    </div>
</div>
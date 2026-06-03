<nav class="top-navbar navbar navbar-expand-lg">
    <div class="container-fluid">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-light border-0" id="sidebarToggle" type="button">
                <i class="bi bi-list fs-5"></i>
            </button>
            <span class="page-title">
                @yield('title', 'Dashboard')
            </span>
        </div>

        <div class="d-flex align-items-center gap-3">
            <div class="search-box d-none d-md-block">
                <i class="bi bi-search"></i>
                <input type="text" class="form-control" placeholder="Search appointments, patients...">
            </div>

            <div class="dropdown">
                <button class="btn btn-sm btn-light border-0 position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell fs-5"></i>
                    <span class="badge bg-danger notification-badge rounded-pill">3</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="width: 320px;">
                    <li><h6 class="dropdown-header">Notifications</h6></li>
                    <li><a class="dropdown-item py-2" href="#">
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar-xs bg-primary text-white d-flex align-items-center justify-content-center rounded-circle">
                                <i class="bi bi-calendar-check"></i>
                            </div>
                            <div>
                                <p class="mb-0 small">New appointment booked</p>
                                <small class="text-muted">2 minutes ago</small>
                            </div>
                        </div>
                    </a></li>
                    <li><a class="dropdown-item py-2" href="#">
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar-xs bg-warning text-white d-flex align-items-center justify-content-center rounded-circle">
                                <i class="bi bi-clock"></i>
                            </div>
                            <div>
                                <p class="mb-0 small">Appointment reminder: John Doe @ 3PM</p>
                                <small class="text-muted">1 hour ago</small>
                            </div>
                        </div>
                    </a></li>
                    <li><a class="dropdown-item py-2" href="#">
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar-xs bg-success text-white d-flex align-items-center justify-content-center rounded-circle">
                                <i class="bi bi-cash-stack"></i>
                            </div>
                            <div>
                                <p class="mb-0 small">Payment received: $150.00</p>
                                <small class="text-muted">3 hours ago</small>
                            </div>
                        </div>
                    </a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-center small" href="#">View all notifications</a></li>
                </ul>
            </div>

            <div class="dropdown">
                <button class="btn btn-sm btn-light border-0 d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="avatar-sm bg-primary text-white d-flex align-items-center justify-content-center rounded-circle" style="width:32px;height:32px;">
                        <span class="fw-bold small">{{ substr(Auth::user()->name ?? 'U', 0, 1) }}</span>
                    </div>
                    <span class="d-none d-md-inline small fw-medium">{{ Auth::user()->name ?? 'User' }}</span>
                    <i class="bi bi-chevron-down small"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
                    <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

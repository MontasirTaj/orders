@extends('layouts.app')
@section('content')
    <div class="row">
        <aside class="col-lg-3 mb-3 admin-sidebar">
            <div class="card">
                <div class="card-body p-0">
                    <div class="accordion" id="adminSidebar">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingUsers">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseUsers"
                                    aria-expanded="{{ request()->routeIs('admin.users.*') ? 'true' : 'false' }}"
                                    aria-controls="collapseUsers">
                                    <i class="bi bi-people me-2"></i> المستخدمون والأدوار
                                </button>
                            </h2>
                            <div id="collapseUsers"
                                class="accordion-collapse collapse {{ request()->routeIs('admin.users.*') ? 'show' : '' }}"
                                aria-labelledby="headingUsers" data-bs-parent="#adminSidebar">
                                <div class="accordion-body p-0">
                                    <ul class="list-group list-group-flush">
                                        <li
                                            class="list-group-item {{ request()->routeIs('admin.users.index') ? 'active' : '' }}">
                                            <i class="bi bi-list-ul"></i> <a href="{{ route('admin.users.index') }}"
                                                class="text-decoration-none flex-grow-1">إدارة المستخدمين</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingReports">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseReports"
                                    aria-expanded="{{ request()->routeIs('dashboard.index') || request()->routeIs('admin.reports') ? 'true' : 'false' }}"
                                    aria-controls="collapseReports">
                                    <i class="bi bi-graph-up-arrow me-2"></i> التقارير
                                </button>
                            </h2>
                            <div id="collapseReports"
                                class="accordion-collapse collapse {{ request()->routeIs('dashboard.index') || request()->routeIs('admin.reports') ? 'show' : '' }}"
                                aria-labelledby="headingReports" data-bs-parent="#adminSidebar">
                                <div class="accordion-body p-0">
                                    <ul class="list-group list-group-flush">
                                        <li
                                            class="list-group-item {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
                                            <i class="bi bi-speedometer2"></i> <a href="{{ route('dashboard.index') }}"
                                                class="text-decoration-none flex-grow-1">لوحة الإدارة</a>
                                        </li>
                                        <li
                                            class="list-group-item {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
                                            <i class="bi bi-file-earmark-text"></i> <a href="{{ route('admin.reports') }}"
                                                class="text-decoration-none flex-grow-1">التقارير التفصيلية</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingItems">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseItems"
                                    aria-expanded="{{ request()->routeIs('admin.items.*') ? 'true' : 'false' }}"
                                    aria-controls="collapseItems">
                                    <i class="bi bi-box-seam me-2"></i> الأصناف
                                </button>
                            </h2>
                            <div id="collapseItems"
                                class="accordion-collapse collapse {{ request()->routeIs('admin.items.*') ? 'show' : '' }}"
                                aria-labelledby="headingItems" data-bs-parent="#adminSidebar">
                                <div class="accordion-body p-0">
                                    <ul class="list-group list-group-flush">
                                        <li
                                            class="list-group-item {{ request()->routeIs('admin.items.index') ? 'active' : '' }}">
                                            <i class="bi bi-list-ul"></i> <a href="{{ route('admin.items.index') }}"
                                                class="text-decoration-none flex-grow-1">إدارة الأصناف</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </aside>
        <section class="col-lg-9">
            @yield('content')
        </section>
    </div>
@endsection

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'en' ? 'ltr' : 'rtl' }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ $title ?? 'نظام الطلبات الداخلية' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&family=Cairo:wght@400;600;700&display=swap"
        rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
    <style>
        :root {
            --bs-primary: #1b4f88;
            --bs-primary-rgb: 27, 79, 136;
        }

        body {
            background: #f2f5f9;
            font-family: 'Tajawal', 'Cairo', system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
        }

        .navbar-brand {
            font-weight: 700;
        }

        .card {
            border: none;
            box-shadow: 0 6px 24px rgba(27, 79, 136, 0.08);
            border-radius: 14px;
        }

        .card-header {
            border-bottom: 1px solid #e9edf3;
        }

        .status-badge {
            font-size: .85rem;
        }

        .btn-primary {
            background-color: var(--bs-primary);
            border-color: var(--bs-primary);
        }

        .btn-outline-primary {
            color: var(--bs-primary);
            border-color: var(--bs-primary);
        }

        .btn-outline-primary:hover {
            background-color: var(--bs-primary);
            color: #fff;
        }

        .navbar {
            box-shadow: 0 4px 14px rgba(27, 79, 136, 0.06);
        }

        /* Admin sidebar styling */
        .admin-sidebar {
            position: sticky;
            top: 90px;
        }

        .admin-sidebar .list-group-item {
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        .admin-sidebar .list-group-item.active {
            background-color: #e9f1fb;
            color: #0b2e55;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top mb-4 shadow-sm">
        <div class="container">
            @php($homeRoute = auth()->check() ? (auth()->user()->role === 'admin' ? route('dashboard.index') : (auth()->user()->role === 'waiter' ? route('kitchen.index') : route('employee.index'))) : route('login'))
            <a class="navbar-brand" href="{{ $homeRoute }}">{{ config('app.name') }} الطلبات</a>
            <div class="ms-auto d-flex align-items-center gap-2">
                <div class="dropdown me-2" id="headerBell">
                    <button class="btn btn-light position-relative" id="bellBtn" data-bs-toggle="dropdown"
                        aria-expanded="false" title="Notifications">
                        <i class="bi bi-bell"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                            id="bellBadge">0</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="bellBtn" id="bellMenu">
                        <li class="dropdown-header">{{ app()->getLocale() === 'en' ? 'Notifications' : 'التنبيهات' }}
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li class="px-3 text-muted small" id="bellEmpty">
                            {{ app()->getLocale() === 'en' ? 'No new orders' : 'لا يوجد طلبات جديدة' }}</li>
                    </ul>
                </div>
                <div class="dropdown me-2">
                    <button class="btn btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        {{ app()->getLocale() === 'en' ? 'English' : 'العربية' }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item"
                                href="{{ Mcamara\LaravelLocalization\Facades\LaravelLocalization::getLocalizedURL('ar', null, [], true) }}">العربية</a>
                        </li>
                        <li><a class="dropdown-item"
                                href="{{ Mcamara\LaravelLocalization\Facades\LaravelLocalization::getLocalizedURL('en', null, [], true) }}">English</a>
                        </li>
                    </ul>
                </div>
                @auth
                    @can('employee')
                        <a class="btn btn-outline-light"
                            href="{{ route('employee.index') }}">{{ app()->getLocale() === 'en' ? 'Orders' : 'الطلبات' }}</a>
                        <a class="btn btn-light"
                            href="{{ route('my.orders') }}">{{ app()->getLocale() === 'en' ? 'My Orders' : 'طلباتي' }}</a>
                    @endcan
                    @can('waiter')
                        <a class="btn btn-light"
                            href="{{ route('kitchen.index') }}">{{ app()->getLocale() === 'en' ? 'Waiter Screen' : 'شاشة الويتر' }}</a>
                        <a class="btn btn-outline-light"
                            href="{{ route('waiter.delivered') }}">{{ app()->getLocale() === 'en' ? 'Delivered by Me' : 'طلباتي المسلّمة' }}</a>
                    @endcan
                    @can('admin')
                        <div class="dropdown">
                            <button class="btn btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <i class="bi bi-speedometer2"></i> {{ app()->getLocale() === 'en' ? 'Admin' : 'الإدارة' }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark text-end">
                                <li><a class="dropdown-item" href="{{ route('dashboard.index') }}"><i
                                            class="bi bi-speedometer2"></i>
                                        {{ app()->getLocale() === 'en' ? 'Dashboard' : 'لوحة الإدارة' }}</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="{{ route('admin.users.index') }}"><i
                                            class="bi bi-people"></i>
                                        {{ app()->getLocale() === 'en' ? 'Users' : 'إدارة المستخدمين' }}</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="{{ route('admin.items.index') }}"><i
                                            class="bi bi-box-seam"></i>
                                        {{ app()->getLocale() === 'en' ? 'Items' : 'إدارة الأصناف' }}</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="{{ route('admin.reports') }}"><i
                                            class="bi bi-file-earmark-text"></i>
                                        {{ app()->getLocale() === 'en' ? 'Reports' : 'التقارير' }}</a></li>
                            </ul>
                        </div>
                    @endcan
                    <a class="btn btn-outline-light"
                        href="{{ route('account.index') }}">{{ app()->getLocale() === 'en' ? 'My Account' : 'حسابي' }}</a>
                    @php($avatar = auth()->user()->avatar_url ?? null)
                    @if ($avatar)
                        <img src="{{ $avatar }}" alt="Avatar"
                            style="width:28px;height:28px;border-radius:50%;object-fit:cover;">
                    @else
                        <span class="mx-2 text-muted">{{ auth()->user()->name }}</span>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            class="btn btn-outline-light">{{ app()->getLocale() === 'en' ? 'Logout' : 'تسجيل الخروج' }}</button>
                    </form>
                @else
                    <a class="btn btn-light"
                        href="{{ route('login') }}">{{ app()->getLocale() === 'en' ? 'Login' : 'تسجيل الدخول' }}</a>
                @endauth
            </div>
        </div>
    </nav>
    <main class="container">
        @yield('content')
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

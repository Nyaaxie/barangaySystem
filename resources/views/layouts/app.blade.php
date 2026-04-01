<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} — @yield('title', 'Portal')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600&family=Outfit:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --primary:       #1a56a0;
            --primary-light: #e8f0fb;
            --primary-dark:  #0f3460;
            --accent:        #f59e0b;
            --sidebar-width: 260px;
            --header-height: 64px;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f0f4f9;
            color: #1e293b;
            min-height: 100vh;
        }

        /* ── Sidebar ─────────────────────────────── */
        .sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar-width); height: 100vh;
            background: var(--primary-dark);
            display: flex; flex-direction: column;
            z-index: 100; transition: transform .25s ease;
        }
        .sidebar-brand {
            padding: 20px 24px 16px;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }
        .sidebar-brand .label {
            font-family: 'Outfit', sans-serif;
            font-size: 10px; font-weight: 600;
            letter-spacing: .12em; text-transform: uppercase;
            color: var(--accent); margin-bottom: 4px;
        }
        .sidebar-brand .name {
            font-family: 'Outfit', sans-serif;
            font-size: 17px; font-weight: 700;
            color: #fff; line-height: 1.25;
        }
        .sidebar-brand .sub {
            font-size: 11px; color: rgba(255,255,255,.4); margin-top: 3px;
        }
        .sidebar-user {
            padding: 14px 24px;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .sidebar-user .u-name {
            font-size: 13px; font-weight: 600; color: #fff;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .sidebar-user .u-role {
            font-size: 11px; color: rgba(255,255,255,.4); margin-top: 2px;
        }
        .sidebar-nav { flex: 1; padding: 14px 12px; overflow-y: auto; }
        .nav-group-label {
            font-size: 10px; font-weight: 600; letter-spacing: .1em;
            text-transform: uppercase; color: rgba(255,255,255,.28);
            padding: 0 10px; margin: 14px 0 5px;
        }
        .nav-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 10px; border-radius: 8px;
            color: rgba(255,255,255,.6); font-size: 13.5px; font-weight: 500;
            text-decoration: none; transition: all .15s; margin-bottom: 2px;
        }
        .nav-link:hover { background: rgba(255,255,255,.08); color: #fff; }
        .nav-link.active { background: var(--primary); color: #fff; }
        .nav-link svg { width: 17px; height: 17px; flex-shrink: 0; }
        .sidebar-footer {
            padding: 12px;
            border-top: 1px solid rgba(255,255,255,.08);
        }
        .logout-btn {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 10px; border-radius: 8px; width: 100%;
            background: none; border: none; cursor: pointer;
            color: rgba(255,255,255,.45); font-size: 13px;
            font-family: inherit; transition: all .15s;
        }
        .logout-btn:hover { background: rgba(239,68,68,.15); color: #fca5a5; }
        .logout-btn svg { width: 17px; height: 17px; }

        /* ── Main ────────────────────────────────── */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh; display: flex; flex-direction: column;
        }
        .topbar {
            height: var(--header-height); background: #fff;
            border-bottom: 1px solid #e2e8f0;
            display: flex; align-items: center;
            padding: 0 28px; gap: 14px;
            position: sticky; top: 0; z-index: 50;
        }
        .topbar-title {
            font-family: 'Outfit', sans-serif;
            font-size: 18px; font-weight: 600; color: #0f172a;
        }
        .topbar-right {
            margin-left: auto;
            display: flex; align-items: center; gap: 12px;
        }
        .topbar-date { font-size: 12px; color: #94a3b8; }
        .page-content { flex: 1; padding: 28px; }

        /* ── Flash alerts ────────────────────────── */
        .alert {
            padding: 12px 16px; border-radius: 8px;
            font-size: 13.5px; margin-bottom: 20px;
            display: flex; align-items: center; gap: 10px;
        }
        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error   { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

        /* ── Notification Bell ───────────────────── */
        .notif-wrap { position: relative; }
        .notif-btn {
            position: relative; background: none; border: none;
            cursor: pointer; padding: 7px; border-radius: 8px;
            color: #64748b; transition: background .15s, color .15s;
            display: flex; align-items: center; justify-content: center;
        }
        .notif-btn:hover { background: #f1f5f9; color: #1e293b; }
        .notif-count {
            position: absolute; top: 2px; right: 2px;
            background: #ef4444; color: #fff;
            font-size: 9px; font-weight: 700;
            min-width: 15px; height: 15px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            padding: 0 3px; line-height: 1;
            border: 2px solid #fff;
        }
        .notif-dropdown {
            display: none;
            position: absolute; top: calc(100% + 10px); right: 0;
            width: 340px; background: #fff;
            border: 1px solid #e2e8f0; border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,.1);
            z-index: 200; overflow: hidden;
        }
        .notif-dropdown.open { display: block; }
        .notif-header {
            padding: 12px 16px; border-bottom: 1px solid #f1f5f9;
            display: flex; align-items: center; justify-content: space-between;
        }
        .notif-header-title { font-size: 13.5px; font-weight: 600; color: #0f172a; }
        .notif-mark-all {
            font-size: 12px; color: #1a56a0; background: none;
            border: none; cursor: pointer; font-family: inherit;
            font-weight: 500; padding: 0;
        }
        .notif-mark-all:hover { text-decoration: underline; }
        .notif-list { max-height: 320px; overflow-y: auto; }
        .notif-item {
            display: flex; align-items: flex-start; gap: 10px;
            padding: 12px 16px; border-bottom: 1px solid #f8fafc;
            text-decoration: none; transition: background .1s; cursor: pointer;
        }
        .notif-item:last-child { border-bottom: none; }
        .notif-item:hover { background: #f8fafc; }
        .notif-item.unread { background: #f0f4f9; }
        .notif-item.unread:hover { background: #e8f0fb; }
        .notif-dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: #1a56a0; flex-shrink: 0; margin-top: 5px;
        }
        .notif-dot.read { background: transparent; }
        .notif-content { flex: 1; min-width: 0; }
        .notif-title { font-size: 13px; font-weight: 600; color: #0f172a; margin-bottom: 2px; }
        .notif-body  { font-size: 12px; color: #64748b; line-height: 1.5; margin-bottom: 4px; }
        .notif-time  { font-size: 11px; color: #94a3b8; }
        .notif-empty {
            padding: 36px 16px; text-align: center; color: #94a3b8;
        }
        .notif-empty svg { margin: 0 auto 10px; display: block; }
        .notif-empty p { font-size: 13px; }
        .notif-footer {
            padding: 10px 16px; border-top: 1px solid #f1f5f9; text-align: center;
        }
        .notif-footer a {
            font-size: 12.5px; color: #1a56a0;
            text-decoration: none; font-weight: 500;
        }
        .notif-footer a:hover { text-decoration: underline; }

        /* ── Mobile ──────────────────────────────── */
        .menu-toggle {
            display: none; background: none; border: none;
            cursor: pointer; padding: 4px; color: #64748b;
        }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .menu-toggle { display: block; }
            .page-content { padding: 16px; }
            .notif-dropdown { width: 300px; right: -60px; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- ── Sidebar ──────────────────────────────────────────────────────────────── --}}
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="label">Digital Portal</div>
        <div class="name">Barangay<br>Management</div>
        <div class="sub">Resident Portal</div>
    </div>

    <div class="sidebar-user">
        <div class="u-name">{{ auth()->user()->name }}</div>
        <div class="u-role">Resident</div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-group-label">Main</div>
        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Dashboard
        </a>

        <div class="nav-group-label">Services</div>
        <a href="{{ route('certificates.index') }}"
           class="nav-link {{ request()->routeIs('certificates.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Certificates
        </a>
        <a href="{{ route('complaints.index') }}"
           class="nav-link {{ request()->routeIs('complaints.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            Complaints
        </a>
        <a href="{{ route('appointments.index') }}"
           class="nav-link {{ request()->routeIs('appointments.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            Appointments
        </a>

        <div class="nav-group-label">Account</div>
        <a href="{{ route('profile.edit') }}"
           class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            My Profile
        </a>
    </nav>

    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Logout
            </button>
        </form>
    </div>
</aside>

{{-- ── Main Wrapper ─────────────────────────────────────────────────────────── --}}
<div class="main-wrapper">
    <header class="topbar">
        <button class="menu-toggle"
                onclick="document.getElementById('sidebar').classList.toggle('open')">
            <svg width="22" height="22" fill="none" stroke="currentColor"
                 viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <span class="topbar-title">@yield('title', 'Dashboard')</span>

        <div class="topbar-right">
            <span class="topbar-date">{{ now()->format('F d, Y') }}</span>

            {{-- ── Notification Bell ── --}}
            @php $unreadCount = auth()->user()->unreadNotifications->count(); @endphp
            <div class="notif-wrap" id="notifWrap">

                <button class="notif-btn" id="notifBtn" onclick="toggleNotif()">
                    <svg width="20" height="20" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    @if ($unreadCount > 0)
                        <span class="notif-count">
                            {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                        </span>
                    @endif
                </button>

                <div class="notif-dropdown" id="notifDropdown">
                    <div class="notif-header">
                        <span class="notif-header-title">
                            Notifications
                            @if ($unreadCount > 0)
                                <span style="font-size:11px;color:#94a3b8;font-weight:400;">
                                    ({{ $unreadCount }} unread)
                                </span>
                            @endif
                        </span>
                        @if ($unreadCount > 0)
                            <form method="POST"
                                  action="{{ route('notifications.markAllRead') }}">
                                @csrf
                                <button type="submit" class="notif-mark-all">
                                    Mark all read
                                </button>
                            </form>
                        @endif
                    </div>

                    <div class="notif-list">
                        @forelse (auth()->user()->unreadNotifications as $notif)
                            <div class="notif-item unread"
                                 onclick="markRead('{{ $notif->id }}', '{{ $notif->data['url'] ?? '' }}')">
                                <div class="notif-dot"></div>
                                <div class="notif-content">
                                    <div class="notif-title">
                                        {{ $notif->data['title'] ?? 'New Notification' }}
                                    </div>
                                    <div class="notif-body">
                                        {{ $notif->data['body'] ?? '' }}
                                    </div>
                                    <div class="notif-time">
                                        {{ $notif->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="notif-empty">
                                <svg width="36" height="36" fill="none"
                                     stroke="currentColor" viewBox="0 0 24 24"
                                     stroke-width="1.4">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                                <p>No new notifications</p>
                            </div>
                        @endforelse
                    </div>

                </div>

            </div>
            {{-- ── End Notification Bell ── --}}
        </div>
    </header>

    <main class="page-content">
        @if (session('success'))
            <div class="alert alert-success">
                <svg width="17" height="17" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M5 13l4 4L19 7"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">
                <svg width="17" height="17" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M6 18L18 6M6 6l12 12"/>
                </svg>
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</div>

{{-- ── Scripts ──────────────────────────────────────────────────────────────── --}}
<script>
    // Toggle dropdown open/close
    function toggleNotif() {
        document.getElementById('notifDropdown').classList.toggle('open');
    }

    // Close dropdown when clicking anywhere outside
    document.addEventListener('click', function (e) {
        const wrap = document.getElementById('notifWrap');
        if (wrap && !wrap.contains(e.target)) {
            document.getElementById('notifDropdown')?.classList.remove('open');
        }
    });

    // Mark single notification as read then navigate to its URL
    function markRead(id, url) {
        fetch(`/notifications/${id}/read`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
            },
        }).then(() => {
            if (url && url !== '') {
                window.location.href = url;
            } else {
                window.location.reload();
            }
        }).catch(() => {
            if (url && url !== '') window.location.href = url;
        });
    }
</script>

@stack('scripts')
</body>
</html>
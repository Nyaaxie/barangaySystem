<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} — @yield('title', 'Welcome')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #f0f4f9;
        }

        /* ── Left Panel ── */
        .left-panel {
            background: #0f3460;
            display: flex; flex-direction: column;
            justify-content: center; align-items: flex-start;
            padding: 60px 56px;
            position: relative; overflow: hidden;
        }
        .left-panel::before {
            content: '';
            position: absolute; inset: 0;
            background: radial-gradient(ellipse at 80% 20%, rgba(26,86,160,.5) 0%, transparent 60%),
                        radial-gradient(ellipse at 10% 80%, rgba(245,158,11,.08) 0%, transparent 50%);
        }
        .left-panel > * { position: relative; z-index: 1; }
        .gov-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(245,158,11,.15); border: 1px solid rgba(245,158,11,.3);
            color: #fcd34d; border-radius: 20px;
            padding: 5px 14px; font-size: 11px; font-weight: 600;
            letter-spacing: .08em; text-transform: uppercase;
            margin-bottom: 32px;
        }
        .gov-badge span { width: 6px; height: 6px; background: #f59e0b; border-radius: 50%; }
        .brand-name {
            font-family: 'Outfit', sans-serif;
            font-size: 42px; font-weight: 800;
            color: #fff; line-height: 1.1; margin-bottom: 16px;
        }
        .brand-name em { color: #f59e0b; font-style: normal; }
        .brand-desc {
            font-size: 15px; color: rgba(255,255,255,.55);
            line-height: 1.75; max-width: 360px; margin-bottom: 48px;
        }
        .features { display: flex; flex-direction: column; gap: 14px; }
        .feature {
            display: flex; align-items: center; gap: 12px;
            color: rgba(255,255,255,.75); font-size: 13.5px;
        }
        .feature-icon {
            width: 32px; height: 32px; border-radius: 8px;
            background: rgba(255,255,255,.08);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .feature-icon svg { width: 16px; height: 16px; color: #93c5fd; }

        /* ── Right Panel ── */
        .right-panel {
            display: flex; flex-direction: column;
            justify-content: center; align-items: center;
            padding: 48px 40px;
        }
        .form-card {
            width: 100%; max-width: 420px;
        }
        .form-header { margin-bottom: 28px; }
        .form-header h1 {
            font-family: 'Outfit', sans-serif;
            font-size: 26px; font-weight: 700;
            color: #0f172a; margin-bottom: 6px;
        }
        .form-header p { font-size: 13.5px; color: #64748b; }
        .form-header a { color: #1a56a0; font-weight: 600; text-decoration: none; }
        .form-header a:hover { text-decoration: underline; }

        /* ── Form elements ── */
        .form-group { margin-bottom: 18px; }
        .form-label {
            display: block; font-size: 13px; font-weight: 600;
            color: #374151; margin-bottom: 6px;
        }
        .form-control {
            width: 100%; padding: 10px 14px;
            border: 1.5px solid #e2e8f0; border-radius: 8px;
            font-size: 14px; font-family: inherit;
            color: #1e293b; background: #fff;
            transition: border-color .15s, box-shadow .15s;
            outline: none;
        }
        .form-control:focus {
            border-color: #1a56a0;
            box-shadow: 0 0 0 3px rgba(26,86,160,.1);
        }
        .form-control.is-invalid { border-color: #ef4444; }
        .invalid-feedback {
            font-size: 12px; color: #ef4444; margin-top: 5px;
        }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .btn-primary {
            width: 100%; padding: 11px;
            background: #1a56a0; color: #fff;
            border: none; border-radius: 8px;
            font-size: 14px; font-weight: 600;
            font-family: inherit; cursor: pointer;
            transition: background .15s, transform .1s;
            margin-top: 6px;
        }
        .btn-primary:hover { background: #0f3460; }
        .btn-primary:active { transform: scale(.99); }

        @media (max-width: 768px) {
            body { grid-template-columns: 1fr; }
            .left-panel { display: none; }
            .right-panel { padding: 32px 24px; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- Left decorative panel --}}
<div class="left-panel">
    <div class="gov-badge"><span></span> Official Portal</div>
    <div class="brand-name">Barangay<br><em>Digital</em><br>System</div>
    <p class="brand-desc">
        A centralized digital platform for barangay residents to access government services quickly and conveniently.
    </p>
    <div class="features">
        <div class="feature">
            <div class="feature-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            Request barangay certificates online
        </div>
        <div class="feature">
            <div class="feature-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            Book appointments with barangay staff
        </div>
        <div class="feature">
            <div class="feature-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            Submit and track complaints
        </div>
    </div>
</div>

{{-- Right form panel --}}
<div class="right-panel">
    <div class="form-card">
        @yield('content')
    </div>
</div>

@stack('scripts')
</body>
</html>
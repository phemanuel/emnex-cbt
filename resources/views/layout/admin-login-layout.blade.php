<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="_token" content="{{ csrf_token() }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('pageTitle', 'Administrator Login')</title>
    <link rel="shortcut icon" href="{{ asset('/favicon.png') }}">
    <link href="{{ asset('assets/plugins/@mdi/font/css/materialdesignicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/plugins/perfect-scrollbar/perfect-scrollbar.css') }}" rel="stylesheet">
    @stack('plugin-styles')
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>
        :root {
            --auth-primary: #145c48;
            --auth-primary-dark: #103e33;
            --auth-accent: #d5ecdf;
            --auth-text: #182b25;
            --auth-muted: #62736d;
            --auth-border: #dce5e0;
            --auth-bg: #f4f7f5;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body { margin: 0; background: var(--auth-bg); color: var(--auth-text); font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }
        .input-font-size-12 { font-size: 12px; }
        .cbt-auth { min-height: 100vh; min-height: 100dvh; display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); }
        .cbt-brand { position: relative; isolation: isolate; overflow: hidden; display: flex; flex-direction: column; justify-content: space-between; padding: clamp(36px, 5vw, 80px); background: linear-gradient(145deg, #103e33, #17624c); color: #fff; }
        .cbt-brand::before, .cbt-brand::after { content: ''; position: absolute; z-index: -1; border: 1px solid rgba(255,255,255,.12); border-radius: 50%; pointer-events: none; }
        .cbt-brand::before { width: 560px; height: 560px; right: -250px; bottom: -240px; box-shadow: 0 0 0 64px rgba(255,255,255,.035), 0 0 0 128px rgba(255,255,255,.025); }
        .cbt-brand::after { width: 340px; height: 340px; top: -210px; left: -110px; }
        .cbt-brand-top { display: flex; align-items: center; gap: 14px; }
        .cbt-brand-icon { width: 48px; height: 48px; flex: 0 0 48px; display: grid; place-items: center; border: 1px solid rgba(255,255,255,.22); border-radius: 13px; background: rgba(255,255,255,.10); font-size: 25px; }
        .cbt-brand-name { font-size: 16px; font-weight: 700; letter-spacing: .02em; }
        .cbt-brand-sub { font-size: 12px; color: #c4ded3; margin-top: 4px; }
        .cbt-brand-content { max-width: 530px; padding: 64px 0; }
        .cbt-eyebrow { font-size: 11px; font-weight: 700; letter-spacing: .15em; text-transform: uppercase; }
        .cbt-brand-content .cbt-eyebrow { color: #b6dfcb; display: inline-flex; align-items: center; gap: 9px; }
        .cbt-brand-content .cbt-eyebrow::before { content: ''; width: 22px; height: 2px; background: #b6dfcb; }
        .cbt-brand h1 { color: #fff; font-size: clamp(34px, 4.1vw, 62px); line-height: 1.12; letter-spacing: -.045em; font-weight: 750; margin: 22px 0; }
        .cbt-brand-description { color: #d4e7de; font-size: 16px; line-height: 1.8; max-width: 440px; margin: 0 0 35px; }
        .cbt-brand-features { display: grid; gap: 18px; }
        .cbt-feature { display: flex; align-items: center; gap: 12px; color: #e5f1eb; font-size: 14px; }
        .cbt-feature i { width: 34px; height: 34px; display: grid; place-items: center; background: rgba(255,255,255,.10); border-radius: 9px; font-size: 18px; }
        .cbt-brand-footer { font-size: 12px; color: #bfd8cd; line-height: 1.6; }
        .cbt-login-side { display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 48px 32px 28px; min-width: 0; }
        .cbt-login-card { width: 100%; max-width: 460px; background: #fff; border: 1px solid var(--auth-border); border-radius: 24px; padding: 38px; box-shadow: 0 14px 48px rgba(25,55,42,.065); }
        .cbt-school { display: flex; align-items: center; gap: 14px; padding-bottom: 25px; margin-bottom: 28px; border-bottom: 1px solid var(--auth-border); }
        .cbt-school-logo { width: 62px; height: 62px; flex: 0 0 62px; display: grid; place-items: center; background: #f6f8f6; border: 1px solid var(--auth-border); border-radius: 14px; padding: 7px; }
        .cbt-school-logo img { width: 100%; height: 100%; object-fit: contain; }
        .cbt-school-logo i { font-size: 28px; color: var(--auth-primary); }
        .cbt-school-name { font-size: 14px; line-height: 1.45; font-weight: 700; overflow-wrap: anywhere; }
        .cbt-school-caption { color: var(--auth-muted); font-size: 12px; margin-top: 4px; }
        .cbt-login-card .cbt-eyebrow { color: var(--auth-primary); margin-bottom: 9px; }
        .cbt-login-card h2 { font-size: 30px; color: var(--auth-text); font-weight: 750; letter-spacing: -.035em; line-height: 1.2; margin: 0 0 9px; }
        .cbt-intro { color: var(--auth-muted); font-size: 14px; line-height: 1.6; margin: 0 0 28px; }
        .cbt-field { margin-bottom: 21px; }
        .cbt-field label { display: block; color: var(--auth-text); font-size: 13px; font-weight: 650; margin-bottom: 8px; }
        .cbt-input-wrap { position: relative; }
        .cbt-input-icon { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #74867e; font-size: 20px; pointer-events: none; }
        .cbt-input { width: 100%; min-height: 52px; border: 1px solid #d3ded8; border-radius: 10px; padding: 13px 15px 13px 44px; color: var(--auth-text); background: #fff; font: inherit; font-size: 16px; outline: none; transition: border-color .15s, box-shadow .15s; }
        .cbt-input::placeholder { color: #829089; font-size: 14px; }
        .cbt-input:focus { border-color: var(--auth-primary); box-shadow: 0 0 0 3px rgba(20,92,72,.12); }
        .cbt-input.is-invalid { border-color: #bc3434; }
        .cbt-input-password { padding-right: 50px; }
        .cbt-password-toggle { position: absolute; top: 50%; right: 5px; transform: translateY(-50%); width: 42px; height: 42px; display: grid; place-items: center; border: 0; border-radius: 8px; background: transparent; color: #62736d; font-size: 21px; cursor: pointer; }
        .cbt-password-toggle:hover { background: var(--auth-bg); color: var(--auth-primary); }
        .cbt-error { display: block; margin-top: 7px; font-size: 12px; line-height: 1.5; color: #b42323; }
        .cbt-alert { display: flex; gap: 10px; align-items: flex-start; border: 1px solid; border-radius: 10px; padding: 12px 14px; margin-bottom: 22px; font-size: 13px; line-height: 1.5; overflow-wrap: anywhere; }
        .cbt-alert i { font-size: 19px; line-height: 1.1; }
        .cbt-alert-success { background: #edf8f0; border-color: #b9dfc6; color: #1e633d; }
        .cbt-alert-error { background: #fff1f0; border-color: #efc3c0; color: #a12828; }
        .cbt-submit { display: flex; align-items: center; justify-content: center; gap: 12px; width: 100%; min-height: 52px; border: 0; border-radius: 10px; background: var(--auth-primary); color: #fff; font: inherit; font-size: 14px; font-weight: 700; cursor: pointer; transition: background .15s; }
        .cbt-submit:hover { background: var(--auth-primary-dark); }
        .cbt-submit i { font-size: 19px; }
        .cbt-submit:focus-visible, .cbt-password-toggle:focus-visible { outline: 3px solid #78ae98; outline-offset: 3px; }
        .cbt-access-note { display: flex; align-items: flex-start; justify-content: center; gap: 7px; margin: 23px 0 0; color: var(--auth-muted); font-size: 12px; line-height: 1.6; text-align: center; }
        .cbt-access-note i { font-size: 15px; }
        .cbt-login-footer { width: 100%; max-width: 460px; margin-top: 24px; text-align: center; color: var(--auth-muted); font-size: 12px; line-height: 1.7; }
        @media (max-width: 900px) {
            .cbt-auth { grid-template-columns: 1fr; }
            .cbt-brand { padding: 24px 28px; }
            .cbt-brand-content, .cbt-brand-footer { display: none; }
            .cbt-login-side { padding: 32px 20px; justify-content: flex-start; }
        }
        @media (max-width: 480px) {
            .cbt-login-card { padding: 25px 22px; border-radius: 18px; }
            .cbt-login-card h2 { font-size: 27px; }
            .cbt-school { margin-bottom: 24px; padding-bottom: 22px; }
        }
        @media (prefers-reduced-motion: reduce) { .cbt-input, .cbt-submit { transition: none; } }
    </style>
    @stack('style')
</head>
<body data-base-url="{{ url('/') }}">
    <div id="app">
        <div class="cbt-auth">
            <aside class="cbt-brand" aria-label="EMNEX-CBT platform information">
                <div class="cbt-brand-top">
                    <span class="cbt-brand-icon" aria-hidden="true"><i class="mdi mdi-monitor-dashboard"></i></span>
                    <div>
                        <div class="cbt-brand-name">EMNEX-CBT</div>
                        <div class="cbt-brand-sub">Computer-Based Testing Platform</div>
                    </div>
                </div>
                <div class="cbt-brand-content">
                    <div class="cbt-eyebrow">Administration portal</div>
                    <h1>Examination management, simplified.</h1>
                    <p class="cbt-brand-description">Access your institution's examination administration portal from one dedicated workspace.</p>
                    <div class="cbt-brand-features">
                        <div class="cbt-feature"><i class="mdi mdi-clipboard-text-outline" aria-hidden="true"></i><span>Computer-based examinations</span></div>
                        <div class="cbt-feature"><i class="mdi mdi-school-outline" aria-hidden="true"></i><span>Institution-focused administration</span></div>
                        <div class="cbt-feature"><i class="mdi mdi-account-key" aria-hidden="true"></i><span>Dedicated administrator access</span></div>
                    </div>
                </div>
                <div class="cbt-brand-footer">EMNEX-CBT &middot; Examination Administration</div>
            </aside>
            <main class="cbt-login-side">
                <section class="cbt-login-card" aria-labelledby="login-heading">
                    <div class="cbt-school">
                        <div class="cbt-school-logo">
                            @if(!empty($collegeSetup->avatar))
                                <img src="{{ asset($collegeSetup->avatar) }}" alt="School logo">
                            @else
                                <i class="mdi mdi-school" aria-hidden="true"></i>
                            @endif
                        </div>
                        <div>
                            <div class="cbt-school-name">{{ $collegeSetup->name }}</div>
                            <div class="cbt-school-caption">Examination portal</div>
                        </div>
                    </div>
                    <div class="cbt-eyebrow">Administrator login</div>
                    <h2 id="login-heading">Welcome back</h2>
                    <p class="cbt-intro">Enter your account details to access your dashboard.</p>
                    @if(session('success'))
                        <div class="cbt-alert cbt-alert-success" role="status"><i class="mdi mdi-check-circle-outline" aria-hidden="true"></i><span>{{ session('success') }}</span></div>
                    @endif
                    @if(session('error'))
                        <div class="cbt-alert cbt-alert-error" role="alert"><i class="mdi mdi-alert-circle-outline" aria-hidden="true"></i><span>{{ session('error') }}</span></div>
                    @endif
                    <form action="{{ route('admin-login.action') }}" method="post">
                        @csrf
                        <div class="cbt-field">
                            <label for="email">Email address</label>
                            <div class="cbt-input-wrap">
                                <i class="mdi mdi-email-outline cbt-input-icon" aria-hidden="true"></i>
                                <input id="email" type="text" inputmode="email" class="cbt-input @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="Enter your email address" autocomplete="username" autocapitalize="none" spellcheck="false" required @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                            </div>
                            @error('email')<span class="cbt-error" id="email-error" role="alert">{{ $message }}</span>@enderror
                        </div>
                        <div class="cbt-field">
                            <label for="password">Password</label>
                            <div class="cbt-input-wrap">
                                <i class="mdi mdi-lock-outline cbt-input-icon" aria-hidden="true"></i>
                                <input id="password" type="password" class="cbt-input cbt-input-password @error('password') is-invalid @enderror" name="password" placeholder="Enter your password" autocomplete="current-password" required @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                                <button type="button" class="cbt-password-toggle" id="toggle-password" aria-label="Show password" aria-controls="password" aria-pressed="false"><i class="mdi mdi-eye-outline" aria-hidden="true"></i></button>
                            </div>
                            @error('password')<span class="cbt-error" id="password-error" role="alert">{{ $message }}</span>@enderror
                        </div>
                        <button type="submit" class="cbt-submit">Sign in <i class="mdi mdi-arrow-right" aria-hidden="true"></i></button>
                    </form>
                    <p class="cbt-access-note"><i class="mdi mdi-shield-lock-outline" aria-hidden="true"></i><span>Access is restricted to authorised administrators.</span></p>
                </section>
                <footer class="cbt-login-footer">&copy; 2020 &ndash; {{ date('Y') }} {{ $collegeSetup->name }}.<br>Powered by EMNEX-CBT.</footer>
            </main>
        </div>
    </div>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('plugin-scripts')
    <script>
        (function () {
            function initPasswordToggle() {
                var password = document.getElementById('password');
                var toggle = document.getElementById('toggle-password');
                if (!password || !toggle) return;
                toggle.addEventListener('click', function () {
                    var visible = password.type === 'password';
                    password.type = visible ? 'text' : 'password';
                    toggle.setAttribute('aria-pressed', String(visible));
                    toggle.setAttribute('aria-label', visible ? 'Hide password' : 'Show password');
                    toggle.querySelector('i').className = visible ? 'mdi mdi-eye-off-outline' : 'mdi mdi-eye-outline';
                });
            }
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initPasswordToggle);
            } else {
                initPasswordToggle();
            }
        })();
    </script>
    @stack('custom-scripts')
</body>
</html>

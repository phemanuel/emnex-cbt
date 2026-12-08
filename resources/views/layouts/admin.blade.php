<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>@yield('pageTitle', 'EMNEX-CBT')</title>
  <link rel="shortcut icon" href="{{ asset('/favicon.png') }}">
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1" name="viewport">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="{{asset('dashboard/bower_components/bootstrap/dist/css/bootstrap.min.css')}}">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{asset('dashboard/bower_components/font-awesome/css/font-awesome.min.css')}}">
  <!-- Ionicons -->
  <link rel="stylesheet" href="{{asset('dashboard/bower_components/Ionicons/css/ionicons.min.css')}}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{asset('dashboard/dist/css/AdminLTE.min.css')}}">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="{{asset('dashboard/dist/css/skins/_all-skins.min.css')}}">
  <!-- Morris chart -->
  <link rel="stylesheet" href="{{asset('dashboard/bower_components/morris.js/morris.css')}}">
  <!-- jvectormap -->
  <link rel="stylesheet" href="{{asset('dashboard/bower_components/jvectormap/jquery-jvectormap.css')}}">
  <!-- Date Picker -->
  <link rel="stylesheet" href="{{asset('dashboard/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css')}}">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="{{asset('dashboard/bower_components/bootstrap-daterangepicker/daterangepicker.css')}}">
  <!-- bootstrap wysihtml5 - text editor -->
  <link rel="stylesheet" href="{{asset('dashboard/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css')}}">
  <!-- fullCalendar -->
  <link rel="stylesheet" href="{{asset('dashboard/bower_components/fullcalendar/dist/fullcalendar.min.css')}}">
  <link rel="stylesheet" href="{{asset('dashboard/bower_components/fullcalendar/dist/fullcalendar.print.min.css')}}" media="print">
  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

  <link rel="stylesheet" href="{{ asset('css/tooltipster.bundle.min.css') }}" />

<style>
:root{--primary:#145c48;--dark:#103e33;--ink:#182b25;--muted:#62736d;--surface:#f4f7f5;--line:#dce5e0}
body{font-family:Arial,Helvetica,sans-serif;color:var(--ink);background:var(--surface);font-size:14px}.wrapper{background:var(--dark)!important}.main-header .logo,.main-header .navbar{background:#fff!important;color:var(--ink)!important;border-bottom:1px solid var(--line)}.main-header .logo{background:var(--dark)!important;color:#fff!important;border:0;font-size:18px;text-align:left;padding-left:17px}.main-header .logo img{object-fit:contain;background:#fff;border-radius:7px;padding:3px;margin-right:7px;vertical-align:middle}.main-header .navbar .sidebar-toggle,.main-header .navbar .nav>li>a{color:var(--ink)!important}.main-header .navbar .sidebar-toggle:hover,.main-header .navbar .nav>li>a:hover,.main-header .navbar .nav>li.open>a{background:#eaf3ee!important}.main-sidebar{background:var(--dark)!important}.sidebar-menu>li.header{background:transparent!important;color:#a9c6ba!important;font-size:10px;letter-spacing:1.5px;padding:22px 18px 9px}.sidebar-menu>li>a{color:#d5e6df!important;border-left:3px solid transparent!important;padding:12px 12px 12px 15px;white-space:normal}.sidebar-menu>li.active>a,.sidebar-menu>li>a:hover{background:#24604e!important;color:#fff!important;border-left-color:#a8d8bf!important}.sidebar-menu>li>a>.fa{width:23px}.sidebar-menu>li>a>span{font-size:13px}.sidebar .user-panel{padding:22px 14px 18px;border-bottom:1px solid #ffffff20}.sidebar .user-panel>.info{color:white;overflow:hidden;max-width:155px;text-overflow:ellipsis}.sidebar .user-panel>.info>a{color:#c1dcd0}.content-wrapper{background:var(--surface)!important}.content{max-width:1600px;padding:24px 28px;margin:auto}.main-footer{background:#fff;border-color:var(--line);color:var(--muted);font-size:12px}.main-footer a{color:var(--primary)}.user-menu .dropdown-menu{border:1px solid var(--line);border-radius:10px;box-shadow:0 12px 30px #183b2620;overflow:hidden}.navbar-nav>.user-menu>.dropdown-menu>li.user-header{background:var(--primary)!important}.navbar-nav>.user-menu>.dropdown-menu>.user-footer{background:#fff}.eyebrow{font-size:11px;letter-spacing:1.6px;font-weight:700;color:var(--primary);text-transform:uppercase}.welcome{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:25px}.welcome h1{font-size:29px;font-weight:700;letter-spacing:-.8px;margin:8px 0}.welcome p,.section-intro{color:var(--muted);margin:0;line-height:1.6}.btn-primary,.btn-primary:hover,.btn-primary:focus,.btn-primary:active{background:var(--primary)!important;border-color:var(--primary)!important;color:white!important}.btn{border-radius:7px;padding:9px 14px;font-weight:600}.stat-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin:0 0 26px}.stat-card,.panel-card{background:white;border:1px solid var(--line);border-radius:13px;box-shadow:0 3px 10px #183b2606;min-width:0}.stat-card{padding:19px;display:flex;flex-direction:column}.stat-top{display:flex;align-items:center;justify-content:space-between;gap:8px}.stat-label{color:var(--muted);font-weight:600;font-size:13px}.stat-icon{display:grid;place-items:center;width:38px;height:38px;border-radius:10px;background:#e5f2eb;color:var(--primary);font-size:17px;flex-shrink:0}.stat-number{font-size:32px;font-weight:700;letter-spacing:-1px;margin:12px 0 15px;overflow-wrap:anywhere}.stat-link{border-top:1px solid var(--line);padding-top:13px;color:var(--primary);font-size:12px;font-weight:600;display:flex;justify-content:space-between;gap:4px;margin-top:auto}.stat-link:hover{color:var(--dark);text-decoration:underline}.section-heading{font-size:19px;font-weight:700;margin:0 0 5px}.schedule-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(230px,300px);gap:18px;margin-top:16px;align-items:start}.panel-card{padding:20px}.panel-title{font-size:16px;font-weight:700;margin:0 0 6px}.panel-description{font-size:12px;color:var(--muted);line-height:1.6;margin:0 0 18px}.exam-list{max-height:530px;overflow:auto}.exam-item{border:1px solid var(--line);border-left:3px solid var(--primary);border-radius:7px;padding:12px;margin-bottom:9px;overflow-wrap:anywhere;background:#fff}.exam-item strong{display:block;font-size:13px;margin-bottom:5px}.exam-item small{color:var(--muted)}.empty-state{padding:20px 8px;text-align:center;color:var(--muted);font-size:13px;line-height:1.6}.fc-toolbar h2{font-size:17px;font-weight:700}.fc button{background:#fff!important;border:1px solid var(--line)!important;box-shadow:none!important;text-shadow:none!important;color:var(--ink)!important}.fc button.fc-state-active{background:var(--primary)!important;color:#fff!important}.fc-unthemed td.fc-today{background:#e9f4ee}.fc-unthemed td,.fc-unthemed th{border-color:var(--line)}.fc-event{border-radius:4px;padding:2px 4px;font-size:11px}.fc-day-header{padding:8px 0!important;color:var(--muted)}.alert{border-radius:8px}.alert-success{background:#e4f4e9!important;color:#175c3b!important;border-color:#c3e3ce!important}.alert-danger{background:#fce9e9!important;color:#932c2c!important;border-color:#f1cccc!important}a:focus-visible,button:focus-visible{outline:2px solid #45987a;outline-offset:3px}.institution{font-size:13px;color:var(--muted);line-height:1.4;padding:16px 10px;max-width:45%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;float:left}.calendar-wrap{min-width:0;overflow-x:auto}#calendar{min-width:420px}.schedule-note{font-size:11px;color:var(--muted);line-height:1.6;margin:12px 0 0}.sidebar-mini.sidebar-collapse .sidebar-menu>li>a{white-space:nowrap}
@media(max-width:1199px){.stat-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.schedule-grid{grid-template-columns:minmax(0,1fr)}}
@media(max-width:767px){.content{padding:19px 14px}.welcome{align-items:flex-start;flex-direction:column}.welcome h1{font-size:24px}.stat-grid{gap:10px}.stat-card{padding:13px}.stat-number{font-size:26px}.stat-label{font-size:12px}.stat-icon{width:30px;height:30px;font-size:14px}.panel-card{padding:13px}.institution{max-width:48%;font-size:11px}.main-header .logo{text-align:center}.fc-toolbar h2{font-size:14px}.main-footer{padding:14px}.stat-link{font-size:11px}}
@media(max-width:340px){.stat-grid{grid-template-columns:1fr}}

/* Fixed navigation with independent, viewport-height scrolling. */
body.emnex-admin { --header-height: 50px; }
.emnex-admin .main-header { position: fixed; top: 0; right: 0; left: 0; width: 100%; }
.emnex-admin .main-sidebar {
    position: fixed; top: var(--header-height); bottom: 0; left: 0;
    padding-top: 0; min-height: 0; height: auto;
}
.emnex-admin .main-sidebar > .sidebar {
    height: 100%; min-height: 0; overflow-y: auto; overflow-x: hidden;
    overscroll-behavior-y: contain; padding-bottom: 16px;
    scrollbar-width: thin; scrollbar-color: #527c6b transparent;
}
.emnex-admin .main-sidebar > .sidebar::-webkit-scrollbar { width: 5px; }
.emnex-admin .main-sidebar > .sidebar::-webkit-scrollbar-thumb { background: #527c6b; border-radius: 8px; }
.emnex-admin .content-wrapper { padding-top: var(--header-height); }
/* Keep collapsed navigation usable within the scroll container. */
@media (min-width: 768px) {
    .emnex-admin.sidebar-collapse .main-sidebar .sidebar-menu > li > a { padding-left: 14px; }
    .emnex-admin.sidebar-collapse .main-sidebar .sidebar-menu > li:hover > a > span:not(.pull-right-container) { display: none !important; }
}
@media (max-width: 767px) {
    body.emnex-admin { --header-height: 100px; }
    .emnex-admin .main-sidebar { top: var(--header-height); }
}
@media print {
    .emnex-admin .main-header, .emnex-admin .main-sidebar { display: none !important; }
    .emnex-admin .content-wrapper { padding-top: 0; }
}

/* Shared professional header; retains AdminLTE push-menu and Bootstrap dropdown. */
body.emnex-admin { --header-height: 72px; }
.emnex-admin .emnex-header { box-shadow: 0 2px 12px rgba(24,43,37,.06); }
.emnex-header .logo { height:72px; line-height:normal; padding:0 16px; }
.emnex-header .logo .logo-lg { height:100%; display:flex; align-items:center; gap:11px; }
.emnex-brand-icon { width:38px;height:38px;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.16);border-radius:10px;flex:none;font-size:17px; }
.emnex-brand-text { display:flex;flex-direction:column;gap:4px;min-width:0; }
.emnex-brand-text strong { font-size:15px;letter-spacing:.3px; }
.emnex-brand-text small { font-size:11px;color:#b9d4c9; }
.emnex-header .navbar { height:72px;min-height:72px;display:flex;align-items:center;gap:16px;padding:0 22px 0 12px; }
.emnex-header .navbar .sidebar-toggle { float:none;flex:none;display:flex;align-items:center;justify-content:center;width:38px;height:38px;padding:0;border:1px solid var(--line);border-radius:9px; }
.emnex-institution { display:flex;align-items:center;gap:12px;flex:1;min-width:0; }
.emnex-school-logo { width:44px;height:44px;flex:none;display:flex;align-items:center;justify-content:center;border:1px solid var(--line);border-radius:11px;background:#f8faf9;color:var(--primary);font-size:20px; }
.emnex-school-logo img { width:100%;height:100%;object-fit:contain;padding:5px; }
.emnex-institution-text,.emnex-account-text { display:flex;flex-direction:column;gap:4px;min-width:0; }
.emnex-header-label { font-size:10px;letter-spacing:.9px;text-transform:uppercase;font-weight:700;color:var(--muted); }
.emnex-institution-text strong,.emnex-account-text strong { overflow:hidden;text-overflow:ellipsis;white-space:nowrap;display:block;line-height:1.25; }
.emnex-institution-text strong { font-size:16px;font-weight:700;color:var(--ink); }
.emnex-account { float:none!important;flex:none;max-width:42%;margin-left:auto;padding-left:16px;border-left:1px solid var(--line); }
.emnex-account .navbar-nav { float:none;margin:0; }
.emnex-account .navbar-nav>li { float:none; }
.emnex-account-trigger { border:1px solid transparent;background:#fff;border-radius:10px;display:flex;align-items:center;gap:10px;padding:6px 9px;text-align:left;max-width:100%;color:var(--ink); }
.emnex-account-trigger:hover,.emnex-account .open .emnex-account-trigger { background:#f4f7f5;border-color:var(--line); }
.emnex-avatar { width:38px;height:38px;object-fit:cover;border-radius:50%;border:2px solid #e0ebe5;flex:none; }
.emnex-account-text { max-width:170px; }
.emnex-account-text strong { font-size:13px; }
.emnex-account-text small { font-size:11px;color:var(--muted); }
.emnex-chevron { color:var(--muted);margin-left:4px; }
.emnex-account .emnex-account-menu { position:absolute!important;top:calc(100% + 8px)!important;right:0!important;left:auto!important;width:245px;max-width:calc(100vw - 24px);padding:6px;background:#fff;border:1px solid var(--line);border-radius:12px;box-shadow:0 12px 32px rgba(24,43,37,.14); }
.emnex-account-summary { padding:12px;border-bottom:1px solid var(--line);display:flex;flex-direction:column;gap:5px;overflow-wrap:anywhere; }
.emnex-account-summary small { color:var(--muted); }
.emnex-account .emnex-account-menu>li>a { padding:11px 12px;margin-top:5px;border-radius:7px;color:#a13636!important;font-weight:600; }
.emnex-account .emnex-account-menu>li>a:hover { background:#fceeee!important; }
.emnex-account-menu>li>a i { margin-right:7px; }
@media(min-width:768px) { .sidebar-mini.sidebar-collapse .emnex-header .logo .logo-lg { display:none; } .sidebar-mini.sidebar-collapse .emnex-header .logo { padding:0; } .sidebar-mini.sidebar-collapse .emnex-header .logo .logo-mini { line-height:72px; } }
@media(max-width:767px) {
    body.emnex-admin { --header-height:114px; }
    .emnex-header .logo { height:50px;padding:0 14px; }
    .emnex-header .logo .logo-lg { justify-content:center; }
    .emnex-brand-icon { width:30px;height:30px;font-size:14px; }
    .emnex-brand-text { flex-direction:row;align-items:center;gap:8px; }
    .emnex-header .navbar { height:64px;min-height:64px;padding:0 10px;gap:9px; }
    .emnex-header .navbar .sidebar-toggle { width:34px;height:34px; }
    .emnex-school-logo { width:35px;height:35px;border-radius:8px;font-size:16px; }
    .emnex-institution { gap:8px; }
    .emnex-institution-text strong { font-size:13px; }
    .emnex-account { max-width:none;padding-left:8px; }
    .emnex-account-trigger { padding:5px;gap:5px; }
    .emnex-avatar { width:34px;height:34px; }
    .emnex-account-text { display:none; }
    .emnex-chevron { margin-left:0; }
}
@media(max-width:360px) { .emnex-brand-text small { display:none; } .emnex-school-logo { width:30px;height:30px; } }


/* Stable viewport shell. Override AdminLTE's automatic height calculations. */
@media screen {
    body.emnex-admin { height:100%; overflow:hidden; }
    .emnex-admin > .wrapper {
        position:fixed; top:0; right:0; bottom:0; left:0;
        display:grid; grid-template-columns:minmax(0,1fr);
        grid-template-rows:minmax(0,1fr) auto;
        width:100%; height:auto!important; min-height:0!important;
        box-sizing:border-box; padding-top:var(--header-height);
        overflow:hidden;
    }
    .emnex-admin > .wrapper::before,.emnex-admin > .wrapper::after { display:none; }
    .emnex-admin > .wrapper > .content-wrapper {
        grid-column:1; grid-row:1; align-self:stretch;
        height:auto!important; min-height:0!important; max-height:none!important;
        min-width:0; padding-top:0; overflow-y:auto; overflow-x:hidden;
        overscroll-behavior-y:contain;
    }
    .emnex-admin > .wrapper > .main-footer {
        grid-column:1; grid-row:2; position:relative;
        height:auto; min-width:0; padding:11px 20px;
        margin-bottom:0; overflow-wrap:anywhere;
    }
    @media(max-width:767px) {
        .emnex-admin > .wrapper > .main-footer { padding:9px 14px; font-size:11px; }
    }
}
@media print {
    body.emnex-admin, .emnex-admin > .wrapper, .emnex-admin > .wrapper > .content-wrapper { height:auto!important; min-height:0!important; overflow:visible!important; }
    .emnex-admin > .wrapper > .content-wrapper, .emnex-admin > .wrapper > .main-footer { margin-left:0!important; transform:none!important; }
}

</style>
@stack('plugin-styles')
@stack('style')
</head>
<body class="hold-transition skin-blue sidebar-mini emnex-admin">
<div class="wrapper">
@include('partials.admin-header')
@include('partials.admin-sidebar')
<main class="content-wrapper" id="main-content">
<section class="content">
@if(session('success'))<div class="alert alert-success" role="status"><i class="fa fa-check-circle"></i> {{ session('success') }}</div>@elseif(session('error'))<div class="alert alert-danger" role="alert"><i class="fa fa-exclamation-circle"></i> {{ session('error') }}</div>@endif
@yield('content')
</section>
</main>
@include('partials.admin-footer')
</div>
<!-- jQuery 3 -->
<script src="{{asset('dashboard/bower_components/jquery/dist/jquery.min.js')}}"></script>
<!-- jQuery UI 1.11.4 -->
<script src="{{asset('dashboard/bower_components/jquery-ui/jquery-ui.min.js')}}"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button);
</script>
<!-- Bootstrap 3.3.7 -->
<script src="{{asset('dashboard/bower_components/bootstrap/dist/js/bootstrap.min.js')}}"></script>
<!-- Morris.js charts -->
<script src="{{asset('dashboard/bower_components/raphael/raphael.min.js')}}"></script>
<script src="{{asset('dashboard/bower_components/morris.js/morris.min.js')}}"></script>
<!-- Sparkline -->
<script src="{{asset('dashboard/bower_components/jquery-sparkline/dist/jquery.sparkline.min.js')}}"></script>
<!-- jvectormap -->
<script src="{{asset('dashboard/plugins/jvectormap/jquery-jvectormap-1.2.2.min.js')}}"></script>
<script src="{{asset('dashboard/plugins/jvectormap/jquery-jvectormap-world-mill-en.js')}}"></script>
<!-- jQuery Knob Chart -->
<script src="{{asset('dashboard/bower_components/jquery-knob/dist/jquery.knob.min.js')}}"></script>
<!-- daterangepicker -->
<script src="{{asset('dashboard/bower_components/moment/min/moment.min.js')}}"></script>
<script src="{{asset('dashboard/bower_components/bootstrap-daterangepicker/daterangepicker.js')}}"></script>
<!-- datepicker -->
<script src="{{asset('dashboard/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js')}}"></script>
<!-- Bootstrap WYSIHTML5 -->
<script src="{{asset('dashboard/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js')}}"></script>
<!-- Slimscroll -->
<script src="{{asset('dashboard/bower_components/jquery-slimscroll/jquery.slimscroll.min.js')}}"></script>
<!-- FastClick -->
<script src="{{asset('dashboard/bower_components/fastclick/lib/fastclick.js')}}"></script>
<!-- AdminLTE App -->
<script src="{{asset('dashboard/dist/js/adminlte.min.js')}}"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<!-- AdminLTE for demo purposes -->
<!-- fullCalendar -->
<script src="{{asset('dashboard/bower_components/fullcalendar/dist/fullcalendar.min.js')}}"></script>
<script src="{{ asset('js/tooltipster.bundle.min.js') }}"></script>


<script>
(function () {
    var header = document.querySelector('.main-header');
    if (!header) return;
    function syncHeaderHeight() {
        var height = header.getBoundingClientRect().height;
        if (height > 0 && height < window.innerHeight) {
            document.body.style.setProperty('--header-height', Math.ceil(height) + 'px');
        }
    }
    syncHeaderHeight();
    window.addEventListener('resize', syncHeaderHeight);
    if (window.ResizeObserver) new ResizeObserver(syncHeaderHeight).observe(header);
    document.querySelectorAll('.sidebar-menu > li > a').forEach(function (link) {
        var label = link.querySelector('span');
        if (label) { link.setAttribute('title', label.textContent.trim()); link.setAttribute('aria-label', label.textContent.trim()); }
    });
})();
</script>

<script>
// Move page modals outside the scroll shell before Bootstrap displays them.
$(function () {
    $('#main-content .modal').appendTo(document.body);
});
</script>
@stack('plugin-scripts')
@stack('custom-scripts')
</body>
</html>

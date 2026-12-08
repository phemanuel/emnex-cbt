@php
    $institutionName = $collegeSetup->name ?? config('app.name', 'EMNEX-CBT');
    $adminName = auth()->user()->name;
@endphp
<header class="main-header emnex-header">
    <a href="{{ route('admin-dashboard') }}" class="logo" aria-label="EMNEX-CBT dashboard">
        <span class="logo-mini"><i class="fa fa-desktop" aria-hidden="true"></i></span>
        <span class="logo-lg"><span class="emnex-brand-icon"><i class="fa fa-desktop" aria-hidden="true"></i></span><span class="emnex-brand-text"><strong>EMNEX-CBT</strong><small>Administration</small></span></span>
    </a>
    <nav class="navbar navbar-static-top" aria-label="Account navigation">
        <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button" aria-label="Toggle navigation"><span class="sr-only">Toggle navigation</span></a>
        <div class="emnex-institution">
            <span class="emnex-school-logo">
                @if(!empty($collegeSetup->avatar))
                    <img src="{{ asset($collegeSetup->avatar) }}" alt="" onerror="this.style.display='none';this.nextElementSibling.style.display='inline-block';">
                    <i class="fa fa-university" aria-hidden="true" style="display:none"></i>
                @else
                    <i class="fa fa-university" aria-hidden="true"></i>
                @endif
            </span>
            <div class="emnex-institution-text">
                <span class="emnex-header-label">Institution</span>
                <strong title="{{ $institutionName }}">{{ $institutionName }}</strong>
            </div>
        </div>
        <div class="navbar-custom-menu emnex-account">
            <ul class="nav navbar-nav">
                <li class="dropdown">
                    <button type="button" class="dropdown-toggle emnex-account-trigger" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Account menu for {{ $adminName }}">
                        <img class="emnex-avatar" src="{{ asset('dashboard/dist/img/avatar5.png') }}" alt="">
                        <span class="emnex-account-text"><strong title="{{ $adminName }}">{{ $adminName }}</strong><small>Administrator</small></span>
                        <i class="fa fa-angle-down emnex-chevron" aria-hidden="true"></i>
                    </button>
                    <ul class="dropdown-menu emnex-account-menu">
                        <li class="emnex-account-summary"><span class="emnex-header-label">Signed in as</span><strong>{{ $adminName }}</strong><small>Administrator</small></li>
                        <li><a href="{{ route('logout') }}"><i class="fa fa-sign-out" aria-hidden="true"></i> Log out</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
</header>

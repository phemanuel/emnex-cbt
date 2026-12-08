<aside class="main-sidebar"><section class="sidebar">
<div class="user-panel"><div class="pull-left image"><img src="{{ asset('dashboard/dist/img/avatar5.png') }}" class="img-circle" alt=""></div><div class="pull-left info"><p title="{{ auth()->user()->name }}">{{ auth()->user()->name }}</p><a><i class="fa fa-circle text-success"></i> Signed in</a></div></div>
<ul class="sidebar-menu" data-widget="tree">
<li class="header">WORKSPACE</li>
<li class="{{ request()->routeIs('admin-dashboard') ? 'active' : '' }}"><a href="{{ route('admin-dashboard') }}" @if(request()->routeIs('admin-dashboard')) aria-current="page" @endif><i class="fa fa-dashboard" aria-hidden="true"></i><span>Dashboard</span></a></li>
<li class="header">EXAMINATION</li>
<li class="{{ request()->routeIs('exam-setting') ? 'active' : '' }}"><a href="{{ route('exam-setting') }}" @if(request()->routeIs('exam-setting')) aria-current="page" @endif><i class="fa fa-calendar" aria-hidden="true"></i><span>Exam Settings</span></a></li>
<li class="{{ request()->routeIs('question') ? 'active' : '' }}"><a href="{{ route('question') }}" @if(request()->routeIs('question')) aria-current="page" @endif><i class="fa fa-question-circle" aria-hidden="true"></i><span>Question Bank</span></a></li>
<li class="{{ request()->routeIs('login-status') ? 'active' : '' }}"><a href="{{ route('login-status') }}" @if(request()->routeIs('login-status')) aria-current="page" @endif><i class="fa fa-desktop" aria-hidden="true"></i><span>Student Login / Exam Status</span></a></li>
<li class="{{ request()->routeIs('report') ? 'active' : '' }}"><a href="{{ route('report') }}" @if(request()->routeIs('report')) aria-current="page" @endif><i class="fa fa-bar-chart" aria-hidden="true"></i><span>Reports</span></a></li>
<li class="header">STUDENT MANAGEMENT</li>
<li class="{{ request()->routeIs('student-list') ? 'active' : '' }}"><a href="{{ route('student-list') }}" @if(request()->routeIs('student-list')) aria-current="page" @endif><i class="fa fa-graduation-cap" aria-hidden="true"></i><span>Student List / Upload</span></a></li>
<li class="{{ request()->routeIs('change-course') ? 'active' : '' }}"><a href="{{ route('change-course') }}" @if(request()->routeIs('change-course')) aria-current="page" @endif><i class="fa fa-exchange" aria-hidden="true"></i><span>Change of Course</span></a></li>
<li class="header">ADMINISTRATION</li>
<li class="{{ request()->routeIs('users') ? 'active' : '' }}"><a href="{{ route('users') }}" @if(request()->routeIs('users')) aria-current="page" @endif><i class="fa fa-users" aria-hidden="true"></i><span>Users</span></a></li>
<li class="{{ request()->routeIs('admin-setup', 'college-setup') ? 'active' : '' }}"><a href="{{ route('admin-setup') }}" @if(request()->routeIs('admin-setup', 'college-setup')) aria-current="page" @endif><i class="fa fa-cog" aria-hidden="true"></i><span>Admin Setup</span></a></li>
<li class="{{ request()->routeIs('logout') ? 'active' : '' }}"><a href="{{ route('logout') }}" @if(request()->routeIs('logout')) aria-current="page" @endif><i class="fa fa-sign-out" aria-hidden="true"></i><span>Logout</span></a></li>
</ul></section></aside>

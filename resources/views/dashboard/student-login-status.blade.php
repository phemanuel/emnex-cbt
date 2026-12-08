@extends('layouts.admin')
@section('pageTitle', 'Login / Exam Status | EMNEX-CBT')

@push('style')
<style>
.status-page .welcome { margin-bottom:18px; }
.status-page .status-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; }
.status-page .status-card { padding:0; overflow:hidden; display:flex; flex-direction:column; }
.status-page .status-head { padding:16px 18px; display:flex; align-items:center; gap:12px; color:#fff; background:linear-gradient(120deg,#087750,#145c48); }
.status-page .status-head.exam { background:linear-gradient(120deg,#2868b5,#234677); }
.status-page .status-icon { display:grid; place-items:center; width:40px; height:40px; border-radius:9px; background:rgba(255,255,255,.17); font-size:19px; flex-shrink:0; }
.status-page .status-head h2 { font-size:17px; font-weight:700; margin:0 0 4px; color:#fff; }
.status-page .status-head p { font-size:12px; margin:0; line-height:1.45; color:#fff; }
.status-page .status-form { padding:18px; flex:1; }
.status-page label { color:#182b25; font-weight:600; font-size:13px; }
.status-page .lookup-row { display:flex; align-items:stretch; gap:8px; }
.status-page .lookup-row input { min-width:0; flex:1; height:40px; border:1px solid #dce5e0; border-radius:7px; color:#182b25; background:#fff; }
.status-page .lookup-row input:focus { border-color:#438b72; box-shadow:0 0 0 3px rgba(20,92,72,.1); }
.status-page .status-button { flex-shrink:0; background:#145c48; color:#fff; border:1px solid #145c48; }
.status-page .status-button.exam { background:#24558c; border-color:#24558c; }
.status-page .status-button:hover,.status-page .status-button:focus { color:#fff; filter:brightness(.9); }
.status-page .status-help { color:#62736d; font-size:12px; margin:9px 0 0; }
.status-page .status-error { color:#a52a36; font-size:12px; margin:7px 0 0; }
.status-page .bulk-card { display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap; margin-top:16px; padding:17px 18px; border-left:4px solid #bd811f; }
.status-page .bulk-info { display:flex; align-items:center; gap:12px; flex:1; min-width:220px; }
.status-page .bulk-icon { display:grid; place-items:center; width:42px; height:42px; flex-shrink:0; background:#fff1d8; color:#8a5610; border-radius:9px; font-size:19px; }
.status-page .bulk-info h2 { margin:0 0 5px; font-size:16px; font-weight:700; }
.status-page .bulk-info p { color:#62736d; font-size:13px; margin:0; line-height:1.5; }
.status-page .bulk-button { color:#fff; background:#9b4c13; border:1px solid #9b4c13; white-space:normal; }
.status-page .bulk-button:hover,.status-page .bulk-button:focus { color:#fff; background:#793a0e; }
.status-page .bulk-alert { margin-top:12px; margin-bottom:0; }
#resetAllLoginModal .modal-content { border-radius:12px; overflow:hidden; border:0; }
#resetAllLoginModal .modal-header { background:#fff4e1; color:#75430c; }
#resetAllLoginModal .modal-title { font-weight:700; }
#resetAllLoginModal .modal-body { line-height:1.65; }
#resetAllLoginModal .btn-danger { background:#a52a36; border-color:#a52a36; }
@media(max-width:991px) { .status-page .status-grid { grid-template-columns:1fr; } }
@media(max-width:480px) { .status-page .lookup-row { flex-wrap:wrap; } .status-page .lookup-row input { flex-basis:100%; } .status-page .lookup-row .btn,.status-page .bulk-button { width:100%; } .status-page .bulk-info { min-width:0; } }
</style>
@endpush

@section('content')
<div class="status-page">
    <div class="welcome">
        <div>
            <div class="eyebrow">Examination management / Student access</div>
            <h1>Login / Exam Status</h1>
            <p>Look up a student to manage their login or examination status.</p>
        </div>
    </div>

    <div class="status-grid">
        <section class="panel-card status-card" aria-labelledby="login-status-heading">
            <div class="status-head">
                <span class="status-icon"><i class="fa fa-sign-in" aria-hidden="true"></i></span>
                <div><h2 id="login-status-heading">Student login status</h2><p>Manage an individual student's login access.</p></div>
            </div>
            <form class="status-form" action="{{ route('login-status-view') }}" method="post">
                @csrf
                <label for="login-admission-no">Registration / Matriculation No.</label>
                <div class="lookup-row">
                    <input id="login-admission-no" type="text" name="admission_no" class="form-control" value="{{ old('admission_no') }}" placeholder="Enter registration or matric number" required>
                    <button type="submit" class="btn status-button">Proceed <i class="fa fa-arrow-right" aria-hidden="true"></i></button>
                </div>
                @error('admission_no')<p class="status-error" role="alert">{{ $message }}</p>@enderror
                @error('name')<p class="status-error" role="alert">{{ $message }}</p>@enderror
                <p class="status-help">Enter the student's registration or matriculation number to continue.</p>
            </form>
        </section>

        <section class="panel-card status-card" aria-labelledby="exam-status-heading">
            <div class="status-head exam">
                <span class="status-icon"><i class="fa fa-file-text-o" aria-hidden="true"></i></span>
                <div><h2 id="exam-status-heading">Student exam status</h2><p>Manage an individual student's examination status.</p></div>
            </div>
            <form class="status-form" action="{{ route('exam-status-view') }}" method="post">
                @csrf
                @if(session('success-exam'))
                    <div class="alert alert-success" role="status">{{ session('success-exam') }}</div>
                @elseif(session('error-exam'))
                    <div class="alert alert-danger" role="alert">{{ session('error-exam') }}</div>
                @endif
                <label for="exam-admission-no">Registration / Matriculation No.</label>
                <div class="lookup-row">
                    <input id="exam-admission-no" type="text" name="admission_no" class="form-control" value="{{ old('admission_no') }}" placeholder="Enter registration or matric number" required>
                    <button type="submit" class="btn status-button exam">Proceed <i class="fa fa-arrow-right" aria-hidden="true"></i></button>
                </div>
                @error('admission_no')<p class="status-error" role="alert">{{ $message }}</p>@enderror
                @error('name')<p class="status-error" role="alert">{{ $message }}</p>@enderror
                <p class="status-help">Look up the student before making examination status changes.</p>
            </form>
        </section>
    </div>

    <section class="panel-card bulk-card" aria-labelledby="bulk-status-heading">
        <div class="bulk-info">
            <span class="bulk-icon"><i class="fa fa-refresh" aria-hidden="true"></i></span>
            <div><h2 id="bulk-status-heading">Reset login status for all students</h2><p>This action affects every student. Review before proceeding.</p></div>
        </div>
        <button type="button" class="btn bulk-button" data-toggle="modal" data-target="#resetAllLoginModal"><i class="fa fa-refresh" aria-hidden="true"></i> Reset All Students</button>
        @if(session('success-all'))
            <div class="alert alert-success bulk-alert" style="width:100%" role="status">{{ session('success-all') }}</div>
        @elseif(session('error-all'))
            <div class="alert alert-danger bulk-alert" style="width:100%" role="alert">{{ session('error-all') }}</div>
        @endif
    </section>
</div>

<div class="modal fade" id="resetAllLoginModal" tabindex="-1" role="dialog" aria-labelledby="resetAllLoginTitle">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="resetAllLoginTitle"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> Confirm bulk login reset</h4>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to reset the login status for all students?</p>
                <p class="text-muted">This is a system-wide action. Confirm that it is appropriate before proceeding, particularly if examinations are in progress.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <a class="btn btn-danger" href="{{ route('login-status-all') }}"><i class="fa fa-refresh" aria-hidden="true"></i> Confirm Reset</a>
            </div>
        </div>
    </div>
</div>
@endsection

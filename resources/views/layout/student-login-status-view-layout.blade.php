@extends('layouts.admin')
@section('pageTitle', 'Student Login Status | EMNEX-CBT')

@push('style')
<style>
.student-login-page .welcome { margin-bottom:18px; }
.student-login-page .sl-card { max-width:960px; padding:0; overflow:hidden; }
.student-login-page .sl-head { display:flex; align-items:center; gap:14px; padding:18px 20px; background:linear-gradient(115deg,#087750,#103e33); color:#fff; }
.student-login-page .sl-icon { display:grid; place-items:center; width:48px; height:48px; flex-shrink:0; border-radius:10px; background:rgba(255,255,255,.18); font-size:23px; }
.student-login-page .sl-head h2 { font-size:19px; font-weight:700; margin:0 0 4px; color:#fff; overflow-wrap:anywhere; }
.student-login-page .sl-head p { margin:0; font-size:12px; color:#fff; }
.student-login-page .sl-body { padding:20px; }
.student-login-page .sl-details { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:12px; margin:0; }
.student-login-page .sl-detail { padding:13px 14px; background:#f4f7f5; border:1px solid #dce5e0; border-radius:8px; min-width:0; }
.student-login-page .sl-detail dt { color:#62736d; font-size:11px; text-transform:uppercase; letter-spacing:.5px; margin-bottom:7px; }
.student-login-page .sl-detail dd { color:#182b25; font-size:15px; font-weight:700; margin:0; overflow-wrap:anywhere; }
.student-login-page .sl-action { display:flex; align-items:center; justify-content:space-between; gap:14px; flex-wrap:wrap; padding:16px 20px; border-top:1px solid #dce5e0; background:#fff; }
.student-login-page .sl-action h3 { font-size:15px; font-weight:700; margin:0 0 5px; }
.student-login-page .sl-action p { margin:0; font-size:12px; color:#62736d; line-height:1.5; }
.student-login-page .sl-reset,#studentLoginResetModal .sl-reset { background:#9b4c13; color:#fff; border:1px solid #9b4c13; }
.student-login-page .sl-reset:hover,.student-login-page .sl-reset:focus,#studentLoginResetModal .sl-reset:hover,#studentLoginResetModal .sl-reset:focus { background:#793a0e; color:#fff; border-color:#793a0e; }
#studentLoginResetModal .modal-content { border-radius:12px; overflow:hidden; }
#studentLoginResetModal .modal-header { background:#fff4e1; color:#75430c; }
#studentLoginResetModal .modal-title { font-weight:700; }
#studentLoginResetModal .modal-body { line-height:1.6; overflow-wrap:anywhere; }
@media(max-width:767px) { .student-login-page .sl-details { grid-template-columns:repeat(2,minmax(0,1fr)); } .student-login-page .sl-body,.student-login-page .sl-action,.student-login-page .sl-head { padding:14px; } }
@media(max-width:480px) { .student-login-page .sl-details { grid-template-columns:1fr; } .student-login-page .sl-reset { width:100%; } }
</style>
@endpush

@section('content')
<div class="student-login-page">
    <div class="welcome">
        <div>
            <div class="eyebrow">Examination management / Student access</div>
            <h1>Student Login Status</h1>
            <p>Review the student details before resetting their login status.</p>
        </div>
        <a href="{{ route('login-status') }}" class="btn btn-default"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back to Login / Exam Status</a>
    </div>

    <article class="panel-card sl-card">
        <div class="sl-head">
            <span class="sl-icon"><i class="fa fa-user" aria-hidden="true"></i></span>
            <div>
                <h2>{{ $checkAdmission->surname . " " . $checkAdmission->first_name . " " . $checkAdmission->other_name }}</h2>
                <p>Student details</p>
            </div>
        </div>
        <div class="sl-body">
            <dl class="sl-details">
                <div class="sl-detail"><dt>Reg / Matric No.</dt><dd>{{ $checkAdmission->admission_no }}</dd></div>
                <div class="sl-detail"><dt>Programme</dt><dd>{{ $checkAdmission->department }}</dd></div>
                <div class="sl-detail"><dt>Level</dt><dd>{{ $checkAdmission->level }}</dd></div>
            </dl>
            @error('login_status')
                <div class="alert alert-danger" role="alert" style="margin:14px 0 0">{{ $message }}</div>
            @enderror
        </div>
        <div class="sl-action">
            <div>
                <h3>Reset student login</h3>
                <p>This action applies only to the student shown above.</p>
            </div>
            <button type="button" class="btn sl-reset" data-toggle="modal" data-target="#studentLoginResetModal"><i class="fa fa-refresh" aria-hidden="true"></i> Reset Login Status</button>
        </div>
    </article>

    <div class="modal fade" id="studentLoginResetModal" tabindex="-1" role="dialog" aria-labelledby="studentLoginResetTitle">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="studentLoginResetTitle"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> Confirm login reset</h4>
                </div>
                <form action="{{ route('login-status.action', ['id' => $checkAdmission->id]) }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <p>Reset the login status for <strong>{{ $checkAdmission->surname . " " . $checkAdmission->first_name . " " . $checkAdmission->other_name }}</strong>?</p>
                        <p class="text-muted">Registration / Matric No.: {{ $checkAdmission->admission_no }}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn sl-reset"><i class="fa fa-refresh" aria-hidden="true"></i> Confirm Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

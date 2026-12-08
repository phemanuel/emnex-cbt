@extends('layouts.admin')
@section('pageTitle', 'Student Exam Status | EMNEX-CBT')

@push('style')
<style>
.student-exam-page .welcome { margin-bottom:18px; }
.student-exam-page .sl-card { max-width:960px; padding:0; overflow:hidden; }
.student-exam-page .sl-head { display:flex; align-items:center; gap:14px; padding:18px 20px; background:linear-gradient(115deg,#2868b0,#193f70); color:#fff; }
.student-exam-page .sl-icon { display:grid; place-items:center; width:48px; height:48px; flex-shrink:0; border-radius:10px; background:rgba(255,255,255,.18); font-size:23px; }
.student-exam-page .sl-head h2 { font-size:19px; font-weight:700; margin:0 0 4px; color:#fff; overflow-wrap:anywhere; }
.student-exam-page .sl-head p { margin:0; font-size:12px; color:#fff; }
.student-exam-page .sl-body { padding:20px; }
.student-exam-page .sl-details { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:12px; margin:0; }
.student-exam-page .sl-detail { padding:13px 14px; background:#f4f7f5; border:1px solid #dce5e0; border-radius:8px; min-width:0; }
.student-exam-page .sl-detail dt { color:#62736d; font-size:11px; text-transform:uppercase; letter-spacing:.5px; margin-bottom:7px; }
.student-exam-page .sl-detail dd { color:#182b25; font-size:15px; font-weight:700; margin:0; overflow-wrap:anywhere; }
.student-exam-page .sl-action { display:flex; align-items:center; justify-content:space-between; gap:14px; flex-wrap:wrap; padding:16px 20px; border-top:1px solid #dce5e0; background:#fff; }
.student-exam-page .sl-action h3 { font-size:15px; font-weight:700; margin:0 0 5px; }
.student-exam-page .sl-action p { margin:0; font-size:12px; color:#62736d; line-height:1.5; }
.student-exam-page .sl-update,#studentExamUpdateModal .sl-update { background:#24558c; color:#fff; border:1px solid #24558c; }
.student-exam-page .sl-update:hover,.student-exam-page .sl-update:focus,#studentExamUpdateModal .sl-update:hover,#studentExamUpdateModal .sl-update:focus { background:#193f70; color:#fff; border-color:#193f70; }
#studentExamUpdateModal .modal-content { border-radius:12px; overflow:hidden; }
#studentExamUpdateModal .modal-header { background:#eaf2fc; color:#193f70; }
#studentExamUpdateModal .modal-title { font-weight:700; }
#studentExamUpdateModal .modal-body { line-height:1.6; overflow-wrap:anywhere; }
@media(max-width:767px) { .student-exam-page .sl-details { grid-template-columns:repeat(2,minmax(0,1fr)); } .student-exam-page .sl-body,.student-exam-page .sl-action,.student-exam-page .sl-head { padding:14px; } }
@media(max-width:480px) { .student-exam-page .sl-details { grid-template-columns:1fr; } .student-exam-page .sl-update { width:100%; } }
</style>
@endpush

@section('content')
<div class="student-exam-page">
    <div class="welcome">
        <div>
            <div class="eyebrow">Examination management / Student access</div>
            <h1>Student Exam Status</h1>
            <p>Review the student details before updating their examination status.</p>
        </div>
        <a href="{{ route('login-status') }}" class="btn btn-default"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back to Login / Exam Status</a>
    </div>

    <article class="panel-card sl-card">
        <div class="sl-head">
            <span class="sl-icon"><i class="fa fa-graduation-cap" aria-hidden="true"></i></span>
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
            @error('exam_status')
                <div class="alert alert-danger" role="alert" style="margin:14px 0 0">{{ $message }}</div>
            @enderror
            @error('login_status')
                <div class="alert alert-danger" role="alert" style="margin:14px 0 0">{{ $message }}</div>
            @enderror
        </div>
        <div class="sl-action">
            <div>
                <h3>Update examination status</h3>
                <p>This action applies only to the student shown above.</p>
            </div>
            <button type="button" class="btn sl-update" data-toggle="modal" data-target="#studentExamUpdateModal"><i class="fa fa-check" aria-hidden="true"></i> Update Exam Status</button>
        </div>
    </article>

    <div class="modal fade" id="studentExamUpdateModal" tabindex="-1" role="dialog" aria-labelledby="studentExamUpdateTitle">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="studentExamUpdateTitle"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> Confirm exam status update</h4>
                </div>
                <form action="{{ route('exam-status.action', ['id' => $checkAdmission->id]) }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <p>Update the examination status for <strong>{{ $checkAdmission->surname . " " . $checkAdmission->first_name . " " . $checkAdmission->other_name }}</strong>?</p>
                        <p class="text-muted">Registration / Matric No.: {{ $checkAdmission->admission_no }}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn sl-update"><i class="fa fa-check" aria-hidden="true"></i> Confirm Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

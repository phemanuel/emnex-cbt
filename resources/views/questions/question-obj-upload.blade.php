@extends('layouts.admin')
@section('pageTitle', 'Objective Question Bank | EMNEX-CBT')

@push('style')
<style>
.question-bank { min-width:0; }
.question-bank .settings-panel { padding:0; margin-bottom:20px; overflow:hidden; }
.question-bank .settings-panel-head { padding:20px 22px; border-bottom:1px solid #e1e9e4; display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; }
.question-bank .settings-panel-head h2 { margin:0 0 5px; font-size:17px; font-weight:700; }
.question-bank .settings-panel-head p { margin:0; color:#62736d; font-size:13px; line-height:1.5; }
.question-bank .filter-grid { display:grid; grid-template-columns:minmax(150px,1.35fr) minmax(120px,1fr) minmax(72px,.55fr) minmax(118px,1fr) minmax(115px,1fr) minmax(110px,1fr) auto; align-items:end; gap:10px; padding:12px 16px; overflow-x:auto; scrollbar-width:thin; }
.question-bank .filter-grid label { display:block; font-size:13px; font-weight:600; margin-bottom:5px; white-space:nowrap; }
.question-bank .filter-input { position:relative; }
.question-bank .filter-input i { position:absolute; left:10px; top:12px; color:#71847a; pointer-events:none; }
.question-bank .filter-input input { height:38px; min-width:0; padding-left:29px; font-size:13px; border:1px solid #d5e0d9; border-radius:8px; box-shadow:none; }
.question-bank .filter-clear { height:38px; white-space:nowrap; border-radius:8px; }
.question-bank .filter-input input:focus { border-color:#145c48; box-shadow:0 0 0 3px #145c4815; }
.question-bank .settings-btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; white-space:nowrap; }
.question-bank .settings-outline { background:#fff; color:#145c48; border:1px solid #d5e0d9; }
.question-bank .settings-outline:hover { background:#edf5f0; color:#103e33; }
.question-bank .table-scroll { overflow:auto; max-height:65vh; position:relative; scrollbar-width:thin; scrollbar-color:#a9bfb2 #f4f7f5; }
.question-bank .settings-table { margin:0; width:100%; min-width:1700px; border-collapse:separate; border-spacing:0; font-size:13px; }
.question-bank .settings-table th { position:sticky; top:0; z-index:2; background:#f2f6f3; color:#52675d; font-size:11px; text-transform:uppercase; letter-spacing:.35px; padding:14px 12px; border-bottom:1px solid #dce5e0; white-space:nowrap; }
.question-bank .settings-table td { padding:14px 12px; vertical-align:middle; border-top:0; border-bottom:1px solid #e8eeea; background:#fff; white-space:nowrap; }
.question-bank .settings-table tr:hover td { background:#f8fbf9; }
.question-bank .settings-table .wrap-cell { white-space:normal; min-width:155px; max-width:240px; overflow-wrap:anywhere; }
.question-bank .settings-table .action-cell { position:sticky; right:0; z-index:1; border-left:1px solid #e1e9e4; box-shadow:-4px 0 7px #183b2608; }
.question-bank .settings-table th.action-cell { z-index:3; }
.question-bank .status-pill { display:inline-block; border-radius:20px; font-size:11px; font-weight:700; padding:5px 10px; background:#eef2f0; color:#52675d; }
.question-bank .status-yes { background:#e5f2eb; color:#145c48; }
.question-bank .status-no { background:#f0f2f3; color:#52616b; }
.question-bank .settings-empty { text-align:center; padding:44px 16px !important; color:#62736d; white-space:normal !important; }
.question-bank .settings-empty i { display:block; font-size:27px; margin-bottom:12px; color:#829b8d; }
.question-bank .settings-foot { padding:14px 22px; color:#62736d; font-size:12px; display:flex; justify-content:space-between; flex-wrap:wrap; gap:8px; }
.question-bank [hidden] { display:none !important; }
@media(max-width:767px) { .question-bank .filter-grid { padding:10px 12px; gap:8px; } .question-bank .settings-panel-head,.question-bank .settings-foot { padding:16px; } .question-bank .table-scroll { max-height:60vh; } }
.question-bank .action-cell { min-width:170px; }
.question-bank .action-buttons { display:flex; gap:6px; flex-wrap:wrap; }
.question-bank .action-buttons .btn { border-radius:6px; }
.question-bank .guidance { display:grid; grid-template-columns:1fr 1fr; gap:16px; padding:18px 22px; }
.question-bank .guidance p { margin:0; color:#62736d; }
.question-bank .status-warning { background:#fff2dc; color:#805511; }
.question-bank .modal-content { border-radius:12px; border:0; }
.question-bank .modal-header,.question-bank .modal-body,.question-bank .modal-footer { padding:20px; }
@media(max-width:767px){ .question-bank .guidance {grid-template-columns:1fr;} .question-bank .settings-table .action-cell {position:static;} }
</style>
@endpush

@section('content')
<div class="question-bank">
    <div class="welcome">
        <div><div class="eyebrow">Examination management / Question Bank</div><h1>Objective Question Bank</h1><p>Manage question sets, examination access and availability.</p></div>
        <a href="{{ route('question-upload-obj') }}" class="btn btn-primary settings-btn"><i class="fa fa-upload" aria-hidden="true"></i> Upload questions</a>
    </div>
    <section class="panel-card settings-panel">
        <div class="settings-panel-head"><div><h2>Examination controls</h2><p>Locking access and enabling an examination are separate actions.</p></div></div>
        <div class="guidance"><div><strong><i class="fa fa-lock"></i> Lock / unlock exam</strong><p>The tutor in charge manages student access to the examination.</p></div><div><strong><i class="fa fa-check-circle"></i> Enable question</strong><p>The administrator adds the question set to the examinations for the day.</p></div></div>
    </section>
    <section class="panel-card settings-panel" aria-labelledby="filter-title">
        <h2 id="filter-title" class="sr-only">Filter question sets</h2>
        <div class="filter-grid" role="region" aria-label="Live question filters; scroll horizontally if needed" tabindex="0">
<div><label for="searchProgramme">Programme</label><div class="filter-input"><i class="fa fa-search" aria-hidden="true"></i><input type="search" id="searchProgramme" data-filter="programme" class="form-control" placeholder="e.g. Community Health" autocomplete="off"></div></div>
<div><label for="searchExamType">Exam type</label><div class="filter-input"><i class="fa fa-search" aria-hidden="true"></i><input type="search" id="searchExamType" data-filter="examtype" class="form-control" placeholder="e.g. Entrance" autocomplete="off"></div></div>
<div><label for="searchLevel">Level</label><div class="filter-input"><i class="fa fa-search" aria-hidden="true"></i><input type="search" id="searchLevel" data-filter="level" class="form-control" placeholder="e.g. 100" autocomplete="off"></div></div>
<div><label for="searchSession">Academic session</label><div class="filter-input"><i class="fa fa-search" aria-hidden="true"></i><input type="search" id="searchSession" data-filter="session" class="form-control" placeholder="e.g. 2026/2027" autocomplete="off"></div></div>
<div><label for="searchMode">Exam mode</label><div class="filter-input"><i class="fa fa-search" aria-hidden="true"></i><input type="search" id="searchMode" data-filter="mode" class="form-control" placeholder="e.g. OBJECTIVE" autocomplete="off"></div></div>
<div><label for="searchCourse">Course</label><div class="filter-input"><i class="fa fa-search" aria-hidden="true"></i><input type="search" id="searchCourse" data-filter="course" class="form-control" placeholder="Search course" autocomplete="off"></div></div>
            <button type="button" id="clearFilters" class="btn settings-outline filter-clear"><i class="fa fa-refresh" aria-hidden="true"></i> Clear</button>
        </div>
    </section>
    <section class="panel-card settings-panel" aria-labelledby="records-title">
        <div class="settings-panel-head"><div><h2 id="records-title">Question sets</h2><p>Review examination details and manage each question set.</p></div><span id="questionCount" class="status-pill status-yes" aria-live="polite">{{ $questionSetting->count() }} records</span></div>
        <div class="table-scroll" tabindex="0" role="region" aria-label="Question sets table">
            <table class="table settings-table">
                <thead><tr><th scope="col">Status</th><th scope="col">Lock / unlock exam</th><th scope="col">Academic session</th><th scope="col">Programme</th><th scope="col">Course</th><th scope="col">Level</th><th scope="col">Semester</th><th scope="col">Exam view type</th><th scope="col">Exam mode</th><th scope="col">Exam type</th><th scope="col">Exam date</th><th scope="col">Total questions</th><th scope="col">Questions per student</th><th scope="col">Duration</th><th scope="col">Check result</th><th scope="col">Created on</th><th scope="col" class="action-cell">Actions</th></tr></thead>
                <tbody>
                @foreach($questionSetting as $rs)
                    @php
                        $isOwner = auth()->id() == $rs->lock_id;
                        $isSuperAdmin = auth()->user()->user_type == 'superadmin';
                        $canManage = $isOwner || $isSuperAdmin;
                    @endphp
                    <tr class="student-row" data-programme="{{ $rs->department }}" data-examtype="{{ $rs->exam_type }}" data-level="{{ $rs->level }}" data-session="{{ $rs->session1 }}" data-mode="{{ $rs->exam_mode }}" data-course="{{ $rs->course }}">
                        <td><span class="status-pill {{ $rs->exam_status == 'Active' ? 'status-yes' : 'status-no' }}">{{ $rs->exam_status }}</span>
                        @if($rs->exam_status == 'Inactive')
                            @if($canManage)
                                <a class="btn btn-primary btn-sm" href="{{ route('question-enable', ['questionId' => $rs->id]) }}"><i class="fa fa-check"></i> Enable question</a>
                            @else
                                <button type="button" class="btn btn-default btn-sm" disabled title="Only owner or superadmin can enable">Enable question</button>
                            @endif
                        @endif
                        </td>
                        <td>
                            @if($canManage && ($rs->lock_status == 1 || $rs->lock_status == 0))
                                <span class="status-pill {{ $rs->lock_status == 1 ? 'status-warning' : 'status-yes' }}">{{ $rs->lock_status == 1 ? 'Locked' : 'Unlocked' }}</span>
                                <button type="button" class="btn btn-default btn-sm lock-btn" data-toggle="modal" data-target="{{ $rs->lock_status == 1 ? '#modal-success' : '#modal-success1' }}" data-id="{{ $rs->id }}" data-lock-id="{{ $rs->lock_id }}" data-auth-id="{{ auth()->id() }}"><i class="fa {{ $rs->lock_status == 1 ? 'fa-unlock-alt' : 'fa-lock' }}"></i> {{ $rs->lock_status == 1 ? 'Unlock' : 'Lock' }}</button>
                            @elseif(!$canManage)
                                <span class="status-pill status-no">Locked by another user</span>
                            @else
                                <span class="status-pill">Unknown lock status</span>
                            @endif
                        </td>
<td>{{ $rs->session1 }}</td>
<td class="wrap-cell">{{ $rs->department }}</td>
<td class="wrap-cell">{{ $rs->course }}</td>
<td>{{ $rs->level }}</td>
<td>{{ $rs->semester }}</td>
<td>{{ $rs->exam_view_type }}</td>
<td>{{ $rs->exam_mode }}</td>
<td>{{ $rs->exam_type }}</td>
<td>{{ $rs->exam_date }}</td>
<td>{{ $rs->upload_no_of_qst }}</td>
<td>{{ $rs->no_of_qst }}</td>
<td>{{ $rs->duration }} mins</td>
                        <td><span class="status-pill {{ $rs->check_result == 1 ? 'status-yes' : 'status-no' }}">{{ $rs->check_result == 1 ? 'YES' : 'NO' }}</span></td>
                        <td>{{ $rs->created_at }}</td>
                        <td class="action-cell"><div class="action-buttons">
                            @if($canManage)
                                <a class="btn btn-default btn-sm" href="{{ route('question-view', ['questionId' => $rs->id]) }}"><i class="fa fa-pencil"></i> Edit</a>
                                <button type="button" class="btn btn-danger btn-sm delete-btn" data-toggle="modal" data-target="#deleteModal" data-id="{{ $rs->id }}"><i class="fa fa-trash"></i> Delete</button>
                            @else
                                <button type="button" class="btn btn-default btn-sm" disabled><i class="fa fa-lock"></i> Edit</button><span class="status-pill">Restricted</span>
                            @endif
                        </div></td>
                    </tr>
                @endforeach
                <tr id="questionEmpty" {{ $questionSetting->count() ? 'hidden' : '' }}><td colspan="17" class="settings-empty"><i class="fa fa-folder-open-o"></i><span id="questionEmptyText">No question sets available.</span></td></tr>
                </tbody>
            </table>
        </div>
        <div class="settings-foot"><span id="questionFoot" aria-live="polite"></span><span>Scroll horizontally to view all examination details.</span></div>
    </section>
<div class="modal fade" id="modal-success" tabindex="-1" role="dialog" aria-labelledby="unlock-title">
<div class="modal-dialog" role="document"><div class="modal-content">
<form id="unlock-form" method="post">
@csrf
<div class="modal-header"><button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button><h4 class="modal-title" id="unlock-title"><i class="fa fa-unlock-alt"></i> Unlock examination</h4></div>
<div class="modal-body"><p>Enter your password to unlock this examination.</p><div class="form-group"><label for="unlock-password">Password</label><input id="unlock-password" type="password" name="user_password" class="form-control" autocomplete="current-password" required></div></div>
<div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary" disabled>Unlock exam</button></div>
</form></div></div></div>
<div class="modal fade" id="modal-success1" tabindex="-1" role="dialog" aria-labelledby="lock-title">
<div class="modal-dialog" role="document"><div class="modal-content">
<form id="lock-form" method="post">
@csrf
<div class="modal-header"><button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button><h4 class="modal-title" id="lock-title"><i class="fa fa-lock"></i> Lock examination</h4></div>
<div class="modal-body"><p>Enter your password to lock this examination.</p><div class="form-group"><label for="lock-password">Password</label><input id="lock-password" type="password" name="user_password" class="form-control" autocomplete="current-password" required></div></div>
<div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary" disabled>Lock exam</button></div>
</form></div></div></div>
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="delete-title">
<div class="modal-dialog" role="document"><div class="modal-content">
<div class="modal-header"><button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button><h4 class="modal-title text-danger" id="delete-title"><i class="fa fa-exclamation-triangle"></i> Delete question set</h4></div>
<div class="modal-body"><p>Are you sure you want to delete this question set and all related data? This action cannot be undone.</p><div id="deleteError" class="alert alert-danger" role="alert" hidden></div></div>
<div class="modal-footer"><span id="deleteProcessing" hidden role="status"><i class="fa fa-spinner fa-spin"></i> Processing...</span> <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button><button type="button" id="deleteConfirmBtn" class="btn btn-danger">Yes, delete</button></div>
</div></div></div>
</div>
@endsection

@push('custom-scripts')
<script>
$(function () {
    var root = $('.question-bank');
    var rows = root.find('.student-row');
    var inputs = root.find('[data-filter]');
    function filterTable() {
        var count = 0;
        rows.each(function () {
            var row = this;
            var match = inputs.toArray().every(function (input) {
                return (row.getAttribute('data-' + input.getAttribute('data-filter')) || '').toLowerCase().indexOf(input.value.trim().toLowerCase()) !== -1;
            });
            row.hidden = !match;
            if (match) count++;
        });
        var summary = count + ' of ' + rows.length + ' records';
        $('#questionCount, #questionFoot').text(summary);
        $('#questionEmpty').prop('hidden', count !== 0);
        $('#questionEmptyText').text(rows.length ? 'No question sets match your filters.' : 'No question sets available.');
    }
    inputs.on('input', filterTable);
    $('#clearFilters').on('click', function () { inputs.val(''); filterTable(); $('#searchProgramme').focus(); });
    filterTable();

    var isSuperAdmin = @json(auth()->user()->user_type == 'superadmin');
    function bindLock(modalId, formId, baseUrl) {
        var modal = $(modalId), form = $(formId);
        modal.on('show.bs.modal', function (event) {
            var trigger = $(event.relatedTarget);
            var id = trigger.attr('data-id');
            var owner = trigger.attr('data-lock-id');
            var user = trigger.attr('data-auth-id');
            form.removeAttr('action').find(':submit').prop('disabled', true);
            form[0].reset();
            if (!id || (!isSuperAdmin && (!owner || !user || owner !== user))) {
                event.preventDefault();
                return;
            }
            form.attr('action', baseUrl + '/' + encodeURIComponent(id));
            form.find(':submit').prop('disabled', false);
        });
        modal.on('shown.bs.modal', function () { form.find('[name="user_password"]').focus(); });
        modal.on('hidden.bs.modal', function () { form[0].reset(); form.removeAttr('action').find(':submit').prop('disabled', true); });
        form.on('submit', function (event) { if (!form.attr('action')) event.preventDefault(); else form.find(':submit').prop('disabled', true); });
    }
    bindLock('#modal-success', '#unlock-form', @json(url('/unlock-exam')));
    bindLock('#modal-success1', '#lock-form', @json(url('/lock-exam')));

    var deleteId = null, busy = false;
    var deleteModal = $('#deleteModal');
    deleteModal.on('show.bs.modal', function (event) {
        deleteId = $(event.relatedTarget).attr('data-id');
        if (!deleteId) { event.preventDefault(); return; }
        $('#deleteError').prop('hidden', true).text('');
        $('#deleteConfirmBtn').prop('disabled', false);
        $('#deleteProcessing').prop('hidden', true);
    }).on('hide.bs.modal', function (event) { if (busy) event.preventDefault(); });
    $('#deleteConfirmBtn').on('click', function () {
        if (!deleteId || busy) return;
        busy = true;
        $('#deleteConfirmBtn').prop('disabled', true);
        $('#deleteProcessing').prop('hidden', false);
        $('#deleteError').prop('hidden', true);
        $.ajax({
            url: @json(route('question-delete')),
            type: 'POST',
            data: { _token: @json(csrf_token()), questionId: deleteId },
            success: function (res) { busy = false; deleteModal.modal('hide'); if (res && res.message) alert(res.message); window.location.reload(); },
            error: function (xhr) {
                busy = false;
                $('#deleteError').text(xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Unable to delete the question set. Please try again.').prop('hidden', false);
                $('#deleteConfirmBtn').prop('disabled', false);
                $('#deleteProcessing').prop('hidden', true);
            }
        });
    });
});
</script>
@endpush

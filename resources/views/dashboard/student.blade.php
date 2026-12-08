@extends('layouts.admin')
@section('pageTitle', 'Student List | EMNEX-CBT')

@push('style')
<style>
.student-directory { min-width:0; }
.student-directory .sd-actions { display:flex; gap:8px; flex-wrap:wrap; }
.student-directory .sd-import { background:#24558c; border:1px solid #24558c; color:#fff; }
.student-directory .sd-import:hover,.student-directory .sd-import:focus { background:#19416f; color:#fff; }
.student-directory .sd-toolbar { display:flex; align-items:flex-end; gap:10px; overflow-x:auto; padding:2px 1px 12px; }
.student-directory .sd-field { flex:1 0 135px; min-width:0; }
.student-directory .sd-field.sd-level { flex:0 0 100px; }
.student-directory .sd-field label { display:block; font-size:12px; margin-bottom:5px; color:#344b40; }
.student-directory .sd-field .form-control { height:36px; border:1px solid #d4dfd9; border-radius:0 6px 6px 0; color:#182b25; background:#fff; }
.student-directory .input-group-addon { background:#f4f7f5; color:#62736d; border-color:#d4dfd9; border-radius:6px 0 0 6px; }
.student-directory .sd-clear { flex-shrink:0; height:36px; border-radius:6px; }
.student-directory .sd-table-panel { padding:0; overflow:hidden; }
.student-directory .sd-table-heading { display:flex; align-items:center; justify-content:space-between; gap:10px; padding:14px 16px; border-bottom:1px solid #dce5e0; }
.student-directory .sd-table-heading h2 { margin:0; font-size:17px; font-weight:700; }
.student-directory .sd-table-heading p { margin:3px 0 0; color:#62736d; font-size:12px; }
.student-directory .sd-table-wrap { position:relative; min-height:70px; }
.student-directory #student-table { overflow-x:auto; padding:0 12px 10px; }
.student-directory #student-table .table { margin-bottom:10px; }
.student-directory #student-table .table th { background:#edf3ef; color:#344b40; font-size:12px; white-space:nowrap; }
.student-directory #student-table .table td { vertical-align:middle; }
.student-directory #student-table .table td,.student-directory #student-table .table th { padding:10px 9px; border-color:#e1e9e4; }
.student-directory #student-table .pagination { margin:8px 0; }
.student-directory #table-loader { position:absolute; inset:0; z-index:5; background:rgba(255,255,255,.85); align-items:center; justify-content:center; gap:8px; color:#145c48; font-weight:600; }
.student-directory #table-loader:not([hidden]) { display:flex; }
.student-directory #table-loader[hidden] { display:none; }
.student-directory #student-search-error { margin:12px 16px; }
#modal-success .modal-content { border-radius:12px; overflow:hidden; }
#modal-success .modal-header { background:#24558c; color:#fff; padding:16px 20px; }
#modal-success .modal-header .close { color:#fff; opacity:1; }
#modal-success .modal-body { padding:20px; color:#182b25; }
#modal-success .sd-template { display:flex; align-items:center; gap:12px; background:#f0f5fa; border:1px solid #d9e5f0; padding:12px; border-radius:8px; margin:14px 0; flex-wrap:wrap; }
#modal-success .sd-template div { flex:1; min-width:140px; }
#modal-success .sd-template small { display:block; color:#62736d; }
@media(max-width:767px) { .student-directory .welcome { align-items:flex-start; } .student-directory .sd-actions { width:100%; } }

/* Compact, consistent action controls; also applies to AJAX-rendered rows. */
.student-directory .sd-actions .sd-action { display:inline-flex; align-items:center; justify-content:center; gap:8px; min-height:38px; padding:8px 14px; border-radius:7px; font-size:13px; font-weight:600; text-decoration:none; transition:background .15s,border-color .15s; }
.student-directory .sd-actions .sd-create { background:#145c48; border:1px solid #145c48; color:#fff; }
.student-directory .sd-actions .sd-create:hover { background:#103e33; border-color:#103e33; }
.student-directory .sd-actions .sd-import { background:#fff; border:1px solid #c5d5cd; color:#145c48; }
.student-directory .sd-actions .sd-import:hover,.student-directory .sd-actions .sd-import:focus { background:#eaf3ee; border-color:#8cbba5; color:#103e33; }
.student-directory #student-table td .btn,
.student-directory #student-table td a.label,
.student-directory #student-table td .custom-label { display:inline-flex; align-items:center; justify-content:center; gap:5px; min-height:29px; padding:5px 9px; margin:2px 2px 2px 0; border:1px solid #cbd9d1; border-radius:6px; background:#fff; color:#344b40; font-size:12px; font-weight:600; line-height:1.35; box-shadow:none; text-shadow:none; text-decoration:none; white-space:nowrap; transform:none; transition:background .15s,border-color .15s; }
.student-directory #student-table td .btn:hover,.student-directory #student-table td a.label:hover,.student-directory #student-table td .custom-label:hover { background:#edf3ef; border-color:#91aa9d; transform:none; box-shadow:none; }
.student-directory #student-table td :is(.btn-primary,.btn-info,.label-primary,.label-info) { color:#24558c; border-color:#c8d8ea; background:#fff; }
.student-directory #student-table td :is(.btn-success,.label-success) { color:#145c48; border-color:#bcd9c9; background:#fff; }
.student-directory #student-table td :is(.btn-warning,.label-warning) { color:#8a510f; border-color:#e7d1aa; background:#fff; }
.student-directory #student-table td :is(.btn-danger,.label-danger) { color:#a52a36; border-color:#ebc7cc; background:#fff; }
.student-directory #student-table td :is(.btn-danger,.label-danger):hover { background:#fff0f1; border-color:#c77d87; }
.student-directory #student-table td .btn-group { display:inline-flex; align-items:center; gap:3px; }
.student-directory #student-table td .btn-group > .btn { float:none; margin-left:0; border-radius:6px; }
.student-directory #student-table td :is(.btn,.custom-label) i { margin:0; }
.student-directory #student-table td .btn:focus-visible,.student-directory .sd-action:focus-visible { outline:2px solid #24558c; outline-offset:2px; }
</style>
@endpush

@section('content')
<div class="student-directory">
    <div class="welcome">
        <div>
            <div class="eyebrow">Student management / Student list</div>
            <h1>Student Directory</h1>
            <p>Manage student records, search by matric number or name, and import new students.</p>
        </div>
        <div class="sd-actions">
            <a href="{{ route('student-create') }}" class="btn sd-action sd-create"><i class="fa fa-user-plus" aria-hidden="true"></i> Create Student</a>
            <button type="button" class="btn sd-action sd-import" data-toggle="modal" data-target="#modal-success"><i class="fa fa-upload" aria-hidden="true"></i> Import Students</button>
        </div>
    </div>

    <div class="panel-card" style="margin-bottom:14px;padding:12px 16px 2px;">
        <div class="sd-toolbar" role="search" aria-label="Filter students">
            @foreach ([['searchMatricNo','Matric / Reg No.','e.g. 20251001'],['searchStudentName','Student name','e.g. Adeleke'],['searchProgramme','Programme','e.g. Community Health'],['searchLevel','Level','e.g. 100']] as $filter)
                <div class="sd-field {{ $filter[0] === 'searchLevel' ? 'sd-level' : '' }}">
                    <label for="{{ $filter[0] }}">{{ $filter[1] }}</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-search" aria-hidden="true"></i></span>
                        <input type="search" id="{{ $filter[0] }}" class="form-control" placeholder="{{ $filter[2] }}" autocomplete="off">
                    </div>
                </div>
            @endforeach
            <button type="button" id="clearFiltersStudent" class="btn btn-default sd-clear"><i class="fa fa-times-circle" aria-hidden="true"></i> Clear Filters</button>
        </div>
    </div>

    <section class="panel-card sd-table-panel" aria-labelledby="student-list-heading">
        <div class="sd-table-heading">
            <div><h2 id="student-list-heading">Student Records</h2><p>Search results update as you type.</p></div>
            <span id="student-search-status" class="text-muted" role="status" aria-live="polite"></span>
        </div>
        <div id="student-search-error" class="alert alert-danger" role="alert" hidden></div>
        <div class="sd-table-wrap">
            <div id="table-loader" hidden role="status"><i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Loading students...</div>
            <div id="student-table" aria-busy="false">
                @include('partials.student-table', ['students' => $students])
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="modal-success" tabindex="-1" role="dialog" aria-labelledby="studentImportTitle">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="studentImportTitle"><i class="fa fa-upload" aria-hidden="true"></i> Import Student List</h4>
            </div>
            <div class="modal-body">
                <p>Upload multiple student records using the CSV template.</p>
                <div class="sd-template">
                    <i class="fa fa-file-excel-o fa-2x text-success" aria-hidden="true"></i>
                    <div><strong>Student import template</strong><small>CSV file with the required columns.</small></div>
                    <a class="btn btn-default" href="{{ route('download-student-csv') }}"><i class="fa fa-download" aria-hidden="true"></i> Download CSV</a>
                </div>
                <ol>
                    <li>Download and complete the sample template.</li>
                    <li>Proceed to the import page and select the required criteria.</li>
                    <li>Select your CSV file and click Import.</li>
                    <li>Review the imported student records.</li>
                </ol>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <a href="{{ route('student-import') }}" class="btn btn-primary">Proceed to Import <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('custom-scripts')
<script>
(function () {
    'use strict';
    const fields = {
        matricno: document.getElementById('searchMatricNo'),
        studentname: document.getElementById('searchStudentName'),
        programme: document.getElementById('searchProgramme'),
        level: document.getElementById('searchLevel')
    };
    const table = document.getElementById('student-table');
    const loader = document.getElementById('table-loader');
    const error = document.getElementById('student-search-error');
    const status = document.getElementById('student-search-status');
    const endpoint = @json(url('/students/search'));
    let timer, controller, sequence = 0;
    function cancelPending() {
        clearTimeout(timer);
        sequence++;
        if (controller) controller.abort();
    }
    async function fetchStudents(page) {
        cancelPending();
        const current = sequence;
        controller = new AbortController();
        const url = new URL(endpoint, window.location.href);
        if (page) url.searchParams.set('page', page);
        Object.keys(fields).forEach(key => url.searchParams.set(key, fields[key].value.trim()));
        loader.hidden = false;
        error.hidden = true;
        status.textContent = '';
        table.setAttribute('aria-busy','true');
        try {
            const response = await fetch(url.toString(), {
                headers: {'X-Requested-With':'XMLHttpRequest'},
                credentials:'same-origin', signal:controller.signal
            });
            if (!response.ok || response.redirected) throw new Error('Search request failed');
            const html = await response.text();
            if (current !== sequence) return;
            table.innerHTML = html;
            status.textContent = 'Results updated';
        } catch (e) {
            if (current !== sequence || e.name === 'AbortError') return;
            error.textContent = 'Unable to load students. Please try again. The previous results have been retained.';
            error.hidden = false;
        } finally {
            if (current === sequence) {
                loader.hidden = true;
                table.setAttribute('aria-busy','false');
            }
        }
    }
    Object.values(fields).forEach(input => input.addEventListener('input', function () {
        cancelPending();
        loader.hidden = true;
        table.setAttribute('aria-busy','false');
        timer = setTimeout(() => fetchStudents(), 300);
    }));
    document.getElementById('clearFiltersStudent').addEventListener('click', function () {
        Object.values(fields).forEach(input => input.value = '');
        fetchStudents();
    });
    table.addEventListener('click', function (event) {
        const link = event.target.closest('.pagination a[href]');
        if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        const page = new URL(link.href, window.location.href).searchParams.get('page');
        if (!page) return;
        event.preventDefault();
        fetchStudents(page);
    });
})();
</script>
@endpush

@extends('layouts.admin')
@section('pageTitle', 'Exam Settings | EMNEX-CBT')

@push('style')
<style>
.exam-settings { min-width:0; }
.exam-settings .settings-panel { padding:0; margin-bottom:20px; overflow:hidden; }
.exam-settings .settings-panel-head { padding:20px 22px; border-bottom:1px solid #e1e9e4; display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; }
.exam-settings .settings-panel-head h2 { margin:0 0 5px; font-size:17px; font-weight:700; }
.exam-settings .settings-panel-head p { margin:0; color:#62736d; font-size:13px; line-height:1.5; }
.exam-settings .filter-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:16px; padding:20px 22px; }
.exam-settings .filter-grid label { display:block; font-size:13px; font-weight:600; margin-bottom:8px; }
.exam-settings .filter-input { position:relative; }
.exam-settings .filter-input i { position:absolute; left:13px; top:14px; color:#71847a; pointer-events:none; }
.exam-settings .filter-input input { height:42px; padding-left:36px; border:1px solid #d5e0d9; border-radius:8px; box-shadow:none; }
.exam-settings .filter-input input:focus { border-color:#145c48; box-shadow:0 0 0 3px #145c4815; }
.exam-settings .settings-btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; white-space:nowrap; }
.exam-settings .settings-outline { background:#fff; color:#145c48; border:1px solid #d5e0d9; }
.exam-settings .settings-outline:hover { background:#edf5f0; color:#103e33; }
.exam-settings .table-scroll { overflow:auto; max-height:65vh; position:relative; scrollbar-width:thin; scrollbar-color:#a9bfb2 #f4f7f5; }
.exam-settings .settings-table { margin:0; width:100%; min-width:1700px; border-collapse:separate; border-spacing:0; font-size:13px; }
.exam-settings .settings-table th { position:sticky; top:0; z-index:2; background:#f2f6f3; color:#52675d; font-size:11px; text-transform:uppercase; letter-spacing:.35px; padding:14px 12px; border-bottom:1px solid #dce5e0; white-space:nowrap; }
.exam-settings .settings-table td { padding:14px 12px; vertical-align:middle; border-top:0; border-bottom:1px solid #e8eeea; background:#fff; white-space:nowrap; }
.exam-settings .settings-table tr:hover td { background:#f8fbf9; }
.exam-settings .settings-table .wrap-cell { white-space:normal; min-width:155px; max-width:240px; overflow-wrap:anywhere; }
.exam-settings .settings-table .action-cell { position:sticky; right:0; z-index:1; border-left:1px solid #e1e9e4; box-shadow:-4px 0 7px #183b2608; }
.exam-settings .settings-table th.action-cell { z-index:3; }
.exam-settings .status-pill { display:inline-block; border-radius:20px; font-size:11px; font-weight:700; padding:5px 10px; background:#eef2f0; color:#52675d; }
.exam-settings .status-yes { background:#e5f2eb; color:#145c48; }
.exam-settings .status-no { background:#f0f2f3; color:#52616b; }
.exam-settings .settings-empty { text-align:center; padding:44px 16px !important; color:#62736d; white-space:normal !important; }
.exam-settings .settings-empty i { display:block; font-size:27px; margin-bottom:12px; color:#829b8d; }
.exam-settings .settings-foot { padding:14px 22px; color:#62736d; font-size:12px; display:flex; justify-content:space-between; flex-wrap:wrap; gap:8px; }
.exam-settings [hidden] { display:none !important; }
@media(max-width:767px) { .exam-settings .filter-grid { grid-template-columns:1fr; padding:16px; gap:12px; } .exam-settings .settings-panel-head,.exam-settings .settings-foot { padding:16px; } .exam-settings .table-scroll { max-height:60vh; } }
</style>
@endpush

@section('content')
<div class="exam-settings">
    <div class="welcome">
        <div>
            <div class="eyebrow">Examination management</div>
            <h1>Exam Settings</h1>
            <p>Review configured examinations, filter records and update examination settings.</p>
        </div>
        <a href="{{ route('exam-type') }}" class="btn btn-primary settings-btn"><i class="fa fa-plus" aria-hidden="true"></i> Create Exam Type</a>
    </div>

    <section class="panel-card settings-panel" aria-labelledby="filter-title">
        <div class="settings-panel-head">
            <div><h2 id="filter-title"><i class="fa fa-filter" aria-hidden="true"></i> Filter examinations</h2><p>Search by programme, examination type or level. Results update automatically.</p></div>
            <button type="button" id="clearFilters" class="btn settings-outline settings-btn"><i class="fa fa-refresh" aria-hidden="true"></i> Clear filters</button>
        </div>
        <div class="filter-grid">
            <div><label for="searchProgramme">Programme</label><div class="filter-input"><i class="fa fa-search" aria-hidden="true"></i><input type="search" id="searchProgramme" class="form-control" placeholder="e.g. Community Health" autocomplete="off"></div></div>
            <div><label for="searchExamType">Exam type</label><div class="filter-input"><i class="fa fa-search" aria-hidden="true"></i><input type="search" id="searchExamType" class="form-control" placeholder="e.g. Entrance" autocomplete="off"></div></div>
            <div><label for="searchLevel">Level</label><div class="filter-input"><i class="fa fa-search" aria-hidden="true"></i><input type="search" id="searchLevel" class="form-control" placeholder="e.g. 100" autocomplete="off"></div></div>
        </div>
    </section>

    <section class="panel-card settings-panel" aria-labelledby="records-title">
        <div class="settings-panel-head">
            <div><h2 id="records-title">Configured examinations</h2><p>Review academic details, question configuration and examination status.</p></div>
            <span class="status-pill status-yes" id="examCount" aria-live="polite">{{ $examSetting->count() }} of {{ $examSetting->count() }} records</span>
        </div>
        <div class="table-scroll" tabindex="0" role="region" aria-label="Examination settings table; scroll to see additional columns">
            <table class="table settings-table" id="examSettingsTable">
                <thead><tr>
                    <th scope="col">#</th><th scope="col">Academic session</th><th scope="col">Programme</th><th scope="col">Course</th><th scope="col">Level</th><th scope="col">Semester</th><th scope="col">Exam view type</th><th scope="col">Exam mode</th><th scope="col">Exam type</th><th scope="col">Exam date</th><th scope="col">Total questions</th><th scope="col">Questions / student</th><th scope="col">Duration</th><th scope="col">Check result</th><th scope="col">Status</th><th scope="col">Created on</th><th scope="col" class="action-cell">Actions</th>
                </tr></thead>
                <tbody>
                @forelse($examSetting as $key => $rs)
                    <tr class="student-row" data-programme="{{ strtolower((string) $rs->department) }}" data-examtype="{{ strtolower((string) $rs->exam_type) }}" data-level="{{ strtolower((string) $rs->level) }}">
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $rs->session1 }}</td>
                        <td class="wrap-cell"><strong>{{ $rs->department }}</strong></td>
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
                        <td><span class="status-pill">{{ $rs->exam_status }}</span></td>
                        <td>{{ $rs->created_at }}</td>
                        <td class="action-cell"><a class="btn btn-sm settings-outline settings-btn" href="{{ route('exam-setting-edit', ['id' => $rs->id]) }}" aria-label="Edit examination {{ $rs->id }}"><i class="fa fa-pencil" aria-hidden="true"></i> Edit</a></td>
                    </tr>
                @empty
                    <tr><td colspan="17" class="settings-empty"><i class="fa fa-calendar-o" aria-hidden="true"></i><strong>No examinations available</strong><div>Configured examinations will appear here.</div></td></tr>
                @endforelse
                <tr id="noFilterResults" hidden><td colspan="17" class="settings-empty"><i class="fa fa-search" aria-hidden="true"></i><strong>No matching examinations</strong><div>Try changing or clearing your filters.</div></td></tr>
                </tbody>
            </table>
        </div>
        <div class="settings-foot"><span id="examCountFooter" aria-live="polite">Showing {{ $examSetting->count() }} records</span><span><i class="fa fa-arrows-h" aria-hidden="true"></i> Scroll horizontally for all examination details.</span></div>
    </section>
</div>
@endsection

@push('custom-scripts')
<script>
(function () {
    function initExamFilters() {
        var inputs = ['searchProgramme', 'searchExamType', 'searchLevel'].map(function (id) { return document.getElementById(id); });
        var rows = Array.prototype.slice.call(document.querySelectorAll('#examSettingsTable .student-row'));
        var keys = ['programme', 'examtype', 'level'];
        var clear = document.getElementById('clearFilters');
        function applyFilters() {
            var terms = inputs.map(function (input) { return input.value.trim().toLowerCase(); });
            var visible = 0;
            rows.forEach(function (row) {
                var matches = keys.every(function (key, i) { return (row.dataset[key] || '').toLowerCase().indexOf(terms[i]) !== -1; });
                row.hidden = !matches;
                if (matches) visible++;
            });
            document.getElementById('examCount').textContent = visible + ' of ' + rows.length + ' records';
            document.getElementById('examCountFooter').textContent = 'Showing ' + visible + ' of ' + rows.length + ' records';
            document.getElementById('noFilterResults').hidden = rows.length === 0 || visible !== 0;
        }
        inputs.forEach(function (input) { input.addEventListener('input', applyFilters); });
        clear.addEventListener('click', function () { inputs.forEach(function (input) { input.value = ''; }); applyFilters(); inputs[0].focus(); });
        applyFilters();
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initExamFilters);
    else initExamFilters();
})();
</script>
@endpush

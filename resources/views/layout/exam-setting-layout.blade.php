@extends('layouts.admin')

@section('pageTitle', 'Edit Exam Settings | EMNEX-CBT')

@push('style')
<style>
.exam-edit {max-width: 1440px; margin: 0 auto;}
.exam-edit .edit-grid {display:grid;grid-template-columns:minmax(0, 2fr) minmax(240px, 1fr);gap:24px;align-items:start;}
.exam-edit .edit-card {background:#fff;border:1px solid #dce5e0;border-radius:12px;margin-bottom:20px;overflow:hidden;}
.exam-edit .edit-card-head {display:flex;align-items:flex-start;gap:12px;padding:20px 22px;border-bottom:1px solid #e7ede9;}
.exam-edit .edit-icon {flex:0 0 38px;height:38px;display:grid;place-items:center;background:#e5f2eb;color:#145c48;border-radius:9px;font-size:17px;}
.exam-edit h2 {font-size:17px;font-weight:700;margin:0 0 5px;color:#182b25;}
.exam-edit .edit-card-head p,.exam-edit .hint {color:#62736d;font-size:13px;margin:0;}
.exam-edit .edit-card-body {padding:22px;}
.exam-edit .field-grid {display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px;}
.exam-edit .form-group {margin:0;min-width:0;}
.exam-edit label {display:block;font-weight:600;color:#182b25;margin-bottom:8px;}
.exam-edit .form-control {height:44px;border:1px solid #d3dfd8;border-radius:7px;box-shadow:none;color:#182b25;background:#fff;}
.exam-edit .form-control:focus {border-color:#145c48;box-shadow:0 0 0 3px rgba(20,92,72,.12);}
.exam-edit .has-error .form-control {border-color:#b33d3d;}
.exam-edit .help-block {margin:6px 0 0;color:#a13636;}
.exam-edit .field-link {display:inline-block;margin-top:7px;color:#145c48;font-size:12px;font-weight:600;}
.exam-edit .input-group-addon {background:#f4f7f5;border-color:#d3dfd8;color:#145c48;border-radius:7px 0 0 7px;}
.exam-edit .input-group .form-control {border-radius:0 7px 7px 0;}
.exam-edit .edit-actions {display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap;padding:16px 22px;background:#fff;border:1px solid #dce5e0;border-radius:12px;}
.exam-edit .edit-actions .btn {padding:10px 18px;border-radius:7px;}
.exam-edit .summary-row {padding:12px 0;border-bottom:1px solid #e7ede9;overflow-wrap:anywhere;}
.exam-edit .summary-row:last-child {border-bottom:0;}
.exam-edit .summary-row small {display:block;color:#62736d;margin-bottom:4px;}
.exam-edit .summary-row strong {color:#182b25;font-size:15px;}
.exam-edit .guidance {margin:0;padding-left:19px;color:#52655b;line-height:1.6;}
.exam-edit .guidance li+li {margin-top:9px;}
.exam-edit .result-note {margin-top:10px;color:#62736d;font-size:13px;}
@media(max-width:1050px){.exam-edit .edit-grid {grid-template-columns:1fr;}}
@media(max-width:600px){.exam-edit .field-grid {grid-template-columns:1fr;gap:16px;}.exam-edit .edit-card-body,.exam-edit .edit-card-head {padding:16px;}.exam-edit .edit-actions .btn {flex:1;}}
</style>
@endpush

@section('content')
<div class="exam-edit">
    <div class="welcome">
        <div>
            <div class="eyebrow">Examination management</div>
            <h1>Edit Exam Settings</h1>
            <p>Update the examination configuration, schedule and result visibility.</p>
        </div>
        <a href="{{ route('exam-setting') }}" class="btn btn-default"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back to Exam Settings</a>
    </div>
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">Please review the highlighted fields and try again.</div>
    @endif
    @php
        $formattedDate = \Carbon\Carbon::parse($examSetting->exam_date)->format('m/d/Y');
    @endphp
    <div class="edit-grid">
        <form action="{{ route('exam-setting.action', ['id' => $examSetting->id]) }}" method="post">
            @csrf
            @method('PUT')
            <section class="edit-card">
                <div class="edit-card-head"><span class="edit-icon"><i class="fa fa-file-text-o" aria-hidden="true"></i></span><div><h2>Examination details</h2><p>Choose the mode, category and type of examination.</p></div></div>
                <div class="edit-card-body field-grid">
                    <div class="form-group @error('exam_mode') has-error @enderror">
                        <label for="exam_mode">Exam mode</label>
                        @php
                            $selectedValue = old('exam_mode', $examSetting->exam_mode);
                            $availableOptions = collect(['OBJECTIVE', 'FILL-IN-GAP', 'THEORY'])->prepend($selectedValue)->unique()->values();
                        @endphp
                        <select name="exam_mode" id="exam_mode" class="form-control" @error('exam_mode') aria-invalid="true" aria-describedby="error-exam_mode" @enderror>
                            @foreach ($availableOptions as $option)
                                <option value="{{ $option }}" {{ (string) $selectedValue === (string) $option ? 'selected' : '' }}>{{ $option }}</option>
                            @endforeach
                        </select>
                        @error('exam_mode') <span class="help-block" id="error-exam_mode">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group @error('exam_category') has-error @enderror">
                        <label for="exam_category">Exam category</label>
                        @php
                            $selectedValue = old('exam_category', $examSetting->exam_category);
                            $availableOptions = collect(['GENERAL'])->prepend($selectedValue)->unique()->values();
                        @endphp
                        <select name="exam_category" id="exam_category" class="form-control" @error('exam_category') aria-invalid="true" aria-describedby="error-exam_category" @enderror>
                            @foreach ($availableOptions as $option)
                                <option value="{{ $option }}" {{ (string) $selectedValue === (string) $option ? 'selected' : '' }}>{{ $option }}</option>
                            @endforeach
                        </select>
                        @error('exam_category') <span class="help-block" id="error-exam_category">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group @error('exam_type') has-error @enderror">
                        <label for="exam_type">Exam type</label>
                        @php
                            $selectedValue = old('exam_type', $examSetting->exam_type);
                            $availableOptions = collect(collect($examtype)->pluck('exam_type'))->prepend($selectedValue)->unique()->values();
                        @endphp
                        <select name="exam_type" id="exam_type" class="form-control" @error('exam_type') aria-invalid="true" aria-describedby="error-exam_type" @enderror>
                            @foreach ($availableOptions as $option)
                                <option value="{{ $option }}" {{ (string) $selectedValue === (string) $option ? 'selected' : '' }}>{{ $option }}</option>
                            @endforeach
                        </select>
                        <a class="field-link" href="{{ route('exam-type') }}"><i class="fa fa-plus-circle" aria-hidden="true"></i> Create exam type</a>
                        @error('exam_type') <span class="help-block" id="error-exam_type">{{ $message }}</span> @enderror
                    </div>
                </div>
            </section>
            <section class="edit-card">
                <div class="edit-card-head"><span class="edit-icon"><i class="fa fa-graduation-cap" aria-hidden="true"></i></span><div><h2>Academic information</h2><p>Identify the programme, course and academic period.</p></div></div>
                <div class="edit-card-body field-grid">
                    <div class="form-group @error('department') has-error @enderror">
                        <label for="department">Programme</label>
                        @php
                            $selectedValue = old('department', $examSetting->department);
                            $availableOptions = collect(collect($dept)->pluck('department'))->prepend($selectedValue)->unique()->values();
                        @endphp
                        <select name="department" id="department" class="form-control" @error('department') aria-invalid="true" aria-describedby="error-department" @enderror>
                            @foreach ($availableOptions as $option)
                                <option value="{{ $option }}" {{ (string) $selectedValue === (string) $option ? 'selected' : '' }}>{{ $option }}</option>
                            @endforeach
                        </select>
                        <a class="field-link" href="{{ route('college-setup') }}"><i class="fa fa-plus-circle" aria-hidden="true"></i> Create programme</a>
                        @error('department') <span class="help-block" id="error-department">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group @error('course') has-error @enderror">
                        <label for="course">Subject / Course</label>
                        @php
                            $selectedValue = old('course', $examSetting->course);
                            $availableOptions = collect(collect($courseData)->pluck('course'))->prepend($selectedValue)->unique()->values();
                        @endphp
                        <select name="course" id="course" class="form-control" @error('course') aria-invalid="true" aria-describedby="error-course" @enderror>
                            @foreach ($availableOptions as $option)
                                <option value="{{ $option }}" {{ (string) $selectedValue === (string) $option ? 'selected' : '' }}>{{ $option }}</option>
                            @endforeach
                        </select>
                        <a class="field-link" href="{{ route('college-setup') }}"><i class="fa fa-plus-circle" aria-hidden="true"></i> Create subject / course</a>
                        @error('course') <span class="help-block" id="error-course">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group @error('session1') has-error @enderror">
                        <label for="session1">Academic session</label>
                        @php
                            $selectedValue = old('session1', $examSetting->session1);
                            $availableOptions = collect(collect($acad_sessions)->pluck('session1'))->prepend($selectedValue)->unique()->values();
                        @endphp
                        <select name="session1" id="session1" class="form-control" @error('session1') aria-invalid="true" aria-describedby="error-session1" @enderror>
                            @foreach ($availableOptions as $option)
                                <option value="{{ $option }}" {{ (string) $selectedValue === (string) $option ? 'selected' : '' }}>{{ $option }}</option>
                            @endforeach
                        </select>
                        @error('session1') <span class="help-block" id="error-session1">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group @error('semester') has-error @enderror">
                        <label for="semester">Semester</label>
                        @php
                            $selectedValue = old('semester', $examSetting->semester);
                            $availableOptions = collect(['First', 'Second'])->prepend($selectedValue)->unique()->values();
                        @endphp
                        <select name="semester" id="semester" class="form-control" @error('semester') aria-invalid="true" aria-describedby="error-semester" @enderror>
                            @foreach ($availableOptions as $option)
                                <option value="{{ $option }}" {{ (string) $selectedValue === (string) $option ? 'selected' : '' }}>{{ $option }}</option>
                            @endforeach
                        </select>
                        @error('semester') <span class="help-block" id="error-semester">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group @error('level') has-error @enderror">
                        <label for="level">Level</label>
                        @php
                            $selectedValue = old('level', $examSetting->level);
                            $availableOptions = collect(collect($level)->pluck('level'))->prepend($selectedValue)->unique()->values();
                        @endphp
                        <select name="level" id="level" class="form-control" @error('level') aria-invalid="true" aria-describedby="error-level" @enderror>
                            @foreach ($availableOptions as $option)
                                <option value="{{ $option }}" {{ (string) $selectedValue === (string) $option ? 'selected' : '' }}>{{ $option }}</option>
                            @endforeach
                        </select>
                        <a class="field-link" href="{{ route('college-setup') }}"><i class="fa fa-plus-circle" aria-hidden="true"></i> Create class / level</a>
                        @error('level') <span class="help-block" id="error-level">{{ $message }}</span> @enderror
                    </div>
                </div>
            </section>
            <section class="edit-card">
                <div class="edit-card-head"><span class="edit-icon"><i class="fa fa-clock-o" aria-hidden="true"></i></span><div><h2>Schedule and timing</h2><p>Set the examination date and timing parameters.</p></div></div>
                <div class="edit-card-body field-grid">
                    <div class="form-group @error('exam_date') has-error @enderror">
                        <label for="datepicker">Exam date (MM/DD/YYYY)</label>
                        <div class="input-group date"><span class="input-group-addon"><i class="fa fa-calendar" aria-hidden="true"></i></span>
                            <input type="text" id="datepicker" name="exam_date" class="form-control" value="{{ old('exam_date', $formattedDate) }}" placeholder="MM/DD/YYYY" autocomplete="off" @error('exam_date') aria-invalid="true" aria-describedby="error-exam_date" @enderror>
                        </div>
                        @error('exam_date') <span class="help-block" id="error-exam_date">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group @error('duration') has-error @enderror">
                        <label for="duration">Duration</label>
                        <input type="text" name="duration" id="duration" class="form-control" value="{{ old('duration', $examSetting->duration) }}" @error('duration') aria-invalid="true" aria-describedby="error-duration" @enderror>
                        @error('duration') <span class="help-block" id="error-duration">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group @error('time_limit') has-error @enderror">
                        <label for="time_limit">Time limit</label>
                        <input type="text" name="time_limit" id="time_limit" class="form-control" value="{{ old('time_limit', $examSetting->time_limit) }}" @error('time_limit') aria-invalid="true" aria-describedby="error-time_limit" @enderror>
                        @error('time_limit') <span class="help-block" id="error-time_limit">{{ $message }}</span> @enderror
                    </div>
                </div>
            </section>
            <section class="edit-card">
                <div class="edit-card-head"><span class="edit-icon"><i class="fa fa-list-ol" aria-hidden="true"></i></span><div><h2>Question configuration</h2><p>Manage the total question pool and questions presented to each student.</p></div></div>
                <div class="edit-card-body field-grid">
                    <div class="form-group @error('upload_no_of_qst') has-error @enderror">
                        <label for="upload_no_of_qst">Total number of questions</label>
                        <input type="text" name="upload_no_of_qst" id="upload_no_of_qst" class="form-control" value="{{ old('upload_no_of_qst', $examSetting->upload_no_of_qst) }}" @error('upload_no_of_qst') aria-invalid="true" aria-describedby="error-upload_no_of_qst" @enderror>
                        @error('upload_no_of_qst') <span class="help-block" id="error-upload_no_of_qst">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group @error('no_of_qst') has-error @enderror">
                        <label for="no_of_qst">Number of questions per student</label>
                        <input type="text" name="no_of_qst" id="no_of_qst" class="form-control" value="{{ old('no_of_qst', $examSetting->no_of_qst) }}" @error('no_of_qst') aria-invalid="true" aria-describedby="error-no_of_qst" @enderror>
                        @error('no_of_qst') <span class="help-block" id="error-no_of_qst">{{ $message }}</span> @enderror
                    </div>
                </div>
            </section>
            <section class="edit-card">
                <div class="edit-card-head"><span class="edit-icon"><i class="fa fa-eye" aria-hidden="true"></i></span><div><h2>Result visibility</h2><p>Control whether students can see their examination results.</p></div></div>
                <div class="edit-card-body">
                    <div class="form-group @error('check_result') has-error @enderror">
                        <label for="check_result">Display results to students</label>
                        <select name="check_result" id="check_result" class="form-control" @error('check_result') aria-invalid="true" aria-describedby="error-check_result" @enderror>
                            <option value="1" {{ (string) old('check_result', $examSetting->check_result) === '1' ? 'selected' : '' }}>Yes — Display results</option>
                            <option value="0" {{ (string) old('check_result', $examSetting->check_result) === '0' ? 'selected' : '' }}>No — Do not display results</option>
                        </select>
                        @error('check_result') <span class="help-block" id="error-check_result">{{ $message }}</span> @enderror
                        <p class="result-note">Select No to keep results hidden from students.</p>
                    </div>
                </div>
            </section>
            <div class="edit-actions">
                <a href="{{ route('exam-setting') }}" class="btn btn-default">Cancel</a>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save" aria-hidden="true"></i> Save changes</button>
            </div>
        </form>
        <aside aria-label="Examination information">
            <section class="edit-card">
                <div class="edit-card-head"><span class="edit-icon"><i class="fa fa-info-circle" aria-hidden="true"></i></span><div><h2>Current configuration</h2><p>Saved settings before your changes.</p></div></div>
                <div class="edit-card-body">
                    <div class="summary-row"><small>Course</small><strong>{{ $examSetting->course }}</strong></div>
                    <div class="summary-row"><small>Programme</small><strong>{{ $examSetting->department }}</strong></div>
                    <div class="summary-row"><small>Academic session</small><strong>{{ $examSetting->session1 }}</strong></div>
                    <div class="summary-row"><small>Exam type</small><strong>{{ $examSetting->exam_type }}</strong></div>
                    <div class="summary-row"><small>Exam date</small><strong>{{ $formattedDate }}</strong></div>
                </div>
            </section>
            <section class="edit-card">
                <div class="edit-card-head"><span class="edit-icon"><i class="fa fa-lightbulb-o" aria-hidden="true"></i></span><div><h2>Before saving</h2><p>Review your examination settings.</p></div></div>
                <div class="edit-card-body"><ul class="guidance">
                    <li>The number of questions per student should not exceed the total question pool.</li>
                    <li>Confirm the examination date, duration and time limit.</li>
                    <li>Check result visibility before saving.</li>
                </ul></div>
            </section>
        </aside>
    </div>
</div>
@endsection

@push('custom-scripts')
<script>
$(function () {
    if ($.fn.datepicker) {
        $('#datepicker').datepicker({format: 'mm/dd/yyyy', autoclose: true, todayHighlight: true});
    }
});
</script>
@endpush

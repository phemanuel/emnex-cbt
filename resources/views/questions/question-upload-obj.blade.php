@extends('layouts.admin')
@section('pageTitle', 'Objective Question Upload | EMNEX-CBT')

@push('style')
<style>
.obj-upload { min-width:0; color:#182b25; }
.obj-upload .welcome { margin-bottom:18px; }
.obj-upload .obj-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; align-items:start; }
.obj-upload .obj-panel { padding:0; overflow:hidden; }
.obj-upload .obj-head { display:flex; align-items:center; gap:12px; padding:16px; background:linear-gradient(120deg,#145c48,#208363); color:#fff; }
.obj-upload .obj-head.import { background:linear-gradient(120deg,#24558c,#347bb9); }
.obj-upload .obj-head h2 { font-size:17px; font-weight:700; margin:0 0 4px; color:#fff; }
.obj-upload .obj-head p { font-size:12px; margin:0; color:#fff; opacity:.95; }
.obj-upload .obj-icon { display:grid; place-items:center; background:rgba(255,255,255,.17); width:36px; height:36px; border-radius:8px; flex-shrink:0; font-size:17px; }
.obj-upload .obj-body { padding:16px; }
.obj-upload .obj-tools { display:flex; flex-wrap:wrap; gap:8px 12px; align-items:center; margin-bottom:12px; }
.obj-upload .obj-tools a,.obj-upload .obj-help { font-size:12px; color:#145c48; font-weight:600; }
.obj-upload .obj-help { border:0; background:none; padding:0; text-align:left; }
.obj-upload .obj-fields { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:11px 12px; }
.obj-upload .obj-field { min-width:0; margin:0; }
.obj-upload .obj-field label { font-size:12px; display:block; margin:0 0 5px; }
.obj-upload .obj-field .form-control { height:36px; border:1px solid #d3dfd8; border-radius:6px; font-size:13px; padding:6px 9px; box-shadow:none; }
.obj-upload .obj-field select.form-control { color:#182b25; background-color:#fff; }
.obj-upload .obj-field select.form-control option { color:#182b25; background-color:#fff; }
.obj-upload .obj-field .form-control:focus { border-color:#208363; box-shadow:0 0 0 2px rgba(32,131,99,.12); }
.obj-upload .obj-field input[type=file] { height:auto; min-height:36px; }
.obj-upload .obj-field .obj-link { font-size:11px; display:inline-block; margin-top:4px; color:#145c48; }
.obj-upload .obj-field .text-danger { display:block; font-size:12px; margin-top:4px; }
.obj-upload .obj-wide { grid-column:1/-1; }
.obj-upload .obj-actions { border-top:1px solid #e1e9e4; margin-top:15px; padding-top:12px; }
.obj-upload .obj-action { display:inline-flex; align-items:center; gap:8px; border:0; border-radius:7px; padding:10px 17px; font-weight:700; background:#145c48; color:white; }
.obj-upload .obj-action.import { background:#24558c; }
.obj-upload .obj-action:hover,.obj-upload .obj-action:focus { filter:brightness(1.12); color:white; }
.obj-upload .obj-download { margin-top:16px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; padding:16px; border-left:4px solid #145c48; }
.obj-upload .obj-download h2 { font-size:16px; font-weight:700; margin:0 0 5px; }
.obj-upload .obj-download p { font-size:13px; color:#62736d; margin:0; }
#downloadQuestionsModal .modal-content,#modal-success .modal-content,#modal-success1 .modal-content { border-radius:12px; overflow:hidden; }
#downloadQuestionsModal .modal-header,#modal-success .modal-header,#modal-success1 .modal-header { background:#145c48; color:#fff; }
#downloadQuestionsModal .close,#modal-success .close,#modal-success1 .close { color:#fff; opacity:1; }
#downloadQuestionFilters .dq-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:0 12px; }
#downloadQuestionsModal .modal-body { max-height:65vh; overflow-y:auto; }
@media(max-width:1100px) { .obj-upload .obj-grid { grid-template-columns:1fr; } }
@media(max-width:480px) { .obj-upload .obj-fields,#downloadQuestionFilters .dq-grid { grid-template-columns:1fr; } }
</style>
@endpush

@section('content')
<div class="obj-upload">
    <div class="welcome">
        <div><div class="eyebrow">Examination management / Question bank</div><h1>Objective Question Upload</h1><p>Create question templates, import question sets or retrieve past questions.</p></div>
        <a class="btn btn-default" href="{{ route('question') }}"><i class="fa fa-arrow-left"></i> Back to Questions</a>
    </div>
    @if(session('success-import'))<div class="alert alert-success" role="status">{{ session('success-import') }}</div>@elseif(session('error-import'))<div class="alert alert-danger" role="alert">{{ session('error-import') }}</div>@endif
    @php
        $uploadMethods = [
            ['key'=>'manual','title'=>'Upload single questions','description'=>'Generate a template and enter questions individually.','icon'=>'fa-pencil-square-o','route'=>'question-upload-obj.action','help'=>'modal-success','button'=>'Start Upload'],
            ['key'=>'import','title'=>'Bulk import questions','description'=>'Upload an existing Excel or CSV question file.','icon'=>'fa-file-excel-o','route'=>'question-upload-obj-import.action','help'=>'modal-success1','button'=>'Start Import'],
        ];
        $poolSizes = array_merge(range(10,100,10), range(150,500,50));
    @endphp
    <div class="obj-grid">
        @foreach($uploadMethods as $method)
            @php
                $bulk = $method['key'] === 'import';
                $prefix = $method['key'].'-';
                $studentSizes = $bulk ? array_merge(range(10,100,10), [150,200,250]) : range(10,100,10);
                $fields = [
                    ['name'=>'exam_view_type','label'=>'Exam view type','options'=>['Single-Page','Multi-Page']],
                    ['name'=>'session1','label'=>'Academic session','options'=>array_map(function($i){$y=(int)date('Y')-$i;return $y.'/'.($y+1);},range(0,9))],
                    ['name'=>'department','label'=>'Programme','options'=>[], 'records'=>$dept, 'property'=>'department','link'=>'add-department','linkText'=>'Create programme'],
                    ['name'=>'level','label'=>'Level','options'=>[], 'records'=>$level, 'property'=>'level','link'=>'add-class','linkText'=>'Create class / level'],
                    ['name'=>'semester','label'=>'Semester','options'=>['First','Second']],
                    ['name'=>'exam_type','label'=>'Exam type','options'=>[], 'records'=>$examType, 'property'=>'exam_type','link'=>'exam-type','linkText'=>'Create exam type'],
                    ['name'=>'course','label'=>'Subject / course','options'=>[], 'records'=>$courseData, 'property'=>'course','link'=>'add-subject','linkText'=>'Create subject / course'],
                    ['name'=>'upload_no_of_qst','label'=>'Total questions to upload','options'=>$poolSizes],
                    ['name'=>'no_of_qst','label'=>'Questions per student','options'=>$studentSizes],
                ];
            @endphp
            <article class="panel-card obj-panel">
                <div class="obj-head {{ $bulk ? 'import' : '' }}"><span class="obj-icon"><i class="fa {{ $method['icon'] }}" aria-hidden="true"></i></span><div><h2>{{ $method['title'] }}</h2><p>{{ $method['description'] }}</p></div></div>
                <form class="obj-body" action="{{ route($method['route']) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="obj-tools"><button type="button" class="obj-help" data-toggle="modal" data-target="#{{ $method['help'] }}"><i class="fa fa-info-circle"></i> How it works</button>
                    @if($bulk)<a href="{{ route('download-question-csv') }}"><i class="fa fa-download"></i> Multi-page template</a><a href="{{ route('download-question-single-csv') }}"><i class="fa fa-download"></i> Single-page template</a>@endif</div>
                    <div class="obj-fields">
                        @foreach($fields as $field)
                            <div class="form-group obj-field">
                                <label for="{{ $field['name'] === 'session1' ? ($bulk ? 'filter-session1' : 'filter-session') : $prefix.$field['name'] }}">{{ $field['label'] }}</label>
                                <select name="{{ $field['name'] }}" id="{{ $field['name'] === 'session1' ? ($bulk ? 'filter-session1' : 'filter-session') : $prefix.$field['name'] }}" class="form-control" required>
                                    @if($field['name'] === 'exam_type')
                                        @forelse($examType as $rd)
                                            <option value="{{ $rd->exam_type }}" {{ (string)old('exam_type', '') === (string)$rd->exam_type ? 'selected' : '' }}>{{ $rd->exam_type }}</option>
                                        @empty
                                            <option value="" disabled selected>No exam types available</option>
                                        @endforelse
                                    @elseif(isset($field['records']))
                                        @forelse($field['records'] as $record)
                                            <option value="{{ $record->{$field['property']} }}" {{ (string)old($field['name'], '') === (string)$record->{$field['property']} ? 'selected' : '' }}>{{ $record->{$field['property']} }}</option>
                                        @empty
                                            <option value="" disabled selected>No {{ strtolower($field['label']) }} available</option>
                                        @endforelse
                                    @else
                                    @foreach($field['options'] as $option)
                                        <option value="{{ $option }}" {{ (string)old($field['name'], reset($field['options'])) === (string)$option ? 'selected' : '' }}>{{ $option }}</option>
                                    @endforeach
                                    @endif
                                </select>
                                @if(isset($field['link']))<a class="obj-link" href="{{ route($field['link']) }}"><i class="fa fa-plus"></i> {{ $field['linkText'] }}</a>@endif
                                @error($field['name'])<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                        @endforeach
                        <div class="form-group obj-field"><label for="{{ $prefix }}duration">Duration (minutes)</label><input id="{{ $prefix }}duration" name="duration" type="text" inputmode="numeric" class="form-control" value="{{ old('duration') }}" required>@error('duration')<span class="text-danger">{{ $message }}</span>@enderror</div>
                        <div class="form-group obj-field"><label for="{{ $bulk ? 'datepicker1' : 'datepicker' }}">Exam date (MM/DD/YYYY)</label><input id="{{ $bulk ? 'datepicker1' : 'datepicker' }}" name="exam_date" type="text" class="form-control obj-date" value="{{ old('exam_date') }}" placeholder="MM/DD/YYYY" required>@error('exam_date')<span class="text-danger">{{ $message }}</span>@enderror</div>
                        @if($bulk)<div class="form-group obj-field obj-wide"><label for="import-file">Question file (Excel / CSV)</label><input id="import-file" type="file" name="file" class="form-control" required>@error('file')<span class="text-danger">{{ $message }}</span>@enderror</div>@endif
                    </div>
                    <div class="obj-actions"><button type="submit" class="obj-action {{ $bulk ? 'import' : '' }}"><i class="fa fa-upload"></i> {{ $method['button'] }} <i class="fa fa-arrow-right"></i></button></div>
                </form>
            </article>
        @endforeach
    </div>
    <article class="panel-card obj-download"><div><h2><i class="fa fa-download"></i> Download Past Questions</h2><p>Retrieve existing question sets using protected filters. Export as PDF, Excel or CSV.</p></div><button type="button" class="obj-action" data-toggle="modal" data-target="#downloadQuestionsModal"><i class="fa fa-lock"></i> Access Question Downloads</button></article>
</div>

@foreach($uploadMethods as $method)
<div class="modal fade" id="{{ $method['help'] }}" tabindex="-1" role="dialog" aria-labelledby="{{ $method['help'] }}-title">
    <div class="modal-dialog" role="document"><div class="modal-content">
        <div class="modal-header"><button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button><h4 class="modal-title" id="{{ $method['help'] }}-title">{{ $method['title'] }}</h4></div>
        <div class="modal-body"><ol><li>Choose the examination criteria and view type: single-page (one question per page) or multi-page (ten questions per page).</li><li>Set the total question pool and the number each student will answer. For example, upload 100 questions and assign 50 per student.</li>@if($method['key'] === 'import')<li>Download the appropriate template and prepare your question file.<p><a href="{{ route('download-question-csv') }}">Multi-page CSV template</a> · <a href="{{ route('download-question-single-csv') }}">Single-page CSV template</a></p></li><li>Choose your file and click Start Import.</li>@else<li>Click Start Upload to generate a question template, then edit each question.</li>@endif</ol></div>
        <div class="modal-footer"><button class="btn btn-default" type="button" data-dismiss="modal">Close</button></div>
    </div></div>
</div>
@endforeach

<!-- Protected download modal; Bootstrap 3 compatible -->
  <div class="modal fade" id="downloadQuestionsModal" tabindex="-1" role="dialog" aria-labelledby="downloadQuestionsTitle">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="downloadQuestionsTitle"><i class="fa fa-download"></i> Download Past Questions</h4>
        </div>
        <div class="modal-body">
          <div id="downloadQuestionError" class="alert alert-danger" style="display:none" role="alert"></div>
          <div id="downloadQuestionSuccess" class="alert alert-success" style="display:none" role="status"></div>
          <div id="downloadQuestionGate">
            <p>Enter the administrator download password to unlock the question filters.</p>
            <form id="downloadQuestionPasswordForm">
              <div class="form-group">
                <label for="downloadQuestionPassword">Download Password</label>
                <input type="password" id="downloadQuestionPassword" class="form-control" autocomplete="off" required>
              </div>
              <button type="submit" id="downloadQuestionUnlock" class="btn btn-primary"><i class="fa fa-unlock"></i> Verify Password</button>
            </form>
          </div>
          <form id="downloadQuestionFilters" action="{{ route('admin.questions.download') }}" method="GET" style="display:none">
            <div class="dq-grid">
            <div class="form-group">
              <label for="dq_type">Exam View Type</label>
              <select name="question_type" id="dq_type" class="form-control dq-filter" required>
                <option value="">Select question type</option>
                <option value="multipage">Multi-Page</option>
                <option value="singlepage">Single-Page</option>
              </select>
            </div>
            <div class="form-group"><label for="dq_programme">Programme</label><select name="programme" id="dq_programme" class="form-control dq-filter" required disabled><option value="">Select programme</option></select></div>
            <div class="form-group"><label for="dq_level">Level</label><select name="level" id="dq_level" class="form-control dq-filter" required disabled><option value="">Select level</option></select></div>
            <div class="form-group"><label for="dq_exam_type">Exam Type</label><select name="exam_type" id="dq_exam_type" class="form-control dq-filter" required disabled><option value="">Select exam type</option></select></div>
            <div class="form-group"><label for="dq_semester">Semester</label><select name="semester" id="dq_semester" class="form-control dq-filter" required disabled><option value="">Select semester</option></select></div>
            <div class="form-group"><label for="dq_session">Academic Session</label><select name="session" id="dq_session" class="form-control dq-filter" required disabled><option value="">Select session</option></select></div>
            <div class="form-group"><label for="dq_course">Subject/Course</label><select name="course" id="dq_course" class="form-control dq-filter" required disabled><option value="">Select course</option></select></div>
            <div class="form-group">
              <label for="dq_format">Download Format</label>
              <select id="dq_format" name="format" class="form-control" required>
                <option value="pdf">PDF (printable questions)</option>
                <option value="xlsx">Excel (.xlsx)</option>
                <option value="csv">CSV (.csv)</option>
              </select>
            </div>
            </div>
            <button type="submit" id="dq_download" class="btn btn-success" disabled><i class="fa fa-download"></i> Download Questions</button>
          </form>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Close</button></div>
      </div>
    </div>
  </div>
@endsection

@push('custom-scripts')
<script>
$(function () {
    if ($.fn.datepicker) $('.obj-date').datepicker({format:"mm/dd/yyyy", autoclose:true, todayHighlight:true, container:"body"});
});
</script>
<script>
(function ($) {
  'use strict';
  var fields = ['question_type','programme','level','exam_type','semester','session','course'];
  var ids = ['#dq_type','#dq_programme','#dq_level','#dq_exam_type','#dq_semester','#dq_session','#dq_course'];
  var filterUrl = @json(route('admin.questions.filters'));
  var verifyUrl = @json(route('admin.questions.verify'));
  var verified = false;
  var pending = null;
  var verification = null;
  function report(message, success) {
    $('#downloadQuestionError, #downloadQuestionSuccess').hide();
    if (message) $(success ? '#downloadQuestionSuccess' : '#downloadQuestionError').text(message).show();
  }
  function resetFrom(index) {
    for (var i = index; i < ids.length; i++) {
      $(ids[i]).prop('disabled', true).empty().append($('<option>', {value:'',text:'Select ' + fields[i].replace('_',' ')}));
    }
    $('#dq_download').prop('disabled', true);
  }
  function loadNext(index) {
    if (pending) { pending.abort(); pending = null; }
    resetFrom(index);
    if (index >= fields.length) {
      $('#dq_download').prop('disabled', false);
      return;
    }
    var data = {};
    for (var i = 0; i < index; i++) {
      data[fields[i]] = $(ids[i]).val();
      if (!data[fields[i]]) return;
    }
    $(ids[index]).find('option:first').text('Loading...');
    pending = $.ajax({url:filterUrl, method:'GET',data:data,dataType:'json'})
      .done(function(response) {
        if (!response.options || !response.options.length) {
          $(ids[index]).find('option:first').text('No matching records');
          return;
        }
        $(ids[index]).find('option:first').text('Select ' + fields[index].replace('_',' '));
        $.each(response.options, function(_, value) {
          $(ids[index]).append($('<option>',{value:value,text:value}));
        });
        $(ids[index]).prop('disabled',false);
      })
      .fail(function(xhr,status) {if(status !== 'abort') report(xhr.responseJSON && xhr.responseJSON.message || 'Unable to load question filters.');});
  }
  $('#downloadQuestionsModal').on('shown.bs.modal', function() {
    $('#downloadQuestionPassword').trigger('focus');
  });
  $('#downloadQuestionsModal').on('hidden.bs.modal',function() {
    report('');
    $('#downloadQuestionPassword').val('');
    $('#downloadQuestionPasswordForm')[0].reset();
    verified = false;
    if (verification) { verification.abort(); verification = null; }
    if (pending) pending.abort();
    $('#downloadQuestionGate').show();
    $('#downloadQuestionFilters').hide();
    $('#dq_type').val('');
    resetFrom(1);
  });
  $('#downloadQuestionPasswordForm').on('submit',function(e) {
    e.preventDefault();
    report('');
    var button = $('#downloadQuestionUnlock').prop('disabled',true);
    verification = $.ajax({url:verifyUrl,method:'POST',data:{password:$('#downloadQuestionPassword').val(),_token: @json(csrf_token())},dataType:'json'})
      .done(function() {
        verified=true;
        $('#downloadQuestionGate').hide();
        $('#downloadQuestionFilters').show();
        $('#downloadQuestionPassword').val('');
        report('Access granted. Select the question format to begin.',true);
      })
      .fail(function(xhr,status) {if(status !== 'abort') report(xhr.responseJSON && xhr.responseJSON.message || 'Password verification failed.');})
      .always(function(){button.prop('disabled',false);});
  });
  $('.dq-filter').on('change',function() {
    if (!verified) return;
    report('');
    var index = ids.indexOf('#'+this.id);
    if (index < 0) return;
    if (!$(this).val()) {if (pending) { pending.abort(); pending = null; } resetFrom(index+1);return;}
    loadNext(index+1);
  });
})(jQuery);
</script>
@endpush

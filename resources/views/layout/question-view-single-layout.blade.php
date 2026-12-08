@extends('layouts.admin')
@section('pageTitle', 'Objective Question Editor | EMNEX-CBT')

@push('style')
<style>
.qe {min-width:0;color:#182b25}
.qe .qe-heading,.qe .qe-toolbar,.qe .qe-actions {display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap}
.qe .qe-heading {margin-bottom:14px}
.qe .qe-heading h1 {font-size:25px;margin:4px 0 0;font-weight:700}
.qe .qe-meta {display:flex;gap:8px;overflow-x:auto;padding:2px 0 9px;margin-bottom:10px}
.qe .qe-meta-item {flex:1 0 125px;min-width:0;border-radius:8px;padding:10px 12px;color:white;background:var(--qe-color);box-shadow:0 2px 5px rgba(0,0,0,.08)}
.qe .qe-meta-item span {display:block;font-size:11px;color:#fff;opacity:.9;margin-bottom:4px}
.qe .qe-meta-item strong {display:block;font-size:14px;overflow-wrap:anywhere;line-height:1.3}
.qe .qe-meta-item:first-child,.qe .qe-meta-item:nth-child(5) {flex-grow:1.6}
.qe .qe-panel {background:white;border:1px solid #dce5e0;border-radius:10px;overflow:hidden;box-shadow:0 3px 12px rgba(24,43,37,.04)}
.qe .qe-toolbar {padding:12px 16px;border-bottom:1px solid #dce5e0;background:#f9fbfa}
.qe .qe-toolbar h2 {font-size:18px;margin:0;font-weight:700}
.qe .qe-search {display:flex;align-items:center;gap:7px;flex-wrap:wrap;margin:0}
.qe .qe-search label {margin:0;font-size:12px}
.qe .qe-search input {width:90px}
.qe .qe-progress {height:4px;background:#e5eee9}
.qe .qe-progress span {height:100%;display:block;background:#145c48}
.qe .qe-body {padding:16px}
.qe .qe-label {display:block;font-size:13px;font-weight:700;margin-bottom:7px}
.qe .qe-options {display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px 14px;margin:14px 0}
.qe .qe-option {display:flex;align-items:center;gap:8px;min-width:0;margin:0}
.qe .qe-option b {display:grid;place-items:center;flex:0 0 32px;height:36px;border-radius:6px;background:#e5eee9;color:#145c48}
.qe .qe-option input {min-width:0;flex:1}
.qe .qe-answer {display:flex;align-items:center;gap:10px;flex-wrap:wrap;background:#edf6f0;border:1px solid #d7e7dd;border-radius:7px;padding:9px 12px}
.qe .qe-answer label {margin:0;color:#145c48}
.qe .qe-answer select {width:100px;background:#fff;color:#182b25}
.qe .qe-actions {padding:12px 16px;border-top:1px solid #dce5e0;background:#f9fbfa}
.qe .qe-action-group {display:flex;flex-wrap:wrap;gap:7px}
.qe .qe-btn {border:1px solid transparent;border-radius:6px;padding:8px 12px;font-weight:600;font-size:13px;display:inline-flex;align-items:center;gap:6px;line-height:1.4;transition:filter .15s,box-shadow .15s;text-decoration:none}
.qe .qe-btn:hover,.qe .qe-btn:focus {filter:brightness(.93);box-shadow:0 2px 6px #0002;text-decoration:none}
.qe .qe-green {background:#145c48;color:#fff}.qe .qe-blue {background:#245a91;color:#fff}.qe .qe-purple {background:#67428e;color:#fff}.qe .qe-amber {background:#f7df9a;color:#503400}.qe .qe-red {background:#fff0f0;color:#a52a36;border-color:#f0c9ce}.qe .qe-outline {background:#fff;color:#145c48;border-color:#c8d9cf}
.qe .qe-image {margin-top:12px;padding:10px;background:#f4f7f5;border:1px solid #dce5e0;border-radius:8px}
.qe .qe-image img {display:block;max-width:100%;max-height:320px;width:auto;height:auto;margin:auto;object-fit:contain}
.qe-modal .modal-content {border:0;border-radius:12px;overflow:hidden}
.qe-modal .modal-header {background:#145c48;color:white;padding:16px 20px}
.qe-modal .modal-header .close {color:white;opacity:1;text-shadow:none}
.qe-modal .modal-body {padding:20px;color:#182b25;overflow-wrap:anywhere}
.qe-modal .modal-footer {padding:12px 20px;background:#f4f7f5}
.qe-modal .qe-total-grid {display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:15px}
.qe-modal .qe-total-grid > div {padding:10px;background:#eaf3ee;border-radius:7px}
.qe-modal .qe-total-grid span {display:block;color:#52675d;font-size:12px}
.qe-modal .qe-total-grid strong {font-size:22px;color:#145c48}
.qe-modal #preview-question img {max-width:100%;height:auto}
.qe-modal #preview-image {max-width:100%;max-height:320px;object-fit:contain;display:block;margin:12px auto}
.qe-modal [hidden] {display:none!important}
@media(max-width:767px){.qe .qe-options{grid-template-columns:1fr}.qe .qe-body{padding:12px}.qe .qe-toolbar,.qe .qe-actions{padding:10px 12px}.qe .qe-heading h1{font-size:22px}}
</style>
@endpush

@section('content')
<div class="qe">
    <div class="qe-heading">
        <div><div class="eyebrow">Examination management / Question bank</div><h1>Objective Question Editor <small style="font-size:13px;color:#62736d">Single-page view</small></h1></div>
        <a href="{{ route('question-obj-upload') }}" class="qe-btn qe-outline"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back to Question Bank</a>
    </div>
    <div class="qe-meta" aria-label="Examination details">
        <div class="qe-meta-item" style="--qe-color:#087650"><span>Programme</span><strong>{{ $question->department }}</strong></div>
        <div class="qe-meta-item" style="--qe-color:#245a91"><span>Academic session</span><strong>{{ $question->session1 }}</strong></div>
        <div class="qe-meta-item" style="--qe-color:#8b541b"><span>Level</span><strong>{{ $question->level }}</strong></div>
        <div class="qe-meta-item" style="--qe-color:#67428e"><span>Exam type</span><strong>{{ $question->exam_type }}</strong></div>
        <div class="qe-meta-item" style="--qe-color:#294773"><span>Course</span><strong>{{ $question->course }}</strong></div>
        <div class="qe-meta-item" style="--qe-color:#a23c56"><span>Mode</span><strong>{{ $question->exam_mode }}</strong></div>
    </div>
    <article class="qe-panel">
        <div class="qe-toolbar">
            <h2>Question {{ $question->question_no }} <small>of {{ $question->upload_no_of_qst }}</small></h2>
            <form class="qe-search" action="{{ route('question-search', ['id' => $questionSetting->id]) }}" method="post">
                @csrf
                <label for="qe-search-no">Go to question</label>
                <input type="text" inputmode="numeric" name="qst_search" id="qe-search-no" class="form-control" placeholder="No." required>
                <button type="submit" class="qe-btn qe-green"><i class="fa fa-search"></i> Search</button>
            </form>
        </div>
        <div class="qe-progress" aria-hidden="true"><span style="width:{{ min(100, max(0, (int) $question->question_no / max(1, (int) $question->upload_no_of_qst) * 100)) }}%"></span></div>
        <form id="qe-save-form" action="{{ route('question-save', ['id' => $questionSetting->id]) }}" method="post">
            @csrf
            <input type="hidden" name="currentQuestionNo" value="{{ $question->question_no }}">
            <div class="qe-body">
                <label class="qe-label" for="editor1">Question</label>
                <textarea id="editor1" name="question" rows="7" class="form-control">{{ old('question', $question->question) }}</textarea>
                @error('question')<p class="text-danger">{{ $message }}</p>@enderror
                @if($question->question_type == 'text-image')
                    <div class="qe-image"><img id="qe-current-image" src="{{ asset('questions/' . $question->graphic) }}" alt="Question illustration"></div>
                @endif
                <div class="qe-options">
                    <div><label class="qe-option" for="qe-option-a"><b>A</b><input id="qe-option-a" aria-label="Option A" type="text" name="option_a" class="form-control" value="{{ old('option_a', strip_tags($question->option_a)) }}"></label>@error('option_a')<p class="text-danger">{{ $message }}</p>@enderror</div>
                    <div><label class="qe-option" for="qe-option-b"><b>B</b><input id="qe-option-b" aria-label="Option B" type="text" name="option_b" class="form-control" value="{{ old('option_b', strip_tags($question->option_b)) }}"></label>@error('option_b')<p class="text-danger">{{ $message }}</p>@enderror</div>
                    <div><label class="qe-option" for="qe-option-c"><b>C</b><input id="qe-option-c" aria-label="Option C" type="text" name="option_c" class="form-control" value="{{ old('option_c', strip_tags($question->option_c)) }}"></label>@error('option_c')<p class="text-danger">{{ $message }}</p>@enderror</div>
                    <div><label class="qe-option" for="qe-option-d"><b>D</b><input id="qe-option-d" aria-label="Option D" type="text" name="option_d" class="form-control" value="{{ old('option_d', strip_tags($question->option_d)) }}"></label>@error('option_d')<p class="text-danger">{{ $message }}</p>@enderror</div>
                </div>
                <div class="qe-answer">
                    <label for="qe-answer"><i class="fa fa-check-circle"></i> Correct answer</label>
                    <select name="answer" id="qe-answer" class="form-control">
                        @foreach(['A','B','C','D'] as $letter)
                            <option value="{{ $letter }}" {{ old('answer', $question->answer) == $letter ? 'selected' : '' }}>{{ $letter }}</option>
                        @endforeach
                    </select>
                    @error('answer')<span class="text-danger">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="qe-actions">
                <div class="qe-action-group">
                    <button type="submit" name="action" value="previous" class="qe-btn qe-outline"><i class="fa fa-arrow-left"></i> Previous</button>
                    <button type="submit" name="action" value="next" class="qe-btn qe-green">Next <i class="fa fa-arrow-right"></i></button>
                </div>
                <div class="qe-action-group">
                    <button type="button" class="qe-btn qe-amber" onclick="previewQuestion()"><i class="fa fa-eye"></i> Preview</button>
                    <button type="button" class="qe-btn qe-blue" data-toggle="modal" data-target="#exampleModal-2"><i class="fa fa-image"></i> Add Image</button>
                    <button type="button" class="qe-btn qe-red" data-toggle="modal" data-target="#exampleModal-3"><i class="fa fa-trash"></i> Delete Image</button>
                    <button type="button" class="qe-btn qe-purple" data-toggle="modal" data-target="#addMoreModal"><i class="fa fa-plus"></i> Add More Questions</button>
                </div>
            </div>
        </form>
    </article>
</div>

<div class="modal fade qe-modal" id="questionPreviewModal" tabindex="-1" role="dialog" aria-labelledby="qe-preview-title">
    <div class="modal-dialog modal-lg" role="document"><div class="modal-content">
        <div class="modal-header"><button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button><h4 id="qe-preview-title" class="modal-title"><i class="fa fa-eye"></i> Question Preview</h4></div>
        <div class="modal-body"><div id="preview-question" style="font-size:18px"></div><img id="preview-image" alt="Question illustration" hidden><hr><ol type="A" style="font-size:16px;line-height:1.8"><li id="preview-a"></li><li id="preview-b"></li><li id="preview-c"></li><li id="preview-d"></li></ol></div>
        <div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Close</button></div>
    </div></div>
</div>

<div class="modal fade qe-modal" id="exampleModal-2" tabindex="-1" role="dialog" aria-labelledby="qe-image-title">
    <div class="modal-dialog" role="document"><div class="modal-content">
        <form action="{{ route('question-image-upload', ['id' => $questionSetting->id]) }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="currentQuestionNo" value="{{ $question->question_no }}">
            <div class="modal-header"><button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button><h4 id="qe-image-title" class="modal-title"><i class="fa fa-image"></i> Add Question Image</h4></div>
            <div class="modal-body"><label for="qe-file">Image file (JPEG/JPG)</label><input type="file" name="file" id="qe-file" class="form-control" accept="image/jpeg,.jpeg,.jpg" required></div>
            <div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary" value="upload"><i class="fa fa-upload"></i> Upload</button></div>
        </form>
    </div></div>
</div>

<div class="modal fade qe-modal" id="exampleModal-3" tabindex="-1" role="dialog" aria-labelledby="qe-delete-title">
    <div class="modal-dialog" role="document"><div class="modal-content">
        <form action="{{ route('delete-obj-image', ['id' => $questionSetting->id]) }}" method="post">
            @csrf
            <input type="hidden" name="questionId" value="{{ $questionSetting->id }}">
            <input type="hidden" name="questionNo" value="{{ $question->question_no }}">
            <div class="modal-header" style="background:#a52a36"><button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button><h4 id="qe-delete-title" class="modal-title"><i class="fa fa-trash"></i> Delete Question Image</h4></div>
            <div class="modal-body">Are you sure you want to delete the image from question {{ $question->question_no }}?</div>
            <div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button><button type="submit" name="action" value="delete" class="btn btn-danger">Yes, Delete</button></div>
        </form>
    </div></div>
</div>

<div class="modal fade qe-modal" id="addMoreModal" tabindex="-1" role="dialog" aria-labelledby="qe-more-title">
    <div class="modal-dialog" role="document"><div class="modal-content">
        <div class="modal-header"><button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button><h4 id="qe-more-title" class="modal-title"><i class="fa fa-plus-circle"></i> Add More Questions</h4></div>
        <div class="modal-body">
            <div class="qe-total-grid"><div><span>Currently uploaded</span><strong>{{ $questionSetting->upload_no_of_qst }}</strong></div><div><span>Student attempts</span><strong>{{ $questionSetting->no_of_qst }}</strong></div></div>
            <input type="hidden" id="questionId" value="{{ $questionSetting->id }}">
            <div class="form-group"><label for="totalToAdd">Total questions to add</label><select class="form-control" id="totalToAdd" onchange="calculatePreview()"><option value="">Select</option>@for($i=10; $i<=100; $i+=10)<option value="{{ $i }}">{{ $i }}</option>@endfor</select></div>
            <div class="form-group"><label for="totalAttempt">Total questions to add (student)</label><select class="form-control" id="totalAttempt" onchange="calculatePreview()"><option value="">Select</option>@for($i=10; $i<=100; $i+=10)<option value="{{ $i }}">{{ $i }}</option>@endfor</select></div>
            <div class="alert alert-info" id="previewBox" hidden><strong>New upload total:</strong> <span id="newUploadTotal"></span><br><strong>New attempt total:</strong> <span id="newAttemptTotal"></span></div>
            <div class="alert alert-danger" id="qe-more-error" role="alert" hidden></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button><button type="button" class="btn btn-primary" id="saveBtn" onclick="addMoreQuestions()" disabled>Save Changes</button></div>
    </div></div>
</div>
@endsection

@push('plugin-scripts')
<script src="{{ asset('dashboard/bower_components/ckeditor/ckeditor.js') }}"></script>
<script>
window.MathJax = {tex:{inlineMath:[['$','$'],['\\(','\\)']]},svg:{fontCache:'global'}};
</script>
<script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-svg.js"></script>
@endpush

@push('custom-scripts')
<script>
$(function () {
    if (window.CKEDITOR && !CKEDITOR.instances.editor1) CKEDITOR.replace('editor1', {height:170});
    $('#qe-save-form').on('submit', function () {
        if (window.CKEDITOR && CKEDITOR.instances.editor1) CKEDITOR.instances.editor1.updateElement();
    });
    // The shared layout relocates modals to body; each modal contains its own form.
    $('#questionPreviewModal').on('shown.bs.modal', function () {
        if (window.MathJax && typeof MathJax.typesetPromise === 'function') MathJax.typesetPromise([this]).catch(function () {});
    });
    $('#addMoreModal').on('hidden.bs.modal', function () {
        if ($('#saveBtn').data('pending')) return;
        $('#totalToAdd, #totalAttempt').val('');
        calculatePreview();
    });
});
function previewQuestion() {
    var editor = window.CKEDITOR && CKEDITOR.instances.editor1;
    var html = editor ? editor.getData() : document.getElementById('editor1').value;
    var target = document.getElementById('preview-question');
    if (window.MathJax && typeof MathJax.typesetClear === 'function') MathJax.typesetClear([document.getElementById('questionPreviewModal')]);
    // Preview formatted text while stripping active content and unsafe attributes.
    var template = document.createElement('template');
    template.innerHTML = html;
    var allowed = ['P','DIV','SPAN','BR','B','STRONG','I','EM','U','S','SUB','SUP','UL','OL','LI','TABLE','THEAD','TBODY','TR','TH','TD','H1','H2','H3','H4','H5','H6','BLOCKQUOTE','PRE','CODE','HR','IMG'];
    Array.from(template.content.querySelectorAll('*')).forEach(function(el){
        if (allowed.indexOf(el.tagName) === -1) {el.remove();return;}
        Array.from(el.attributes).forEach(function(a){
            if (el.tagName === 'IMG' && ['src','alt'].indexOf(a.name) !== -1) {
                if (a.name === 'src' && !/^(https?:\/\/|\/(?!\/)|data:image\/(?:png|jpeg|gif|webp);base64,)/i.test(a.value)) el.removeAttribute(a.name);
            } else if (['colspan','rowspan'].indexOf(a.name) === -1) el.removeAttribute(a.name);
        });
    });
    target.textContent = '';
    target.appendChild(template.content);
    ['a','b','c','d'].forEach(function(letter){document.getElementById('preview-'+letter).textContent=document.querySelector('input[name="option_'+letter+'"]').value;});
    var image = document.getElementById('qe-current-image');
    var previewImage = document.getElementById('preview-image');
    previewImage.hidden = !image;
    if (image) previewImage.src = image.src; else previewImage.removeAttribute('src');
    $('#questionPreviewModal').modal('show');
}
function calculatePreview() {
    var add = Number(document.getElementById('totalToAdd').value) || 0;
    var attempt = Number(document.getElementById('totalAttempt').value) || 0;
    var currentUpload = Number(@json($questionSetting->upload_no_of_qst));
    var currentAttempt = Number(@json($questionSetting->no_of_qst));
    var chosen = add > 0 && attempt > 0;
    var valid = chosen && currentAttempt + attempt <= currentUpload + add;
    document.getElementById('previewBox').hidden = !chosen;
    document.getElementById('newUploadTotal').textContent = currentUpload + add;
    document.getElementById('newAttemptTotal').textContent = currentAttempt + attempt;
    var error = document.getElementById('qe-more-error');
    error.hidden = !chosen || valid;
    error.textContent = chosen && !valid ? 'Student attempts cannot exceed the new question pool.' : '';
    document.getElementById('saveBtn').disabled = !valid || !!$('#saveBtn').data('pending');
    return valid;
}
function addMoreQuestions() {
    var btn = $('#saveBtn');
    if (btn.data('pending') || !calculatePreview()) return;
    btn.data('pending',true).prop('disabled',true).text('Processing...');
    $('#qe-more-error').prop('hidden',true);
    $.ajax({url:@json(route('add-more-questions')),method:'POST',contentType:'application/json',dataType:'json',headers:{'X-CSRF-TOKEN':@json(csrf_token()),'Accept':'application/json'},data:JSON.stringify({questionId:$('#questionId').val(),totalToAdd:$('#totalToAdd').val(),totalAttempt:$('#totalAttempt').val()})})
    .done(function(data){
        if (data.success === false || data.error) {$('#qe-more-error').text(data.message || data.error || 'Unable to add questions.').prop('hidden',false);return;}
        alert(data.message || 'Questions added.');window.location.reload();
    })
    .fail(function(xhr){$('#qe-more-error').text(xhr.responseJSON && xhr.responseJSON.message || 'Unable to add questions. Please try again.').prop('hidden',false);})
    .always(function(){btn.data('pending',false).prop('disabled',false).text('Save Changes');});
}
</script>
@endpush

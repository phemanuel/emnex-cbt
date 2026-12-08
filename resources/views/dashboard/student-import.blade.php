@extends('layouts.admin')
@section('pageTitle', 'Import Students | EMNEX-CBT')

@push('style')
<style>
.si-page {min-width:0;}
.si-page .si-grid {display:grid;grid-template-columns:minmax(0,1.7fr) minmax(240px,1fr);gap:16px;align-items:start;}
.si-page .si-card {padding:0;overflow:hidden;}
.si-page .si-heading {display:flex;align-items:center;gap:11px;padding:15px 18px;border-bottom:1px solid #dce5e0;background:#f9fbfa;}
.si-page .si-icon {display:grid;place-items:center;width:38px;height:38px;border-radius:8px;background:#e4efe9;color:#145c48;font-size:18px;flex-shrink:0;}
.si-page .si-heading h2 {font-size:16px;font-weight:700;margin:0;color:#182b25;}
.si-page .si-heading p {font-size:12px;color:#62736d;margin:3px 0 0;}
.si-page .si-body {padding:18px;}
.si-page .form-group {margin-bottom:16px;}
.si-page label {font-size:13px;font-weight:600;color:#263b32;margin-bottom:6px;}
.si-page .form-control {height:38px;border-radius:6px;border:1px solid #ccd9d2;background:#fff;color:#182b25;box-shadow:none;}
.si-page select option {color:#182b25;background:#fff;}
.si-page .form-control:focus {border-color:#145c48;box-shadow:0 0 0 2px rgba(20,92,72,.12);}
.si-page .is-invalid {border-color:#b13737;}
.si-page .invalid-feedback {display:block;font-size:12px;color:#b13737;margin-top:5px;}
.si-page .si-upload {border:1px dashed #a9c2b5;background:#f7faf8;padding:18px;border-radius:8px;}
.si-page .si-upload input {height:auto;max-width:100%;padding:8px;}
.si-page .si-help {font-size:12px;color:#62736d;margin:8px 0 0;overflow-wrap:anywhere;}
.si-page .si-actions {display:flex;justify-content:flex-end;gap:9px;flex-wrap:wrap;padding:14px 18px;border-top:1px solid #dce5e0;}
.si-page .si-btn {display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:38px;padding:8px 15px;border:1px solid #cddbd3;border-radius:6px;background:#fff;color:#234638;font-weight:600;text-decoration:none;transition:background .15s,border-color .15s;}
.si-page .si-btn:hover,.si-page .si-btn:focus {background:#edf4ef;color:#145c48;text-decoration:none;}
.si-page .si-submit {background:#145c48;border-color:#145c48;color:#fff;}
.si-page .si-submit:hover,.si-page .si-submit:focus {background:#103e33;color:#fff;}
.si-page .si-template .si-icon {background:#e8effa;color:#24558c;}
.si-page .si-template ol {padding-left:20px;color:#465b51;font-size:13px;line-height:1.6;margin:16px 0 0;}
.si-page .si-template li + li {margin-top:5px;}
.si-page .si-download {color:#24558c;border-color:#c4d5e8;width:100%;}
@media(max-width:900px){.si-page .si-grid {grid-template-columns:1fr;}}
@media(max-width:480px){.si-page .si-actions .si-btn {flex:1;}.si-page .si-body {padding:14px;}}
</style>
@endpush

@section('content')
<div class="si-page">
    <div class="welcome">
        <div><div class="eyebrow">Student management / Student directory</div><h1>Import Students</h1><p>Upload multiple student records for an academic session.</p></div>
        <a href="{{ route('student-list') }}" class="si-btn"><i class="fa fa-arrow-left" aria-hidden="true"></i> Student List</a>
    </div>
    <div class="si-grid">
        <section class="panel-card si-card">
            <div class="si-heading"><span class="si-icon"><i class="fa fa-upload" aria-hidden="true"></i></span><div><h2>Bulk student import</h2><p>Select the academic session and upload your prepared file.</p></div></div>
            <form action="{{ route('student-import.action') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="si-body">
                    <div class="form-group">
                        <label for="filter-session">Academic Session</label>
                        <select name="session1" id="filter-session" class="form-control @error('session1') is-invalid @enderror" required>
                            @for($year = (int) date('Y'); $year > (int) date('Y') - 10; $year--)
                                @php $session = $year . '/' . ($year + 1); @endphp
                                <option value="{{ $session }}" {{ old('session1', date('Y') . '/' . ((int) date('Y') + 1)) == $session ? 'selected' : '' }}>{{ $session }}</option>
                            @endfor
                        </select>
                        @error('session1')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label for="student-import-file">Student file (Excel / CSV)</label>
                        <div class="si-upload">
                            <input type="file" name="file" id="student-import-file" class="form-control @error('file') is-invalid @enderror" required aria-describedby="si-file-help">
                            <p class="si-help" id="si-file-help">Use the supplied CSV template to prepare your records.</p>
                        </div>
                        @error('file')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="si-actions">
                    <a href="{{ route('student-list') }}" class="si-btn">Cancel</a>
                    <button type="submit" class="si-btn si-submit"><i class="fa fa-upload" aria-hidden="true"></i> Import Students</button>
                </div>
            </form>
        </section>
        <section class="panel-card si-card si-template">
            <div class="si-heading"><span class="si-icon"><i class="fa fa-file-excel-o" aria-hidden="true"></i></span><div><h2>Import template</h2><p>Prepare your student records.</p></div></div>
            <div class="si-body">
                <a href="{{ route('download-student-csv') }}" class="si-btn si-download"><i class="fa fa-download" aria-hidden="true"></i> Download CSV Template</a>
                <ol><li>Download the sample CSV template.</li><li>Enter student details using its existing columns.</li><li>Check matriculation numbers and other details before uploading.</li><li>Select the academic session and import the file.</li><li>Review the imported records in the student directory.</li></ol>
            </div>
        </section>
    </div>
</div>
@endsection

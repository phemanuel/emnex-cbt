@extends('layouts.admin')
@section('pageTitle', 'Edit Student | EMNEX-CBT')

@push('style')
<style>
.sf-page {min-width:0;}
.sf-page .sf-layout {display:grid;grid-template-columns:minmax(0,1fr) minmax(210px,265px);gap:16px;align-items:start;}
.sf-page .sf-card {padding:0;overflow:hidden;margin-bottom:14px;}
.sf-page .sf-heading {display:flex;align-items:center;gap:10px;padding:14px 18px;border-bottom:1px solid #dce5e0;background:#f9fbfa;}
.sf-page .sf-heading i {display:grid;place-items:center;width:34px;height:34px;border-radius:8px;background:#e4efe9;color:#145c48;font-size:16px;flex-shrink:0;}
.sf-page .sf-heading h2 {font-size:16px;font-weight:700;margin:0;color:#182b25;}
.sf-page .sf-heading p {font-size:12px;margin:3px 0 0;color:#62736d;}
.sf-page .sf-grid {display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px 16px;padding:16px 18px;}
.sf-page .form-group {margin:0;min-width:0;}
.sf-page label {font-size:13px;font-weight:600;color:#263b32;margin-bottom:5px;}
.sf-page .form-control {height:38px;border-radius:6px;border:1px solid #ccd9d2;background:#fff;color:#182b25;box-shadow:none;}
.sf-page select option {background:#fff;color:#182b25;}
.sf-page .form-control:focus {border-color:#145c48;box-shadow:0 0 0 2px rgba(20,92,72,.12);}
.sf-page .is-invalid {border-color:#b13737;}
.sf-page .invalid-feedback {display:block;font-size:12px;color:#b13737;margin-top:4px;}
.sf-page .sf-photo {text-align:center;padding:20px 15px;}
.sf-page .sf-avatar {width:100px;height:100px;margin:0 auto 14px;border-radius:50%;background:#e5f0e9;display:grid;place-items:center;color:#145c48;font-size:36px;overflow:hidden;border:3px solid #d8e6de;}
.sf-page .sf-avatar img {width:100%;height:100%;object-fit:cover;}
.sf-page .sf-photo input {height:auto;max-width:100%;padding:8px;font-size:12px;}
.sf-page .sf-photo p {font-size:12px;color:#62736d;margin:10px 0 0;}
.sf-page .sf-actions {display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap;padding:14px 18px;align-items:center;}
.sf-page .sf-btn {display:inline-flex;gap:8px;align-items:center;justify-content:center;min-height:38px;padding:8px 16px;border-radius:6px;font-weight:600;border:1px solid #cddbd3;color:#234638;background:#fff;text-decoration:none;transition:background .15s,border-color .15s;}
.sf-page .sf-btn:hover {background:#edf4ef;color:#145c48;}
.sf-page .sf-submit {background:#145c48;color:#fff;border-color:#145c48;}
.sf-page .sf-submit:hover {background:#103e33;color:#fff;}
@media(max-width:1100px){.sf-page .sf-grid {grid-template-columns:repeat(2,minmax(0,1fr));}}
@media(max-width:767px){.sf-page .sf-layout {grid-template-columns:1fr;}.sf-page .sf-grid {grid-template-columns:1fr;}.sf-page .sf-actions {justify-content:stretch;}.sf-page .sf-actions .sf-btn {flex:1;}}
</style>
@endpush

@section('content')
<div class="sf-page">
    <div class="welcome">
        <div><div class="eyebrow">Student management / Student directory</div><h1>Edit Student</h1><p>Update the existing student record.</p></div>
        <a class="sf-btn" href="{{ route('student-list') }}"><i class="fa fa-arrow-left" aria-hidden="true"></i> Student List</a>
    </div>
    <form action="{{ route('student-edit.action', ['id' => $studentData->id]) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="sf-layout">
            <div>
            <section class="panel-card sf-card">
                <div class="sf-heading"><i class="fa fa-graduation-cap" aria-hidden="true"></i><div><h2>Academic information</h2><p>Registration and programme details.</p></div></div>
                <div class="sf-grid">
                    <div class="form-group">
                        <label for="session1">Academic Session</label>
                        <select name="session1" id="session1" class="form-control @error('session1') is-invalid @enderror">
                            <option value="">Select academic session</option>
                            @foreach($acad_sessions as $rd)
                                <option value="{{ $rd->session1 }}" {{ old('session1', $studentData->session1) == $rd->session1 ? 'selected' : '' }}>{{ $rd->session1 }}</option>
                            @endforeach
                        </select>
                        @error('session1')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="admission_no">Reg / Matric No</label>
                        <input type="text" name="admission_no" id="admission_no" class="form-control @error('admission_no') is-invalid @enderror" value="{{ old('admission_no', $studentData->admission_no) }}">
                        @error('admission_no')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="department">Programme</label>
                        <select name="department" id="department" class="form-control @error('department') is-invalid @enderror">
                            <option value="">Select programme</option>
                            @foreach($dept as $rd)
                                <option value="{{ $rd->department }}" {{ old('department', $studentData->department) == $rd->department ? 'selected' : '' }}>{{ $rd->department }}</option>
                            @endforeach
                        </select>
                        @error('department')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="level">Level</label>
                        <select name="level" id="level" class="form-control @error('level') is-invalid @enderror">
                            <option value="">Select level</option>
                            @foreach($class as $rd)
                                <option value="{{ $rd->level }}" {{ old('level', $studentData->level) == $rd->level ? 'selected' : '' }}>{{ $rd->level }}</option>
                            @endforeach
                        </select>
                        @error('level')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
            </section>

            <section class="panel-card sf-card">
                <div class="sf-heading"><i class="fa fa-user" aria-hidden="true"></i><div><h2>Personal information</h2><p>Student identity and contact details.</p></div></div>
                <div class="sf-grid">
                    <div class="form-group">
                        <label for="surname">Surname</label>
                        <input type="text" name="surname" id="surname" class="form-control @error('surname') is-invalid @enderror" value="{{ old('surname', $studentData->surname) }}">
                        @error('surname')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="first_name">First Name</label>
                        <input type="text" name="first_name" id="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name', $studentData->first_name) }}">
                        @error('first_name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="other_name">Other Name</label>
                        <input type="text" name="other_name" id="other_name" class="form-control @error('other_name') is-invalid @enderror" value="{{ old('other_name', $studentData->other_name) }}">
                        @error('other_name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="phone_no">Phone No</label>
                        <input type="tel" name="phone_no" id="phone_no" class="form-control @error('phone_no') is-invalid @enderror" value="{{ old('phone_no', $studentData->phone_no) }}">
                        @error('phone_no')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="sex">Gender</label>
                        <select name="sex" id="sex" class="form-control @error('sex') is-invalid @enderror">
                            <option value="Male" {{ old('sex', $studentData->sex) == 'Male' ? 'selected' : '' }}>Male</option>
<option value="Female" {{ old('sex', $studentData->sex) == 'Female' ? 'selected' : '' }}>Female</option>
                        </select>
                        @error('sex')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="state">State</label>
                        <input type="text" name="state" id="state" class="form-control @error('state') is-invalid @enderror" value="{{ old('state', $studentData->state) }}">
                        @error('state')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
            </section>

            </div>
            <section class="panel-card sf-card">
                <div class="sf-heading"><i class="fa fa-camera" aria-hidden="true"></i><div><h2>Student Avatar</h2><p>Profile photograph</p></div></div>
                <div class="sf-photo">
                    <div class="sf-avatar">@if($studentData->picture_name)
                            <img id="sf-image" src="{{ asset('uploads/' . $studentData->picture_name . '.jpg') }}" alt="Student avatar" onerror="this.style.display='none';document.getElementById('sf-placeholder').style.display='inline-block';">
                            <i id="sf-placeholder" class="fa fa-user" style="display:none" aria-hidden="true"></i>
                        @else
                            <i id="sf-placeholder" class="fa fa-user" aria-hidden="true"></i>
                            <img id="sf-image" alt="Student avatar preview" style="display:none">
                        @endif</div>
                    <label for="file">Replace photograph</label>
                    <input type="file" name="file" id="file" class="form-control @error('file') is-invalid @enderror">
                    @error('file')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    <p>Leave this unchanged if you do not want to replace the photo.</p>
                </div>
            </section>
        </div>
        <div class="panel-card sf-card sf-actions">
            <a href="{{ route('student-list') }}" class="sf-btn">Cancel</a>
            <button type="submit" class="sf-btn sf-submit"><i class="fa fa-check" aria-hidden="true"></i> Save Changes</button>
        </div>
    </form>
</div>
@endsection

@push('custom-scripts')
<script>
(function () {
    var input = document.getElementById('file');
    var image = document.getElementById('sf-image');
    var placeholder = document.getElementById('sf-placeholder');
    var original = image.getAttribute('src');
    var previewUrl = null;
    input.addEventListener('change', function () {
        if (previewUrl) { URL.revokeObjectURL(previewUrl); previewUrl = null; }
        var file = input.files[0];
        if (file && file.type.indexOf('image/') === 0) {
            previewUrl = URL.createObjectURL(file);
            image.src = previewUrl;
            image.style.display = 'block';
            placeholder.style.display = 'none';
        } else if (original) {
            image.src = original;
            image.style.display = 'block';
            placeholder.style.display = 'none';
        } else {
            image.removeAttribute('src');
            image.style.display = 'none';
            placeholder.style.display = 'inline-block';
        }
    });
    image.addEventListener('error', function () {image.style.display='none';placeholder.style.display='inline-block';});
})();
</script>
@endpush

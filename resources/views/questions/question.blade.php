@extends('layouts.admin')
@section('pageTitle', 'Question Upload | EMNEX-CBT')

@push('style')
<style>
.question-upload { min-width:0; }
.question-upload .qu-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:12px; }
 .question-upload .qu-card { position:relative; isolation:isolate; overflow:hidden; display:flex; flex-direction:column; padding:16px; min-width:0; border:0; border-radius:12px; color:#fff; background:linear-gradient(135deg,var(--qu-color),var(--qu-dark)); box-shadow:0 5px 14px rgba(24,43,37,.15); transition:transform .2s ease,box-shadow .2s ease; }
.question-upload .qu-card:nth-child(1) { --qu-color:#087f55; --qu-dark:#07573e; }
.question-upload .qu-card:nth-child(2) { --qu-color:#2868d4; --qu-dark:#19469d; }
.question-upload .qu-card:nth-child(3) { --qu-color:#8249c4; --qu-dark:#563092; }
.question-upload .qu-card:nth-child(4) { --qu-color:#bd5914; --qu-dark:#89380e; }
.question-upload .qu-card::before { content:''; position:absolute; z-index:-1; right:-34px; top:-45px; width:150px; height:150px; border:22px solid rgba(255,255,255,.09); border-radius:50%; pointer-events:none; }
.question-upload .qu-card:hover,.question-upload .qu-card:focus-within { transform:translateY(-3px); box-shadow:0 9px 20px rgba(24,43,37,.22); }
@media(prefers-reduced-motion:reduce) { .question-upload .qu-card { transition:none; } .question-upload .qu-card:hover,.question-upload .qu-card:focus-within { transform:none; } }
.question-upload .qu-top { display:flex; align-items:center; justify-content:space-between; gap:8px; margin-bottom:12px; flex-wrap:wrap; }
.question-upload .qu-icon { width:36px; height:36px; display:grid; place-items:center; border-radius:8px; background:rgba(255,255,255,.16); color:#fff; font-size:18px; flex-shrink:0; }
.question-upload .qu-status { display:inline-flex; align-items:center; gap:4px; font-size:11px; font-weight:600; color:#fff; }
.question-upload .qu-card h2 { color:#fff; font-size:16px; font-weight:700; margin:0 0 8px; line-height:1.3; }
.question-upload .qu-card p { color:#fff; line-height:1.45; font-size:13px; margin:0 0 14px; }
.question-upload .qu-bottom { margin-top:auto; border-top:1px solid rgba(255,255,255,.25); padding-top:11px; }
.question-upload .qu-kind { display:none; }
 .question-upload .qu-action.btn { display:flex; align-items:center; justify-content:center; gap:7px; background:#ffdf68; color:#18382b; border:1px solid #ffdf68; border-radius:7px; padding:9px 8px; font-size:12px; font-weight:700; white-space:normal; box-shadow:0 2px 5px #0002; }
.question-upload .qu-action.btn:hover,.question-upload .qu-action.btn:focus { background:#fff0aa; color:#18382b; border-color:#fff0aa; }
.question-upload .qu-action.btn:focus-visible { outline:2px solid white; outline-offset:3px; }
.question-upload .qu-unavailable { color:#fff; font-size:12px; font-weight:600; display:flex; align-items:center; justify-content:center; gap:6px; padding:9px 8px; background:#0002; border:1px solid #ffffff38; border-radius:7px; }
.question-upload .qu-note { margin-top:14px; padding:10px 14px; display:flex; align-items:flex-start; gap:8px; background:#eaf3ee; border:1px solid #d7e7dd; border-radius:8px; color:#365a4b; line-height:1.5; font-size:13px; }
.question-upload .qu-note > i { margin-top:3px; color:#145c48; }
.question-upload .qu-note strong { margin-right:5px; }
@media(max-width:1050px) { .question-upload .qu-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
@media(max-width:575px) { .question-upload .qu-grid { grid-template-columns:1fr; gap:12px; } }
</style>
@endpush

@section('content')
<div class="question-upload">
    <div class="welcome">
        <div>
            <div class="eyebrow">Examination management / Question bank</div>
            <h1>Question Upload</h1>
            <p>Select the question format you want to use for your examination.</p>
        </div>
    </div>

    <div style="margin-bottom:16px">
        <h2 class="section-heading">Question formats</h2>
        <p class="section-intro">Choose an available format to proceed to question upload.</p>
    </div>

    @php
        $questionFormats = [
            ['title' => 'Multiple Choice Questions (MCQ)', 'description' => 'Select the correct answer from multiple options.', 'icon' => 'fa-list-ul', 'kind' => 'Objective questions', 'available' => true],
            ['title' => 'MCQ + Fill in the Gap', 'description' => 'Combine multiple-choice and missing-word questions.', 'icon' => 'fa-th-list', 'kind' => 'Mixed question format', 'available' => false],
            ['title' => 'Theory Questions', 'description' => 'Open-ended questions with written answers.', 'icon' => 'fa-pencil-square-o', 'kind' => 'Written responses', 'available' => false],
            ['title' => 'Fill in the Gap', 'description' => 'Complete missing words to demonstrate understanding.', 'icon' => 'fa-i-cursor', 'kind' => 'Short responses', 'available' => false],
        ];
    @endphp
    <div class="qu-grid">
        @foreach($questionFormats as $format)
            <article class="panel-card qu-card {{ $format['available'] ? 'is-available' : '' }}">
                <div class="qu-top">
                    <span class="qu-icon"><i class="fa {{ $format['icon'] }}" aria-hidden="true"></i></span>
                    <span class="qu-status">
                        <i class="fa {{ $format['available'] ? 'fa-check-circle' : 'fa-clock-o' }}" aria-hidden="true"></i>
                        {{ $format['available'] ? 'Available' : 'Under development' }}
                    </span>
                </div>
                <h2>{{ $format['title'] }}</h2>
                <p>{{ $format['description'] }}</p>
                <div class="qu-bottom">
                    <span class="qu-kind">{{ $format['kind'] }}</span>
                    @if($format['available'])
                        <a href="{{ route('question-obj-upload') }}" class="btn qu-action">
                            <i class="fa fa-upload" aria-hidden="true"></i> Upload Questions <i class="fa fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    @else
                        <span class="qu-unavailable"><i class="fa fa-lock" aria-hidden="true"></i> Not yet available</span>
                    @endif
                </div>
            </article>
        @endforeach
    </div>

    <div class="qu-note">
        <i class="fa fa-info-circle" aria-hidden="true"></i>
        <div><strong>Question upload availability</strong>Multiple-choice question upload is currently available. The other question formats are still under development.</div>
    </div>
</div>
@endsection

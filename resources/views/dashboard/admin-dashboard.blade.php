@extends('layouts.admin')

@section('pageTitle', 'Dashboard | EMNEX-CBT')

@section('content')
<div class="welcome"><div><div class="eyebrow">Administration workspace</div><h1>Dashboard</h1><p>Welcome back, {{ auth()->user()->name }}. Manage your institution's examinations from one place.</p></div><a class="btn btn-primary" href="{{ route('exam-setting') }}"><i class="fa fa-calendar" aria-hidden="true"></i> Exam settings</a></div>

<div class="stat-grid" aria-label="Institution overview">
<article class="stat-card"><div class="stat-top"><span class="stat-label">Admin Users</span><span class="stat-icon"><i class="fa fa-users" aria-hidden="true"></i></span></div><div class="stat-number">{{ number_format($users->count()) }}</div><a class="stat-link" href="{{ route('users') }}">Manage admins<i class="fa fa-arrow-right" aria-hidden="true"></i></a></article>
<article class="stat-card"><div class="stat-top"><span class="stat-label">Students</span><span class="stat-icon"><i class="fa fa-graduation-cap" aria-hidden="true"></i></span></div><div class="stat-number">{{ number_format($students->count()) }}</div><a class="stat-link" href="{{ route('student-list') }}">View students<i class="fa fa-arrow-right" aria-hidden="true"></i></a></article>
<article class="stat-card"><div class="stat-top"><span class="stat-label">Questions</span><span class="stat-icon"><i class="fa fa-question-circle" aria-hidden="true"></i></span></div><div class="stat-number">{{ number_format($questions->count()) }}</div><a class="stat-link" href="{{ route('question') }}">Manage questions<i class="fa fa-arrow-right" aria-hidden="true"></i></a></article>
<article class="stat-card"><div class="stat-top"><span class="stat-label">Programmes</span><span class="stat-icon"><i class="fa fa-sitemap" aria-hidden="true"></i></span></div><div class="stat-number">{{ number_format($departments->count()) }}</div><a class="stat-link" href="{{ route('college-setup') }}">Manage programmes<i class="fa fa-arrow-right" aria-hidden="true"></i></a></article>
</div>
<h2 class="section-heading">Examination schedule</h2><p class="section-intro">Review scheduled exams and navigate your examination calendar.</p>
<div class="schedule-grid"><section class="panel-card"><h3 class="panel-title">Exam calendar</h3><p class="panel-description">Browse examination dates by month, week or day.</p><div class="calendar-wrap"><div id="calendar"></div></div><p class="schedule-note">To change an official examination date, use Exam Settings.</p></section>
<section class="panel-card"><h3 class="panel-title">Current exam dates</h3><p class="panel-description">Upcoming examinations, nearest date first, followed by past examinations.</p><div id="external-events" class="exam-list" aria-live="polite"><div class="empty-state">Loading examination dates…</div></div></section></div>
@endsection

@push('custom-scripts')
<script>
$(function () {
    var $list = $('#external-events');
    var $calendar = $('#calendar');
    var colors = ['#145c48','#35658a','#76528d','#9b5836','#436b72','#836827'];
    function tooltip($element, event) {
        if (!$.fn.tooltipster) return;
        var $content = $('<div>').append($('<strong>').text(event.title || 'Examination'));
        if (event.description) $content.append($('<div>').text(event.description));
        $element.tooltipster({content:$content, theme:'tooltipster-light', delay:100});
    }
    function message(text) { $list.empty().append($('<div>', {class:'empty-state'}).text(text)); }
    $calendar.fullCalendar({
        header:{left:'prev,next today',center:'title',right:'month,agendaWeek,agendaDay'},
        buttonText:{today:'Today',month:'Month',week:'Week',day:'Day'},
        defaultView:'month', height:'auto', fixedWeekCount:false, weekNumbers:false, navLinks:true,
        editable:false, droppable:false, eventLimit:true,
        eventRender:function(event, element){ tooltip(element,event); }
    });
    $.ajax({url: @json(url('/exam-dates')), method:'GET', dataType:'json'}).done(function(data){
        if (!Array.isArray(data)) { message('Examination dates could not be read.'); return; }
        var events = data.filter(function(event){return event && moment(event.start).isValid();});
        var today = moment().startOf('day');
        events.sort(function(a,b){
            var x=moment(a.start), y=moment(b.start), ap=x.isBefore(today), bp=y.isBefore(today);
            if(ap!==bp) return ap?1:-1;
            return ap ? y.valueOf()-x.valueOf() : x.valueOf()-y.valueOf();
        });
        $list.empty();
        events.forEach(function(event,index){
            var color=colors[index%colors.length];
            event.backgroundColor=color; event.borderColor=color; event.textColor='#fff';
            var $item=$('<div>',{class:'exam-item'}).css('border-left-color',color);
            $item.append($('<strong>').text(event.title || 'Examination'));
            $item.append($('<small>').text(moment(event.start).format('DD MMM YYYY')));
            $list.append($item); tooltip($item,event);
        });
        $calendar.fullCalendar('addEventSource',events);
        if(!events.length) message('No examination dates have been scheduled.');
    }).fail(function(){ message('Unable to load examination dates. Refresh this page to try again.'); });
});
</script>
@endpush

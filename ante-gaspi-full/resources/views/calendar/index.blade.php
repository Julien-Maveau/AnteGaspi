@extends('layouts.app')
@section('title', __('messages.calendar'))

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">
<style>
.ag-calendar-wrap { background:#fff; border-radius:var(--ag-radius); padding:1.5rem; box-shadow:var(--ag-shadow); }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3"><i class="bi bi-calendar3 me-2" style="color:var(--ag-primary)"></i>{{ __('messages.calendar') }}</h1>
    <a href="{{ route('predictions.index') }}" class="btn btn-ag-primary">
        <i class="bi bi-plus-circle me-1"></i>Nouvelle commande
    </a>
</div>

<div class="ag-calendar-wrap">
    <div id="calendar"></div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/locales/fr.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');
    const calendar = new FullCalendar.Calendar(calendarEl, {
        locale: '{{ app()->getLocale() }}',
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,listWeek'
        },
        events: '{{ route("calendar.events") }}',
        eventClick: function(info) {
            if (info.event.url) {
                info.jsEvent.preventDefault();
                window.location.href = info.event.url;
            }
        },
        eventDidMount: function(info) {
            // Tooltip Bootstrap
            info.el.setAttribute('title',
                `Statut: ${info.event.extendedProps.status}\n` +
                `Total: ${info.event.extendedProps.total}\n` +
                `${info.event.extendedProps.items} article(s)`
            );
        },
        height: 'auto',
        firstDay: 1,
    });
    calendar.render();
});
</script>
@endpush

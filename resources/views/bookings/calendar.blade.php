@extends('layouts.app')
@section('content')
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css' rel='stylesheet' />
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Booking Calendar</h1>
    <div id='calendar' class="bg-white rounded-xl shadow p-4"></div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        selectable: true,
        editable: true,
        eventClick: function(info) {
            // Show booking details modal (to be implemented)
            alert('Booking: ' + info.event.title);
        },
        dateClick: function(info) {
            // Quick create booking (to be implemented)
            if(confirm('Create booking for ' + info.dateStr + '?')) {
                // Open booking form modal (to be implemented)
            }
        },
        eventDrop: function(info) {
            // Drag & drop to change booking date (to be implemented)
            alert('Move booking to ' + info.event.startStr);
        },
        events: @json($events),
        eventColor: '#2563eb',
        eventDidMount: function(info) {
            // Color coding by type
            if(info.event.extendedProps.type === 'checkin') {
                info.el.style.backgroundColor = '#22c55e'; // green
            } else if(info.event.extendedProps.type === 'checkout') {
                info.el.style.backgroundColor = '#f59e42'; // orange
            } else if(info.event.extendedProps.type === 'occupied') {
                info.el.style.backgroundColor = '#ef4444'; // red
            }
        }
    });
    calendar.render();
});
</script>
@endsection

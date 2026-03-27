<x-filament-panels::page>
    <div wire:ignore>
        <div id="calendar"></div>
    </div>

    <script>
        window.calendarEvents = @js($this->getEventos());
    </script>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {

                const calendarEl = document.getElementById('calendar')

                const calendar = new FullCalendar.Calendar(calendarEl, {

                    initialView: 'timeGridWeek',

                    height: 'auto',

                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
                    },

                    nowIndicator: true,
                    selectable: true,
                    editable: true,
                    eventResizableFromStart: true,

                    slotMinTime: "07:00:00",
                    slotMaxTime: "19:00:00",
                    slotDuration: "00:15:00",

                    events: window.calendarEvents,

                    eventClick: function(info) {
                        info.jsEvent.preventDefault()
                        if (info.event.url) {
                            window.open(info.event.url, "_self")
                        }
                    },

                  eventDrop: function(info) {
                        $wire.reagendarEvento(
                            info.event.id,
                            info.event.startStr
                        )
                    },

                    eventResize: function(info) {
                        $wire.actualizarDuracionEvento(
                            info.event.id,
                            info.event.startStr,
                            info.event.endStr
                        )
                    }

                })

                calendar.render()
            })
        </script>
    @endpush

    <style>
    #calendar {
        background: #0f172a;
        padding: 25px;
        border-radius: 18px;
        box-shadow: 0 15px 40px rgba(0,0,0,.25);
        color: white;
    }

    .fc {
        color: #e5e7eb;
    }

    .fc-toolbar-title {
        font-size: 22px;
        font-weight: 700;
        color: #f1f5f9;
    }

    .fc-button {
        background: #1e293b !important;
        border: none !important;
        border-radius: 10px !important;
        padding: 6px 12px !important;
        font-weight: 500 !important;
    }

    .fc-button-active {
        background: #3b82f6 !important;
    }

    .fc-event {
        border-radius: 12px !important;
        font-size: 13px;
        padding: 6px 8px;
        font-weight: 500;
        border: none !important;
        box-shadow: 0 4px 10px rgba(0,0,0,.2);
    }

    .fc-timegrid-slot {
        border-color: rgba(255,255,255,0.05);
    }

    .fc-daygrid-day {
        border-color: rgba(255,255,255,0.05);
    }

    .fc-now-indicator {
        border-color: #ef4444;
    }
</style>
</x-filament-panels::page>


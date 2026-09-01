<x-filament-panels::page>
    <div
        wire:ignore
        x-data="{
            calendar: null,
            init() {
                const loadCalendar = () => {
                    const calendarEl = this.$refs.calendar;
                    if (!calendarEl || !window.FullCalendar) return;

                    if (this.calendar) {
                        this.calendar.destroy();
                    }

                    this.calendar = new FullCalendar.Calendar(calendarEl, {
                        initialView: 'timeGridWeek',
                        height: 'auto',
                        locale: 'es',
                        headerToolbar: {
                            left: 'prev,next today',
                            center: 'title',
                            right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
                        },
                        buttonText: {
                            today: 'Hoy',
                            month: 'Mes',
                            week: 'Semana',
                            day: 'Día',
                            list: 'Lista'
                        },
                        nowIndicator: true,
                        selectable: true,
                        editable: true,
                        eventResizableFromStart: true,
                        slotMinTime: '07:00:00',
                        slotMaxTime: '20:00:00',
                        slotDuration: '00:15:00',
                        events: @js($this->getEventos()),
                        eventClick: function(info) {
                            info.jsEvent.preventDefault();
                            if (info.event.url) {
                                window.location.href = info.event.url;
                            }
                        },
                        eventDrop: (info) => {
                            $wire.reagendarEvento(
                                info.event.id,
                                info.event.startStr
                            );
                        },
                        eventResize: (info) => {
                            $wire.actualizarDuracionEvento(
                                info.event.id,
                                info.event.startStr,
                                info.event.endStr
                            );
                        }
                    });

                    this.calendar.render();
                };

                if (window.FullCalendar) {
                    loadCalendar();
                } else {
                    const script = document.createElement('script');
                    script.src = 'https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js';
                    script.onload = () => loadCalendar();
                    document.head.appendChild(script);
                }
            }
        }"
    >
        <div x-ref="calendar" id="calendar"></div>
    </div>

    <style>
        #calendar {
            background: #0f172a;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 15px 40px rgba(0,0,0,.25);
            color: white;
            min-height: 650px;
        }

        .fc {
            color: #e5e7eb;
            font-family: inherit;
        }

        .fc-toolbar-title {
            font-size: 20px;
            font-weight: 700;
            color: #f1f5f9;
        }

        .fc-button {
            background: #1e293b !important;
            border: 1px solid #334155 !important;
            border-radius: 8px !important;
            padding: 6px 14px !important;
            font-weight: 500 !important;
            color: #f8fafc !important;
            transition: all 0.2s ease;
        }

        .fc-button:hover {
            background: #334155 !important;
        }

        .fc-button-active {
            background: #2563eb !important;
            border-color: #3b82f6 !important;
        }

        .fc-event {
            border-radius: 8px !important;
            font-size: 12px;
            padding: 4px 6px;
            font-weight: 500;
            border: none !important;
            box-shadow: 0 2px 6px rgba(0,0,0,.25);
            cursor: pointer;
        }

        .fc-timegrid-slot {
            border-color: rgba(255,255,255,0.08) !important;
        }

        .fc-theme-standard td, .fc-theme-standard th {
            border-color: rgba(255,255,255,0.08) !important;
        }

        .fc-col-header-cell-cushion {
            color: #94a3b8;
            padding: 8px !important;
            text-transform: capitalize;
        }

        .fc-daygrid-day-number {
            color: #cbd5e1;
        }

        .fc-now-indicator {
            border-color: #ef4444 !important;
        }
    </style>
</x-filament-panels::page>

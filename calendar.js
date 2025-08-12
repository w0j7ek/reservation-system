document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');
    const resourceSelect = document.getElementById('resourceSelect');
    const durationInput = document.getElementById('durationInput');
    const loader = document.getElementById('loader');

    function showLoader() { loader.style.display = 'block'; }
    function hideLoader() { loader.style.display = 'none'; }

    function isSlotBusy(info, duration) {
        const start = info.start;
        const end = new Date(start.getTime() + duration * 60000);
        return window.calendar.getEvents().some(ev => {
            return start < ev.end && end > ev.start;
        });
    }

    function exceedsDayLimit(info, duration) {
        const start = info.start;
        const end = new Date(start.getTime() + duration * 60000);
        const dayLimit = new Date(start);
        dayLimit.setHours(20,0,0,0);
        return end > dayLimit;
    }

    window.calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'timeGridWeek',
        locale: 'pl',
        slotMinTime: "08:00:00",
        slotMaxTime: "20:00:00",
        slotDuration: "00:30:00",
        eventMinHeight: 70,
        selectable: true,
        allDaySlot: false,
        footerToolbar: false,
        nowIndicator: true,
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        select: function(info) {
            if (window.calendar.view.type === "dayGridMonth") {
                return;
            }
            if (!resourceSelect.value || resourceSelect.value === "all") {
                showToast("Wybierz konkretny zasób aby rezerwować!");
                return;
            }
            const duration = parseInt(durationInput.value, 10);

            if (isNaN(duration) || duration < 1) {
                showToast("Wpisz poprawną długość rezerwacji (minuty)!");
                return;
            }
            
            const now = new Date();
            
            if (info.start < now) {
                showToast("Nie można rezerwować terminu w przeszłości!");
                return;
            }

            if (exceedsDayLimit(info, duration)) {
                showToast("Nie można zarezerwować na tak długi czas, bo wykracza poza dzień (20:00).");
                return;
            }

            if (isSlotBusy(info, duration)) {
                showToast("Ten termin jest już zajęty!");
                return;
            }
            if (confirm(`Zarezerwować termin ${info.start.toLocaleString()} na ${duration} minut?`)) {
                reserveSlot(resourceSelect.value, info.startStr, duration);
            }
        },
        events: function(fetchInfo, successCallback, failureCallback) {
            showLoader();
            fetch('ajax_fullcalendar.php?resource_id=' + encodeURIComponent(resourceSelect.value))
                .then(res => res.json())
                .then(events => {
                    hideLoader();
                    successCallback(events);
                })
                .catch(() => {
                    hideLoader();
                    failureCallback();
                    showToast("Błąd ładowania kalendarza!");
                });
        },
        eventClick: function(info) {
            if (resourceSelect.value === "all") {
                showToast("Edycja/usuwanie dostępne tylko dla pojedynczego zasobu.");
                return;
            }
            if (!window.IS_ADMIN && info.event.extendedProps.user_id != window.CURRENT_USER_ID) {
                showToast("Nie możesz edytować tej rezerwacji!");
                return;
            }

            const action = prompt(
                "Wpisz 'anuluj' aby anulować rezerwację\nLub wpisz nową długość (minuty), aby zmienić czas:",
                info.event.extendedProps.duration || 30
            );
            if (action === null) return;

            if (action.toLowerCase() === 'anuluj') {
                showLoader();
                fetch('ajax_delete_booking.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `booking_id=${info.event.id}`
                })
                .then(res => res.json())
                .then(data => {
                    hideLoader();
                    if (data.success) {
                        window.calendar.refetchEvents();
                        showToast("Usunięto!");
                    } else {
                        showToast(data.message || "Błąd usuwania!");
                    }
                })
                .catch(() => {
                    hideLoader();
                    showToast("Błąd sieci!");
                });
            } else if (/^\d+$/.test(action)) {
                const newDuration = parseInt(action, 10);

                if (isNaN(newDuration) || newDuration < 1) {
                    showToast("Wpisz poprawną długość rezerwacji (minuty)!");
                    return;
                }
                
                const now = new Date();
                if (info.event.start < now) {
                    showToast("Nie można edytować rezerwacji na przeszły termin!");
                    return;
                }

                const end = new Date(info.event.start.getTime() + newDuration * 60000);
                const dayLimit = new Date(info.event.start);
                dayLimit.setHours(20,0,0,0);
                if (end > dayLimit) {
                    showToast("Nie można zarezerwować na tak długi czas, bo wykracza poza dzień (20:00).");
                    return;
                }

                showLoader();
                fetch('ajax_update_booking.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `booking_id=${info.event.id}&start=${info.event.startStr}&duration=${newDuration}`
                })
                .then(res => res.json())
                .then(data => {
                    hideLoader();
                    if (data.success) {
                        window.calendar.refetchEvents();
                        showToast("Zmieniono!");
                    } else {
                        showToast(data.message || "Błąd edycji!");
                    }
                })
                .catch(() => {
                    hideLoader();
                    showToast("Błąd sieci!");
                });
            } else {
                showToast("Nieprawidłowa akcja!");
            }
        }
    });

    window.calendar.render();

    resourceSelect.addEventListener('change', function() {
        window.calendar.refetchEvents();
    });

    function reserveSlot(resourceId, startStr, duration) {
        showLoader();
        fetch('ajax_reserve.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `resource_id=${encodeURIComponent(resourceId)}&start=${encodeURIComponent(startStr)}&duration=${duration}`
        })
        .then(res => res.json())
        .then(data => {
            hideLoader();
            if (data.success) {
                window.calendar.refetchEvents();
                showToast("Zarezerwowano!");
            } else {
                showToast(data.message || "Błąd rezerwacji!");
            }
        })
        .catch(() => {
            hideLoader();
            showToast("Błąd sieci!");
        });
    }

    function showToast(msg) {
        let toast = document.createElement('div');
        toast.innerText = msg;
        toast.style.cssText = "position:fixed;top:15px;right:15px;background:#333;color:#fff;padding:10px;border-radius:5px;z-index:9999;";
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 2500);
    }
});
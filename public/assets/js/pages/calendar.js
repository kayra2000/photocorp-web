(function () {
    const calendaroffcanvas = new bootstrap.Offcanvas(
        "#calendar-add_edit_event"
    );
    const calendarmodal = new bootstrap.Modal("#calendar-modal");
    let calendevent = null;

    // Round helper
    function getRound(val) {
        return val < 10 ? "0" + val : val;
    }

    function dateformat(dt) {
        const mn = [
            "January",
            "February",
            "March",
            "April",
            "May",
            "June",
            "July",
            "August",
            "September",
            "October",
            "November",
            "December",
        ];
        const d = new Date(dt);
        return `${d.getDate()} ${mn[d.getMonth()]},${d.getFullYear()}`;
    }

    function timeformat(timeStr) {
        if (!timeStr) return "";
        const [hour, minute] = timeStr.split(":");
        const h = parseInt(hour, 10);
        const ampm = h >= 12 ? "PM" : "AM";
        const formattedHour = h % 12 || 12;
        return `${formattedHour}:${minute} ${ampm}`;
    }

    // JWT token fetch
    async function fetchJwtToken() {
        try {
            const res = await fetch("/get-token");
            const data = await res.json();
            if (data.token) return data.token;
            throw new Error("Token not found");
        } catch (err) {
            // alert("Session expired or token fetch failed.");
            localStorage.clear();
            sessionStorage.clear();
            window.location.href = "{{ route('api.login') }}";
            return null;
        }
    }

    document.addEventListener("DOMContentLoaded", async () => {
        const jwtToken = await fetchJwtToken();
        if (!jwtToken) return;

        const calendar = new FullCalendar.Calendar(
            document.getElementById("calendar"),
            {
                themeSystem: "bootstrap",
                initialDate: new Date(),
                slotDuration: "00:10:00",
                navLinks: true,
                height: "auto",
                droppable: true,
                selectable: true,
                selectMirror: true,
                editable: true,
                dayMaxEvents: true,
                handleWindowResize: true,

                headerToolbar: {
                    left: "prev,next today",
                    center: "title",
                    right: "dayGridMonth,timeGridWeek,timeGridDay,listMonth",
                },

                events: function (fetchInfo, successCallback, failureCallback) {
                    const start = fetchInfo.startStr;
                    const end = fetchInfo.endStr;

                    fetch(
                        `${API_BASE_URL}/getCeremony-CalendarData?start=${start}&end=${end}`,
                        {
                            headers: {
                                Authorization: "Bearer " + jwtToken,
                                Accept: "application/json",
                                "X-Company-Id":
                                    sessionStorage.getItem("company_id") ?? "",
                            },
                        }
                    )
                        .then((res) => res.json())
                        .then((data) => {
                            // ✅ FIX: Adjust end dates for FullCalendar's exclusive behavior
                            // const adjustedData = data.map((event) => {
                            //     if (event.end) {
                            //         const endDate = new Date(event.end);
                            //         // If it's a multi-day event (has end date different from start), add 1 day
                            //         const startDate = new Date(event.start);
                            //         if (endDate > startDate) {
                            //             endDate.setDate(endDate.getDate() + 1);
                            //             event.end = endDate
                            //                 .toISOString()
                            //                 .split("T")[0];
                            //         }
                            //     }
                            //     return event;
                            // });
                            console.log("Adjusted events:", data);
                            successCallback(data);
                        })
                        .catch((err) => {
                            console.error("Error loading ceremonies:", err);
                            failureCallback(err);
                        });
                },

                select: function (info) {
                    const sdt = new Date(info.start);
                    const edt = new Date(info.end);
                    document.getElementById(
                        "pc-e-sdate"
                    ).value = `${sdt.getFullYear()}-${getRound(
                        sdt.getMonth() + 1
                    )}-${getRound(sdt.getDate())}`;
                    document.getElementById(
                        "pc-e-edate"
                    ).value = `${edt.getFullYear()}-${getRound(
                        edt.getMonth() + 1
                    )}-${getRound(edt.getDate())}`;
                    calendaroffcanvas.show();
                    calendar.unselect();
                },

                eventClick: function (info) {
                    const event = info.event;
                    const props = event.extendedProps;

                    document.querySelector(".calendar-modal-title").innerHTML =
                        event.title ?? "";
                    document.querySelector(".pc-ceremony-title").innerHTML =
                        event.title ?? "";
                    document.querySelector(".pc-event-customer").innerHTML =
                        props.customerName ?? "";
                           document.querySelector(".pc-event-mobile").innerHTML =
                        props.customerMobile ?? "";
                    document.querySelector(".pc-event-title").innerHTML =
                        props.eventName ?? "";

                    document.querySelector(".pc-event-time").innerHTML =
                        timeformat(props.starttime) +
                        (props.endtime
                            ? " <i class='text-sm'>to</i> " +
                              timeformat(props.endtime)
                            : "");

                    const tableBody = document.querySelector(
                        ".pc-event-service-crew-table"
                    );
                    tableBody.innerHTML = "";

                    if (Array.isArray(props.services)) {
                        props.services.forEach((row) => {
                            const tr = document.createElement("tr");

                            const tdService = document.createElement("td");
                            tdService.innerText = row.service;

                            const tdCrew = document.createElement("td");
                            tdCrew.innerHTML = row.crews;

                            tr.appendChild(tdService);
                            tr.appendChild(tdCrew);
                            tableBody.appendChild(tr);
                        });
                    }

                    // document.querySelector(".pc-event-date").innerHTML =
                    //     dateformat(event.start) +
                    //     (event.end
                    //         ? " <i class='text-sm'>to</i> " +
                    //           dateformat(event.end)
                    //         : "");
                            
                    let startDate = new Date(event.start);
                    let endDate = event.end ? new Date(event.end) : null;
                    
                    if (endDate) {
                        // Subtract 1 day because FullCalendar stores exclusive end
                        endDate.setDate(endDate.getDate() - 1);
                    }
                    
                    // If same day event → show only one date
                    let dateText = dateformat(startDate);
                    
                    if (endDate && startDate.getTime() !== endDate.getTime()) {
                        dateText += " <i class='text-sm'>to</i> " + dateformat(endDate);
                    }
                    
                    document.querySelector(".pc-event-date").innerHTML = dateText;
                    

                    document.querySelector(".pc-event-venue").innerHTML =
                        props.venue ?? "";

                    const locationText = props.location ?? "";
                    document.querySelector(".pc-event-location").innerHTML =
                        locationText;

                    const mapsLink = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(
                        locationText
                    )}`;

                    const viewLocationLink =
                        document.getElementById("viewLocationLink");

                    viewLocationLink.addEventListener("click", function (e) {
                        e.preventDefault();

                        window.open(mapsLink, "_blank");

                        if (locationText.trim() !== "") {
                            navigator.clipboard
                                .writeText(locationText)
                                .then(() => {
                                    console.log(
                                        "Location copied to clipboard!"
                                    );
                                })
                                .catch((err) => {
                                    console.error("Failed to copy: ", err);
                                });
                        }
                    });

                    calendarmodal.show();
                },
            }
        );

        calendar.render();

        // Tweak toolbar button layout
        document.querySelectorAll(".fc-toolbar-chunk").forEach((chunk) => {
            chunk.children[0].classList.remove("btn-group");
            chunk.children[0].classList.add("d-inline-flex");
        });

        // Delete Event
        document
            .getElementById("pc_event_remove")
            ?.addEventListener("click", () => {
                if (!calendevent) return;

                const swalWithBootstrapButtons = Swal.mixin({
                    customClass: {
                        confirmButton: "btn btn-light-success",
                        cancelButton: "btn btn-light-danger",
                    },
                    buttonsStyling: false,
                });

                swalWithBootstrapButtons
                    .fire({
                        title: "Are you sure?",
                        text: "You want to delete this event?",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: "Yes, delete it!",
                        cancelButtonText: "No, cancel!",
                        reverseButtons: true,
                    })
                    .then((result) => {
                        if (result.isConfirmed) {
                            calendevent.remove();
                            calendarmodal.hide();
                            swalWithBootstrapButtons.fire(
                                "Deleted!",
                                "Your Event has been deleted.",
                                "success"
                            );
                        } else {
                            swalWithBootstrapButtons.fire(
                                "Cancelled",
                                "Your Event data is safe.",
                                "error"
                            );
                        }
                    });
            });

        // Add or Update Event
        document
            .getElementById("pc_event_add")
            ?.addEventListener("click", () => {
                const isUpdate =
                    document
                        .getElementById("pc_event_add")
                        .getAttribute("data-pc-action") === "edit";

                const title = document.getElementById("pc-e-title").value;
                const startDate = document.getElementById("pc-e-sdate").value;
                const endDate =
                    document.getElementById("pc-e-edate").value || null;
                const description =
                    document.getElementById("pc-e-description").value;
                const venue = document.getElementById("pc-e-venue").value;
                const className = document.getElementById("pc-e-type").value;

                if (isUpdate && calendevent) calendevent.remove();

                calendar.addEvent({
                    title,
                    start: new Date(startDate),
                    end: endDate ? new Date(endDate) : null,
                    allDay: true,
                    description,
                    venue,
                    className,
                });

                const msg = isUpdate
                    ? "Event updated successfully"
                    : "Event added successfully";
                Swal.fire({
                    icon: "success",
                    title: "Success",
                    text: msg,
                    customClass: { confirmButton: "btn btn-light-primary" },
                    buttonsStyling: false,
                });

                document.getElementById("pc-e-btn-text").innerHTML =
                    '<i class="align-text-bottom me-1 ti ti-calendar-plus"></i> Add';
                document
                    .getElementById("pc_event_add")
                    .setAttribute("data-pc-action", "add");
                calendaroffcanvas.hide();
            });

        // Edit Event
        document
            .getElementById("pc_event_edit")
            ?.addEventListener("click", () => {
                if (!calendevent) return;

                const e = calendevent;

                document.getElementById("pc-e-title").value = e.title ?? "";
                document.getElementById("pc-e-venue").value =
                    e.extendedProps.venue ?? "";
                document.getElementById("pc-e-description").value =
                    e.extendedProps.description ?? "";
                document.getElementById("pc-e-type").value =
                    e.classNames[0] ?? "";

                document.getElementById(
                    "pc-e-sdate"
                ).value = `${e.start.getFullYear()}-${getRound(
                    e.start.getMonth() + 1
                )}-${getRound(e.start.getDate())}`;
                document.getElementById("pc-e-edate").value = e.end
                    ? `${e.end.getFullYear()}-${getRound(
                          e.end.getMonth() + 1
                      )}-${getRound(e.end.getDate())}`
                    : "";

                document.getElementById("pc-e-btn-text").innerHTML =
                    '<i class="align-text-bottom me-1 ti ti-calendar-stats"></i> Update';
                document
                    .getElementById("pc_event_add")
                    .setAttribute("data-pc-action", "edit");

                calendarmodal.hide();
                calendaroffcanvas.show();
            });
    });
})();

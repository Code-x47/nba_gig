@extends('layouts/super_admin_layout')

@section('content')
<?php use \App\Http\Controllers\Controller;?>

<style>
    @media screen AND (max-width:400px) {
        #meeting-header{
            display: block !important;
        }
    }

    #meeting-header{
        display: flex;
    }
</style>
<!-- page content -->
<div id="app-content">
	<!-- Container fluid -->
	<div class="app-content-area">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-12">
					<!-- Page header -->
                    <div id="meeting-header" class="justify-content-between align-items-center mb-5">
                        <div class="mb-2 mb-lg-0">
                            <h3 class="mb-0">Branch Meetings - <span class="counter-value" data-target="{{count($allMeetingsThisMonth)+1}}"></span></h3> 
                        </div>
                        <div> 
                            <a href="javascript:;" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#add-edit-event-modal" id="create-new-event-btn">+ New Meeting</a>
                        </div>
                    </div>
				</div>
			</div>
			<div class="row">
				<div class="col-xl-12 col-lg-12 col-md-12 col-12">
					<!-- Card -->
					<div class="card">
						<div class="row g-0">
							<div class="col-lg-12">
								<div id='calendar'></div>
							</div>
						</div>
						<!-- Calendar -->
					</div>
				</div>
			</div>
		</div>
	</div>
</div>


<!-- Add or Edit Event Modal -->
<div class="modal fade" id="add-edit-event-modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="eventModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="add-edit-event-modal-title">Add Event</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form name="add-event-form" id="add-event-form">
					<div class="mb-3">
						<label class="form-label">Meeting Title</label>
						<input type="text" placeholder="Enter short title of the meeting" name="meeting_title" id="meeting_title" required class="form-control"> 
                    </div>
                    
					<div class="mb-3">
						<label class="form-label">Meeting Starts At</label>
						<div class="input-group">
							<input class="form-control " name="meeting_start_date" id="meetingStart" placeholder="Select Date & Time" data-enabletime=true> <span class="input-group-text"><i class="bi bi-calendar3"></i></span> 
                        </div>
					</div>
					<div class="mb-3">
						<label class="form-label">Meeting Ends At </label>
						<div class="input-group">
							<input class="form-control " name="meeting_end_date" id="meetingEnd" placeholder="Select Date & Time" data-enabletime=true> <span class="input-group-text"><i class="bi bi-calendar3"></i></span> 
                        </div>
					</div>
					<div class="mb-3">
						<label class="form-label">Location</label>
						<input class="form-control " name="meeting_location" id="meeting-location" placeholder="E.g Online or Physical venue address"> 
                    </div>
					<div class="mb-3">
						<label class="form-label">Description</label>
						<textarea class="form-control" name="meeting_description" id="meeting-description" placeholder="Enter meeting details and additional info (if any)" rows="3" spellcheck="false"></textarea>
					</div>
					<div class="">
						<button type="submit" class="btn btn-primary add-event-submit" id="add-new-event-btn">Add Event</button>
						<button type="submit" class="btn btn-primary add-event-submit" id="update-event-btn">Update Event</button>
						<!-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button> -->
						<input type="hidden" id="meeting-id" name="meeting_id" value="" /> </div>
				</form>
			</div>
		</div>
	</div>
</div>
<!-- View Event Modal -->
<div class="modal fade" id="view-event-modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="eventModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="view-event-modal-title">Event Title</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<div class="event-details">
					<div class="mt-0">
						<h5 class="mb-0 text-800"><i class="bi bi-info-square me-2"></i> Description</h5>
						<p class="mb-1 mt-2" id="view-meeting-description"></p>
					</div>
					<div class="mt-4">
						<h5 class="mb-0 text-800"><i class="bi bi-calendar3 me-2"></i> Date and Time</h5>
						<p class="mb-1 mt-2" id="view-event-dates"></p>
					</div>
					<div class="my-4">
						<h5 class="mb-0 text-800"><i class="bi bi-geo-alt me-2"></i> Location</h5>
						<p class="mb-1 mt-2" id="view-meeting-location"></p>
					</div>
				</div>
				<div>
					<button type="submit" class="btn btn-outline-secondary" id="btn-edit-event"><i class="bi bi-pencil"></i> Edit Event</button>
                    <a href="javascript:;" onclick="openAttendance();" data-bs-toggle="modal" data-bs-target="#exampleModalCenter" class="btn btn-outline-dark"><i class="fa-duotone fa-user-check"></i> Open Attendance</a>
					<button type="button" class="btn btn-outline-danger" id="btn-delete-event"><i class="bi bi-x"></i> Delete</button>
					<input type="hidden" id="selected-meeting-id" name="selectedeventid" value="" /> 
                </div>
			</div>
		</div>
	</div>
</div>


<!-- Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body text-center">
                <h4>Coming Soon!</h4>
            </div>
        </div>
    </div>
</div>


<script src="{{url('assets/js/moment.min.js')}}"></script>
<script src="{{url('assets/libs/fullcalendar/main.min.js')}}"></script>
<script src="{{url('assets/libs/flatpickr/dist/flatpickr.min.js')}}"></script>

<script>

        function openAttendance() {
            
        }

        window.MONTH = "{{$month}}";
        // var defaultEvents = [],
        viewEventModal = new bootstrap.Modal(document.getElementById("view-event-modal"), {
            keyboard: !1
        }),
        addEditEventModal = new bootstrap.Modal(document.getElementById("add-edit-event-modal"), {
            keyboard: !1
        }),
        formEvent = document.getElementById("add-event-form"),
        addEventButton = document.getElementById("add-new-event-btn"),
        updateEventButton = document.getElementById("update-event-btn"),
        todayDate = moment().startOf("day"),
        TODAY = window.MONTH+'-01',
        defaultEvents = [
        {
            id: 0,
            title: "Branch General Meeting",
            start: "{{$branchMeetingDate}}T15:00:00",
            end: "{{$branchMeetingDate}}T15:00:00",
            description: "Monthly general meeting for all members.",
            location: "Justice I. A. Umezulike Auditorium, Enugu State High Court Complex",
        }];

        @foreach($allMeetingsThisMonth as $meeting)
            defaultEvents.push({
                id: "{{$meeting->id}}",
                title: "{{$meeting->meeting_title}}",
                // url: "#",
                start: "{{date('Y-m-d', strtotime($meeting->meeting_start_date))}}T{{date('H:i:s', strtotime($meeting->meeting_start_date))}}",
                end: "{{date('Y-m-d', strtotime($meeting->meeting_end_date))}}T{{date('H:i:s', strtotime($meeting->meeting_end_date))}}",
                description: "{{trim($meeting->meeting_description)}}",
                location: "{{$meeting->meeting_location}}",
            })
        @endforeach

    const getInitialView = () => 768 <= window.innerWidth && window.innerWidth < 1200 ? "timeGridWeek" : window.innerWidth <= 768 ? "listMonth" : "dayGridMonth",
        getDateValue = (document.addEventListener("DOMContentLoaded", function() {
            var e = document.getElementById("create-new-event-btn"),
                t = document.getElementById("btn-delete-event"),
                n = document.getElementById("btn-edit-event"),
                l = null,
                d = document.getElementById("drop-remove"),
                a = document.getElementById("calendar"),
                r = new FullCalendar.Calendar(a, {
                    customButtons: {
                        customPrev: {
                            text: 'Prev',
                            click: function() {
                                window.location = "{{$urlHead.'/branch-meetings'}}?month="+window.MONTH+"&t=p";
                            }
                        },
                        customNext: {
                            text: 'Next',
                            click: function() {
                                window.location = "{{$urlHead.'/branch-meetings'}}?month="+window.MONTH+"&t=n";
                            }
                        }
                    },
                    headerToolbar: {
                        // left: "prev,next today",
                        left: "customPrev,customNext",
                        center: "title",
                        right: "dayGridMonth,timeGridWeek,timeGridDay,listMonth"
                    },
                    droppable: !1,
                    height: 900,
                    contentHeight: 800,
                    aspectRatio: 3,
                    nowIndicator: !0,
                    now: TODAY + "T09:25:00",
                    initialView: getInitialView(),
                    initialDate: TODAY,
                    editable: !0,
                    dayMaxEvents: !0,
                    navLinks: !0,
                    // timeZone: 'Africa/Lagos',
                    displayEventTime: !1,
                    
                    drop: function(e) {
                        d.checked && e.draggedEl.parentNode.removeChild(e.draggedEl)
                    },
                    windowResize: function(e) {
                        var t = getInitialView();
                        r.changeView(t)
                    },
                    dateClick: function(e) {
                        u();
                        const start_date3 = flatpickr("#meetingStart", {
                            dateFormat: "Y-m-d H:i",
                            defaultDate: [new Date(e.date)],
                            enableTime: !0,
                            onChange: function(sel_date, date_str) {
                                end_date3.set("minDate", date_str);
                            }
                        });

                        const end_date3 = flatpickr("#meetingEnd", {
                            dateFormat: "Y-m-d H:i",
                            defaultDate: [new Date(e.date)],
                            enableTime: !0,
                            onChange: function(sel_date, date_str) {
                                start_date3.set("maxDate", date_str);
                            }
                        });
                        // document.getElementById("meeting-id").value = defaultEvents.length + 1;
                        addEventButton.removeAttribute("hidden"), updateEventButton.setAttribute("hidden", !0), addEditEventModal.show()
                    },
                    eventClick: function(e) {
                        // console.log(e)
                        if(l = e.event, e.event.url) return !1;
                        var e = l.title,
                            t = void 0 === l.extendedProps.description ? "No Description" : l.extendedProps.description,
                            n = void 0 === l.extendedProps.location ? "No Location" : l.extendedProps.location,
                            d = l.id;
                        document.getElementById("view-event-modal-title").innerHTML = e, document.getElementById("view-event-dates").innerHTML = eventDates(l.start, l.end), document.getElementById("view-meeting-location").innerHTML = n, document.getElementById("view-meeting-description").innerHTML = t, document.getElementById("selected-meeting-id").value = d, viewEventModal.show()
                    },
                    events: defaultEvents
                });
            document.body.contains(e) && e.addEventListener("click", function() {
                u(), l = null, addEventButton.removeAttribute("hidden"), updateEventButton.setAttribute("hidden", !0), document.getElementById("meeting-id").value = ""
            });
            const u = () => {
                document.getElementById("meeting_title").value = "", document.getElementById("meeting-description").value = "", document.getElementById("meeting-location").value = "", document.getElementById("meeting-id").value = "";
                const start_date = flatpickr("#meetingStart", {
                    dateFormat: "Y-m-d H:i",
                    enableTime: !0,
                    onChange: function(sel_date, date_str) {
                        end_date.set("minDate", date_str);
                    }
                });

                const end_date = flatpickr("#meetingEnd", {
                    dateFormat: "Y-m-d H:i",
                    enableTime: !0,
                    onChange: function(sel_date, date_str) {
                        start_date.set("maxDate", date_str);
                    }
                });
                
                l = null, action = ""
            };
            r.render(), document.body.contains(t) && t.addEventListener("click", function(e) {
                var t = document.getElementById("selected-meeting-id").value;
                confirm("Are you sure want to delete this meeting ? It can't be reversed!") && (
                        $.get({
                            url: "{{$urlHead.'/branch-meetings/delete/'}}"+t,
                            beforeSend: function () {
                                $('#cover-spin').css('display','block');
                            },
                            success: function (response) {
                                $('#cover-spin').css('display','none');
                                switch(response) {
                                    case 'success':
                                        r.getEventById(t).remove(), viewEventModal.hide();
                                        iziToast.success({ message: "<b>Meeting deleted!</b>", position: "topCenter", theme: "light", timeout:10000 });
                                        break;
                                    default:
                                        iziToast.error({
                                            title: response,
                                            position: 'topCenter',
                                            theme: 'light',
                                            timeout: 20000,
                                        });
                                }
                            }
                        })
                    )
            }), 
            document.body.contains(n) && n.addEventListener("click", function(e) {
                updateEventButton.removeAttribute("hidden"), addEventButton.setAttribute("hidden", !0);
                var t = l.id,
                    n = l.title,
                    d = void 0 === l.extendedProps.description ? "No Description" : l.extendedProps.description,
                    a = void 0 === l.extendedProps.location ? "No Location" : l.extendedProps.location,
                    i = void 0 === l.start || null === l.start ? "-" : l.start,
                    o = void 0 === l.end || null === l.end ? null : l.end;
                    document.getElementById("add-edit-event-modal-title").innerHTML = "Edit - " + n, document.getElementById("meeting_title").value = n, document.getElementById("meeting-description").value = d, document.getElementById("meeting-location").value = a, document.getElementById("meeting-id").value = t, viewEventModal.hide(), document.getElementById("meetingStart").flatpickr().clear(), document.getElementById("meetingEnd").flatpickr().clear(); 
                    const start_date2 = flatpickr("#meetingStart", {
                        dateFormat: "Y-m-d H:i",
                        defaultDate: [new Date(i)],
                        enableTime: !0,
                        onChange: function(sel_date, date_str) {
                            end_date2.set("minDate", date_str);
                        }
                    });

                    const end_date2 = flatpickr("#meetingEnd", {
                        dateFormat: "Y-m-d H:i",
                        defaultDate: [new Date(o)],
                        enableTime: !0,
                        onChange: function(sel_date, date_str) {
                            start_date2.set("maxDate", date_str);
                        }
                    });
                
                    addEditEventModal.show()
            }), document.body.contains(formEvent) && formEvent.addEventListener("submit", function(e) {
                e.preventDefault();
                    var formData = new FormData(this);

                    $.post({
                        url: "{{$urlHead.'/branch-meetings/add'}}",
                        data: formData,
                        cache: false,
                        contentType: false,
                        processData: false,
                        beforeSend :function(){
                            $('form#add-event-form input').prop('disabled', true);
                            $('form#add-event-form textarea').prop('disabled', true);
                            $(".add-event-submit").attr("disabled","");
                            $(".add-event-submit").removeAttr("type");           
                        },
                        success: function (response) {
                            $('form#add-event-form input').prop('disabled', false);
                            $('form#add-event-form textarea').prop('disabled', false);
                            $(".add-event-submit").removeAttr("disabled");
                            $(".add-event-submit").attr("type","submit");
                            // console.log(response);

                            if($.isEmptyObject(response.error)){
                                // console.log(response);
                                switch(response) {
                                    case 'success':
                                        window.location = "";
                                        break;
                                    default:
                                        showMsgNote('error', response);
                                }

                            }else{
                                printErrorMsg(response.error);
                            }
                        }
                    })
               
                    // addEditEventModal.hide()
            })
        }), e => {
            var e = new Date(e),
                t = "" + ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"][e.getMonth()],
                n = "" + e.getDate(),
                d = e.getFullYear(),
                a = e.getHours() % 24 || 12,
                e = e.getMinutes();
            return t.length < 2 && (t = "0" + t), [(n = n.length < 2 ? "0" + n : n) + " " + t, d + " • " + a + ":" + ("0" + e).slice(-2) + " " + (12 <= a ? "PM" : "AM")].join(", ")
        }),
        eventDates = (e, t) => {
            e = new Date(e.getFullYear(), e.getMonth(), e.getDate(), e.getHours(), e.getMinutes()), t = null == t ? null : new Date(t.getFullYear(), t.getMonth(), t.getDate(), t.getHours(), t.getMinutes());
            return e < t ? "<b>From :</b> " + getDateValue(e) + " <br/><b>To :</b> " + getDateValue(t) : getDateValue(e)
        };

</script>
@endsection
@extends('layouts.app')



@section('content')

    <div class="page-wrapper">

        <div class="row page-titles">

            <div class="col-md-5 align-self-center">

                <h3 class="text-themecolor">{{trans('lang.parking_details')}}</h3>

            </div>



            <div class="col-md-7 align-self-center">

                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{url('/dashboard')}}">{{trans('lang.dashboard')}}</a></li>

                    <li class="breadcrumb-item"><a

                            href="{!! route('parking-list') !!}">{{trans('lang.parking_list')}}</a>

                    </li>

                    <li class="breadcrumb-item active">{{ trans('lang.parking_details')}}



                    </li>

                </ol>

            </div>

        </div>

        <div class="container-fluid">

            <div class="row no_data_found">

                <div class="col-lg-12">

                    <div class="row">

                        <div class="col-lg-4">

                            <div class="row">

                                <div class="col-lg-12 col-md-6">

                                    <div class="card card-block p-card">

                                        <div class="profile-box">

                                            <div class="profile-card rounded">

                                                <img src="" alt="profile-bg"

                                                     class="avatar-100 d-block mx-auto img-fluid mb-3  avatar-rounded user-image">

                                                <h3 class="font-600 text-white text-center parking-name"></h3>

                                                <div class="font-600 text-white text-center mb-3 parking-ratings"></div>



                                            </div>

                                            <div class="pro-content rounded">

                                                <div class="d-flex align-items-center mb-3">

                                                    <div class="p-icon mr-3">

                                                        <i class="fa fa-user"></i>

                                                    </div>

                                                    <p class="mb-0 eml parking-owner"></p>

                                                </div>

                                                <div class="d-flex align-items-center mb-3">

                                                    <div class="p-icon mr-3">

                                                        <i class="fa fa-map-marker"></i>

                                                    </div>

                                                    <p class="mb-0 eml location"></p>

                                                </div>





                                            </div>



                                            <div class="personal-detail">

                                                <h3></h3>

                                                <div class="table-responsive user-list-table">

                                                    <table class="table mb-0">

                                                        <tbody id="parking-detail">

                                                        <tr>

                                                            <td class="py-2 px-0">

                                                                <span

                                                                    class="font-weight-bold w-100">{{trans("lang.assign_to")}}:</span>

                                                            </td>

                                                            <td class="py-2 px-0 assign_to"></td>

                                                        </tr>

                                                        <tr>

                                                            <td class="py-2 px-0">

                                                                <span

                                                                    class="font-weight-bold w-100">{{trans("lang.parking_for")}}:</span>

                                                            </td>

                                                            <td class="py-2 px-0 type"></td>

                                                        </tr>

                                                        <tr>

                                                            <td class="py-2 px-0">

                                                                <span

                                                                    class="font-weight-bold w-100">{{trans("lang.parking_space")}}:</span>

                                                            </td>

                                                            <td class="py-2 px-0 space"></td>

                                                        </tr>

                                                        <tr>
                                                            <td class="py-2 px-0">
                                                                 <span
                                                                     class="font-weight-bold w-100">{{trans("lang.price_hr")}}:</span>
                                                            </td>
                                                            <td class="py-2 px-0 price_hr"></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="py-2 px-0">
                                                                <span
                                                                    class="font-weight-bold w-100">{{trans("lang.price_day")}}:</span>
                                                            </td>
                                                            <td class="py-2 px-0 price_day"></td>
                                                        </tr>

                                                        <tr>

                                                            <td class="py-2 px-0">

                                                                <span

                                                                    class="font-weight-bold w-100">{{trans("lang.status")}}:</span>

                                                            </td>

                                                            <td class="py-2 px-0 enable"></td>

                                                        </tr>

                                                        </tbody>

                                                    </table>

                                                </div>

                                            </div>



                                            <div class="personal-detail">

                                                <h3>{{trans("lang.parking_facilities")}}</h3>

                                                <div class="rules-list">

                                                    <ul id="facilities"></ul>



                                                </div>



                                            </div>



                                            <div class="personal-detail mb-0">

                                                <h3>{{trans("lang.description")}}</h3>

                                                <div class="description"></div>

                                            </div>



                                        </div>

                                    </div>



                                </div>

                            </div>

                        </div>

                        <div class="col-lg-8">

                            <div class="card card-block card-stretch">

                                <div class="card-header">

                                    <h3 class="card-title">{{trans("lang.parking_slots")}}</h3>

                                    <div class="row mt-2 date-time-row">

                                        <div class="col-md-5">

                                            <div class="date-box">

                                                <label class="control-label">{{trans("lang.date")}}</label>

                                                <input type="date" id="booking-date"

                                                       value="<?php echo date('Y-m-d'); ?>">

                                            </div>

                                        </div>

                                        <div class="col-md-7">

                                            <div class="fr-to-box d-flex">

                                                <div class="from-box">

                                                    <label class="control-label">{{trans("lang.from")}}</label>

                                                    <input type="time" id="from-time"

                                                           pattern="^([0-1]?[0-9]|2[0-4]):([0-5][0-9])(:[0-5][0-9])?$">

                                                </div>

                                                <div class="to-box">

                                                    <label class="control-label">{{trans("lang.to")}}</label>

                                                    <input type="time" id="to-time"

                                                           pattern="^([0-1]?[0-9]|2[0-4]):([0-5][0-9])(:[0-5][0-9])?$">

                                                </div>

                                            </div>

                                            <div class="bar-box range-wrap">

                                                <input type="range" value="2" id="duration" name="duration"

                                                       class="duration"

                                                       min="1" max="24">

                                                <label class="control-label">{{trans("lang.duration")}}: <span

                                                        id="selected_uration">2</span> {{trans("lang.hours")}}

                                                    {{trans("lang.hours_min_max")}}

                                                </label>

                                            </div>

                                        </div>

                                    </div>



                                </div>

                                <div class="card-body">



                                    <div class="row slots">

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="form-group col-12 text-center btm-btn doc-footer">

            <a href="{!! route('parking-list') !!}" class="btn btn-default"><i

                    class="fa fa-undo cancel-btn"></i>{{trans('lang.back')}}</a>

        </div>



    </div>



    <div class="modal fade" id="assignUserModal" tabindex="-1" role="dialog" aria-hidden="true">



        <div class="modal-dialog modal-dialog-centered location_modal">



            <div class="modal-content">



                <div class="modal-header">



                    <h5 class="modal-title locationModalTitle">{{trans('lang.assign_to')}}</h5>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                        <span aria-hidden="true">&times;</span>

                    </button>



                </div>



                <div class="modal-body">



                    <form class="">

                        <div class="form-row">



                            <div class="form-group row">

                                <div class="form-group row width-100">

                                    <label class="col-12 control-label">{{trans('lang.security')}}</label>

                                    <div class="col-12">

                                        <select name="security" id="security" class="form-control security">

                                            <option value="">{{ trans("lang.select_security") }}</option>



                                        </select>

                                        <div id="security_error" style="color:red"></div>

                                    </div>

                                </div>

                            </div>

                        </div>



                        <div class="modal-footer">

                            <button type="button" class="btn btn-primary"

                                    id="assign-user-btn">{{trans('lang.submit')}} </button>

                            <button type="button" class="btn btn-primary" data-dismiss="modal"

                                    aria-label="Close">{{trans('lang.close')}} </button>

                        </div>

                    </form>

                </div>

            </div>



        </div>



    </div>



@endsection



@section('scripts')

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>



    <script>

        var database = firebase.firestore();

        var requestId = "{{$id}}";

        var id = requestId;

        var ref = database.collection('facilities');

        var storageRef = firebase.storage().ref('images');

        var storage = firebase.storage();

        var photo = "";

        var fileName = "";

        var userImageFile = '';

        var placeholderImage = "{{ asset('/images/default_user.png') }}";

        var googleMapkey = '';

        var decimal_degits = 0;

        var symbolAtRight = false;

        var currentCurrency = '';

        var refCurrency = database.collection('currency').where('enable', '==', true).limit('1');





        refCurrency.get().then(async function (snapshots) {

            var currencyData = snapshots.docs[0].data();

            currentCurrency = currencyData.symbol;

            decimal_degits = currencyData.decimalDigits;

            if (currencyData.symbolAtRight) {

                symbolAtRight = true;

            }

        });

        var bookedSlot = [];

        var bookedSlotId = [];

        var refBooking = database.collection('booked_parking_order').where('parkingId', '==', id).where('status', 'in', ['placed', 'onGoing']).get().then(async function (snapshot) {

            if (snapshot.docs.length > 0) {

                snapshot.docs.forEach((listval) => {

                    var val = listval.data();

                    date = val.bookingDate.toDate().toDateString();



                    bookedSlot.push(val);

                    bookedSlotId.push(val.parkingSlotId);



                });

            }

        });



        function getTwentyFourFormat(h, timeslot) {



            if (timeslot == "PM" && h > 12) {

                h = parseInt(h) + 12;

            } else if (h < 10 && timeslot == "AM") {



                h = '0' + h;

            }

            return h;

        }



        var currentTime = new Date();

        var hours = currentTime.getHours();

        var minutes = currentTime.getMinutes();

        var seconds = currentTime.getSeconds();



        var formattedTime = hours.toString().padStart(2, '0') + ':' +

            minutes.toString().padStart(2, '0');



        $('#from-time').val(formattedTime);



        var duration = $('#duration').val();

        var totime = (parseInt(formattedTime.split(':')[0]) + parseInt(duration));

        totime = (totime < 10 ? '0' + totime : totime);

        if (totime >= 24) {

            var to = "23:59";

        } else {

            var to = totime + ":" + formattedTime.split(':')[1];



        }

        document.getElementById("to-time").value = to;

 async function getSlotData(triggerEl = null) {
          
            const selectedDate  = $('#booking-date').val();
            let fromTime        = $('#from-time').val();
            let toTime          = $('#to-time').val();
            const durationInput = $('#duration').val();

            let duration = 2;

            if (durationInput !== '') {
                duration = parseInt(durationInput);
                $('#duration').attr('data-range', duration);

                $('#selected_uration').text(
                    duration + ' ' + (duration === 1 ? "{{trans('lang.hour')}}" : "{{trans('lang.hours')}}")
                );
            }
            if (triggerEl) {

                // FROM or DURATION changed → calculate TO
                if ((triggerEl.id === 'from-time' || triggerEl.id === 'duration') && fromTime) {

                    let hour = parseInt(fromTime.split(':')[0]) + duration;

                    if (hour >= 24) {
                        toTime = '23:59';
                    } else {
                        hour = hour < 10 ? '0' + hour : hour;
                        toTime = hour + ':' + fromTime.split(':')[1];
                    }

                    $('#to-time').val(toTime);
                }

                // TO changed → calculate FROM
                if (triggerEl.id === 'to-time' && toTime) {

                    let hour = parseInt(toTime.split(':')[0]) - duration;

                    if (hour < 0) {
                        fromTime = '00:00';
                    } else {
                        hour = hour < 10 ? '0' + hour : hour;
                        fromTime = hour + ':' + toTime.split(':')[1];
                    }

                    $('#from-time').val(fromTime);
                }
            }
            fromTime = $('#from-time').val();
            toTime   = $('#to-time').val();

            if (!selectedDate || !fromTime || !toTime) return;

            const selectedStart = new Date(`${selectedDate} ${fromTime}`);
            const selectedEnd   = new Date(`${selectedDate} ${toTime}`);

            const startTimestamp = firebase.firestore.Timestamp.fromDate(selectedStart);
            const endTimestamp   = firebase.firestore.Timestamp.fromDate(selectedEnd);


           
            $('.parking_slot')
                .text('{{trans("lang.available")}}')
                .addClass('parking-available');

         
            try {

                const snapshot = await database
                    .collection('booked_parking_order')
                    .where('parkingId', '==', id)
                    .where('status', 'in', ['placed', 'onGoing'])
                    .where('bookingStartTime', '<=', endTimestamp) // ✅ only inequality
                    .get();

                snapshot.forEach(doc => {

                    const booking = doc.data();

                    const bookingStart = booking.bookingStartTime.toDate();
                    const bookingEnd   = booking.bookingEndTime.toDate();

                    // ✅ FINAL overlap check (CRITICAL)
                    if (bookingEnd <= selectedStart || bookingStart >= selectedEnd) {
                        return; // no overlap → skip
                    }

                    const bookingRoute = "{{route('parking-bookings.show',':id')}}"
                        .replace(':id', doc.id);

                    $('#' + booking.parkingSlotId)
                        .text('')
                        .removeClass('parking-available')
                        .append('<img src="{{asset('images/car_model_1.png')}}" width="50px">');

                    $('#redirect_' + booking.parkingSlotId)
                        .attr('href', bookingRoute);
                });

            } catch (error) {
                console.error('Error retrieving parking slots:', error);
            }

        }


        $('#booking-date,#from-time,#to-time,#duration').change(async function (e) {



            jQuery("#overlay").show();

            await getSlotData(this);



            jQuery("#overlay").hide();



        });



        $(document).ready(function () {

            jQuery("#overlay").show();

            if (requestId != '') {



                var ref = database.collection('parkings').where("id", "==", id);

                ref.get().then(async function (snapshots) {

                    if (snapshots.docs.length > 0) {

                        var data = snapshots.docs[0].data();

                        getUserName(data.userId);

                        $('.parking-name').text(data.name);

                        if (data.image == '' || data.image == null) {

                            $(".user-image").attr('src', placeholderImage);

                        } else {

                            $(".user-image").attr('src', data.image);

                        }



                        if (data.isEnable) {

                            $('.enable').html('<span class="py-2 px-3 badge badge-success">{{trans("lang.active")}}</span>');

                        } else {

                            $('.enable').html('<span class="py-2 px-3 badge badge-danger">{{trans("lang.inactive")}}</span>');



                        }

                        var rating = 0;

                        if (data.hasOwnProperty('reviewCount') && data.reviewCount && data.reviewCount != "0.0" && data.reviewCount != null && data.hasOwnProperty('reviewSum') && data.reviewSum && data.reviewSum != "0.0" && data.reviewSum != null) {



                            rating = (parseFloat(data.reviewSum) / parseFloat(data.reviewCount));

                        }

                        $('.parking-ratings').html('<span class="badge badge-warning text-white dr-review"><i class="fa fa-star"></i>' + (rating).toFixed(1) + '</span>');



                        $('.location').text(data.address);



                        $('.description').text(data.description);

                        $('.space').text(data.parkingSpace);

                        $('.type').text(data.parkingType + " {{trans('lang.wheeler')}}");



                        var assign_to = await getAssignUserDetails(data.id);



                        $('.assign_to').html(assign_to);



                        var price = 0;
                        if (symbolAtRight == true) {
                            price_hr = parseFloat(data.perHourPrice).toFixed(decimal_degits) + currentCurrency + "/hr";
                            price_day = parseFloat(data.perDayPrice).toFixed(decimal_degits) + currentCurrency + "/day";
                        } else {
                            price_hr = currentCurrency + parseFloat(data.perHourPrice).toFixed(decimal_degits) + "/hr";
                            price_day = currentCurrency + parseFloat(data.perDayPrice).toFixed(decimal_degits) + "/day";

                        }
                        $('.price_hr').text(price_hr);
                        $('.price_day').text(price_day);

                        if (data.facilities) {

                            var html = '';

                            for (var i = 0; i < data.facilities.length; i++) {

                                val = data.facilities[i];

                                html += '<li>';

                                html += '<span class="rule-img"><img  style="width:50px" src=" ' + val.image + ' " /></span>';

                                html += '<span class="font-weight-bold w-100">' + val.name + '</span>';

                                html += '</li>';

                                $('#facilities').html(html);

                            }



                        } else {

                            html += '<tr><td>{{trans("lang.no_facilities_found")}}</td></tr>';

                            $("#facilities").html(html);

                        }
                      
                        var space = data.parkingSpace;
                  

                        var slotHtml = '';



                        for (var i = 1; i <= space; i++) {

                            var slotId = "A-" + i;

                            slotHtml += '<div class="col-lg-3 col-md-3 col-12"><div class="parking-slot-block"><div class="d-flex align-items-center parking-slot-box">';

                            slotHtml += '<a href="javascript:void(0)" id="redirect_' + slotId + '"><span class="slot-number">' + slotId + '</span>';



                            slotHtml += '<span class="slotcar-img parking-available parking_slot" id="A-' + i + '">{{trans("lang.available")}}</span>';



                            slotHtml += '</a></div></div></div>';

                        }

                        $('.slots').append(slotHtml);

                        await getSlotData();


                    } else {

                        $('.no_data_found').html('<p align="center">{{trans("lang.no_data_found")}}</p>');



                    }
                    jQuery("#overlay").hide();

                })

            }





        });



        async function getAssignUserDetails(parkingId) {

            var userName = '';

            await database.collection('users').where('parkingId', '==', parkingId).get().then(async function (snapshot) {

                if (snapshot.docs.length > 0) {

                    var data = snapshot.docs[0].data();

                    userName = data.fullName;



                } else {

                    userName = '{{trans("lang.not_assign")}}';

                }

            });

            return userName;

        }



        function getUserName(userId) {

            database.collection('users').where('id', '==', userId).get().then(async function (snapshot) {



                if (snapshot.docs.length) {

                    var data = snapshot.docs[0].data();

                    $('.parking-owner').text(data.fullName);

                } else {

                    $('.parking-owner').text("{{trans('lang.unknown_user')}}");

                }



            })

        }



        async function getBookingInfo(slotId) {

            var bookingId = '';

            await database.collection('booked_parking_order').where('parkingId', '==', id).where('parkingSlotId', '==', slotId).where('status', '==', 'onGoing').get().then(async function (snapshot) {

                if (snapshot.docs.length > 0) {

                    data = snapshot.docs[0].data();

                    bookingId = data.id;

                }

                return bookingId;



            });

            return bookingId;



        }



        $("#assign-user-btn").click(async function () {



            var security = $('#security').val();

            if (security == '') {

                $('#security_error').text('{{trans("lang.select_security")}}');

                return false;

            }



            var check_flag = true;



            if (id) {

                await database.collection('users').where('parkingId', '==', id).get().then(function (snapshots) {



                    if (snapshots.docs.length > 0) {

                        check_flag = false;

                    }

                });

            }

            if (check_flag) {

                database.collection('users').doc(security).update({

                    'parkingId': id

                }).then(async function (result) {



                    window.location.reload();



                });



            } else {

                $(".error_top").show();

                $(".error_top").html("");

                $(".error_top").append("<p>{{trans('lang.parking_assign_error')}}</p>");

                window.scrollTo(0, 0);

            }





        });



    </script>

@endsection


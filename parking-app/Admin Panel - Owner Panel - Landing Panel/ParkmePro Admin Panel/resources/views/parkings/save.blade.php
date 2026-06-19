@extends('layouts.app')

@section('content')
    <div class="page-wrapper">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h3 class="text-themecolor">{{ trans('lang.parking_plural') }}</h3>
            </div>

            <div class="col-md-7 align-self-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">{{ trans('lang.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{!! route('parking-list') !!}">{{ trans('lang.parking_plural') }}</a>
                    </li>
                    <li class="breadcrumb-item active">
                        {{ $id == '' ? trans('lang.parking_create') : trans('lang.parking_edit') }}
                    </li>
                </ol>
            </div>
        </div>
        <div class="container-fluid">
            <div class="card pb-4">

                <div class="card-body">

                    <div class="error_top"></div>

                    <div class="row restaurant_payout_create">
                        <div class="restaurant_payout_create-inner">
                            <fieldset>
                                <legend>{{ trans('lang.parking_details') }}</legend>
                                @if ($id == '')
                                    <div class="form-group row width-50">
                                        <label class="col-3 control-label">{{ trans('lang.owner') }}<span
                                                class="required-field"></span></label>
                                        <div class="col-7">
                                            <select class="form-control user">
                                                <option value=''>{{ trans('lang.select_owner') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                @endif
                                <div class="form-group row width-50">
                                    <label class="col-3 control-label">{{ trans('lang.name') }}<span
                                            class="required-field"></span></label>
                                    <div class="col-7">
                                        <input type="text" class="form-control name">
                                    </div>
                                </div>

                                <div class="form-group row width-50">
                                    <label class="col-3 control-label">{{ trans('lang.image') }}</label>
                                    <div class="col-7">
                                        <input type="file" name="image" onChange="handleFileSelect(event,'photos')">
                                        <div class="placeholder_img_thumb user_image"></div>
                                        <div id="uploding_image_photos"></div>
                                        <div class="form-group row width-50 vendor_image">
                                            <div class="">
                                                <div id="photos"></div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="form-group row width-50">
                                    <label class="col-3 control-label">{{ trans('lang.address') }}<span
                                            class="required-field"></span></label>
                                    <div class="col-7">
                                        <input type="text" class="form-control location" id="location"
                                            autocomplete="on">
                                    </div>
                                </div>

                                <div class="form-group row width-50">
                                    <label class="col-3 control-label">{{ trans('lang.parking_for') }}<span
                                            class="required-field"></span></label>
                                    <div class="col-7">
                                        <select class="form-control type" id="type">
                                            <option value="">{{ trans('lang.select_parking_type') }}</option>
                                            <option value="4">{{ trans('lang.four_wheel') }}</option>
                                            <option value="2">{{ trans('lang.two_wheel') }}</option>

                                        </select>
                                    </div>
                                </div>


                                <div class="form-group row width-100">
                                    <label class="col-3 control-label">{{ trans('lang.description') }}<span
                                            class="required-field"></span></label>
                                    <div class="col-7">
                                        <textarea rows=5 class="form-control description" id="description"></textarea>
                                    </div>
                                </div>


                                <div class="form-group row width-50">
                                    <label class="col-3 control-label">{{ trans('lang.price_hr') }}<span
                                            class="required-field"></span></label>
                                    <div class="col-7">
                                        <input type="number" class="form-control price_hr" id="price_hr">
                                    </div>
                                </div>
                                <div class="form-group row width-50">
                                    <label class="col-3 control-label">{{ trans('lang.price_day') }}<span
                                            class="required-field"></span></label>
                                    <div class="col-7">
                                        <input type="number" class="form-control price_day" id="price_day">
                                    </div>
                                </div>


                                <div class="form-group row width-50">
                                    <label class="col-3 control-label">{{ trans('lang.parking_space') }}<span
                                            class="required-field"></span></label>
                                    <div class="col-7">
                                        <input type="number" class="form-control space" id="space">
                                    </div>
                                </div>
                                <div class="form-group row width-50">
                                </div>

                                <div class="form-group row width-50">
                                    <div class="form-check">
                                        <input type="checkbox" class="active" id="active">
                                        <label class="col-3 control-label"
                                            for="active">{{ trans('lang.enable') }}</label>
                                    </div>
                                </div>
                                <div class="form-group row width-100">
                                    <label class="col-3 control-label">{{ trans('lang.parking_facilities') }}</label>
                                    <div class="facilities"></div>
                                </div>


                            </fieldset>
                        </div>
                    </div>

                    <div class="form-group col-12 text-center btm-btn">
                        <button type="button" class="btn btn-primary  edit-form-btn"><i class="fa fa-save"></i>
                            {{ trans('lang.save') }}
                        </button>
                        <a href="{!! route('parking-list') !!}" class="btn btn-default"><i
                                class="fa fa-undo"></i>{{ trans('lang.cancel') }}</a>
                    </div>

                </div>

            </div>
        </div>

    </div>
@endsection
<style>
    /* Style the autocomplete list */
    .ui-autocomplete {
        background: #fff;
        border: 1px solid #ccc;
        max-height: 200px;
        overflow-y: auto;
        z-index: 1000 !important;
        list-style-type: none;
        padding: 0;
    }

    /* Style each suggestion item */
    .ui-autocomplete li {
        padding: 5px;
        border-bottom: 1px solid #ddd;
        cursor: pointer;
    }

    /* Highlight on hover */
    .ui-autocomplete li:hover {
        background-color: #f5f5f5;
    }

    /* Remove border for the last item */
    .ui-autocomplete li:last-child {
        border-bottom: none;
    }
</style>
@section('scripts')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ asset('js/leaflet/jquery-ui.js') }}"></script>

    <script>
        var database = firebase.firestore();
        var requestId = "{{ $id }}";
        var id = (requestId == '') ? database.collection("tmp").doc().id : requestId;
        var ref = database.collection('facilities').where('isEnable', '==', true);
        var storageRef = firebase.storage().ref('images');
        var storage = firebase.storage();
        var photo = "";
        var fileName = "";
        var userImageFile = '';
        var placeholderImage = "{{ asset('/images/default_user.png') }}";
        var googleMapkey = '';
        var subscriptionModel = false;
        var photocount = 0;
        var existing_photos = []; // Existing image URLs (loaded on edit, no upload needed)
        var new_photos = []; // New base64 images (to be uploaded)
        var new_photos_filenames = []; // Filenames for new images
        var images_to_delete = []; // Firebase refs for old images to delete on save
        var businessModel = database.collection('settings').doc("globalKey");
        businessModel.get().then(async function(snapshots) {
            var businessModelSettings = snapshots.data();
            if (businessModelSettings && businessModelSettings.hasOwnProperty('subscription_model') &&
                businessModelSettings.subscription_model == true) {
                subscriptionModel = true;
            }
        });
        var mapType = '';
        database.collection('settings').doc('global').get().then(async function(snapshots) {
            var data = snapshots.data();
            if (data && data.selectedMapType && data.selectedMapType == "osm") {
                mapType = "OFFLINE";
            }
        });
        ref.get().then(async function(snapshots) {
            checkbox = '';
            snapshots.docs.forEach((listval) => {
                var data = listval.data();
                checkbox = checkbox +
                    '<div class="form-check width-100"><input type="checkbox" name="parking_facility" class="parking_facility" id="' +
                    data.id + '" data-name="' + data.name + '" data-image="' + data.image +
                    '" data-enable="' + data.isEnable + '"><label class="col-3 control-label" for="' +
                    data.id + '" >' + data.name + '</label></div>';
            })
            $('.facilities').html(checkbox);
        });
        database.collection('users').where('role', '==', 'owner').get().then(async function(snapshot) {
            snapshot.docs.forEach((listval) => {
                var data = listval.data();
                $('.user').append($("<option></option>")
                    .attr("value", data.id)
                    .text(data.fullName));
            })
            $('.user').select2();
        })
        $(document).ready(function() {
            if (requestId != '') {
                jQuery("#overlay").show();
                var ref = database.collection('parkings').where("id", "==", id);
                ref.get().then(async function(snapshots) {
                    var data = snapshots.docs[0].data();
                    if (data.images && Array.isArray(data.images)) {

                        data.images.forEach((imgUrl, index) => {

                            photocount++;

                            // show image preview
                            let html = `
                                <span class="image-item" id="photo_${photocount}">
                                    <span class="remove-btn" 
                                        data-id="${photocount}" 
                                        data-img="${imgUrl}">
                                        <i class="fa fa-remove"></i>
                                    </span>
                                    <img src="${imgUrl}" width="100px">
                                </span>
                            `;

                            $("#photos").append(html);

                            existing_photos.push(imgUrl);
                        });
                    }
                    $('.name').val(data.name);
                   
                    if (data.isEnable) {
                        $('.active').prop('checked', true);
                    }
                    $('.location').val(data.address).attr('lat', data.location.latitude).attr('lng',
                        data.location.longitude);
                    $('.description').val(data.description);
                    $('.space').val(data.parkingSpace);
                    $('.type').val(data.parkingType);
                    $('.price_hr').val(data.perHourPrice);
                    $('.price_day').val(data.perDayPrice);
                    if (data.facilities) {
                        for (var i = 0; i < data.facilities.length; i++) {
                            val = data.facilities[i];
                            $('#' + val.id).prop('checked', true);
                        }
                    }

                    jQuery("#overlay").hide();
                })
            }

        });

        function initialize() {

            if (mapType == "OFFLINE") {
                $("#location").autocomplete({
                    source: function(request, response) {
                        $.getJSON("https://nominatim.openstreetmap.org/search", {
                            format: "json",
                            q: request.term,
                            addressdetails: 1,
                            limit: 5
                        }, function(data) {
                            response($.map(data, function(item) {
                                return {
                                    label: item.display_name,
                                    value: item.display_name,
                                    lat: item.lat,
                                    lon: item.lon,
                                    address: item.address
                                };
                            }));
                        });
                    },
                    select: function(event, ui) {
                        $("#location").val(ui.item.value).attr('lat', ui.item.lat).attr('lng', ui.item.lon)
                            .attr('country', ui.item.address.country || '');
                    }
                });
            } else {
                var input = document.getElementById('location');
                autocomplete = new google.maps.places.Autocomplete(input);
                autocomplete.addListener('place_changed', function() {
                    var place = autocomplete.getPlace();
                    latitude = parseFloat(place.geometry.location.lat());
                    longitude = parseFloat(place.geometry.location.lng());
                    let country = '';
                    place.address_components.forEach(component => {
                        if (component.types.includes('country')) {
                            country = component.long_name;
                        }
                    });


                    $("#location").val(place.formatted_address).attr('lat', latitude).attr('lng', longitude).attr(
                        'country', country);

                });
            }


        }

        $(".edit-form-btn").click(async function() {

            var enable = $(".active").is(':checked') ? true : false;
            var name = $(".name").val();
            var address = $('.location').val();
            var lat = parseFloat($('.location').attr('lat'));
            var long = parseFloat($('.location').attr('lng'));
            var location = {
                'latitude': lat,
                'longitude': long
            };
            var description = $('.description').val();
            var parkingSpace = $('.space').val();
            var parkingPrice_hr = $('.price_hr').val();
            var parkingPrice_day = $('.price_day').val();
            var parkingType = $('.type').val();
            var facilities = [];
            var bookmarkedUser = [];
            var userId = $('.user').val();
            var checkboxes = document.getElementsByClassName('parking_facility');
            var country = $('.location').attr('country') || '';
            for (var i = 0; i < checkboxes.length; i++) {
                if (checkboxes[i].checked) {
                    fName = checkboxes[i].dataset.name;
                    fImage = checkboxes[i].dataset.image;
                    fIsEnable = checkboxes[i].dataset.enable;
                    if (fIsEnable == "true") {
                        fIsEnable = true;
                    } else {
                        fIsEnable = false;
                    }
                    fId = checkboxes[i].id;
                    val = {
                        'name': fName,
                        'image': fImage,
                        'isEnable': fIsEnable,
                        'id': fId
                    };
                    facilities.push(val);

                }
            }
            if (name == '') {
                $(".error_top").show();
                $(".error_top").html("");
                $(".error_top").append("<p>{{ trans('lang.parking_name_error') }}</p>");
                window.scrollTo(0, 0);
            } else if (requestId == '' && userId == '') {
                $(".error_top").show();
                $(".error_top").html("");
                $(".error_top").append("<p>{{ trans('lang.select_owner') }}</p>");
                window.scrollTo(0, 0);

            } else if (address == '') {
                $(".error_top").show();
                $(".error_top").html("");
                $(".error_top").append("<p>{{ trans('lang.parking_address_error') }}</p>");
                window.scrollTo(0, 0);

            } else if (description == '') {
                $(".error_top").show();
                $(".error_top").html("");
                $(".error_top").append("<p>{{ trans('lang.parking_description_error') }}</p>");
                window.scrollTo(0, 0);

            } else if (parkingSpace == '') {
                $(".error_top").show();
                $(".error_top").html("");
                $(".error_top").append("<p>{{ trans('lang.parking_space_error') }}</p>");
                window.scrollTo(0, 0);

            } else if (parkingType == '') {
                $(".error_top").show();
                $(".error_top").html("");
                $(".error_top").append("<p>{{ trans('lang.parking_type_error') }}</p>");
                window.scrollTo(0, 0);

            } else if (parkingPrice_hr == '') {
                $(".error_top").show();
                $(".error_top").html("");
                $(".error_top").append("<p>{{ trans('lang.parking_price_hr_error') }}</p>");
                window.scrollTo(0, 0);

            } else if (parkingPrice_day == '') {
                $(".error_top").show();
                $(".error_top").html("");
                $(".error_top").append("<p>{{ trans('lang.parking_price_day_error') }}</p>");
                window.scrollTo(0, 0);
            } else {

                jQuery("#overlay").show();
                if (requestId == '') {
                    var snapshot = await database.collection('users').doc(userId).get();
                    var userData = '';
                    if (snapshot.exists) {
                        userData = snapshot.data();
                    }
                    var subscription_plan = userData != '' && userData.subscription_plan ? userData
                        .subscription_plan : null;
                    var subscriptionPlanId = userData != '' && userData.subscriptionPlanId ? userData
                        .subscriptionPlanId : null;
                    var subscriptionExpiryDate = userData != '' && userData.subscriptionExpiryDate ? userData
                        .subscriptionExpiryDate : null;
                    var subscriptionTotalOrders = userData != '' && userData.subscriptionTotalOrders ? userData
                        .subscriptionTotalOrders : null;

                    if (subscriptionModel == true) {
                        if (userData && userData.subscriptionPlanId && userData.hasOwnProperty(
                                'subscriptionPlanId') && userData.subscriptionPlanId != '' && userData
                            .subscriptionPlanId != null) {
                            var parkingsnapshots = await database.collection('parkings').where('userId', '==',
                                userId).get();
                            var totalParkings = parkingsnapshots.docs.length;
                            var itemLimit = userData.subscription_plan?.itemLimit;
                            if (itemLimit !== "-1" && Number(totalParkings) >= Number(itemLimit)) {
                                $(".error_top").show().html(
                                    "<p>{{ trans('lang.parking_limit_exceed_error') }}</p>");
                                window.scrollTo(0, 0);
                                jQuery("#overlay").hide();
                                return;
                            }
                        }
                    }
                }
                requestId == '' ?
                    storeImageData().then(IMG => {
                        geoFirestore.collection('parkings').doc(id).set({
                            'id': id,
                            'isEnable': enable,
                            'name': name,
                            'images': IMG,
                            'address': address,
                            coordinates: new firebase.firestore.GeoPoint(lat, long),
                            'location': location,
                            'description': description,
                            'facilities': facilities,
                            'parkingSpace': parkingSpace,
                            'parkingType': parkingType,
                            'perHourPrice': parkingPrice_hr,
                            'perDayPrice': parkingPrice_day,
                            'reviewCount': '0.0',
                            'reviewSum': '0.0',
                            'userId': userId,
                            'bookmarkedUser': bookmarkedUser,
                            'subscription_plan': subscription_plan,
                            'subscriptionPlanId': subscriptionPlanId,
                            'subscriptionExpiryDate': subscriptionExpiryDate,
                            'subscriptionTotalOrders': subscriptionTotalOrders,
                            'country': country
                        }).then(function(result) {

                            updatePositionKey(id);

                        }).catch(function(error) {
                            jQuery("#overlay").hide();
                            $(".error_top").show();
                            $(".error_top").html("");
                            $(".error_top").append("<p>" + error + "</p>");
                        })
                    }) :
                    storeImageData().then(IMG => {
                        geoFirestore.collection('parkings').doc(id).update({
                            'isEnable': enable,
                            'name': name,
                            'images': IMG,
                            coordinates: new firebase.firestore.GeoPoint(lat, long),
                            'address': address,
                            'location': location,
                            'description': description,
                            'facilities': facilities,
                            'parkingSpace': parkingSpace,
                            'parkingType': parkingType,
                            'perHourPrice': parkingPrice_hr,
                            'perDayPrice': parkingPrice_day,
                        }).then(async function(result) {
                            if (images_to_delete.length > 0) {
                                await Promise.all(images_to_delete.map(ref => ref.delete()));
                            }
                            updatePositionKey(id);

                        }).catch(function(error) {
                            jQuery("#overlay").hide();
                            $(".error_top").show();
                            $(".error_top").html("");
                            $(".error_top").append("<p>" + error + "</p>");
                        })
                    })
            }
        });

        async function updatePositionKey(id) {

            var docRef = geoFirestore.collection('parkings').where("id", "==", id);

            await docRef.get().then(async function(snapshots) {
                var data = snapshots.docs[0].data();
                const newPositionData = data.g;

                database.collection('parkings').doc(data.id).update({
                        position: newPositionData,
                        g: firebase.firestore.FieldValue.delete(),
                        coordinates: firebase.firestore.FieldValue.delete(),
                    })
                    .then(() => {
                        window.location.href = '{{ route('parking-list') }}';
                    }).catch((error) => {
                        console.error("Error updating document:", error);
                    });

            });

        }
        async function storeImageData() {
            var finalPhotos = existing_photos; // Start with existing URLs (no upload needed)
            if (new_photos.length > 0) {
                // ADDED: Upload only new images (base64)
                const photoPromises = new_photos.map(async (resPhoto, index) => {
                    resPhoto = resPhoto.replace(/^data:image\/[a-z]+;base64,/, "");
                    const uploadTask = await storageRef.child(new_photos_filenames[index]).putString(
                        resPhoto, 'base64', {
                            contentType: 'image/jpg'
                        });
                    const downloadURL = await uploadTask.ref.getDownloadURL();
                    return {
                        index,
                        downloadURL
                    };
                });
                const photoResults = await Promise.all(photoPromises);
                photoResults.sort((a, b) => a.index - b.index);
                const uploadedPhotos = photoResults.map(photo => photo.downloadURL);
                finalPhotos = [...finalPhotos, ...uploadedPhotos]; // Append new URLs to final array
            }
            return finalPhotos; // Return array of all image URLs
        }

        // CHANGED: Modified to handle new images only (push to new_photos), validate file type, and set data-status="new"
        function handleFileSelect(evt, type) {
            var f = evt.target.files[0];
            // ADDED: Validate file type (only images)
            var allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif)$/i;
            if (!allowedExtensions.exec(f.name)) {
                $(".error_top").show();
                $(".error_top").html("");
                $(".error_top").append("<p>Error: Invalid image type (only jpg, jpeg, png, gif allowed)</p>");
                window.scrollTo(0, 0);
                evt.target.value = ''; // Clear input
                return;
            }
            var reader = new FileReader();
            reader.onload = (function(theFile) {
                return function(e) {
                    var filePayload = e.target.result;
                    var hash = CryptoJS.SHA256(Math.random() + CryptoJS.SHA256(filePayload));
                    var val = f.name;
                    var ext = val.split('.')[1];
                    var docName = val.split('fakepath')[1];
                    var filename = (f.name).replace(/C:\\fakepath\\/i, '')
                    var timestamp = Number(new Date());
                    var filename = filename.split('.')[0] + "_" + timestamp + '.' + ext;
                    photo = filePayload;
                    if (photo) {
                        if (type == 'photos') {
                            photocount++;
                            photos_html = '<span class="image-item" id="photo_' + photocount +
                                '"><span class="remove-btn" data-id="' + photocount + '" data-img="' + photo +
                                '" data-status="new"><i class="fa fa-remove"></i></span><img width="100px" id="" height="auto" src="' +
                                photo + '"></span>'; // ADDED: data-status="new"
                            $("#photos").append(photos_html);
                            // ADDED: Push to new_photos (base64) and new filenames (for upload)
                            new_photos.push(photo);
                            new_photos_filenames.push(filename);
                        }
                    }
                };
            })(f);
            reader.readAsDataURL(f);
        }


        // ADDED: New remove handler for images (distinguish old vs new, add old to delete list)
        $(document).on("click", ".remove-btn", function() {
            var id = $(this).attr('data-id');
            var photo_remove = $(this).attr('data-img');
            var status = $(this).attr('data-status');
            $("#photo_" + id).remove();
            if (status == "old") {
                // ADDED: For old images, add Firebase ref to delete list (delete on save)
                images_to_delete.push(firebase.storage().refFromURL(photo_remove));
                // Remove from existing_photos
                const index = existing_photos.indexOf(photo_remove);
                if (index > -1) {
                    existing_photos.splice(index, 1);
                }
            } else if (status == "new") {
                // ADDED: For new images, just remove from new arrays (no Firebase delete needed)
                const index = new_photos.indexOf(photo_remove);
                if (index > -1) {
                    new_photos.splice(index, 1);
                    new_photos_filenames.splice(index, 1);
                }
            }
        });
    </script>
@endsection

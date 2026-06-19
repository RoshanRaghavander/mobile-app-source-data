@extends('user.layouts.master')

@section('breadcrumb')
    @include('user.components.breadcrumb',['breadcrumbs' => [
        [
            'name'  => __("Dashboard"),
            'url'   => setRoute("user.dashboard"),
        ]
    ], 'active' => __("My Address")])
@endsection

@section('content')

<div class="dashboard-area mt-10">
    <div class="dashboard-header-wrapper">
        <h3 class="title">{{ __("Saved Addresses") }}</h3>
        <button data-bs-toggle="modal" data-bs-target=".address_add_modal" class="btn--base small my-address-add-btn">{{ __("Add New") }} <i class="fas fa-plus-circle ms-1"></i></button>
    </div>

    <div class="row mb-30-none results">
        @forelse ($my_address as $item)
            <div class="col-lg-4 mb-30 my-address-item-col">
                <div class="my-address-item">
                    <div class="icon-wrapper">
                        <span class="icon-box"><i class="fas fa-home"></i></span>
                        <div class="title-wrapper">
                            <h4 class="title">
                                {{ __("$item->address_type") }}
                            </h4>
                            <p>{{ $item->address }}</p>
                        </div>
                    </div>
                    <div class="my-address-btn-area">
                        <button id="address_edit" data-id="{{ $item->id }}" data-bs-toggle="modal" data-bs-target=".address_edit_modal"><i class="las la-edit"></i></button>
                        <button class="address-delete-btn" data-id="{{ $item->id }}"><i class="las la-trash-alt"></i></button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-lg-12">
                <div class="alert alert-primary text-center">
                    {{ __("No Record Found!") }}
                </div>
            </div>
        @endforelse
    </div>
</div>



<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    start add address Modal
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<div class="modal fade bd-example-modal-lg address_add_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" id="mySmallModalLabel">
      <div class="modal-content">
        <div class="payment-form-modal-wrapper">
            <form action="{{ route('user.my.address.store') }}" class="payment-form-form" method="POST">
                @csrf
                <div class="row">
                    <div class="col-lg-12 form-group">
                        <div class="date-select-wrapper">
                            <h4 class="title"><i class="fas fa-pen-nib"></i> {{ __("Save Your Address") }} </h4>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="row justify-content-center mb-10-none">
                                    <div class="col-lg-12 form-group">
                                        <label><i class="fas fa-map-marked-alt text--base me-1"></i>{{ __("Full Address") }} <span class="text--base">*</span></label>
                                        <input type="text" name="address" class="form--control" placeholder="{{ __('Type..') }}">
                                    </div>
                                    <div class="col-lg-12 form-group">
                                        <label><i class="fas fa-building text--base me-1"></i> {{ __("Flat / Building / Landmark") }} </label>
                                        <input type="text" name="landmark" class="form--control" placeholder="{{ __('House Number') }}">
                                    </div>
                                    <div class="col-lg-12 form-group">
                                        <label><i class="fas fa-phone text--base me-1"></i> {{ __("Phone") }} <span class="text--base">*</span></label>
                                        <input type="text" name="mobile" class="form--control" placeholder="{{ __("Type Phone Number") }}">
                                    </div>
                                    <div class="col-lg-12 form-group">
                                        <label><i class="fas fa-check-circle text--base me-1"></i> {{ __("Save As") }} <span class="text--base">*</span></label>
                                        <select class="form--control select2-basic" name="address_type">
                                            <option value="0">{{ __("Select") }}</option>
                                            <option value="Home">{{ __("Home") }}</option>
                                            <option value="Work">{{ __("Work") }}</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-12 form-group">
                                        <label><i class="fas fa-link text--base me-1"></i> {{ __("Google embeded link") }} <span class="text--base">(<a href="https://developers.google.com/maps/documentation/embed/embedding-map" target="_blank">{{ __("Learn More") }} </a>)</span> <span class="text--base">*</span></label>
                                        <textarea name="google_map" id="" cols="30" rows="4"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                <button type="submit" class="btn--base small">{{ __("Confirm") }} <i class="fas fa-check-circle ms-1"></i></button>
                    </div>
                </div>
            </form>
        </div>
      </div>
    </div>
  </div>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End add address Modal
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->

<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    start edit address Modal
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<div class="modal fade bd-example-modal-lg address_edit_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" id="mySmallModalLabel">
      <div class="modal-content">
        <div class="payment-form-modal-wrapper">
            <form action="{{ route('user.my.address.update') }}" id="address_edit_form" class="payment-form-form" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-lg-12 form-group">
                        <div class="date-select-wrapper">
                            <h4 class="title"><i class="fas fa-pen-nib"></i> {{ __("Edit Your Address") }} </h4>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="row justify-content-center mb-10-none">
                                    <input type="hidden" name="target" id="target">
                                    <div class="col-lg-12 form-group">
                                        <label><i class="fas fa-map-marked-alt text--base me-1"></i> {{ __("Full Address") }} <span class="text--base">*</span></label>
                                        <input type="text" name="address" class="form--control" placeholder="Type.." value="">
                                    </div>
                                    <div class="col-lg-12 form-group">
                                        <label><i class="fas fa-building text--base me-1"></i> {{ __("Flat / Building / Landmark") }} </label>
                                        <input type="text" name="landmark" class="form--control" placeholder="House Number" value="">
                                    </div>
                                    <div class="col-lg-12 form-group">
                                        <label><i class="fas fa-building text--base me-1"></i> {{ __("Phone") }} <span class="text--base">*</span></label>
                                        <input type="text" name="mobile" class="form--control" placeholder="Type Phone Number" value="">
                                    </div>
                                    <div class="col-lg-12 form-group">
                                        <label><i class="fas fa-check-circle text--base me-1"></i> {{ __("Save As") }} <span class="text--base">*</span></label>
                                        <select class="form--control select2-basic" name="address_type" id="address_type">

                                        </select>
                                    </div>
                                    <div class="col-lg-12 form-group">
                                        <label><i class="fas fa-link text--base me-1"></i> {{ __("Google embeded link") }} <span class="text--base">(<a href="https://developers.google.com/maps/documentation/embed/embedding-map" target="_blank">{{ __("Learn More") }} </a>)</span> <span class="text--base">*</span></label>
                                        <textarea name="google_map" id="" cols="30" rows="7"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <button type="submit" class="btn--base small">{{ __("Confirm") }} <i class="fas fa-check-circle ms-1"></i></button>
                    </div>
                </div>
            </form>
        </div>
      </div>
    </div>
  </div>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End edit address Modal
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


@endsection


@push("script")
    <script>

    var _token = "{{ csrf_token() }}";

        $(document).on("click",'#address_edit',function(e) {
            e.preventDefault();
            let data_id = $(this).data('id');
            $('#target').val(data_id);

            $.ajax({
                type: "post",
                url: "{{ route('user.my.address.edit') }}",
                data: {_token:_token,data_id:data_id},
                dataType:'json',
                success: function(response) {
                    if (response) {
                        console.log(response.address_type);
                        $('#address_edit_form input[name="address"]').val(response.address.address);
                        $('#address_edit_form input[name="landmark"]').val(response.address.landmark);
                        $('#address_edit_form input[name="mobile"]').val(response.address.mobile);
                        $('#address_edit_form textarea[name="google_map"]').val(response.address.google_map);
                        $('#address_type').html(response.address_type);

                    }
                }
            });

        });



        $(".address-delete-btn").click(function(){

            var actionRoute =  "{{ setRoute('user.my.address.delete') }}";
            var target = $(this).data('id');
            var message     = "Are you sure to delete this address";

            openAlertModal(actionRoute,target,message);

        });

    </script>
@endpush

@extends('layouts.app')

@section('content')
<div class="page-wrapper">
    <div class="row page-titles">

        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor userTitle">{{trans('lang.user_plural')}}</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/dashboard')}}">{{trans('lang.dashboard')}}</a></li>
                <li class="breadcrumb-item"><a href="{!! route('users') !!}">{{trans('lang.user_plural')}}</a>
                </li>
                <li class="breadcrumb-item active">{{trans('lang.user_details')}}</li>
            </ol>
        </div>

    </div>

    <div class="container-fluid">

        <div class="row">
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="row">
                            <div class="col-lg-12 col-md-6">
                                <div class="card card-block p-card">
                                    <div class="profile-box">
                                        <div class="profile-card rounded">
                                            <img src="https://goride.siswebapp.com/images/default_user.png"
                                                alt="profile-bg"
                                                class="avatar-100 d-block mx-auto img-fluid mb-3  avatar-rounded user-image">
                                            <h3 class="font-600 text-white text-center user-name"></h3>
                                            <div class="font-600 text-white text-center mb-3 user-total-ratings"></div>
                                            <h3
                                                class="font-600 text-white text-center mb-5 user-wallet wallet_transactions_div d-none">
                                            </h3>
                                            <a href="javascript:void(0)" data-toggle="modal"
                                                data-target="#addWalletModal"
                                                class="ml-3 mb-2 text-white add-wallate btn btn-sm btn-success wallet_transactions_div d-none"><i
                                                    class="fa fa-plus"></i>{{trans("lang.add_wallet_amount")}}
                                            </a>
                                            <a href="javascript:void(0)" data-toggle="modal"
                                                data-target="#addVehicleModel" id="add_vehicle_btn"
                                                class="ml-3 mb-2 text-white add-wallate btn btn-sm btn-success d-none"><i
                                                    class="fa fa-plus"></i>{{trans("lang.add_vehicle")}}</a>

                                            <a href="javascript:void(0)" data-toggle="modal"
                                                data-target="#changeSubscriptionModal"
                                                class="ml-3 mb-2 text-white change-plan btn btn-sm btn-success d-none check_subscription_role">{{trans("lang.change_subscription_plan")}}</a>

                                        </div>
                                        <div class="pro-content rounded">
                                            <div class="d-flex align-items-center mb-3">
                                                <div class="p-icon mr-3">
                                                    <i class="fa fa-envelope"></i>
                                                </div>
                                                <p class="mb-0 eml user-email"></p>
                                            </div>
                                            <div class="d-flex align-items-center mb-3">
                                                <div class="p-icon mr-3">
                                                    <i class="fa fa-phone"></i>
                                                </div>
                                                <p class="mb-0 user-phone"></p>
                                            </div>
                                            <div class="d-flex align-items-center mb-3">
                                                <div class="p-icon mr-3">
                                                    <i class="fa fa-birthday-cake"></i>
                                                </div>
                                                <p class="mb-0 user-birthday"></p>
                                            </div>
                                            <div class="d-flex align-items-center mb-3">
                                                <div class="p-icon mr-3">
                                                    <i class="fa fa-user-o"></i>
                                                </div>
                                                <p class="mb-0 user-gender"></p>
                                            </div>
                                            <div class="assign_parking_div" style="display: none">
                                                <div class="d-flex align-items-center mb-3">
                                                    <div class="p-icon mr-3">
                                                        <i class="mdi mdi-parking"></i>
                                                    </div>
                                                    <p class="mb-0 assign_parking_name"></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="personal-detail d-none check_subscription_role ">
                                            <h3>{{trans('lang.active_subscription_plan')}}</h3>
                                            <div class="update-limit-div d-none">
                                                <a href="javascript:void(0)" data-toggle="modal"
                                                    data-target="#updateLimitModal"
                                                    class="btn-primary btn rounded-full update-limit text-white btn btn-sm btn-success">{{trans('lang.update_plan_limit')}}</a>
                                            </div>
                                            <div class="table-responsive user-list-table active_subscription_div ">

                                                <table class="table mb-0">
                                                    <tbody id="subscription-plan-detail">
                                                        <tr>
                                                            <td class="py-2 px-0">
                                                                <span
                                                                    class="font-weight-bold w-100">{{trans('lang.plan_name')}}:</span>
                                                            </td>
                                                            <td class="py-2 px-0 plan_name"></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="py-2 px-0">
                                                                <span
                                                                    class="font-weight-bold w-100">{{trans("lang.plan_type")}}:</span>
                                                            </td>
                                                            <td class="py-2 px-0 plan_type"></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="py-2 px-0">
                                                                <span
                                                                    class="font-weight-bold w-100">{{trans("lang.plan_expires_at")}}:</span>
                                                            </td>
                                                            <td class="py-2 px-0"><span class=" plan_expire_at"></span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="py-2 px-0">
                                                                <span
                                                                    class="font-weight-bold w-100">{{trans("lang.parking_limit")}}:</span>
                                                            </td>
                                                            <td class="py-2 px-0 parking_limit"></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="py-2 px-0">
                                                                <span
                                                                    class="font-weight-bold w-100">{{trans("lang.booking_limit")}}:</span>
                                                            </td>
                                                            <td class="py-2 px-0 booking_limit"></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="py-2 px-0">
                                                                <span
                                                                    class="font-weight-bold plan-points-lable w-100" style="display:none">{{trans("lang.available_features")}}</span>
                                                            </td>

                                                        </tr>
                                                        <tr>
                                                            <td colspan="2">
                                                                <p class="plan-points"></p>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card card-block card-stretch">
                                    <div class="card-header bg-white">
                                        <ul class="nav nav-pills mb-3" role="tablist">

                                            <li class="nav-item parking_list_div d-none">
                                                <a class="nav-link parking_list active" data-toggle="pill"
                                                    href="#parking_list" role="tab">{{trans('lang.parking_list')}}</a>
                                            </li>

                                            <li class="nav-item booked_parking_div d-none">
                                                <a class="nav-link booked_parkings " data-toggle="pill"
                                                    href="#booked_parkings"
                                                    role="tab">{{trans('lang.booked_parkings')}}</a>
                                            </li>

                                            <li class="nav-item my_booking_div d-none">
                                                <a class="nav-link booking_list " data-toggle="pill"
                                                    href="#booking_list" role="tab">{{trans('lang.own_booking')}}</a>
                                            </li>

                                            <li class="nav-item security_list_div d-none">
                                                <a class="nav-link security_list " data-toggle="pill"
                                                    href="#security_list" role="tab">{{trans('lang.security_list')}}
                                                </a>
                                            </li>

                                            <li class="nav-item wallet_transactions_div">
                                                <a class="nav-link wallet_transactions " data-toggle="pill"
                                                    href="#wallet_transactions"
                                                    role="tab">{{trans('lang.wallet_transactions')}}</a>
                                            </li>
                                            <li class="nav-item vehicle_list_div d-none">
                                                <a class="nav-link vehicle_list " data-toggle="pill"
                                                    href="#vehicle_list" role="tab">{{trans('lang.vehicle_list')}}</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link subscription_history d-none check_subscription_role" data-toggle="pill"
                                                    href="#subscription_history"
                                                    role="tab">{{trans('lang.subscription_history')}}</a>
                                            </li>

                                        </ul>
                                    </div>

                                    <div class="card-body">
                                        <div class="tab-content">


                                            <div class="tab-pane active" id="parking_list" role="tabpanel">
                                                <div class="table-responsive">
                                                    <table class="table table-striped table-valign-middle"
                                                        id="parkingListTable">
                                                        <thead class="table-color-heading">
                                                            <tr class="text-secondary">
                                                                <th scope="col"> {{trans('lang.image')}}</th>
                                                                <th scope="col">{{trans('lang.name')}}</th>
                                                                <th scope="col">{{trans('lang.address')}}</th>
                                                                <th scope="col">{{trans('lang.status')}}</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="parking_list_rows"></tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div class="tab-pane " id="booked_parkings" role="tabpanel">
                                                <div class="table-responsive">
                                                    <table class="table table-striped table-valign-middle"
                                                        id="bookedParkingTable">
                                                        <thead class="table-color-heading">
                                                            <tr class="text-secondary">
                                                                <th scope="col">{{trans('lang.name')}}</th>
                                                                <th scope="col">{{trans('lang.booked_by')}}</th>
                                                                <th scope="col">{{trans('lang.duration')}}</th>
                                                                <th scope="col">{{trans('lang.slot')}}</th>
                                                                <th scope="col">{{trans('lang.amount')}}</th>
                                                                <th scope="col">{{trans('lang.createdAt')}}</th>
                                                                <th scope="col">{{trans('lang.status')}}</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="booked_parking_rows"></tbody>
                                                    </table>
                                                </div>
                                            </div>


                                            <div class="tab-pane" id="booking_list" role="tabpanel">
                                                <div class="table-responsive">
                                                    <table class="table table-striped table-valign-middle"
                                                        id="bookingListTable">
                                                        <thead class="table-color-heading">
                                                            <tr class="text-secondary">
                                                                <th scope="col"> {{trans('lang.id')}}</th>
                                                                <th scope="col">{{trans('lang.date&time')}}</th>
                                                                <th scope="col">{{trans('lang.duration')}}</th>
                                                                <th scope="col">{{trans('lang.slot')}}</th>
                                                                <th scope="col">{{trans('lang.amount')}}</th>
                                                                <th scope="col">{{trans('lang.createdAt')}}</th>
                                                                <th scope="col">{{trans('lang.status')}}</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="booking_list_rows"></tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div class="tab-pane" id="security_list" role="tabpanel">
                                                <div class="table-responsive">
                                                    <table class="table table-striped table-valign-middle"
                                                        id="securityListTable">
                                                        <thead class="table-color-heading">
                                                            <tr class="text-secondary">
                                                                <th scope="col">{{trans('lang.name')}}</th>
                                                                <th scope="col">{{trans('lang.email')}}</th>
                                                                <th scope="col">{{trans('lang.phone')}}</th>
                                                                <th scope="col">{{trans('lang.salary')}}</th>
                                                                <th scope="col">{{trans('lang.assign_parking')}}</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="security_list_rows"></tbody>
                                                    </table>
                                                </div>
                                            </div>


                                            <div class="tab-pane" id="wallet_transactions" role="tabpanel">
                                                <div class="table-responsive">
                                                    <table class="table table-striped table-valign-middle"
                                                        id="transactionListTable">
                                                        <thead class="table-color-heading">
                                                            <tr class="text-secondary">
                                                                <th scope="col"> {{trans('lang.id')}}</th>
                                                                <th scope="col">{{trans('lang.payment_method')}}</th>
                                                                <th scope="col">{{trans('lang.txn_id')}}</th>
                                                                <th scope="col">{{trans('lang.date')}}</th>
                                                                <th scope="col">{{trans('lang.note')}}</th>
                                                                <th scope="col">{{trans('lang.total_amount')}}</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="wallet_transactions_rows"></tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div class="tab-pane" id="vehicle_list" role="tabpanel">
                                                <div class="table-responsive">
                                                    <table class="table table-striped table-valign-middle"
                                                        id="vehicleListTable">
                                                        <thead class="table-color-heading">
                                                            <tr class="text-secondary">
                                                                <th scope="col">{{trans('lang.car_number')}}</th>
                                                                <th scope="col">{{trans('lang.brand')}}</th>
                                                                <th scope="col">{{trans('lang.model')}}</th>
                                                                <th scope="col">{{trans('lang.actions')}}</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="vehicle_list_rows"></tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div class="tab-pane" id="subscription_history" role="tabpanel">
                                                <div class="table-responsive">
                                                    <table class="table table-striped table-valign-middle"
                                                        id="subscriptionHistoryTable">
                                                        <thead class="table-color-heading">
                                                            <tr class="text-secondary">
                                                                <th>{{trans('lang.plan_name')}}</th>
                                                                <th>{{trans('lang.plan_type')}}</th>
                                                                <th>{{trans('lang.plan_expires_at')}}</th>
                                                                <th>{{trans('lang.purchase_date')}}</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="subscription_history_rows"></tbody>
                                                    </table>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group col-12 text-center btm-btn">
                    <a href="{!! route('users') !!}" class="btn btn-default"><i
                            class="fa fa-undo"></i>{{trans('lang.cancel')}}</a>
                </div>
            </div>

        </div>
    </div>
    <div class="modal fade" id="addWalletModal" tabindex="-1" role="dialog" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered location_modal">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title locationModalTitle">{{trans('lang.add_wallet_amount')}}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>

                </div>

                <div class="modal-body">

                    <form class="">

                        <div class="form-row">

                            <div class="form-group row">

                                <div class="form-group row width-100">
                                    <label class="col-12 control-label">{{
                                    trans('lang.amount')}}</label>
                                    <div class="col-12">
                                        <input type="number" name="amount" class="form-control" id="amount">
                                        <div id="wallet_error" style="color:red"></div>
                                    </div>
                                </div>

                                <div class="form-group row width-100">
                                    <label class="col-12 control-label">{{
                                    trans('lang.note')}}</label>
                                    <div class="col-12">
                                        <input type="text" name="note" class="form-control" id="note">
                                    </div>
                                </div>
                                <div class="form-group row width-100">

                                    <div id="user_account_not_found_error" class="align-items-center" style="color:red">
                                    </div>
                                </div>


                            </div>

                        </div>

                    </form>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" id="add-wallet-btn">{{trans('lang.submit')}}</a>
                        </button>
                        <button type="button" class="btn btn-primary" data-dismiss="modal" aria-label="Close">
                            {{trans('lang.close')}}</a>
                        </button>

                    </div>

                </div>
            </div>

        </div>

    </div>
    <div class="modal fade" id="addVehicleModel" tabindex="-1" role="dialog" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered location_modal">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title locationModalTitle">{{trans('lang.add_vehicle')}}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>

                </div>

                <div class="modal-body">

                    <form class="">

                        <div class="form-row">

                            <div class="form-group row">

                                <div class="form-group row width-100">
                                    <label class="col-12 control-label">{{trans('lang.car_number')}}<span
                                            class="required-field"></span></label>
                                    <div class="col-12">
                                        <input type="text" class="form-control car_number add_car_number">
                                        <div class="form-group row width-100">

                                            <div id="car_number_error"
                                                class="align-items-center add_car_number_error error" style="color:red">
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="form-group row width-100">
                                    <label class="col-12 control-label">{{trans('lang.brand')}}<span
                                            class="required-field"></span></label>
                                    <div class="col-12">
                                        <select name="brand" class="form-control brand add_brand" id="brand">
                                            <option value="">{{trans('lang.select')}}</option>
                                        </select>
                                        <div class="form-group row width-100">

                                            <div id="brand_error" class="align-items-center add_brand_error error"
                                                style="color:red"></div>
                                        </div>

                                    </div>
                                </div>

                                <div class="form-group row width-100">
                                    <label class="col-12 control-label">{{trans('lang.model')}}<span
                                            class="required-field"></span></label>
                                    <div class="col-12">
                                        <select name="model" class="form-control model add_model">
                                            <option value="">{{trans('lang.select')}}</option>
                                        </select>
                                        <div class="form-group row width-100">

                                            <div id="model_error" class="align-items-center add_model_error error"
                                                style="color:red"></div>
                                        </div>

                                    </div>

                                </div>


                            </div>

                        </div>

                    </form>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" id="add-vehicle-btn"
                            onclick="addUserVehicle()">{{trans('lang.submit')}}</a>
                        </button>
                        <button type="button" class="btn btn-primary" data-dismiss="modal" aria-label="Close">
                            {{trans('lang.close')}}</a>
                        </button>

                    </div>

                </div>
            </div>

        </div>

    </div>
    <div class="modal fade" id="editVehicleModel" tabindex="-1" role="dialog" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered location_modal">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title locationModalTitle">{{trans('lang.edit_vehicle')}}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>

                </div>

                <div class="modal-body">

                    <form class="">

                        <div class="form-row">

                            <div class="form-group row">
                                <input type="hidden" id="vehicle_id">
                                <div class="form-group row width-100">
                                    <label class="col-12 control-label">{{trans('lang.car_number')}}<span
                                            class="required-field"></span></label>
                                    <div class="col-12">
                                        <input type="text" class="form-control car_number edit_car_number">
                                        <div class="form-group row width-100">

                                            <div class="align-items-center edit_car_number_error error"
                                                style="color:red"></div>
                                        </div>

                                    </div>
                                </div>

                                <div class="form-group row width-100">
                                    <label class="col-12 control-label">{{trans('lang.brand')}}<span
                                            class="required-field"></span></label>
                                    <div class="col-12">
                                        <select name="brand" class="form-control brand edit_brand" id="edit_brand">
                                            <option value="">{{trans('lang.select')}}</option>
                                        </select>
                                        <div class="form-group row width-100">

                                            <div class="align-items-center edit_brand_error error" style="color:red">
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="form-group row width-100">
                                    <label class="col-12 control-label">{{trans('lang.model')}}<span
                                            class="required-field"></span></label>
                                    <div class="col-12">
                                        <select name="model" class="form-control model edit_model">
                                            <option value="">{{trans('lang.select')}}</option>
                                        </select>
                                        <div class="form-group row width-100">

                                            <div class="align-items-center edit_model_error error" style="color:red">
                                            </div>
                                        </div>

                                    </div>

                                </div>


                            </div>

                        </div>

                    </form>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" id="edit-vehicle-btn"
                            onclick="editUserVehicle()">{{trans('lang.submit')}}</a>
                        </button>
                        <button type="button" class="btn btn-primary" data-dismiss="modal" aria-label="Close">
                            {{trans('lang.close')}}</a>
                        </button>

                    </div>

                </div>
            </div>

        </div>

    </div>

</div>
<div class="modal fade" id="changeSubscriptionModal" tabindex="-1" role="dialog" aria-hidden="true" style="width: 100%">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="text-dark-2 h5 mb-0">{{ trans('lang.business_plans') }}</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4">
                <div class="row">
                    <div class="col-lg-12 ml-lg-auto mr-lg-auto">
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex top-title-section pb-4 mb-2 justify-content-between">
                                    <div class="d-flex top-title-left align-start-center">
                                        <div class="top-title">
                                            <h3 class="mb-0">{{ trans('lang.choose_your_business_plan') }}</h3>
                                            <p class="mb-0 text-dark-2">
                                                {{ trans('lang.choose_your_business_plan_description') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="row" id="default-plan"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="checkoutSubscriptionModal" tabindex="-1" role="dialog" aria-hidden="true"
    style="width: 100%">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="text-dark-2 h5 mb-0">{{ trans('lang.shift_to_plan') }}</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4">
                <form class="">
                    <div class="subscription-section">
                        <div class="subscription-section-inner">
                            <div class="card-body">
                                <div class="row" id="plan-details"></div>
                                <div class="pay-method-section pt-4">
                                    <h6 class="text-dark-2 h6 mb-3 pb-3">{{ trans('lang.pay_via_online') }}</h6>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="pay-method-box d-flex align-items-center">
                                                <div class="pay-method-icon">
                                                    <img src="{{ asset('images/wallet_icon_ic.png') }}">
                                                </div>
                                                <div class="form-check">
                                                    <h6 class="text-dark-2 h6 mb-0">{{ trans('lang.manual_pay') }}</h6>
                                                    <input type="radio" id="manual_pay" name="payment_method"
                                                        value="manual_pay" checked="">
                                                    <label class="control-label mb-0" for="manual_pay"></label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer border-top">
                                <div class="align-items-center justify-content-between">
                                    <div class="edit-form-group btm-btn text-right">
                                        <div class="card-block-active-plan">
                                            <a href="" class="btn btn-default rounded-full mr-2"
                                                data-dismiss="modal">{{ trans('lang.cancel_plan') }}</a>
                                            <input type="hidden" id="plan_id" name="plan_id" value="">
                                            <button type="button" class="btn-primary btn rounded-full"
                                                onclick="finalCheckout()">{{ trans('lang.change_plan') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="updateLimitModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered location_modal">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title locationModalTitle">{{trans('lang.update_plan_limit')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="">
                    <div class="form-row">
                        <div class="form-group row">
                            <div class="form-group row width-100">
                                <label class="control-label">{{ trans('lang.maximum_booking_limit') }}</label>
                                <div class="form-check width-100">
                                    <input type="radio" id="unlimited_order" name="set_order_limit" value="unlimited"
                                        checked>
                                    <label class="control-label"
                                        for="unlimited_order">{{ trans('lang.unlimited') }}</label>
                                </div>
                                <div class="d-flex">
                                    <div class="form-check width-50 limited_order_div">
                                        <input type="radio" id="limited_order" name="set_order_limit" value="limited">
                                        <label class="control-label"
                                            for="limited_order">{{ trans('lang.limited') }}</label>
                                    </div>
                                    <div class="form-check width-50 d-none order-limit-div">
                                        <input type="number" id="order_limit" class="form-control"
                                            placeholder="{{ trans('lang.ex_1000') }}">
                                    </div>
                                </div>
                                <span class="order_limit_err"></span>
                            </div>
                            <div class="form-group row width-100">
                                <label class="control-label">{{ trans('lang.maximum_parking_limit') }}</label>
                                <div class="form-check width-100">
                                    <input type="radio" id="unlimited_item" name="set_item_limit" value="unlimited"
                                        checked>
                                    <label class="control-label"
                                        for="unlimited_item">{{ trans('lang.unlimited') }}</label>
                                </div>
                                <div class="d-flex ">
                                    <div class="form-check width-50 limited_item_div  ">
                                        <input type="radio" id="limited_item" name="set_item_limit" value="limited">
                                        <label class="control-label"
                                            for="limited_item">{{ trans('lang.limited') }}</label>
                                    </div>
                                    <div class="form-check width-50 d-none item-limit-div">
                                        <input type="number" id="item_limit" class="form-control"
                                            placeholder="{{ trans('lang.ex_1000') }}">
                                    </div>
                                </div>
                                <span class="item_limit_err"></span>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary update-plan-limit">{{trans('submit')}}</a></button>
                    <button type="button" class="btn btn-primary" data-dismiss="modal" aria-label="Close">
                        {{trans('close')}}</a>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>

<script type="text/javascript">

    var id="<?php echo $id; ?>";
    var database=firebase.firestore();
    var userRef=database.collection('users').doc(id);
    var placeholderImage="{{ asset('/images/default_user.png') }}";
    var users_details="{{trans('lang.users_details')}}";
    var notFound="{{ trans('lang.doc_not_found') }}";
    var walletRef=database.collection('wallet_transaction').where("userId","==",id).orderBy('createdDate','desc');
    var parkingRef=database.collection('parkings').where("userId","==",id);
    var bookingRef=database.collection('booked_parking_order').where("userId","==",id).orderBy('createdAt','desc');
    var securityRef=database.collection('users').where("ownerId","==",id).orderBy('createdAt','desc');
    var defaultImg="{{ asset('/images/default_user.png') }}";
    var refBrand=database.collection('vehicle_brand').where('enable','==',true);
    var refSubscriptionHistory=database.collection('subscription_history').where('user_id','==',id).orderBy('createdAt','desc');

    refBrand.get().then(async function(snapshots) {
        snapshots.docs.forEach((listval) => {
            var data=listval.data();

            $('.brand').append($("<option></option>")
                .attr("value",data.id)
                .attr("id",data.id)
                .text(data.name));
        })
    });
    var refCurrency=database.collection('currency').where('enable','==',true).limit('1');
    var decimal_degits=0;
    var symbolAtRight=false;
    var currentCurrency='';

    refCurrency.get().then(async function(snapshots) {
        var currencyData=snapshots.docs[0].data();
        currentCurrency=currencyData.symbol;
        decimal_degits=currencyData.decimalDigits;
        if(currencyData.symbolAtRight) {
            symbolAtRight=true;
        }
    });

    var commisionModel=false;
    var AdminCommission='';
    database.collection('settings').doc("adminCommission").get().then(async function(snapshots) {
        var commissionSetting=snapshots.data();
        if(commissionSetting.enable==true) {
            commisionModel=true;
        }
        if(commissionSetting.type=="percentage") {
            AdminCommission=commissionSetting.amount+''+'%';
        } else {
            if(symbolAtRight) {
                AdminCommission=Number(commissionSetting.amount).toFixed(decimal_degits)+currentCurrency;
            } else {
                AdminCommission=currentCurrency+Number(commissionSetting.amount).toFixed(decimal_degits);
            }
        }
    });
    var subscriptionModel=false;
    database.collection('settings').doc("globalKey").get().then(async function(snapshots) {
        var businessModelSettings=snapshots.data();
        if(businessModelSettings.hasOwnProperty('subscription_model')&&businessModelSettings.subscription_model==true) {
            subscriptionModel=true;
        }
    });

    getModel();
    $(document).on("click","a[name='edit-vehicle']",function(e) {
        vehId=this.id;
        database.collection('user_vehicles').where('id','==',vehId).get().then(async function(vehSnapshots) {

            vehData=vehSnapshots.docs[0].data();
            $('#vehicle_id').val(vehId);
            $('.car_number').val(vehData.vehicleNumber);
            $('.brand').val(vehData.vehicleBrand.id);
            getModel(vehData.vehicleBrand.id,vehData.vehicleModel.id);

            $('#editVehicleModel').modal('show');
        })

    });

    var user_role=null;
    var parking_id=null;


    async function getModel(brand='',model='') {
        $('.model').empty();
        var options='<option value="">{{trans("lang.select")}} {{trans("lang.model")}}</option>';
        var refModel=database.collection('vehicle_model').where('enable','==',true);

        if(brand) {
            refModel=refModel.where('brandId','==',brand)
        }

        await refModel.get().then(async function(snapshots) {

            snapshots.docs.forEach((listval) => {
                var data=listval.data();
                options+='<option value="'+data.id+'" >'+data.name+'</option>';

            })
        });
        $('.model').append(options);
        if(model) {
            $('select[name="model"]').find('option[value="'+model+'"]').attr("selected",true);

        }
    }

    var vehicleRef=database.collection('user_vehicles').where('userId','==',id);
    $(document).ready(function() {
        $('.user_menu').addClass('active');
        $('.brand').on('change',function() {
            var brand=$(this).val();
            $('.brand').val(brand);
            getModel(brand);


        });

        getParkingList();
    });
    $(document).on('click','.wallet_transactions',function() {
        getWalletTransactions();
    });
    $(document).on('click','.parking_list',function() {
        getParkingList();
    });
    $(document).on('click','.booking_list',function() {
        getBookingList();
    });
    $(document).on('click','.security_list',function() {
        getSecurityList();
    });

    $(document).on('click','.booked_parkings',function() {
        getBookedParkingList();
    });

    $(document).on('click','.vehicle_list',function() {
        getVehicleList();
    });
    $(document).on('click','.subscription_history',function() {
        getSubscriptionHistoryList();
    });
    userRef.get().then(async function(snapshot) {
        let data=snapshot.data();

        user_role=data.role;
        parking_id=data.parkingId;

        if(data.hasOwnProperty("role")) {

            if(data.role=="watchman") {
                $('.userTitle').html("Watchman");

            } else {
                $('.userTitle').html(data.role);

            }
           
        }

        if(data.hasOwnProperty("role")&&data.role=="watchman") {
            $('.wallet_transactions_div').addClass('d-none');

            var parking_name=await getAssignParkingName(data.parkingId);
            $('.assign_parking_name').html(parking_name);
            $('.assign_parking_div').show();
            $('.booked_parking_div').removeClass('d-none');
            $('#parking_list').removeClass('active');
            $('.booked_parkings,#booked_parkings').addClass('active').addClass('show');
            getBookedParkingList();
        } else {
            $('.wallet_transactions_div').removeClass('d-none');
        }

        if(data.hasOwnProperty("role")&&data.role=="owner") {
            $('.security_list_div').removeClass('d-none');
            $('.parking_list_div').removeClass('d-none');
            $('.booked_parking_div').removeClass('d-none');
            $('.check_subscription_role').removeClass('d-none');

        }
        if(data.hasOwnProperty("role")&&data.role=="customer") {
            $('#add_vehicle_btn').removeClass('d-none');
            $('.vehicle_list_div').removeClass('d-none');
            $('.my_booking_div').removeClass('d-none');
            $('#parking_list').removeClass('active');
            $('.booking_list,#booking_list').addClass('active').addClass('show');
            getBookingList();
        }


        $(".user-name").text(data.fullName);
        $(".user-email").text(shortEmail(data.email));
        $(".user-phone").text("+"+shortNumber(data.countryCode.slice(1),data.phoneNumber));

        if(data.hasOwnProperty('dateOfBirth')&&data.dateOfBirth!=null&&data.dateOfBirth!="") {
            $(".user-birthday").text(data.dateOfBirth);
        } else {
            $(".user-birthday").text("N/A");

        }
        if(data.hasOwnProperty('gender')&&data.gender!=null&&data.gender!="") {
            $('.user-gender').text(data.gender);
        } else {
            $('.user-gender').text("N/A");

        }

        var walletAmount=0;
        if(data.hasOwnProperty('walletAmount')&&data.walletAmount!=null) {
            walletAmount=data.walletAmount;
        }
        if(symbolAtRight) {
            $(".user-wallet").text(parseFloat(walletAmount).toFixed(decimal_degits)+currentCurrency);
        } else {
            $(".user-wallet").text(currentCurrency+parseFloat(walletAmount).toFixed(decimal_degits));
        }
        if(data.profilePic!=null&&data.profilePic!='') {
            $(".user-image").attr('src',data.profilePic);
        }
        if(data.hasOwnProperty('subscriptionExpiryDate')&&data.hasOwnProperty('subscriptionPlanId')&&data.subscriptionPlanId!=''&&data.subscriptionPlanId!=null) {
            $(".update-limit-div").removeClass('d-none');
            $(".plan_name").html(data.subscription_plan.name);
            $(".plan_type").html(data.subscription_plan.type);
            if(data.subscriptionExpiryDate!=null&&data.subscriptionExpiryDate!='') {
                date=data.subscriptionExpiryDate.toDate().toDateString();
                time=data.subscriptionExpiryDate.toDate().toLocaleTimeString('en-US');
                $(".plan_expire_at").html(date+' '+time);
                $(".plan_expire_date").html(date);
            } else {
                $(".plan_expire_at").html("{{trans('lang.unlimited')}}");
                $(".plan_expire_date").html("{{trans('lang.unlimited')}}");
            }
            var number_of_days=data.subscription_plan.expiryDay=="-1"? '{{trans("lang.unlimited")}}':data.subscription_plan.expiryDay+" {{trans('lang.days')}}";
            $(".number_of_days").html(number_of_days);
            if(symbolAtRight) {
                $(".plan_price").html(parseFloat(data.subscription_plan.price).toFixed(decimal_degits)+currentCurrency);
            } else {
                $(".plan_price").html(currentCurrency+parseFloat(data.subscription_plan.price).toFixed(decimal_degits));
            }
            $('.booking_limit').html((data.subscription_plan.orderLimit=='-1')? "{{trans('lang.unlimited')}}":data.subscription_plan.orderLimit);
            $('.parking_limit').html((data.subscription_plan.itemLimit=='-1')? "{{trans('lang.unlimited')}}":data.subscription_plan.itemLimit);

            if (data.subscription_plan && data.subscription_plan.features) { 
                var features=data.subscription_plan.features;
                var html = `<ul class="pricing-card-list text-dark-2">`;
                for (let key in features) {
                    html += `<li><span class="mdi ${features[key] ? 'mdi-check' : 'mdi-close'}"></span>  ${key}</li>`;
                }  
                 html += `</ul>`;
                $('.plan-points-lable').show(); 
                $('.plan-points').html(html);
            }

        } else {
            $('.active_subscription_div').html('{{trans("lang.no_active_subscription_plan_found")}}')
        }

    });

    function getParkingList() {
        $("#parking_list_rows").html('');

        jQuery("#overlay").show();

        parkingRef.get().then(async function(docSnapshot) {

            let html='';

            html=await buildParkingListHtml(docSnapshot);

            if(html!='') {
                $("#parking_list_rows").html(html);

            }

            var table=$('#parkingListTable').DataTable();

            table.destroy();

            table=
                $('#parkingListTable').DataTable({
                    order: [],
                    columnDefs: [

                        {orderable: false,targets: [0,3]},
                    ],

                    "language": {
                        "zeroRecords": "{{trans('lang.no_record_found')}}",
                        "emptyTable": "{{trans('lang.no_record_found')}}"
                    },
                    responsive: true

                });

            jQuery("#overlay").hide();

        });

    }

    async function buildParkingListHtml(snapshots) {
        var html='';

        await Promise.all(snapshots.docs.map(async (listval) => {

            var val=listval.data();

            var getData=await getParkingListData(val);
            html+=getData;
        }));

        return html;
    }

    async function getParkingListData(val) {
        var html='';
        html=html+'<tr>';
        var id=val.id;
        var parking_view='{{route("parking-list.show",":id")}}';
        parking_view=parking_view.replace(':id',val.id);

        if(val.image==''||val.image==null) {

            html=html+'<td><img class="rounded" style="width:50px" src="'+defaultImg+'" alt="image"></td>';
        } else {
            html=html+'<td><img class="rounded" style="width:50px" src="'+val.image+'" alt="image"></td>';
        }

        html+='<td><a href="'+parking_view+'">'+val.name+'</a></td>';

        html=html+'<td>'+val.address+'</td>';
        if(val.isEnable) {
            html=html+'<td><label class="switch"><input type="checkbox" checked id="'+val.id+'" name="isEnabled"><span class="slider round"></span></label></td>';
        } else {
            html=html+'<td><label class="switch"><input type="checkbox" id="'+val.id+'" name="isEnabled"><span class="slider round"></span></label></td>';
        }
        html+='</tr>';
        return html;

    }

    async function getBookedParkingList() {
        $("#booked_parking_rows").html('');

        jQuery("#overlay").show();

        var bookedParkingRef=database.collection('booked_parking_order').where('parkingDetails.userId','==',id).orderBy('createdAt','desc');

        if(user_role=="watchman") {
            bookedParkingRef=database.collection('booked_parking_order').where('parkingId','==',parking_id).orderBy('createdAt','desc');

        }
        bookedParkingRef.get().then(async function(docSnapshot) {

            let html='';
            html=await buildBookedParkingHtml(docSnapshot);

            if(html!='') {
                $("#booked_parking_rows").html(html);

            }

            var table=$('#bookedParkingTable').DataTable();

            table.destroy();

            table=
                $('#bookedParkingTable').DataTable({
                    order: [],
                    columnDefs: [
                        {
                            targets: 5,
                            type: 'date',
                            render: function(data) {
                                return data;
                            }
                        },
                        {orderable: false,targets: 1},
                    ],
                    order: [['5','desc']],
                    "language": {
                        "zeroRecords": "{{trans('lang.no_record_found')}}",
                        "emptyTable": "{{trans('lang.no_record_found')}}"
                    },
                    responsive: true

                });

            jQuery("#overlay").hide();

        });

    }

    async function buildBookedParkingHtml(snapshots) {
        var html='';

        await Promise.all(snapshots.docs.map(async (listval) => {

            var val=listval.data();

            var getData=await getBookedParkingListData(val);
            html+=getData;
        }));

        return html;
    }

    async function getBookedParkingListData(val) {
        var html='';
        html=html+'<tr>';
        var id=val.id;
        var parking_view='{{route("parking-bookings.show",":id")}}';
        parking_view=parking_view.replace(':id',val.id);


        html+='<td><a href="'+parking_view+'">'+val.parkingDetails.name+'</a></td>';
        if(val.userId) {
            var userData=await getUserName(val.userId);
            if(Object.keys(userData).length>0) {
                var customer_view='{{route("users.view",":id")}}';
                customer_view=customer_view.replace(':id',val.userId);
                html+='<td class="redirecttopage user_name_'+val.id+'"><a href="'+customer_view+'">'+userData.fullName+'</a></td>';
            } else {
                html+='<td class="redirecttopage user_name_'+val.id+'">'+'{{trans("lang.unknown_user")}}'+'</td>';
            }
        } else {
            html+='<td class="redirecttopage user_name_'+val.id+'"></td>';
        }
        html=html+'<td>'+val.duration+' {{trans("lang.hours")}}</td>';
        html=html+'<td>'+val.parkingSlotId+'</td>';

        var amount=0;

        amount=await getOrderDetails(val);
        if(symbolAtRight) {
            html+='<td>'+amount+currentCurrency+'</td>';
        } else {
            html+='<td>'+currentCurrency+amount+'</td>';
        }


        var date='';
        var time='';
        if(val.hasOwnProperty("createdAt")) {
            date=val.createdAt.toDate().toDateString();
            time=val.createdAt.toDate().toLocaleTimeString('en-US');

        }
        html=html+'<td class="dt-time">'+date+' '+time+'</td>';

        if(val.status=="placed") {
            html+='<td><span class="badge badge-primary py-2 px-3">{{trans("lang.placed")}}</span></td>';
        } else if(val.status=="canceled") {
            html+='<td><span  class="badge badge-danger py-2 px-3">{{trans("lang.canceled")}}</span></td>';
        } else if(val.status=="onGoing") {
            html+='<td><span class="badge badge-info py-2 px-3">{{trans("lang.ongoing")}}</span></td>';
        } else if(val.status=="completed") {
            html+='<td><span class="badge badge-success py-2 px-3">{{trans("lang.completed")}}</span></td>';
        } else {
            html+='<td><span class="badge badge-primary py-2 px-3">'+val.status+'</span></td>';

        }
        html+='</tr>';
        return html;

    }

    function getSecurityList() {
        $('#security_list_rows').html('');
        jQuery("#overlay").show();

        securityRef.get().then(async function(docSnapshot) {

            let html='';

            html=await buildSecurityListHtml(docSnapshot);

            if(html!='') {
                $("#security_list_rows").html(html);

            }

            var table=$('#securityListTable').DataTable();

            table.destroy();

            table=
                $('#securityListTable').DataTable({
                    order: [],
                    "language": {
                        "zeroRecords": "{{trans("lang.no_record_found")}}",
                        "emptyTable": "{{trans("lang.no_record_found")}}"
                        },
                    responsive: true

                });

            jQuery("#overlay").hide();

        });

    }

    async function buildSecurityListHtml(snapshots) {
        var html='';

        await Promise.all(snapshots.docs.map(async (listval) => {

            var val=listval.data();

            var getData=await getSecurityListData(val);
            html+=getData;
        }));

        return html;
    }

    async function getSecurityListData(val) {
        var html='';
        html=html+'<tr>';

        var view='{{route("users.view",":id")}}';
        view=view.replace(':id',val.id);

        var parking_name=await getAssignParkingName(val.parkingId);

        html+='<td><a href="'+view+'">'+val.fullName+'</a></td>';
        html+='<td>'+shortEmail(val.email)+'</td>';
        // html = html + '<td>' + (val.countryCode ? '+' + (val.countryCode.includes('+') ? val.countryCode.slice(1) + '-' : val.countryCode + '-') : '') + val.phoneNumber + '</td>';
        var phnNo='';
        phnNo+=(val.countryCode? '+'+(val.countryCode.includes('+')? val.countryCode.slice(1)+'-':val.countryCode+'-'):'')+val.phoneNumber;
        html+="<td>"+(phnNo.includes('+')? "+"+EditPhoneNumber(phnNo.slice(1)):EditPhoneNumber(phnNo))+"</td>";

        if(symbolAtRight) {
            html+='<td>'+parseFloat(val.salary).toFixed(decimal_degits)+currentCurrency+'</td>';

        } else {
            html+='<td>'+currentCurrency+parseFloat(val.salary).toFixed(decimal_degits)+'</td>';

        }
        html+='<td>'+parking_name+'</td>';

        html+='</tr>';
        return html;

    }

    async function getAssignParkingName(parkingId) {
        var user_name='';
        await database.collection('parkings').where('id','==',parkingId).get().then(async function(snapshots) {
            if(snapshots.docs.length>0) {
                var user=snapshots.docs[0].data();
                user_name=user.name;
            } else {
                user_name="{{trans('lang.not_assign')}}";
            }
        });
        return user_name;
    }


    function getBookingList() {
        $("#booking_list_rows").html('');

        jQuery("#overlay").show();

        bookingRef.get().then(async function(docSnapshot) {

            let html='';

            html=await buildBookingListHtml(docSnapshot);

            if(html!='') {
                $("#booking_list_rows").html(html);

            }

            var table=$('#bookingListTable').DataTable();

            table.destroy();

            table=
                $('#bookingListTable').DataTable({
                    order: [],
                    columnDefs: [
                        {
                            targets: 5,
                            type: 'date',
                            render: function(data) {
                                return data;
                            }
                        },
                        // { orderable: false, targets: 1 },
                    ],
                    order: [['5','desc']],
                    "language": {
                        "zeroRecords": "{{trans("lang.no_record_found")}}",
                        "emptyTable": "{{trans("lang.no_record_found")}}"
                        },
                    responsive: true

                });

            jQuery("#overlay").hide();

        });

    }

    async function buildBookingListHtml(snapshots) {
        var html='';

        await Promise.all(snapshots.docs.map(async (listval) => {

            var val=listval.data();

            var getData=await getBookingListData(val);
            html+=getData;
        }));

        return html;
    }

    async function getBookingListData(val) {
        var html='';
        html=html+'<tr>';
        var id=val.id;
        var user_id=val.userId;
        var ride_view='';
        var ride_view='{{route("parking-bookings.show",":id")}}';
        ride_view=ride_view.replace(':id',val.id);
        id=id.substring(0,7);
        html+='<td><a href="'+ride_view+'">'+id+'</a></td>';

        var date='';
        var time='';
        if(val.hasOwnProperty("bookingDate")) {
            date=val.bookingDate.toDate().toDateString();
        }
        if(val.hasOwnProperty("bookingStartTime")&&val.hasOwnProperty('bookingEndTime')) {
            startTime=val.bookingStartTime.toDate().toLocaleTimeString('en-US');
            endTime=val.bookingEndTime.toDate().toLocaleTimeString('en-US');
            time=startTime+" - "+endTime;
        }
        html=html+'<td class="dt-time">'+date+'<br>'+time+'</td>';
        html=html+'<td>'+val.duration+' {{trans("lang.hours")}}</td>';
        html=html+'<td>'+val.parkingSlotId+'</td>';

        var amount=0;

        amount=await getOrderDetails(val);
        if(symbolAtRight) {
            html+='<td>'+amount+currentCurrency+'</td>';
        } else {
            html+='<td>'+currentCurrency+amount+'</td>';
        }


        var date='';
        var time='';
        if(val.hasOwnProperty("createdAt")) {
            date=val.createdAt.toDate().toDateString();
            time=val.createdAt.toDate().toLocaleTimeString('en-US');

        }
        html=html+'<td class="dt-time">'+date+' '+time+'</td>';

        if(val.status=="placed") {
            html+='<td><span class="badge badge-primary py-2 px-3">{{trans("lang.placed")}}</span></td>';
        } else if(val.status=="canceled") {
            html+='<td><span  class="badge badge-danger py-2 px-3">{{trans("lang.canceled")}}</span></td>';
        } else if(val.status=="onGoing") {
            html+='<td><span class="badge badge-info py-2 px-3">{{trans("lang.ongoing")}}</span></td>';
        } else if(val.status=="completed") {
            html+='<td><span class="badge badge-success py-2 px-3">{{trans("lang.completed")}}</span></td>';
        } else {
            html+='<td><span class="badge badge-primary py-2 px-3">'+val.status+'</span></td>';

        }
        html+='</tr>';
        return html;

    }

    function getWalletTransactions() {

        $("#wallet_transactions_rows").html('');

        jQuery("#overlay").show();

        walletRef.get().then(async function(docSnapshot) {

            let html='';

            html=await buildWalletTransactionsHtml(docSnapshot);

            if(html!='') {
                $("#wallet_transactions_rows").html(html);

            }

            var table=$('#transactionListTable').DataTable();

            table.destroy();

            table=
                $('#transactionListTable').DataTable({
                    order: [],
                    columnDefs: [
                        {
                            targets: 3,
                            type: 'date',
                            render: function(data) {
                                return data;
                            }
                        },
                        {orderable: false,targets: 1},
                    ],
                    order: [['3','desc']],
                    "language": {
                        "zeroRecords": "{{trans("lang.no_record_found")}}",
                        "emptyTable": "{{trans("lang.no_record_found")}}"
                        },
                    responsive: true

                });

            jQuery("#overlay").hide();

        });

    }

    async function buildWalletTransactionsHtml(snapshots) {
        var html='';
        await Promise.all(snapshots.docs.map(async (listval) => {
            var val=listval.data();
            var getData=await getWalletTransactionsListData(val);
            html+=getData;
        }));
        return html;
    }

    async function getWalletTransactionsListData(data) {

        let html='';

        html+='<tr>';

        html+='<td>'+data.id.substring(0,7)+'</td>';

        if(data.paymentType) {
            var image=await getPaymentImage(data.id.substring(0,7),data.paymentType);
            html+='<td class="payment_icon '+data.id.substring(0,7)+'_'+data.paymentType+'"><img width="80" src="'+image+'" alt="image"></td>';
        } else {
            html+='<td>-</td>';
        }

        html+='<td>'+data.transactionId+'</td>';

        if(data.hasOwnProperty("createdDate")) {
            date=data.createdDate.toDate().toDateString();
            time=data.createdDate.toDate().toLocaleTimeString('en-US');
            html=html+'<td class="dt-time"><span class="date">'+date+'</span><span class="time"> '+time+'</span></td>';
        } else {
            html=html+'<td></td>';
        }

        html+='<td>'+data.note+'</td>';

        var amount=parseFloat(data.amount);

        if(symbolAtRight) {
            if(amount.toFixed(decimal_degits)<=0) {
                amount=Math.abs(amount);
                html+='<td><span style="color:red">(-'+amount.toFixed(decimal_degits)+currentCurrency+')</span></td>';
            } else {
                html+='<td><span style="color:green">'+amount.toFixed(decimal_degits)+currentCurrency+'</sapn></td>';
            }
        } else {
            if(amount.toFixed(decimal_degits)<=0) {
                amount=Math.abs(amount);

                html+='<td><span style="color:red">(-'+currentCurrency+amount.toFixed(decimal_degits)+')</span></td>';
            } else {
                html+='<td><span style="color:green">'+currentCurrency+amount.toFixed(decimal_degits)+'</sapn></td>';
            }
        }

        html+='</tr>';

        return html;
    }

    async function getPaymentImage(id,paymentType) {
        var payImage='';
        await database.collection('settings').doc('payment').get().then(async function(snapshots) {
            var payment=snapshots.data();
            type=paymentType.toLowerCase();
            if(type=="flutterwave") {
                type="flutterWave";
            } else if(type=="stripe") {
                type="strip";
            } else if(type=="paystack") {
                type="payStack";
            } else if(type=="mercadopago") {
                type="mercadoPago";
            }
            payment=payment[type];
            payImage=payment.image;

        });
        return payImage;
    }

    async function getOrderDetails(orderData) {

        var amount=0;
        var total_amount=0;

        if(orderData.subTotal) {
            amount=parseFloat(orderData.subTotal);

        }
        total_amount=amount;

        var discount_amount=0;
        if(orderData.hasOwnProperty('coupon')&&orderData.coupon.enable) {
            var data=orderData.coupon;

            if(data.type=="fix") {
                discount_amount=data.amount;
            } else {
                discount_amount=(data.amount*amount)/100;
            }

            total_amount-=parseFloat(discount_amount);

        }


        if(orderData.hasOwnProperty('taxList')&&orderData.taxList.length>0) {
            var taxData=orderData.taxList;

            var tax_amount_total=0;
            for(var i=0;i<taxData.length;i++) {

                var data=taxData[i];

                if(data.enable) {

                    var tax_amount=data.tax;

                    if(data.type=="percentage") {

                        tax_amount=(data.tax*total_amount)/100;
                    }

                    tax_amount_total+=parseFloat(tax_amount);

                }
            }
            total_amount+=parseFloat(tax_amount_total);


        }
        total_amount=total_amount.toFixed(decimal_degits);

        return total_amount;
    }

    async function getUserName(userId,id) {
        var user={};
        await database.collection('users').where('id','==',userId).get().then(async function(snapshots) {
            if(snapshots.docs.length>0) {
                user=snapshots.docs[0].data();
            }
        });
        return user;
    }

    $("#add-wallet-btn").click(function() {
        var date=firebase.firestore.FieldValue.serverTimestamp();
        var amount=$('#amount').val();
        if(amount=='') {
            $('#wallet_error').text('{{trans("lang.add_wallet_amount_error")}}');
            return false;
        }
        var note=$('#note').val();

        database.collection('users').where('id','==',id).get().then(async function(snapshot) {

            if(snapshot.docs.length>0) {
                var data=snapshot.docs[0].data();

                var walletAmount=0;

                if(data.hasOwnProperty('walletAmount')&&!isNaN(data.walletAmount)&&data.walletAmount!=null) {
                    walletAmount=data.walletAmount;

                }
                var user_id=data.id;
                var newWalletAmount=parseFloat(walletAmount)+parseFloat(amount);

                database.collection('users').doc(id).update({
                    'walletAmount': newWalletAmount.toString()
                }).then(function(result) {
                    var tempId=database.collection("tmp").doc().id;
                    var transactionId=(new Date()).getTime();
                    database.collection('wallet_transaction').doc(tempId).set({
                        'amount': amount.toString(),
                        'createdDate': date,
                        'id': tempId,
                        'isCredit': true,
                        'note': note,
                        'paymentType': 'Wallet',
                        'transactionId': transactionId.toString(),
                        'userId': user_id,

                    }).then(async function(result) {
                        window.location.reload();

                    });
                })
            }
        });
    })

    async function addUserVehicle() {
        var date=firebase.firestore.FieldValue.serverTimestamp();
        var brandId=$('.brand').val();
        var modelId=$('.model').val();
        var carNumber=$('.add_car_number').val();

        $('.error').html('');


        if(carNumber=='') {
            $('.add_car_number_error').text('{{trans("lang.car_number_help")}}');
            return false;

        } else if(brandId=='') {
            $('.add_brand_error').text('{{trans("lang.brand_error")}}');
            return false;
        } else if(modelId=='') {
            $('.add_model_error').text('{{trans("lang.model_error")}}');
            return false;
        }
        var brandData=await database.collection('vehicle_brand').where('id','==',brandId).get().then(async function(snapshots) {
            return snapshots.docs[0].data();

        });
        var modelData=await database.collection('vehicle_model').where('id','==',modelId).get().then(async function(snapshots) {
            return snapshots.docs[0].data();

        });

        var tempId=database.collection("tmp").doc().id;
        database.collection('user_vehicles').doc(tempId).set({
            'vehicleNumber': carNumber,
            'vehicleBrand': brandData,
            'vehicleModel': modelData,
            'userId': id,
            'id': tempId
        }).then(async function(result) {
            window.location.reload();

        });

    }

    async function editUserVehicle() {
        var vehId=$('#vehicle_id').val();
        var brandId=$('.edit_brand option:selected').val();
        var modelId=$('.edit_model option:selected').val();
        var carNumber=$('.edit_car_number').val();

        $('.error').html('');
        if(carNumber=='') {
            $('.edit_car_number_error').text('{{trans("lang.car_number_help")}}');
            return false;

        } else if(brandId=='') {
            $('.edit_brand_error').text('{{trans("lang.brand_error")}}');
            return false;
        } else if(modelId=='') {
            $('.edit_model_error').text('{{trans("lang.model_error")}}');
            return false;
        }
        var brandData=await database.collection('vehicle_brand').where('id','==',brandId).get().then(async function(snapshots) {
            return snapshots.docs[0].data();
        });
        var modelData=await database.collection('vehicle_model').where('id','==',modelId).get().then(async function(snapshots) {
            return snapshots.docs[0].data();
        });


        database.collection('user_vehicles').doc(vehId).update({
            'vehicleNumber': carNumber,
            'vehicleBrand': brandData,
            'vehicleModel': modelData,
            'userId': id
        }).then(async function(result) {
            window.location.reload();

        });

    }

    function getVehicleList() {
        $("#vehicle_list_rows").html('');

        jQuery("#overlay").show();

        vehicleRef.get().then(async function(docSnapshot) {

            let html='';

            html=await buildVehicleListHtml(docSnapshot);

            if(html!='') {
                $("#vehicle_list_rows").html(html);

            }

            var table=$('#vehicleListTable').DataTable();

            table.destroy();

            table=
                $('#vehicleListTable').DataTable({
                    order: [],
                    columnDefs: [
                        {orderable: false,targets: 3},
                    ],

                    "language": {
                        "zeroRecords": "{{trans('lang.no_record_found')}}",
                        "emptyTable": "{{trans('lang.no_record_found')}}"
                    },
                    responsive: true

                });

            jQuery("#overlay").hide();

        });

    }

    async function buildVehicleListHtml(snapshots) {
        var html='';

        await Promise.all(snapshots.docs.map(async (listval) => {

            var val=listval.data();

            var getData=await getVehicleListData(val);
            html+=getData;
        }));

        return html;
    }

    async function getVehicleListData(val) {
        var html='';
        html=html+'<tr>';
        var id=val.id;

        html+='<td>'+val.vehicleNumber+'</td>';

        html=html+'<td>'+val.vehicleBrand.name+'</td>';
        html=html+'<td>'+val.vehicleModel.name+'</td>';
        html+='<td class="action-btn"><a href="javascript:void(0)" id="'+val.id+'" name="edit-vehicle"><i class="fa fa-edit"></i></a></td>';

        html+='</tr>';
        return html;

    }
    function getSubscriptionHistoryList() {
        jQuery("#overlay").show();

        append_list=document.getElementById('subscription_history_rows');

        append_list.innerHTML='';

        refSubscriptionHistory.get().then(async function(snapshots) {

            var html='';


            html=await buildSubscriptionHistoryHTML(snapshots);

            if(html!='') {

                append_list.innerHTML=html;

            }
            var table=$('#subscriptionHistoryTable').DataTable();

            table.destroy();

            table=$('#subscriptionHistoryTable').DataTable({
                order: [],
                columnDefs: [
                    {orderable: false,targets: 3},
                ],
                language: {
                    "zeroRecords": "{{trans("lang.no_record_found")}}",
                    "emptyTable": "{{trans("lang.no_record_found")}}"
                },
                order: [[3,"desc"]],
                responsive: true

            });
            jQuery("#overlay").hide();
        });

    }

    async function buildSubscriptionHistoryHTML(snapshots) {
        var html='';
        await Promise.all(snapshots.docs.map(async (listval) => {
            var val=listval.data();
            var getData=await getSubscriptionHistoryListData(val);
            html+=getData;
        }));
        return html;
    }

    function getSubscriptionHistoryListData(val) {

        var html='';


        var route1='{{route("subscription-plans.save", ":id")}}';

        route1=route1.replace(':id',val.subscription_plan.id);

        html=html+'<tr>';
        html+='<td><a href="'+route1+'" class="redirecttopage" >'+val.subscription_plan.name+'</a></td>'
        if(val.subscription_plan&&val.subscription_plan.type) {
            if(val.subscription_plan.type=='free') {
                html+='<td><span class="badge badge-success">'+val.subscription_plan.type.toUpperCase()+'</span></td>'
            } else {
                html+='<td><span class="badge badge-danger">'+val.subscription_plan.type.toUpperCase()+'</span></td>';
            }
        } else {
            html+='<td><span class="badge">-</span></td>';
        }
        if(val.hasOwnProperty('expiry_date')) {
            if(val.expiry_date!=null&&val.expiry_date!=''&&val.expiry_date!='-1') {
                var date=val.expiry_date.toDate().toDateString();
                var time=val.expiry_date.toDate().toLocaleTimeString('en-US');
                html+='<td><span class="dt-time">'+date+' '+time+'</span></td>';

            } else {
                html+="<td>{{trans('lang.unlimited')}}</td>";
            }
        } else {
            html+='<td></td>';
        }
        if(val.hasOwnProperty('createdAt')) {
            if(val.createdAt!=null&&val.createdAt!=''&&val.createdAt!='-1') {
                var date=val.createdAt.toDate().toDateString();
                var time=val.createdAt.toDate().toLocaleTimeString('en-US');
                html=html+'<td class="dt-time">'+date+' '+time+'</td>';

            } else {
                html+="<td>{{trans('lang.unlimited')}}</td>";
            }
        } else {
            html+='<td></td>';
        }


        html=html+'</tr>';

        return html;

    }

    $("#changeSubscriptionModal").on('shown.bs.modal',function() {
        getSubscriptionPlan();
    });
    $("#changeSubscriptionModal").on('hide.bs.modal',function() {
        $("#default-plan").html('');
    });
    $("#checkoutSubscriptionModal").on('hide.bs.modal',function() {
        $("#plan-details").html('');
    });
    async function getSubscriptionPlan() {
        var activeSubscriptionId='';
        var snapshots=await database.collection('subscription_history').where('user_id','==',id).orderBy('createdAt','desc').get();
        if(snapshots.docs.length>0) {
            var data=snapshots.docs[0].data();
            activeSubscriptionId=data.subscription_plan.id;
        }
        database.collection('subscription_plans').where('isEnable','==',true).get().then(async function(snapshots) {
            let plans=[];
            snapshots.docs.map(doc => {
                let data=doc.data();
                plans.push({
                    ...data
                }); // Include document ID if needed
            });
            plans.sort((a,b) => a.place-b.place);
            var html='';
            plans.map(async (data) => {
                var activeClass=(data.id==activeSubscriptionId)? '<span class="badge badge-success">{{trans("lang.active")}}</span>':'';
                if(data.id=="J0RwvxCWhZzQQD7Kc2Ll") {
                    if(commisionModel) {
                        commissionData=data;
                        planId=data.id;
                        html+=`<div class="col-md-3 mb-3 pricing-card pricing-card-commission">
                                    <div class="pricing-card-inner">
                                        <div class="pricing-card-top">
                                            <div class="d-flex align-items-center pb-4">
                                                <span class="pricing-card-icon mr-4"><img src="${data.image}"></span>
                                            </div>
                                            <div class="pricing-card-price">
                                                <h3 class="text-dark-2">${data.name} ${activeClass}</h3>
                                                <span class="price-day">${AdminCommission} {{ trans('lang.commision_per_order') }}</span>
                                            </div>
                                        </div>
                                        <div class="pricing-card-content pt-3 mt-3 border-top">
                                            <ul class="pricing-card-list text-dark-2">`;
                        html+=`<li><span class="mdi mdi-check"></span>{{trans('lang.pay_commission_of')}} ${AdminCommission} {{trans('lang.on_each_order')}} </li>`
                        data.plan_points.map(async (list) => {
                            html+=`<li><span class="mdi mdi-check"></span>${list}</li>`
                        });
                        html+=`<li><span class="mdi mdi-check"></span>{{ trans('lang.unlimited') }} {{ trans('lang.bookings') }}</li>`
                        html+=`<li><span class="mdi mdi-check"></span>{{ trans('lang.unlimited') }} {{ trans('lang.parkings') }}</li>`
                        html+=`</ul>
                                        </div>`;
                        var buttonText=(activeClass=='')?
                            "{{ trans('lang.select_plan') }}":
                            "{{ trans('lang.renew_plan') }}";

                        html+=`<div class="pricing-card-btm">
                                            <a href="javascript:void(0)" onClick="chooseSubscriptionPlan('${data.id}')" class="btn rounded-full active-btn btn-primary">${buttonText}</a>
                                        </div>`;

                        html+=`</div>
                        </div>`;
                    }
                } else {
                    if(subscriptionModel) {
                        const translations={
                            chatingOption: "{{ trans('lang.chating_option') }}",
                            mobileAppAccess: "{{ trans('lang.mobile_app_access') }}"
                        };
                        var features=data.features;
                        var buttonText=(activeClass=='')?
                            "{{ trans('lang.select_plan') }}":
                            "{{ trans('lang.renew_plan') }}";

                        html+=`<div class="col-md-3 mt-2 pricing-card pricing-card-subscription ${data.name}">
                            <div class="pricing-card-inner">
                                <div class="pricing-card-top">
                                <div class="d-flex align-items-center pb-4">
                                    <span class="pricing-card-icon mr-4"><img src="${data.image}"></span>
                                    <h2 class="text-dark-2">${data.name} ${activeClass}</h2>
                                </div>
                                <p class="text-muted">${data.description}</p>
                                <div class="pricing-card-price">
                                    <h3 class="text-dark-2">${symbolAtRight? parseFloat(data.price).toFixed(decimal_degits)+currentCurrency:currentCurrency+parseFloat(data.price).toFixed(decimal_degits)}</h3>
                                    <span class="price-day">${data.expiryDay==-1? "{{ trans('lang.unlimited') }}":data.expiryDay} Days</span>
                                </div>
                                </div>
                                <div class="pricing-card-content pt-3 mt-3 border-top">
                                <ul class="pricing-card-list text-dark-2">
                                    ${features.chat? `<li><span class="mdi mdi-check"></span>${translations.chatingOption}</li>`:`<li><span class="mdi mdi-close"></span>${translations.chatingOption}</li>`}
                                    ${features.ownerMobileApp? `<li><span class="mdi mdi-check"></span>${translations.mobileAppAccess}</li>`:`<li><span class="mdi mdi-close"></span>${translations.mobileAppAccess}</li>`}    
                                    <li><span class="mdi mdi-check"></span>${data.orderLimit==-1? "{{ trans('lang.unlimited') }}":data.orderLimit} {{ trans('lang.bookings') }}</li>
                                    <li><span class="mdi mdi-check"></span>${data.itemLimit==-1? "{{ trans('lang.unlimited') }}":data.itemLimit} {{ trans('lang.parkings') }}</li>
                                </ul>
                                </div>`;

                        html+=`<div class="pricing-card-btm">
                                        <a href="javascript:void(0)" onClick="chooseSubscriptionPlan('${data.id}')" class="btn rounded-full">${buttonText}</a>
                                    </div>`;

                        html+=`</div>
                        </div>`;
                    }
                }
            });
            $('#default-plan').append(html);
        });
    }
    async function showPlanDetail(planId) {
        $("#plan_id").val(planId);
        var activePlan='';
        var snapshots=await database.collection('subscription_history').where('user_id','==',id).orderBy('createdAt','desc').get();
        if(snapshots.docs.length>0) {
            var data=snapshots.docs[0].data();
            activePlan=data.subscription_plan;
        }
        var choosedPlan='';
        var snapshot=await database.collection('subscription_plans').doc(planId).get();
        if(snapshot.exists) {
            choosedPlan=snapshot.data();
        }
        let html='';
        let choosedPlan_price=symbolAtRight? parseFloat(choosedPlan.price).toFixed(decimal_degits)+currentCurrency
            :currentCurrency+parseFloat(choosedPlan.price).toFixed(decimal_degits);
        if(activePlan) {
            let activePlan_price=symbolAtRight? parseFloat(activePlan.price).toFixed(decimal_degits)+currentCurrency
                :currentCurrency+parseFloat(activePlan.price).toFixed(decimal_degits);
            html+=` 
            <div class="col-md-8">
                <div class="subscription-card-left"> 
                    <div class="row align-items-center">
                        <div class="col-md-5">
                            <div class="subscription-card text-center">
                                <div class="d-flex align-items-center pb-3 justify-content-center">
                                    <span class="pricing-card-icon mr-4"><img src="${activePlan.image}"></span>
                                    <h2 class="text-dark-2 mb-0 font-weight-semibold">${activePlan.id=="J0RwvxCWhZzQQD7Kc2Ll"? "{{ trans('lang.commission') }}":activePlan.name}</h2>
                                </div>
                                <h3 class="text-dark-2">${activePlan.id=="J0RwvxCWhZzQQD7Kc2Ll"? AdminCommission+" {{ trans('lang.base_plan') }}":activePlan_price}</h3>
                                <p class="text-center">${activePlan.id=="J0RwvxCWhZzQQD7Kc2Ll"? "Free":activePlan.expiryDay==-1? "{{ trans('lang.unlimited') }}":activePlan.expiryDay+" Days"}</p>
                            </div>
                        </div>
                        <div class="col-md-2 text-center">
                            <img src="{{asset('images/left-right-arrow.png')}}">
                        </div>
                        <div class="col-md-5">
                            <div class="subscription-card text-center">
                                <div class="d-flex align-items-center pb-3 justify-content-center">
                                    <span class="pricing-card-icon mr-4"><img src="${choosedPlan.image}"></span>
                                    <h2 class="text-dark-2 mb-0 font-weight-semibold">${choosedPlan.name}
                                    </h2>
                                </div>
                                <h3 class="text-dark-2">${choosedPlan_price}</h3>
                                <p class="text-center">${choosedPlan.expiryDay=="-1"? "{{ trans('lang.unlimited') }}":choosedPlan.expiryDay+" {{ trans('lang.days') }}"}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="subscription-card-right">
                    <div
                        class="d-flex justify-content-between align-items-center py-3 px-3 text-dark-2">
                        <span class="font-weight-medium">{{ trans('lang.validity') }}</span>
                        <span class="font-weight-semibold">${choosedPlan.expiryDay=="-1"? "{{ trans('lang.unlimited') }}":choosedPlan.expiryDay+" {{ trans('lang.days') }}"}</span>
                    </div>
                    <div
                        class="d-flex justify-content-between align-items-center py-3 px-3 text-dark-2">
                        <span class="font-weight-medium">{{ trans('lang.price') }}</span>
                        <span class="font-weight-semibold">${choosedPlan_price}</span>
                    </div>
                    <div
                        class="d-flex justify-content-between align-items-center py-3 px-3 text-dark-2">
                        <span class="font-weight-medium">{{ trans('lang.bill_status') }}</span>
                        <span class="font-weight-semibold">{{ trans('lang.migrate_to_new_plan') }}</span>
                    </div>
                </div>
            </div>`;
        } else {
            html+=` 
            <div class="col-md-6">
                <div class="subscription-card-left"> 
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <div class="subscription-card text-center">
                                <div class="d-flex align-items-center pb-3 justify-content-center">
                                    <span class="pricing-card-icon mr-4"><img src="${choosedPlan.image}"></span>
                                    <h2 class="text-dark-2 mb-0 font-weight-semibold">${choosedPlan.name}
                                    </h2>
                                </div>
                                <h3 class="text-dark-2">${choosedPlan_price}</h3>
                                <p class="text-center">${choosedPlan.id=="J0RwvxCWhZzQQD7Kc2Ll"? "Free":choosedPlan.expiryDay=="-1"? "{{ trans('lang.unlimited') }}":choosedPlan.expiryDay+" {{ trans('lang.days') }}"}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="subscription-card-right">
                    <div
                        class="d-flex justify-content-between align-items-center py-3 px-3 text-dark-2">
                        <span class="font-weight-medium">{{ trans('lang.validity') }}</span>
                        <span class="font-weight-semibold">${choosedPlan.id=="J0RwvxCWhZzQQD7Kc2Ll"? "Unlimited":choosedPlan.expiryDay=="-1"? "{{ trans('lang.unlimited') }}":choosedPlan.expiryDay+" {{ trans('lang.days') }}"}</span>
                    </div>
                    <div
                        class="d-flex justify-content-between align-items-center py-3 px-3 text-dark-2">
                        <span class="font-weight-medium">{{ trans('lang.price') }}</span>
                        <span class="font-weight-semibold">${choosedPlan_price}</span>
                    </div>
                    <div
                        class="d-flex justify-content-between align-items-center py-3 px-3 text-dark-2">
                        <span class="font-weight-medium">{{ trans('lang.bill_status') }}</span>
                        <span class="font-weight-semibold">{{ trans('lang.migrate_to_new_plan') }}</span>
                    </div>
                </div>
            </div>`;
        }
        $("#plan-details").html(html);
    }
    function chooseSubscriptionPlan(planId) {
        $("#changeSubscriptionModal").modal('hide');
        $("#checkoutSubscriptionModal").modal('show');
        showPlanDetail(planId);
    }
    async function finalCheckout() {
        let planId=$("#plan_id").val();
        if(planId!=undefined&&planId!=''&&planId!=null) {
            var userId=id;
            var vendorId=id;
            var id_order=database.collection('tmp').doc().id;
            var snapshot=await database.collection('subscription_plans').doc(planId).get();
            if(snapshot.exists) {
                var planData=snapshot.data();
                var createdAt=firebase.firestore.FieldValue.serverTimestamp();
                if(planData.expiryDay=="-1") {
                    var expiryDay=null
                } else {
                    var currentDate=new Date();
                    currentDate.setDate(currentDate.getDate()+parseInt(planData.expiryDay));
                    var expiryDay=firebase.firestore.Timestamp.fromDate(currentDate);
                }
                database.collection('users').doc(userId).update({
                    'subscription_plan': planData,
                    'subscriptionPlanId': planId,
                    'subscriptionExpiryDate': expiryDay,
                    'subscriptionTotalOrders': planData.orderLimit
                })
                database.collection('parkings').where('userId', '==', userId).get().then((querySnapshot) => {
                    if (querySnapshot.empty) {
                        console.log("No matching documents found.");
                    }else{
                        querySnapshot.forEach((doc) => {
                            doc.ref.update({
                                'subscription_plan': planData, 
                                'subscriptionPlanId': planId,
                                'subscriptionExpiryDate': expiryDay,
                                'subscriptionTotalOrders': planData.orderLimit
                            })
                            .then(() => console.log(`Updated document: ${doc.id}`))
                            .catch((error) => console.error(`Error updating document ${doc.id}: `, error));
                        });
                    }
                })
                .catch((error) => console.error("Error fetching documents: ", error));


                database.collection('subscription_history').doc(id_order).set({
                    'id': id_order,
                    'user_id': userId,
                    'expiry_date': expiryDay,
                    'createdAt': createdAt,
                    'subscription_plan': planData,
                    'payment_type': "Manual Pay"
                }).then(async function(snapshot) {
                    window.location.reload();
                })
            }
        }
    }
    $('input[name="set_item_limit"]').on('change',function() {

        if($('#limited_item').is(':checked')) {
            $('.item-limit-div').removeClass('d-none');
        } else {
            $('.item-limit-div').addClass('d-none');
        }
    });
    $('input[name="set_order_limit"]').on('change',function() {
        if($('#limited_order').is(':checked')) {
            $('.order-limit-div').removeClass('d-none');
        } else {
            $('.order-limit-div').addClass('d-none');
        }
    });
    $("#updateLimitModal").on('shown.bs.modal',function() {
        database.collection('users').where('id','==',id).get().then(async function(snapshot) {
            var data=snapshot.docs[0].data();
            if(data.subscription_plan.itemLimit!='-1') {
                $("#limited_item").prop('checked',true);
                $('.item-limit-div').removeClass('d-none');
                $('#item_limit').val(data.subscription_plan.itemLimit);
            } else {
                $("#unlimited_item").prop('checked',true);
            }
            if(data.subscription_plan.orderLimit!='-1') {
                $("#limited_order").prop('checked',true);
                $('.order-limit-div').removeClass('d-none');
                $('#order_limit').val(data.subscription_plan.orderLimit);
            } else {
                $("#unlimited_order").prop('checked',true);
            }
        })
    })
    $('.update-plan-limit').click(async function() {

        var set_item_limit=$('input[name="set_item_limit"]:checked').val();
        var item_limit=(set_item_limit=='limited')? $('#item_limit').val():'-1';
        var set_order_limit=$('input[name="set_order_limit"]:checked').val();
        var order_limit=(set_order_limit=='limited')? $('#order_limit').val():'-1';

        if(set_item_limit=='limited'&&($('#item_limit').val()=='' || $('#item_limit').val() <= 0)) {
            $(".item_limit_err").html("<p>{{ trans('lang.enter_item_limit') }}</p>");
            return false;
        } else if(set_order_limit=='limited'&&($('#order_limit').val()=='' || $('#order_limit').val() <= 0)) {
            $(".order_limit_err").html("<p>{{ trans('lang.enter_order_limit') }}</p>");
            return false;
        } else {
            await database.collection('users').doc(id).update({
                'subscription_plan.orderLimit': order_limit,
                'subscription_plan.itemLimit': item_limit,
                'subscriptionTotalOrders':order_limit
            }).then(async function(result) {
                database.collection('parkings').where('userId', '==', id).get().then((querySnapshot) => {
                    if (querySnapshot.empty) {
                        console.log("No matching documents found.");
                        window.location.reload();
                    }else{
                        querySnapshot.forEach((doc) => {
                            doc.ref.update({
                                'subscription_plan.orderLimit': order_limit,
                                'subscription_plan.itemLimit': item_limit,
                                'subscriptionTotalOrders':order_limit
                            })
                            .then(() => window.location.reload())
                            .catch((error) => console.error(`Error updating document ${doc.id}: `, error));
                        });
                    }
                })
                .catch((error) => console.error("Error fetching documents: ", error));

            });
        }
    })


</script>
@endsection
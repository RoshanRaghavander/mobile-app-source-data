@extends('layouts.app')



@section('content')

<div class="page-wrapper">

    <div class="card">

        <div class="payment-top-tab mt-3 mb-3">

            <ul class="nav nav-tabs card-header-tabs align-items-end">

                <li class="nav-item">

                    <a class="nav-link stripe_active_label" href="{!! url('settings/payments/stripe') !!}"><i

                            class="fa fa-envelope-o mr-2"></i>{{trans('lang.app_setting_stripe')}}<span

                            class="badge ml-2"></span>

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link cod_active_label" href="{!! url('settings/payments/cod') !!}"><i

                            class="fa fa-envelope-o mr-2"></i>{{trans('lang.app_setting_cod_short')}}<span

                            class="badge ml-2"></span>

                    </a>

                </li>

                <!-- <li class="nav-item">

                        <a class="nav-link apple_pay_active_label" href="{!! url('settings/payments/applepay') !!}"><i

                                    class="fa fa-envelope-o mr-2"></i>{{trans('lang.app_setting_apple_pay')}}<span

                                    class="badge ml-2"></span>

                        </a>

                    </li> -->

                <li class="nav-item">

                    <a class="nav-link razorpay_active_label" href="{!! url('settings/payments/razorpay') !!}"><i

                            class="fa fa-envelope-o mr-2"></i>{{trans('lang.app_setting_razorpay')}}<span

                            class="badge ml-2"></span>

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link paypal_active_label" href="{!! url('settings/payments/paypal') !!}"><i

                            class="fa fa-envelope-o mr-2"></i>{{trans('lang.app_setting_paypal')}}<span

                            class="badge ml-2"></span>

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link paytm_active_label" href="{!! url('settings/payments/paytm') !!}"><i

                            class="fa fa-envelope-o mr-2"></i>{{trans('lang.app_setting_paytm')}}<span

                            class="badge ml-2"></span>

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link wallet_active_label" href="{!! url('settings/payments/wallet') !!}"><i

                            class="fa fa-envelope-o mr-2"></i>{{trans('lang.app_setting_wallet')}}<span

                            class="badge ml-2"></span>

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link active payfast_active_label" href="{!! url('settings/payments/payfast') !!}"><i

                            class="fa fa-envelope-o mr-2"></i>{{trans('lang.payfast')}}<span class="badge ml-2"></span>

                    </a>

                </li>





                <li class="nav-item">

                    <a class="nav-link paystack_active_label" href="{!! url('settings/payments/paystack') !!}"><i

                            class="fa fa-envelope-o mr-2"></i>{{trans('lang.app_setting_paystack_lable')}}<span

                            class="badge ml-2"></span></a>

                </li>



                <li class="nav-item">

                    <a class="nav-link flutterWave_active_label" href="{!! url('settings/payments/flutterwave') !!}"><i

                            class="fa fa-envelope-o mr-2"></i>{{trans('lang.flutterWave')}}<span

                            class="badge ml-2"></span></a>

                </li>

                <li class="nav-item">

                    <a class="nav-link mercadopago_active_label" href="{!! url('settings/payments/mercadopago') !!}"><i

                            class="fa fa-envelope-o mr-2"></i>{{trans('lang.mercadopago')}}<span

                            class="badge ml-2"></span></a>

                </li>

                <li class="nav-item">

                    <a class="nav-link xendit_active_label"

                    href="{!! url('settings/payments/xendit') !!}"><i

                        class="fa fa-envelope-o mr-2"></i>{{trans('lang.app_setting_xendit')}}<span

                        class="badge ml-2"></span></a>

                </li>

                <li class="nav-item">

                    <a class="nav-link orangepay_active_label"

                    href="{!! url('settings/payments/orangepay') !!}"><i

                        class="fa fa-envelope-o mr-2"></i>{{trans('lang.app_setting_orangepay')}}<span

                        class="badge ml-2"></span></a>

                </li>

                <li class="nav-item">

                    <a class="nav-link midtrans_active_label"

                    href="{!! url('settings/payments/midtrans') !!}"><i

                        class="fa fa-envelope-o mr-2"></i>{{trans('lang.app_setting_midtrans')}}<span

                        class="badge ml-2"></span></a>

                </li>
                 <li class="nav-item">

                    <a class="nav-link instamojo_active_label"

                    href="{!! url('settings/payments/instamojo') !!}"><i

                        class="fa fa-envelope-o mr-2"></i>{{trans('lang.app_setting_instamojo')}}<span class="badge ml-2"></span></a>
                </li>
                <li class="nav-item">

                    <a class="nav-link cashfree_active_label"

                    href="{!! url('settings/payments/cashfree') !!}"><i

                        class="fa fa-envelope-o mr-2"></i>{{trans('lang.app_setting_cashfree')}}<span class="badge ml-2"></span></a>
                </li>
                <li class="nav-item">

                    <a class="nav-link foloosi_active_label"

                    href="{!! url('settings/payments/foloosi') !!}"><i

                        class="fa fa-envelope-o mr-2"></i>{{trans('lang.app_setting_foloosi')}}<span class="badge ml-2"></span></a>
                </li>
                <li class="nav-item">

                    <a class="nav-link mtnmomo_active_label"

                    href="{!! url('settings/payments/mtnmomo') !!}"><i

                        class="fa fa-envelope-o mr-2"></i>{{trans('lang.app_setting_mtnmomo')}}<span class="badge ml-2"></span></a>
                </li>
                <li class="nav-item">

                    <a class="nav-link paymongo_active_label"

                    href="{!! url('settings/payments/paymongo') !!}"><i

                        class="fa fa-envelope-o mr-2"></i>{{trans('lang.app_setting_paymongo')}}<span class="badge ml-2"></span></a>
                </li>
                <li class="nav-item">

                    <a class="nav-link phonepe_active_label"

                    href="{!! url('settings/payments/phonepe') !!}"><i

                        class="fa fa-envelope-o mr-2"></i>{{trans('lang.app_setting_phonepe')}}<span class="badge ml-2"></span></a>
                </li>

            </ul>

        </div>

        <div class="card-body">

            <div id="data-table_processing" class="dataTables_processing panel panel-default" style="display: none;">

                Processing...

            </div>

            <div class="row restaurant_payout_create">

                <div class="restaurant_payout_create-inner">

                    <fieldset>

                        <legend>{{trans('lang.app_setting_payfast')}}</legend>

                        <div class="form-check width-100">

                            <input type="checkbox" class=" enable_payfast" id="enable_payfast">

                            <label class="col-3 control-label"

                                for="enable_payfast">{{trans('lang.app_setting_enable_payfast')}}</label>

                        </div>



                        <div class="form-check width-100">

                            <input type="checkbox" class="sand_box_mode" id="sand_box_mode">

                            <label class="col-3 control-label"

                                for="sand_box_mode">{{trans('lang.app_setting_enable_sandbox_mode_payfast')}}</label>

                        </div>



                        <div class="form-group row width-100">

                            <label class="col-3 control-label">{{trans('lang.app_setting_merchant_key')}}</label>

                            <div class="col-7">

                                <input type="password" class="form-control merchant_key">

                                <div class="form-text text-muted">

                                    {!! trans('lang.app_setting_merchant_key_help') !!}

                                </div>

                            </div>

                        </div>



                        <div class="form-group row width-100">

                            <label class="col-3 control-label">{{trans('lang.app_setting_merchant_id')}}</label>

                            <div class="col-7">

                                <input type="password" class=" form-control merchant_id">

                                <div class="form-text text-muted">

                                    {!! trans('lang.app_setting_merchant_id_help') !!}

                                </div>

                            </div>

                        </div>



                        <div class="form-group row width-100">

                            <label class="col-3 control-label">{{trans('lang.app_setting_payfast_cancel_url')}}</label>

                            <div class="col-7">

                                <input type="password" class=" form-control cancel_url">

                            </div>

                        </div>



                        <div class="form-group row width-100">

                            <label class="col-3 control-label">{{trans('lang.app_setting_payfast_notify_url')}}</label>

                            <div class="col-7">

                                <input type="password" class=" form-control notify_url">

                            </div>

                        </div>



                        <div class="form-group row width-100">

                            <label class="col-3 control-label">{{trans('lang.app_setting_payfast_return_url')}}</label>

                            <div class="col-7">

                                <input type="password" class=" form-control return_url">

                            </div>

                        </div>





                    </fieldset>

                    <fieldset>

                        <legend>{{trans('lang.withdraw_setting')}}</legend>

                        <div class="form-check width-100">

                            <div class="form-text text-muted">

                                {!! trans('lang.withdraw_setting_not_available_help') !!}

                            </div>

                        </div>

                    </fieldset>

                </div>

            </div>

        </div>



        <div class="form-group col-12 text-center btm-btn">

            <button type="button" class="btn btn-primary edit-setting-btn save_payfast_btn"><i class="fa fa-save"></i>

                {{trans('lang.save')}}</button>

            <a href="{{url('/dashboard')}}" class="btn btn-default"><i

                    class="fa fa-undo"></i>{{trans('lang.cancel')}}</a>

        </div>

    </div>

</div>



@endsection



@section('scripts')

<script>

    var database = firebase.firestore();

    var paymentRef = database.collection('settings').doc('payment');

    var photo = "";

    var fileName = "";

    var ImageFile = "";

    var storageRef = firebase.storage().ref('images');

    var storage = firebase.storage();

    $(document).ready(function () {



        $('.setting_menu').addClass('active').attr('aria-expanded', true);

        $('.setting_payment_menu').addClass('active').closest('li').addClass('active');

        $('.setting_sub_menu').addClass('in').attr('aria-expanded', true);



        jQuery("#overlay").show();

        paymentRef.get().then(async function (paymentSnapshots) {

            var payment = paymentSnapshots.data().payfast;

            if (payment.enable) {

                $("#enable_payfast").prop('checked', true);



                jQuery(".payfast_active_label span").addClass('badge-success');

                jQuery(".payfast_active_label span").text('Active');

            }

            if (payment.isSandbox) {

                $("#sand_box_mode").prop('checked', true);

            }



            $('.merchant_key').val(payment.merchantKey);

            $('.merchant_id').val(payment.merchantId);

            $('.cancel_url').val(payment.cancel_url);

            $('.notify_url').val(payment.notify_url);

            $('.return_url').val(payment.return_url);



            var cash = paymentSnapshots.data().cash;

            if (cash.enable) {

                $(".enable_cod").prop('checked', true);



                $(".cod_active_label span").addClass('badge-success');

                $(".cod_active_label span").text('Active');

            }



            var flutterWave = paymentSnapshots.data().flutterWave;



            if (flutterWave.enable) {

                jQuery(".flutterWave_active_label span").addClass('badge-success');

                jQuery(".flutterWave_active_label span").text('Active');

            }



            var mercadoPago = paymentSnapshots.data().mercadoPago;



            if (mercadoPago.enable) {

                jQuery(".mercadopago_active_label span").addClass('badge-success');

                jQuery(".mercadopago_active_label span").text('Active');

            }



            var xendit = paymentSnapshots.data().xendit;



            if (xendit.enable) {

                jQuery(".xendit_active_label span").addClass('badge-success');

                jQuery(".xendit_active_label span").text('Active');

            }



            var orangepay = paymentSnapshots.data().orangePay;



            if (orangepay.enable) {

                jQuery(".orangepay_active_label span").addClass('badge-success');

                jQuery(".orangepay_active_label span").text('Active');

            }



            var midtrans = paymentSnapshots.data().midtrans;



            if (midtrans.enable) {

                jQuery(".midtrans_active_label span").addClass('badge-success');

                jQuery(".midtrans_active_label span").text('Active');

            }









            var payStack = paymentSnapshots.data().payStack;



            if (payStack.enable) {

                jQuery(".paystack_active_label span").addClass('badge-success');

                jQuery(".paystack_active_label span").text('Active');

            }



            var paypal = paymentSnapshots.data().paypal;



            if (paypal.enable) {

                jQuery(".paypal_active_label span").addClass('badge-success');

                jQuery(".paypal_active_label span").text('Active');

            }



            var paytm = paymentSnapshots.data().paytm;



            if (paytm.enable) {

                jQuery(".paytm_active_label span").addClass('badge-success');

                jQuery(".paytm_active_label span").text('Active');

            }



            var razorpay = paymentSnapshots.data().razorpay;



            if (razorpay.enable) {

                jQuery(".razorpay_active_label span").addClass('badge-success');

                jQuery(".razorpay_active_label span").text('Active');

            }



            var strip = paymentSnapshots.data().strip;



            if (strip.enable) {

                jQuery(".stripe_active_label span").addClass('badge-success');

                jQuery(".stripe_active_label span").text('Active');

            }



            var wallet = paymentSnapshots.data().wallet;



            if (wallet.enable) {

                jQuery(".wallet_active_label span").addClass('badge-success');

                jQuery(".wallet_active_label span").text('Active');

            }
                 var instamojo = paymentSnapshots.data().instamojo;
            if (instamojo.enable) {

                jQuery(".instamojo_active_label span").addClass('badge-success');

                jQuery(".instamojo_active_label span").text('Active');

            }
            var foloosi = paymentSnapshots.data().foloosi;
            if (foloosi.enable) {

                jQuery(".foloosi_active_label span").addClass('badge-success');

                jQuery(".foloosi_active_label span").text('Active');

            }
            var mtnmomo = paymentSnapshots.data().mtnmomo;
            if (mtnmomo.enable) {

                jQuery(".mtnmomo_active_label span").addClass('badge-success');

                jQuery(".mtnmomo_active_label span").text('Active');

            }
             var paymongo = paymentSnapshots.data().paymongo;
            if (paymongo.enable) {

                jQuery(".paymongo_active_label span").addClass('badge-success');

                jQuery(".paymongo_active_label span").text('Active');

            }
            var cashfree = paymentSnapshots.data().cashfree;
            if (cashfree.enable) {

                jQuery(".cashfree_active_label span").addClass('badge-success');

                jQuery(".cashfree_active_label span").text('Active');

             }
             var phonepe = paymentSnapshots.data().phonepe;
            if (phonepe.enable) {

                jQuery(".phonepe_active_label span").addClass('badge-success');

                jQuery(".phonepe_active_label span").text('Active');

             }



            jQuery("#overlay").hide();

        })

        $(".save_payfast_btn").click(function () {



            var merchantKey = $(".merchant_key").val();

            var merchantId = $(".merchant_id").val();

            var cancel_url = $(".cancel_url").val();

            var notify_url = $(".notify_url").val();

            var return_url = $(".return_url").val();

            var isEnabled = $("#enable_payfast").is(":checked");

            var isSandBox = $("#sand_box_mode").is(":checked");



            database.collection('settings').doc("payment").update({

                'payfast.enable': isEnabled,

                'payfast.isSandbox': isSandBox,

                'payfast.merchantKey': merchantKey,

                'payfast.merchantId': merchantId,

                'payfast.cancel_url': cancel_url,

                'payfast.notify_url': notify_url,

                'payfast.return_url': return_url,

            }).then(function (result) {

                window.location.href = '{{ url("settings/payments/payfast")}}';

            });



        })

    })



</script>

@endsection


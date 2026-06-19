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







                        <a class="nav-link razorpay_active_label"







                           href="{!! url('settings/payments/razorpay') !!}"><i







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







                        <a class="nav-link payfast_active_label" href="{!! url('settings/payments/payfast') !!}"><i







                                class="fa fa-envelope-o mr-2"></i>{{trans('lang.payfast')}}<span







                                class="badge ml-2"></span>







                        </a>







                    </li>















                    <li class="nav-item">







                        <a class="nav-link paystack_active_label" href="{!! url('settings/payments/paystack') !!}"><i







                                class="fa fa-envelope-o mr-2"></i>{{trans('lang.app_setting_paystack_lable')}}<span







                                class="badge ml-2"></span></a>







                    </li>















                    <li class="nav-item">







                        <a class="nav-link flutterWave_active_label"







                           href="{!! url('settings/payments/flutterwave') !!}"><i







                                class="fa fa-envelope-o mr-2"></i>{{trans('lang.flutterWave')}}<span







                                class="badge ml-2"></span></a>







                    </li>







                    <li class="nav-item">







                        <a class="nav-link mercadopago_active_label"







                           href="{!! url('settings/payments/mercadopago') !!}"><i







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

                        <a class="nav-link active orangepay_active_label"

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







                <div id="data-table_processing" class="dataTables_processing panel panel-default"







                     style="display: none;">Processing...







                </div>







                <div class="row restaurant_payout_create">







                    <div class="restaurant_payout_create-inner">







                        <fieldset>







                            <legend>{{trans('lang.app_setting_orangepay')}}</legend>







                            <div class="form-check width-100">







                                <input type="checkbox" class=" enable_orangepay" id="enable_orangepay">







                                <label class="col-3 control-label"







                                       for="enable_orangepay">{{trans('lang.app_setting_enable_orangepay')}}</label>







                            </div>















                            <div class="form-check width-100">







                                <input type="checkbox" class="sand_box_mode" id="sand_box_mode">







                                <label class="col-3 control-label"







                                       for="sand_box_mode">{{trans('lang.app_setting_enable_sandbox_mode')}}</label>







                            </div>







                            <div class="form-group row width-100">







                                <label class="col-3 control-label">{{trans('lang.app_setting_orangepay_merchantKey')}}</label>







                                <div class="col-7">







                                    <input type="text" class="form-control orangepay_merchantKey">







                                    <div class="form-text text-muted">







                                        {!! trans('lang.app_setting_orangepay_merchantKey_help') !!}







                                    </div>







                                </div>







                            </div>







                            <div class="form-group row width-100">







                                <label class="col-3 control-label">{{trans('lang.app_setting_orangepay_auth')}}</label>







                                <div class="col-7">







                                    <input type="text" class="form-control orangepay_auth">







                                    <div class="form-text text-muted">







                                        {!! trans('lang.app_setting_orangepay_auth_help') !!}







                                    </div>







                                </div>







                            </div>







                            <div class="form-group row width-100">







                                <label class="col-3 control-label">{{trans('lang.app_setting_orangepay_clientid')}}</label>







                                <div class="col-7">







                                    <input type="password" class="form-control orangepay_clientId">







                                    <div class="form-text text-muted">







                                        {!! trans('lang.app_setting_orangepay_clientid_help') !!}







                                    </div>







                                </div>







                            </div>















                            <div class="form-group row width-100">







                                <label class="col-3 control-label">{{trans('lang.app_setting_orangepay_secret')}}</label>







                                <div class="col-7">







                                    <input type="password" class=" form-control orangepay_secret">







                                    <div class="form-text text-muted">







                                        {!! trans('lang.app_setting_orangepay_secret_help') !!}







                                    </div>







                                </div>







                            </div>







                            <div class="form-group row width-100">







                                <label class="col-3 control-label">{{trans('lang.app_setting_orangepay_cancelurl')}}</label>







                                <div class="col-7">







                                    <input type="text" class=" form-control orangepay_cancelUrl">







                                    <div class="form-text text-muted">







                                        {!! trans('lang.app_setting_orangepay_cancelurl_help') !!}







                                    </div>







                                </div>







                            </div>







                            <div class="form-group row width-100">







                                <label class="col-3 control-label">{{trans('lang.app_setting_orangepay_notifyurl')}}</label>







                                <div class="col-7">







                                    <input type="text" class=" form-control orangepay_notifyUrl">







                                    <div class="form-text text-muted">







                                        {!! trans('lang.app_setting_orangepay_notifyurl_help') !!}







                                    </div>







                                </div>







                            </div>







                            <div class="form-group row width-100">







                                <label class="col-3 control-label">{{trans('lang.app_setting_orangepay_returnurl')}}</label>







                                <div class="col-7">







                                    <input type="text" class=" form-control orangepay_returnUrl">







                                    <div class="form-text text-muted">







                                        {!! trans('lang.app_setting_orangepay_returnurl_help') !!}







                                    </div>







                                </div>







                            </div>













                        </fieldset>







                    </div>







                </div>







            </div>















            <div class="form-group col-12 text-center btm-btn">







                <button type="button" class="btn btn-primary edit-setting-btn"><i







                        class="fa fa-save"></i> {{trans('lang.save')}}</button>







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







                var payment = paymentSnapshots.data().orangePay;







                if (payment.enable) {







                    $("#enable_orangepay").prop('checked', true);



                    jQuery(".orangepay_active_label span").addClass('badge-success');



                    jQuery(".orangepay_active_label span").text('Active');



                }







                if (payment.isSandbox) {







                    $("#sand_box_mode").prop('checked', true);







                }







                $('.orangepay_clientId').val(payment.clientId);







                $('.orangepay_secret').val(payment.clientSecret);







                $('.orangepay_merchantKey').val(payment.merchantKey);







                $('.orangepay_auth').val(payment.auth);







                $('.orangepay_cancelUrl').val(payment.cancelUrl);







                $('.orangepay_notifyUrl').val(payment.notifyUrl);







                $('.orangepay_returnUrl').val(payment.returnUrl);







                if (payment.hasOwnProperty('image')) {















                    if (payment.image != '' && payment.image != null) {







                        $(".payment_image").append('<span class="image-item"><span class="remove-btn"><i class="fa fa-remove"></i></span><img class="rounded" style="width:50px" src="' + payment.image + '" alt="image"></span>');







                        photo = payment.image;







                        ImageFile = payment.image;







                    } else {







                        photo = "";







                    }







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























                var payStack = paymentSnapshots.data().payStack;















                if (payStack.enable) {







                    jQuery(".paystack_active_label span").addClass('badge-success');







                    jQuery(".paystack_active_label span").text('Active');







                }















                var payfast = paymentSnapshots.data().payfast;















                if (payfast.enable) {







                    jQuery(".payfast_active_label span").addClass('badge-success');







                    jQuery(".payfast_active_label span").text('Active');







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







                var razorpay = paymentSnapshots.data().razorpay;















                if (razorpay.enable) {







                    jQuery(".razorpay_active_label span").addClass('badge-success');







                    jQuery(".razorpay_active_label span").text('Active');







                }



                var xendit = paymentSnapshots.data().xendit;



                if (xendit.enable) {







                    jQuery(".xendit_active_label span").addClass('badge-success');







                    jQuery(".xendit_active_label span").text('Active');







                }



                var orangePay = paymentSnapshots.data().orangePay;



                if (orangePay.enable) {



                    jQuery(".orangepay_active_label span").addClass('badge-success');

                    jQuery(".orangepay_active_label span").text('Active');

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


                var midtrans = paymentSnapshots.data().midtrans;



                if (midtrans.enable) {



                    jQuery(".midtrans_active_label span").addClass('badge-success');

                    jQuery(".midtrans_active_label span").text('Active');



                }



                jQuery("#overlay").hide();



            })



        });



        $(".edit-setting-btn").click(function () {



            var returnUrl = $(".orangepay_returnUrl").val();







            var notifyUrl = $(".orangepay_notifyUrl").val();







            var cancelUrl = $(".orangepay_cancelUrl").val();







            var auth = $(".orangepay_auth").val();







            var merchantKey = $(".orangepay_merchantKey").val();







            var clientId = $(".orangepay_clientId").val();







            var clientSecret = $(".orangepay_secret").val();







            var isEnabled = $("#enable_orangepay").is(":checked");







            var isSandBox = $("#sand_box_mode").is(":checked");








                database.collection('settings').doc("payment").update({







                    'orangePay.enable': isEnabled,







                    'orangePay.isSandbox': isSandBox,







                    'orangePay.merchantKey': merchantKey,







                    'orangePay.auth': auth,







                    'orangePay.clientId': clientId,







                    'orangePay.clientSecret': clientSecret,







                    'orangePay.cancelUrl': cancelUrl,







                    'orangePay.notifyUrl': notifyUrl,







                    'orangePay.returnUrl': returnUrl







                }).then(function (result) {







                    window.location.href = '{{ url("settings/payments/orangepay")}}';







                })
                .catch(err => {
                    jQuery("#overlay").hide();
                    $(".error_top").show();
                    $(".error_top").html("");
                    $(".error_top").append("<p>" + err + "</p>");
                    window.scrollTo(0, 0);
                });







        });
































    </script>







@endsection








@extends('layouts.app')
@php
    $cityToCountry= file_get_contents(public_path('countriesdata.json'));
    $cityToCountry=json_decode($cityToCountry,true);
    $countriesJs=array();
    foreach($cityToCountry as $key=>$value){
        $countriesJs[$key]=$value;
    }
@endphp
@section('content')
<div class="siddhi-checkout">
    <div class="container position-relative">
        <div class="py-5 row mt-5">
            <div class="col-md-12 mb-3 mt-5">
                <div>
                    <div class="siddhi-cart-item mb-3 rounded shadow-sm bg-white overflow-hidden">
                        <div class="siddhi-cart-item-profile bg-white p-3">
                            <div class="card card-default">
                                @if($message = Session::get('success'))
                                    <div class="py-5 linus-coming-soon d-flex justify-content-center align-items-center">
                                        <div class="col-md-6">
                                            <div class="text-center pb-3">
                                                <h1 class="font-weight-bold">
                                                    {{trans('lang.your_wallet_amount_added_successfully')}}
                                                </h1>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@section('script')
@if($message = Session::get('success'))
    <script type="text/javascript">
   
        var fcmToken = '';
        var id_order = db.collection('tmp').doc().id;
        var userId = "<?php echo $id; ?>";
        var userDetailsRef = db.collection('users').where('id', "==", userId);
       
        <?php if(@$cart['payment_status'] == true && !empty(@$cart['wallet_cart_order']['order_json'])){ ?>
        $("#data-table_processing_order").show();
        var order_json = '<?php echo json_encode($cart['wallet_cart_order']['order_json']); ?>';
        order_json = JSON.parse(order_json);
        $(document).ready(async function () {
            await finalCheckout();
        });
        async function finalCheckout() {
            userDetailsRef.get().then(async function (userSnapshots) {
                var userDetails = userSnapshots.docs[0].data();
                var userOrdiginalBal = userDetails.walletAmount;
                payment_method = '<?php echo $payment_method; ?>';
                var createdDate = firebase.firestore.FieldValue.serverTimestamp();
                var expiry = new Date();
                expiry.setDate(expiry.getDate() + parseInt(order_json.expiryDay));
                var expireDate = new Date(expiry);
              
                var finalAmount = parseFloat(userOrdiginalBal) + parseFloat(order_json.price);
                await db.collection('users').doc(userId).update({'walletAmount': finalAmount.toString() }).then(async function (result) {
                    walletId = db.collection("tmp").doc().id;
                    db.collection('wallet_transaction').doc(walletId).set({                        
                        id: walletId,
                        amount: order_json.price.toString()  || "0", 
                        createdDate: firebase.firestore.FieldValue.serverTimestamp(),
                        isCredit: true,
                        note: "Wallet Topup",
                        paymentType: payment_method,                        
                        transactionId: "",
                        type: null,
                        userId: firebaseUid,
                    }).then(async function (result) {   
                                       
                        window.location.href = "<?php echo route('wallet.index'); ?>";
                    })
                });
            });
        }
        <?php } ?>
    </script>
@endif
@endsection
@endsection
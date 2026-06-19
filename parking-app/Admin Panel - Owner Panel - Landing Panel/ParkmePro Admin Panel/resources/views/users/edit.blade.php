@extends('layouts.app')



@section('content')
<?php
$countries = file_get_contents(public_path('json/countriesdata.json'));
$countries = json_decode($countries);
$countries = (array)$countries;
$newcountries = array();
$newcountriesjs = array();
foreach ($countries as $keycountry => $valuecountry) {
    $newcountries[$valuecountry->phoneCode] = $valuecountry;
    $newcountriesjs[$valuecountry->phoneCode] = $valuecountry->code;
}
?>

<div class="page-wrapper">

    <div class="row page-titles">

        <div class="col-md-5 align-self-center">

            <h3 class="text-themecolor">{{trans('lang.user_plural')}}</h3>

        </div>

        <div class="col-md-7 align-self-center">

            <ol class="breadcrumb">

                <li class="breadcrumb-item"><a href="{{url('/dashboard')}}">{{trans('lang.dashboard')}}</a></li>

                <li class="breadcrumb-item"><a href="{!! route('users') !!}">{{trans('lang.user_plural')}}</a></li>

                <li class="breadcrumb-item active">{{trans('lang.user_edit')}}</li>

            </ol>

        </div>



    </div>

    <div class="container-fluid">

        <div class="card pb-4">

            <div class="card-body">



                <div id="data-table_processing" class="dataTables_processing panel panel-default"

                    style="display: none;">{{trans('lang.processing')}}</div>



                <div class="row daes-top-sec mb-3">



                </div>



                <div class="error_top"></div>

                <div class="row restaurant_payout_create">

                    <div class="restaurant_payout_create-inner">



                        <fieldset>

                            <legend>{{trans('lang.user_details')}}</legend>

                            <div class="form-group row width-50">

                                <label class="col-3 control-label">{{trans('lang.user_name')}}<span

                                        class="required-field"></span></label>

                                <div class="col-7">

                                    <input type="text" class="form-control user_name">

                                    <div class="form-text text-muted">

                                        {{ trans("lang.user_name_help") }}

                                    </div>

                                </div>

                            </div>



                            <div class="form-group row width-50">

                                <label class="col-3 control-label">{{trans('lang.email')}}<span

                                        class="required-field"></span></label>

                                <div class="col-7">

                                    <input type="text" class="form-control user_email">

                                    <div class="form-text text-muted">

                                        {{ trans("lang.user_email_help") }}

                                    </div>

                                </div>

                            </div>



                            <div class="form-group row width-50" id="phone-box">

                                <label class="col-3 control-label">{{trans('lang.country_code')}}<span

                                        class="required-field"></span></label>

                                <div class="col-7">

                                    <select name="country" id="country_selector" class="form-control country_code">

                                        <option value="">{{ trans("lang.user_country_code_help") }}</option>

                                        @foreach($countries_data as $country)

                                        <option value="{{ $country->code }}"  data-phonecode="{{ $country->phoneCode }}" data-iso="{{ $country->code }}">{{$country->countryName}}

                                            (+{{$country->phoneCode}})

                                        </option>

                                        @endforeach

                                    </select>

                                    <div class="form-text text-muted">

                                        {{ trans("lang.user_country_code_help") }}

                                    </div>

                                </div>

                            </div>



                            <div class="form-group row width-50">

                                <label class="col-3 control-label">{{trans('lang.user_phone')}}<span

                                        class="required-field"></span></label>

                                <div class="col-7">

                                    <input type="text" class="form-control user_phone">

                                    <div class="form-text text-muted w-50">

                                        {{ trans("lang.user_phone_help") }}

                                    </div>

                                </div>



                            </div>



                            <div class="form-group row width-50">

                                <label class="col-3 control-label">{{trans('lang.user_dob')}}</label>

                                <div class="col-7">

                                    <input type="date" class="form-control user_dob">

                                </div>

                            </div>



                            <div class="form-group row width-50">

                                <label class="col-3 control-label">{{trans('lang.user_gender')}}</label>

                                <div class="col-7">

                                    <input type="radio" class="form-control" name="gender" id="Male" value="Male">

                                    <label for="Male">Male</label>

                                    <input type="radio" class="form-control" name="gender" id="Female" value="Female">

                                    <label for="Female">Female</label>

                                </div>

                            </div>



                            <div class="form-group row width-100">

                                <label class="col-3 control-label">{{trans('lang.restaurant_image')}}</label>

                                <input type="file" onChange="handleFileSelect(event)" class="col-7" id="userImage">

                                <div class="placeholder_img_thumb user_image"></div>

                                <div id="uploding_image"></div>

                            </div>

                        </fieldset>

                        <fieldset class="subscription_div d-none">

                            <legend>{{ trans('lang.subscription_model') }}</legend>



                            <div class="form-group row width-100">

                                <label class="col-4 control-label">{{ trans('lang.change_expiry_date') }}</label>

                                <div class="col-7">

                                    <input type="date" name="change_expiry_date" class="form-control"

                                        id="change_expiry_date" value="">

                                </div>

                            </div>

                            <input type="hidden" id="subscriptionPlanId">

                        </fieldset>

                        <fieldset class="commission_div d-none">
                            <legend><i class="mr-3 mdi mdi-shopping"></i>{{ trans('lang.admin_commission')}}</legend>
                            
                            <div class="form-group row width-50">
                                <label class="col-4 control-label">{{ trans('lang.commission_type')}}</label>
                                <div class="col-7">
                                    <select class="form-control commission_type" id="commission_type">
                                        <option value="percentage">{{ trans('lang.coupon_percent') }}</option>
                                        <option value="fix">{{ trans('lang.coupon_fixed') }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row width-50">
                                <label class="col-4 control-label">{{ trans('lang.admin_commission') }}</label>
                                <div class="col-7">
                                    <input type="number" value="0" class="form-control commission_fix">
                                </div>
                            </div>
                        </fieldset>



                        <fieldset class="owner_bank_details d-none">

                            <legend>{{trans('lang.bank_details')}}</legend>

                            <div class="form-group row width-100">

                                <label class="col-4 control-label">{{trans('lang.bank_name')}}</label>

                                <div class="col-7">

                                    <input type="text" name="bank_name" class="form-control bank_name" id="bankName">

                                </div>

                            </div>



                            <div class="form-group row width-100">

                                <label class="col-4 control-label">{{trans('lang.branch_name')}}</label>

                                <div class="col-7">

                                    <input type="text" name="branch_name" class="form-control branch_name"

                                        id="branchName">

                                </div>

                            </div>



                            <div class="form-group row width-100">

                                <label class="col-4 control-label">{{trans('lang.holder_name')}}</label>

                                <div class="col-7">

                                    <input type="text" name="holer_name" class="form-control holder_name"

                                        id="holderName">

                                </div>

                            </div>

                            <div class="form-group row width-100">

                                <label class="col-4 control-label">{{trans('lang.account_number')}}</label>

                                <div class="col-7">

                                    <input type="text" name="account_number" class="form-control account_number"

                                        id="accountNumber">

                                </div>

                            </div>

                            <div class="form-group row width-100">

                                <label class="col-4 control-label">{{trans('lang.other_information')}}</label>

                                <div class="col-7">

                                    <input type="text" name="other_information" class="form-control other_info"

                                        id="otherDetails">

                                </div>

                            </div>



                        </fieldset>





                    </div>

                </div>

            </div>

            <div class="form-group col-12 text-center btm-btn">

                <button type="button" class="btn btn-primary edit-form-btn edit-form-btn"><i class="fa fa-save"></i>

                    {{ trans('lang.save')}}</button>

                <a href="{!! route('users') !!}" class="btn btn-default"><i

                        class="fa fa-undo"></i>{{ trans('lang.cancel')}}</a>

            </div>

        </div>

    </div>

</div>



@endsection



@section('scripts')

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>



<script>



    var id="<?php echo $id; ?>";

    var database=firebase.firestore();

    var ref=database.collection('users').where("id","==",id);

    var currentCurrency='';

    var currencyAtRight=false;

    var decimal_degits=0;



    var storageRef=firebase.storage().ref('images');

    var storage=firebase.storage();

    var photo="";

    var fileName="";

    var userImageFile='';

    var placeholderImage="{{ asset('/images/default_user.png') }}";



    var append_list='';

    var bankRef=database.collection('bank_details').where("userId","==",id);

    bankRef.get().then(async function(snapshots) {



        if(snapshots.docs.length>0) {

            var bankData=snapshots.docs[0].data();

            $('.bank_name').val(bankData.bankName);

            $('.branch_name').val(bankData.branchName);

            $('.holder_name').val(bankData.holderName);

            $('.account_number').val(bankData.accountNumber);

            $('.other_info').val(bankData.otherInformation);

        }

    });

    var user_role=null;


    $(document).ready(function() {



        $('.user_menu').addClass('active');



        jQuery("#overlay").show();
        
        var newcountriesjs = '<?php echo json_encode($newcountriesjs); ?>';

        var newcountriesjs = JSON.parse(newcountriesjs);



       function formatState(state) {
    if (!state.id) {
        return state.text;
    }
    var $option = $(state.element);
    var phoneCode = $option.data('phonecode');
   
    if (!phoneCode || !newcountriesjs[phoneCode]) {
        return state.text;
    }
    var baseUrl = "<?php echo URL::to('/'); ?>/flags/120/";
    var isoLower = $option.data('iso').toLowerCase();
  
    var $state = $(
        '<span><img src="' + baseUrl + '/' + isoLower + '.png" class="img-flag" /> ' + state.text + '</span>'
    );
    return $state;
}

// Use the same for formatState2 (selection)
function formatState2(state) {
    return formatState(state);  // Or duplicate the code
}
            jQuery("#country_selector").select2({

                templateResult: formatState,

                templateSelection: formatState2,

                placeholder: "Select Country",

                allowClear: true

            });

        ref.get().then(async function(snapshots) {

            var user=snapshots.docs[0].data();

            $(".user_name").val(user.fullName);

            $(".user_email").val(shortEmail(user.email));

            $(".user_phone").val(EditPhoneNumber(user.phoneNumber));

     
            if(user.adminCommission && user.adminCommission.type && user.adminCommission.amount){
                const commissionType = $("#commission_type").val(user.adminCommission.type);
                const fixCommission = $(".commission_fix").val(user.adminCommission.amount);
            }

            user_role=user.role;

            if(user.role&&user.role=="owner") {
                $('.commission_div').removeClass('d-none');
                $('.owner_bank_details').removeClass('d-none');

            }

            if(user.dateOfBirth!=null&&user.dateOfBirth!="") {



                var today=new Date(user.dateOfBirth);

                var dd=today.getDate();

                var mm=today.getMonth()+1; 



                var yyyy=today.getFullYear();

                if(dd<10) {

                    dd='0'+dd

                }

                if(mm<10) {

                    mm='0'+mm

                }

                today=yyyy+'-'+mm+'-'+dd;



                $(".user_dob").attr('value',today);

            }

            if(user.gender=="Male") {

                $("#Male").prop('checked',true);

            } else if(user.gender=="Female") {

                $("#Female").prop('checked',true);

            }

       if (user.countryISOCode) {
        
            const isoCode = user.countryISOCode.toUpperCase();
            $("#country_selector").val(isoCode).trigger('change');
        } else if (user.countryCode) {
            let phoneCode = user.countryCode;
            if (phoneCode.startsWith('+')) phoneCode = phoneCode.substring(1);
            $("#country_selector").val(phoneCode).trigger('change');  
        }
            
        

            if(user.profilePic==''||user.profilePic==null) {

                $(".user_image").append('<span class="image-item"><span class="remove-btn"><i class="fa fa-remove"></i></span><img class="rounded" style="width:50px" src="'+placeholderImage+'" alt="image">');

            } else {

                photo=user.profilePic;

                userImageFile=user.profilePic;

                $(".user_image").append('<span class="image-item"><span class="remove-btn"><i class="fa fa-remove"></i></span><img class="rounded" style="width:50px" src="'+user.profilePic+'" alt="image">');

            }



            if(user.hasOwnProperty('subscriptionExpiryDate')&&user.subscriptionExpiryDate!=null) {

                const expiresAt=new Date(user.subscriptionExpiryDate.toDate());

                const [year,month,day]=expiresAt.toISOString().slice(0,10).split("-");

                const formattedDate=`${year}-${month}-${day}`;

                $('#change_expiry_date').val(formattedDate);

            }

            if(user.hasOwnProperty('subscriptionPlanId')&&user.subscriptionPlanId!=null) {

                $('#subscriptionPlanId').val(user.subscriptionPlanId);

                $('.subscription_div').removeClass('d-none');

            }



            jQuery("#overlay").hide();

        })



    });



    $(".edit-form-btn").click(async function() {



        var name=$(".user_name").val();

        var email=$(".user_email").val();

        var userPhone=$(".user_phone").val();

        
    var selectedOption = $("#country_selector option:selected");
var userCountryCode = selectedOption.data('phonecode');  
var countryIsoCode = selectedOption.val();  

var countryCode = userCountryCode ?  + userCountryCode : '';

        var userGender=$("input[name=gender]:checked").val();



        if(userGender==undefined) {

            userGender=null;

        }

        var user_dob=$(".user_dob").val();



        var userDob=null;

        if(user_dob&&user_dob!=undefined) {

            userDob=new Date(user_dob).toLocaleString('en-us',{

                month: 'long',

                year: 'numeric',

                day: 'numeric'

            });

        }

        var subscriptionPlanId=$('#subscriptionPlanId').val();

        var change_expiry_date=$('#change_expiry_date').val();

        if(change_expiry_date!=''&&change_expiry_date!=null) {

            var subscriptionPlanExpiryDate=firebase.firestore.Timestamp.fromDate(new Date(

                change_expiry_date));

        } else {

            var subscriptionPlanExpiryDate=null;

        }

        if(name=='') {

            $(".error_top").show();

            $(".error_top").html("");

            $(".error_top").append("<p>{{trans('lang.user_name_error')}}</p>");

            window.scrollTo(0,0);

        } else if(email=='') {

            $(".error_top").show();

            $(".error_top").html("");

            $(".error_top").append("<p>{{trans('lang.user_email_error')}}</p>");

            window.scrollTo(0,0);

        } else if(userPhone=='') {

            $(".error_top").show();

            $(".error_top").html("");

            $(".error_top").append("<p>{{trans('lang.user_phone_error')}}</p>");

            window.scrollTo(0,0);

        } else if(userCountryCode=='') {

            $(".error_top").show();

            $(".error_top").html("");

            $(".error_top").append("<p>{{trans('lang.user_country_code_error')}}</p>");

            window.scrollTo(0,0);

        } else {

            jQuery("#overlay").show();
            const commissionType = $("#commission_type").val();
            const fixCommission = $(".commission_fix").val().toString();
            const isEnabled = true;
            const adminCommission = { "type": commissionType, "amount": fixCommission, "enable": isEnabled };
          

            await storeImageData().then(IMG => {

                if(user_role=='owner'&&subscriptionPlanId!='') {

                    updateData={

                        'fullName': name,

                        'email': email,

                        'phoneNumber': userPhone,

                        'profilePic': IMG,

                        'countryCode': '+'+userCountryCode,
                        'countryISOCode': countryIsoCode,

                        'dateOfBirth': userDob,

                        'gender': userGender,

                        'subscriptionExpiryDate': subscriptionPlanExpiryDate,

                        'adminCommission': adminCommission
                    }

                } else {

                    updateData={

                        'fullName': name,

                        'email': email,

                        'phoneNumber': userPhone,

                        'profilePic': IMG,

                        'countryCode': '+'+userCountryCode,
                        'countryISOCode': countryISOCode,

                        'dateOfBirth': userDob,

                        'gender': userGender,

                    }

                }

                database.collection('users').doc(id).update(updateData).then(function(result) {

                    if(user_role=="owner") {

                        if(subscriptionPlanId!='') {
                            database.collection('parkings').where('userId', '==', id).get().then((querySnapshot) => {
                                if (querySnapshot.empty) {
                                  
                                    updateSubscriptionHistory(id,subscriptionPlanId,subscriptionPlanExpiryDate)
                                }else{
                                    querySnapshot.forEach((doc) => {
                                        doc.ref.update({
                                           'subscriptionExpiryDate': subscriptionPlanExpiryDate
                                        })
                                        .then(() => updateSubscriptionHistory(id,subscriptionPlanId,subscriptionPlanExpiryDate))
                                        .catch((error) => console.error(`Error updating document ${doc.id}: `, error));
                                    });
                                }
                            })
                        }

                        addBankDetails();

                    } else {

                        window.location.href='{{ route("users")}}';

                    }

                })

            }).catch(err => {

                jQuery("#overlay").hide();

                $(".error_top").show();

                $(".error_top").html("");

                $(".error_top").append("<p>"+err+"</p>");

                window.scrollTo(0,0);

            });

        }

    })



    async function updateSubscriptionHistory(user_id,subscriptionPlanId,subscriptionPlanExpiryDate) {

        try {

            const userRef=database.collection('users').doc(user_id);

            const userDoc=await userRef.get();

            const data=userDoc.data();

            const lastSubscriptionHistory=await database.collection('subscription_history').where('user_id','==',user_id).orderBy('createdAt','desc').get();

            if(lastSubscriptionHistory&&lastSubscriptionHistory.docs&&lastSubscriptionHistory.docs.length>0) {

                const subscriptionData=lastSubscriptionHistory.docs[0].data();

                database.collection('subscription_history').doc(subscriptionData.id).update({

                    'expiry_date': subscriptionPlanExpiryDate,

                });

            }



        } catch(error) {

            console.error("Error updating subscription history:",error);

        }

    }





    async function addBankDetails() {

        var bankName=$('.bank_name').val();

        var branchName=$('.branch_name').val();

        var holderName=$('.holder_name').val();

        var accountNumber=$('.account_number').val();

        var otherInfo=$('.other_info').val();



        await bankRef.get().then(async function(snapshots) {

            if(snapshots.docs.length>0) {

                database.collection('bank_details').doc(id).update({

                    'bankName': bankName,

                    'branchName': branchName,

                    'holderName': holderName,

                    'accountNumber': accountNumber,

                    'otherInformation': otherInfo

                }).then(function(result) {



                    window.location.href='{{ route("users")}}';



                })

            } else {

                database.collection('bank_details').doc(id).set({

                    'bankName': bankName,

                    'branchName': branchName,

                    'holderName': holderName,

                    'accountNumber': accountNumber,

                    'otherInformation': otherInfo,

                    'userId': id

                }).then(function(result) {



                    window.location.href='{{ route("users")}}';



                })

            }

        })



    }



    async function storeImageData() {

        var newPhoto='';

        try {

            if(userImageFile!=""&&photo!=userImageFile) {

                var userOldImageUrlRef=await storage.refFromURL(userImageFile);

                imageBucket=userOldImageUrlRef.bucket;

                var envBucket="<?php echo env('FIREBASE_STORAGE_BUCKET'); ?>";

                if(imageBucket==envBucket) {

                    await userOldImageUrlRef.delete().then(() => {

                        console.log("Old file deleted!")

                    }).catch((error) => {

                        console.log("ERR File delete ===",error);

                    });

                } else {

                    console.log('Bucket not matched');

                }

            }

            if(photo!=userImageFile) {

                photo=photo.replace(/^data:image\/[a-z]+;base64,/,"")

                var uploadTask=await storageRef.child(fileName).putString(photo,'base64',{contentType: 'image/jpg'});

                var downloadURL=await uploadTask.ref.getDownloadURL();

                newPhoto=downloadURL;

                photo=downloadURL;

            } else {

                newPhoto=photo;

            }

        } catch(error) {



        }



        return newPhoto;

    }



    function handleFileSelect(evt) {

        var f=evt.target.files[0];

        var reader=new FileReader();

        reader.onload=(function(theFile) {



            return function(e) {



                var filePayload=e.target.result;

                var val=f.name;

                var ext=val.split('.')[1];

                var docName=val.split('fakepath')[1];

                var filename=(f.name).replace(/C:\\fakepath\\/i,'')

                var timestamp=Number(new Date());

                var filename=filename.split('.')[0]+"_"+timestamp+'.'+ext;

                photo=filePayload;

                fileName=filename;

                $(".user_image").empty();

                $(".user_image").append('<span class="image-item" id="photo_user"><span class="remove-btn" data-id="user-remove" data-img="'+photo+'"><i class="fa fa-remove"></i></span><img class="rounded" style="width:50px" src="'+photo+'" alt="image"></span>');



            };

        })(f);

        reader.readAsDataURL(f);

    }



    $(document).on("click",".remove-btn",function() {

        $(".image-item").remove();

        $('#userImage').val('');

    });



</script>

@endsection
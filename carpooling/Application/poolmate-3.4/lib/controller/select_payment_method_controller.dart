import 'dart:convert';
import 'dart:developer';
import 'dart:io';
import 'package:flutter/material.dart';
import 'package:flutter_paypal/flutter_paypal.dart';
import 'package:flutter_stripe/flutter_stripe.dart';
import 'package:foloosi_plugins/foloosi_plugins.dart';
import 'package:get/get.dart';
import 'package:poolmate/app/payment/PayFastScreen.dart';
import 'package:poolmate/app/payment/getPaytmTxtToken.dart';
import 'package:poolmate/app/payment/midtransScreen.dart';
import 'package:poolmate/app/payment/mtn_momo_payment_screen.dart';
import 'package:poolmate/app/payment/orangePay_screen.dart';
import 'package:poolmate/app/payment/paystack/pay_stack_screen.dart';
import 'package:poolmate/app/payment/paystack/pay_stack_url_model.dart';
import 'package:poolmate/app/payment/paystack/paystack_url_genrater.dart';
import 'package:poolmate/app/payment/stripe_failed_model.dart';
import 'package:poolmate/app/payment/xenditScreen.dart';
import 'package:poolmate/constant/constant.dart';
import 'package:poolmate/constant/show_toast_dialog.dart';
import 'package:poolmate/controller/cashfree_service_controller.dart';
import 'package:poolmate/controller/instamojo_service_controller.dart';
import 'package:poolmate/controller/mtnmomo_controller.dart';
import 'package:poolmate/controller/payMongo_controller.dart';
import 'package:poolmate/model/payment_method_model.dart';
import 'package:poolmate/model/user_model.dart';
import 'package:poolmate/model/xendit_model.dart';
import 'package:poolmate/themes/app_them_data.dart';
import 'package:poolmate/utils/fire_store_utils.dart';
import 'dart:math' as maths;
import 'package:http/http.dart' as http;
import 'package:poolmate/widgets/translated_text.dart';
import 'package:razorpay_flutter/razorpay_flutter.dart';
import 'package:uuid/uuid.dart';
import '../app/payment/MercadoPagoScreen.dart';

class SelectPaymentMethodController extends GetxController {
  Rx<PaymentModel> paymentModel = PaymentModel().obs;

  RxBool isLoading = true.obs;
  RxString selectedPaymentMethod = "".obs;
  RxString bookingId = "".obs;
  RxString type = "wallet".obs;

  Rx<TextEditingController> amountController = TextEditingController().obs;

  @override
  void onInit() {
    getPaymentData();
    getArgument();
    super.onInit();
  }

  void getArgument() {
    dynamic argumentData = Get.arguments;
    if (argumentData != null) {
      if (argumentData['amount'] != null) {
        amountController.value.text = argumentData['amount'];
      }
      if (argumentData['selectedPaymentMethod'] != null) {
        selectedPaymentMethod.value = argumentData['selectedPaymentMethod'];
      }
      if (argumentData['bookingId'] != null) {
        bookingId.value = argumentData['bookingId'];
      }
      type.value = argumentData['type'];
    }
  }

  Rx<UserModel> userModel = UserModel().obs;

  Future<void> walletTopUp() async {
    Get.back(result: {"amount": amountController.value.text, "paymentType": selectedPaymentMethod.value});
  }

  Future<void> getPaymentData() async {
    await FireStoreUtils.getUserProfile(FireStoreUtils.getCurrentUid()).then((value) {
      if (value != null) {
        userModel.value = value;
      }
    });

    await FireStoreUtils.getPayment().then((value) {
      if (value != null) {
        paymentModel.value = value;
        // paymentModel.value.mtnMomo = Constant.mtnMomo;
        // paymentModel.value.phonePe = Constant.phonePe;
        // paymentModel.value.cashfree = Constant.cashfree;
        // paymentModel.value.instamojo = Constant.instamojo;
        // paymentModel.value.foloosi = Constant.foloosi;
        // paymentModel.value.payMongo = Constant.payMongo;

        if (paymentModel.value.strip?.clientpublishableKey != null) {
          Stripe.publishableKey = paymentModel.value.strip!.clientpublishableKey.toString();
          Stripe.merchantIdentifier = 'PoolMate';
          Stripe.instance.applySettings();
        }
        setRef();
        razorPay.on(Razorpay.EVENT_PAYMENT_SUCCESS, handlePaymentSuccess);
        razorPay.on(Razorpay.EVENT_EXTERNAL_WALLET, handleExternalWaller);
        razorPay.on(Razorpay.EVENT_PAYMENT_ERROR, handlePaymentError);
      }
    });
    isLoading.value = false;
    update();
  }

  void paypalPaymentSheet(String amount, BuildContext context) {
    Navigator.of(context).push(
      MaterialPageRoute(
        builder: (BuildContext context) => UsePaypal(
          sandboxMode: paymentModel.value.paypal?.isSandbox == true ? false : true,
          clientId: paymentModel.value.paypal!.paypalClient ?? '',
          secretKey: paymentModel.value.paypal!.paypalSecret ?? '',
          returnURL: "com.parkme://paypalpay",
          cancelURL: "com.parkme://paypalpay",
          transactions: [
            {
              "amount": {
                "total": amount,
                "currency": "USD",
                "details": {"subtotal": amount},
              },
            },
          ],
          note: "Contact us for any questions on your order.",
          onSuccess: (Map params) async {
            walletTopUp();
            ShowToastDialog.showToast("Payment Successful!!");
          },
          onError: (error) {
            Get.back();
            ShowToastDialog.showToast("Payment UnSuccessful!!");
          },
          onCancel: (params) {
            Get.back();
            ShowToastDialog.showToast("Payment UnSuccessful!!");
          },
        ),
      ),
    );
  }

  // Strip
  Future<void> stripeMakePayment({required String amount}) async {
    ShowToastDialog.showLoader("Please wait");
    log(double.parse(amount).toStringAsFixed(0));
    try {
      Map<String, dynamic>? paymentIntentData = await createStripeIntent(amount: amount);
      log("stripe Responce====>$paymentIntentData");

      if (paymentIntentData!.containsKey("error")) {
        ShowToastDialog.closeLoader();
        Get.back();
        ShowToastDialog.showToast("Something went wrong, please contact admin.");
      } else {
        await Stripe.instance.initPaymentSheet(
          paymentSheetParameters: SetupPaymentSheetParameters(
            paymentIntentClientSecret: paymentIntentData['client_secret'],
            allowsDelayedPaymentMethods: false,
            googlePay: const PaymentSheetGooglePay(merchantCountryCode: 'US', testEnv: true, currencyCode: "USD"),
            customFlow: true,
            style: ThemeMode.system,
            appearance: PaymentSheetAppearance(colors: PaymentSheetAppearanceColors(primary: AppThemeData.primary300)),
            merchantDisplayName: 'GoRide',
          ),
        );
        displayStripePaymentSheet(amount: amount);
      }
    } catch (e, s) {
      ShowToastDialog.closeLoader();
      log("$e \n$s");
      ShowToastDialog.showToast("exception:$e \n$s");
    }
  }

  Future<void> displayStripePaymentSheet({required String amount}) async {
    try {
      ShowToastDialog.closeLoader();
      await Stripe.instance.presentPaymentSheet().then((value) {
        ShowToastDialog.showToast("Payment successfully");
        walletTopUp();
      });
    } on StripeException catch (e) {
      var lo1 = jsonEncode(e);
      var lo2 = jsonDecode(lo1);
      StripePayFailedModel lom = StripePayFailedModel.fromJson(lo2);
      ShowToastDialog.closeLoader();
      ShowToastDialog.showToast(lom.error.message);
    } catch (e) {
      ShowToastDialog.closeLoader();
      ShowToastDialog.showToast(e.toString());
    }
  }

  Future createStripeIntent({required String amount}) async {
    try {
      Map<String, dynamic> body = {
        'amount': ((double.parse(amount) * 100).round()).toString(),
        'currency': "USD",
        'payment_method_types[]': 'card',
        "description": "Strip Payment",
        "shipping[name]": userModel.value.fullName(),
        "shipping[address][line1]": "510 Townsend St",
        "shipping[address][postal_code]": "98140",
        "shipping[address][city]": "San Francisco",
        "shipping[address][state]": "CA",
        "shipping[address][country]": "US",
      };
      log(paymentModel.value.strip!.stripeSecret.toString());
      var stripeSecret = paymentModel.value.strip!.stripeSecret;
      var response = await http.post(
        Uri.parse('https://api.stripe.com/v1/payment_intents'),
        body: body,
        headers: {'Authorization': 'Bearer $stripeSecret', 'Content-Type': 'application/x-www-form-urlencoded'},
      );

      return jsonDecode(response.body);
    } catch (e) {
      log(e.toString());
    }
  }

  //mercadoo
  void mercadoPagoMakePayment({required BuildContext context, required String amount}) {
    makePreference(amount).then((result) async {
      if (result['init_point'] != null || result['sandbox_init_point'] != null) {
        log("mercadoPagoMakePayment URL :: ${paymentModel.value.mercadoPago?.isSandbox == false ? result['init_point'] : result['sandbox_init_point']}");
        ShowToastDialog.showLoader("Please wait");
        Get.to(WebUrlServiceScreen(initialURl: paymentModel.value.mercadoPago?.isSandbox == false ? result['init_point'] : result['sandbox_init_point']))!.then((value) {
          ShowToastDialog.closeLoader();
          if (value) {
            ShowToastDialog.showToast("Payment Successful!!");
            walletTopUp();
          } else {
            ShowToastDialog.showToast("Payment UnSuccessful!!");
          }
        });
      } else {
        ShowToastDialog.closeLoader();
        ShowToastDialog.showToast("Unable to initialize payment, credentials are invalid or not authorized.Please check credentials, environment (sandbox/live), and account region.".tr);
      }
    });
  }

  //mercadoo
  Future<void> cashFreeMakePayment({required BuildContext context, required String amount, required String paymentDesc}) async {
    ShowToastDialog.showLoader("Please wait");
    await CashfreeService().createPaymentLink(cashfree: paymentModel.value.cashfree!, userModel: userModel.value, amount: double.parse(amount), paymentDesc: paymentDesc).then((result) {
      ShowToastDialog.closeLoader();
      if (result != null) {
        Get.to(WebUrlServiceScreen(initialURl: result))?.then((value) {
          ShowToastDialog.closeLoader();
          if (value) {
            ShowToastDialog.showToast("Payment Successful!!");
            walletTopUp();
          } else {
            ShowToastDialog.showToast("Payment UnSuccessful!!");
          }
        });
        // final bool isDone = await Navigator.push(context, MaterialPageRoute(builder: (context) => MercadoPagoScreen(initialURl: result['response']['init_point'])));
      } else {
        ShowToastDialog.closeLoader();
        ShowToastDialog.showToast("Error while transaction!");
      }
    });
  }

  Future<Map<String, dynamic>> makePreference(String amount) async {
    final headers = {'Authorization': 'Bearer ${paymentModel.value.mercadoPago!.accessToken ?? ''}', 'Content-Type': 'application/json'};

    var body = jsonEncode({
      "items": [
        {"title": "Wallet TopUp", "quantity": 1, "currency_id": "BRL", "unit_price": double.parse(amount)},
      ],
      "payer": {"email": userModel.value.email ?? ''},
      "back_urls": {"failure": "${Constant.globalUrl}payment/failure", "pending": "${Constant.globalUrl}payment/pending", "success": "${Constant.globalUrl}payment/success"},
      "auto_return": "approved",
    });

    final response = await http.post(Uri.parse("https://api.mercadopago.com/checkout/preferences"), headers: headers, body: body);

    if (response.statusCode == 200 || response.statusCode == 201) {
      final data = jsonDecode(response.body);
      return data;
    } else {
      return {};
    }
  }

  ///PayStack Payment Method
  Future<void> payStackPayment(String totalAmount) async {
    ShowToastDialog.showLoader("Please wait");
    await PayStackURLGen.payStackURLGen(amount: (double.parse(totalAmount) * 100).toString(), currency: "ZAR", secretKey: paymentModel.value.payStack!.secretKey.toString(), userModel: userModel.value)
        .then((value) async {
          if (value != null) {
            PayStackUrlModel payStackModel = value;
            Get.to(
              PayStackScreen(
                secretKey: paymentModel.value.payStack!.secretKey.toString(),
                callBackUrl: paymentModel.value.payStack!.callbackURL.toString(),
                initialURl: payStackModel.data.authorizationUrl,
                amount: totalAmount,
                reference: payStackModel.data.reference,
              ),
            )!.then((value) {
              ShowToastDialog.closeLoader();
              if (value) {
                ShowToastDialog.showToast("Payment Successful!!");
                walletTopUp();
              } else {
                ShowToastDialog.showToast("Payment UnSuccessful!!");
              }
            });
          } else {
            ShowToastDialog.closeLoader();
            ShowToastDialog.showToast("Something went wrong, please contact admin.");
          }
        })
        .catchError((e) {
          ShowToastDialog.closeLoader();
        });
  }

  //flutter wave Payment Method
  Future<Null> flutterWaveInitiatePayment({required BuildContext context, required String amount}) async {
    ShowToastDialog.showLoader("Please wait");
    final url = Uri.parse('https://api.flutterwave.com/v3/payments');
    final headers = {'Authorization': 'Bearer ${paymentModel.value.flutterWave!.secretKey}', 'Content-Type': 'application/json'};

    final body = jsonEncode({
      "tx_ref": _ref,
      "amount": amount,
      "currency": "NGN",
      "redirect_url": "${Constant.globalUrl}payment/success",
      "payment_options": "ussd, card, barter, payattitude",
      "customer": {
        "email": userModel.value.email.toString(),
        "phonenumber": userModel.value.phoneNumber, // Add a real phone number
        "name": userModel.value.fullName(), // Add a real customer name
      },
      "customizations": {"title": "Payment for Services", "description": "Payment for XYZ services"},
    });

    final response = await http.post(url, headers: headers, body: body);

    if (response.statusCode == 200) {
      final data = jsonDecode(response.body);
      Get.to(WebUrlServiceScreen(initialURl: data['data']['link']))!.then((value) {
        ShowToastDialog.closeLoader();
        if (value) {
          ShowToastDialog.showToast("Payment Successful!!");
          walletTopUp();
        } else {
          ShowToastDialog.showToast("Payment UnSuccessful!!");
        }
      });
    } else {
      ShowToastDialog.closeLoader();
      print('Payment initialization failed: ${response.body}');
      return null;
    }
  }

  String? _ref;

  void setRef() {
    maths.Random numRef = maths.Random();
    int year = DateTime.now().year;
    int refNumber = numRef.nextInt(20000);
    if (Platform.isAndroid) {
      _ref = "AndroidRef$year$refNumber";
    } else if (Platform.isIOS) {
      _ref = "IOSRef$year$refNumber";
    }
  }

  // payFast
  void payFastPayment({required BuildContext context, required String amount}) {
    ShowToastDialog.showLoader("Please wait");
    PayStackURLGen.getPayHTML(payFastSettingData: paymentModel.value.payfast!, amount: amount.toString(), userModel: userModel.value)
        .then((String? value) async {
          bool isDone = await Get.to(PayFastScreen(htmlData: value!, payFastSettingData: paymentModel.value.payfast!));
          ShowToastDialog.closeLoader();
          if (isDone) {
            ShowToastDialog.showToast("Payment successfully");
            walletTopUp();
          } else {
            Get.back();
            ShowToastDialog.showToast("Payment Failed");
          }
        })
        .catchError((e) {
          ShowToastDialog.closeLoader();
        });
  }

  ///Paytm payment function
  Future<void> getPaytmCheckSum(context, {required double amount}) async {
    final String orderId = DateTime.now().millisecondsSinceEpoch.toString();
    String getChecksum = "${Constant.globalUrl}payments/getpaytmchecksum";

    final response = await http.post(
      Uri.parse(getChecksum),
      headers: {},
      body: {"mid": paymentModel.value.paytm!.paytmMID.toString(), "order_id": orderId, "key_secret": paymentModel.value.paytm!.merchantKey.toString()},
    );

    final data = jsonDecode(response.body);
    log(paymentModel.value.paytm!.paytmMID.toString());

    await verifyCheckSum(checkSum: data["code"], amount: amount, orderId: orderId).then((value) {
      initiatePayment(amount: amount, orderId: orderId).then((value) {
        String callback = "";
        if (paymentModel.value.paytm?.isSandbox == true) {
          callback = "${callback}https://securegw-stage.paytm.in/theia/paytmCallback?ORDER_ID=$orderId";
        } else {
          callback = "${callback}https://securegw.paytm.in/theia/paytmCallback?ORDER_ID=$orderId";
        }

        GetPaymentTxtTokenModel result = value;
        startTransaction(context, txnTokenBy: result.body.txnToken, orderId: orderId, amount: amount, callBackURL: callback, isStaging: paymentModel.value.paytm?.isSandbox);
      });
    });
  }

  Future<void> startTransaction(context, {required String txnTokenBy, required orderId, required double amount, required callBackURL, required isStaging}) async {
    // try {
    //   var response = AllInOneSdk.startTransaction(
    //     paymentModel.value.paytm!.paytmMID.toString(),
    //     orderId,
    //     amount.toString(),
    //     txnTokenBy,
    //     callBackURL,
    //     isStaging,
    //     true,
    //     true,
    //   );
    //
    //   response.then((value) {
    //     if (value!["RESPMSG"] == "Txn Success") {
    //       ShowToastDialog.showToast("Payment Successful!!");
    //       walletTopUp();
    //     }
    //   }).catchError((onError) {
    //     if (onError is PlatformException) {
    //       Get.back();
    //
    //       ShowToastDialog.showToast(onError.message.toString());
    //     } else {
    //       log("======>>2");
    //       Get.back();
    //       ShowToastDialog.showToast(onError.message.toString());
    //     }
    //   });
    // } catch (err) {
    //   Get.back();
    //   ShowToastDialog.showToast(err.toString());
    // }
  }

  Future verifyCheckSum({required String checkSum, required double amount, required orderId}) async {
    String getChecksum = "${Constant.globalUrl}payments/validatechecksum";
    final response = await http.post(
      Uri.parse(getChecksum),
      headers: {},
      body: {"mid": paymentModel.value.paytm!.paytmMID.toString(), "order_id": orderId, "key_secret": paymentModel.value.paytm!.merchantKey.toString(), "checksum_value": checkSum},
    );
    final data = jsonDecode(response.body);
    return data['status'];
  }

  Future<GetPaymentTxtTokenModel> initiatePayment({required double amount, required orderId}) async {
    String initiateURL = "${Constant.globalUrl}payments/initiatepaytmpayment";
    String callback = "";
    if (paymentModel.value.paytm?.isSandbox == true) {
      callback = "${callback}https://securegw-stage.paytm.in/theia/paytmCallback?ORDER_ID=$orderId";
    } else {
      callback = "${callback}https://securegw.paytm.in/theia/paytmCallback?ORDER_ID=$orderId";
    }
    final response = await http.post(
      Uri.parse(initiateURL),
      headers: {},
      body: {
        "mid": paymentModel.value.paytm!.paytmMID,
        "order_id": orderId,
        "key_secret": paymentModel.value.paytm!.merchantKey,
        "amount": amount.toString(),
        "currency": "INR",
        "callback_url": callback,
        "custId": FireStoreUtils.getCurrentUid(),
        "issandbox": paymentModel.value.paytm?.isSandbox == true ? "1" : "2",
      },
    );
    log(response.body);
    final data = jsonDecode(response.body);
    if (data["body"]["txnToken"] == null || data["body"]["txnToken"].toString().isEmpty) {
      Get.back();
      ShowToastDialog.showToast("something went wrong, please contact admin.");
    }
    return GetPaymentTxtTokenModel.fromJson(data);
  }

  ///RazorPay payment function
  final Razorpay razorPay = Razorpay();

  void openCheckout({required amount, required orderId}) async {
    var options = {
      'key': paymentModel.value.razorpay!.razorpayKey,
      'amount': amount * 100,
      'name': 'PoolMate',
      'order_id': orderId,
      "currency": "INR",
      'description': 'wallet Topup',
      'retry': {'enabled': true, 'max_count': 1},
      'send_sms_hash': true,
      'prefill': {'contact': userModel.value.phoneNumber, 'email': userModel.value.email},
      'external': {
        'wallets': ['paytm'],
      },
    };

    try {
      razorPay.open(options);
    } catch (e) {
      debugPrint('Error: $e');
    }
  }

  void handlePaymentSuccess(PaymentSuccessResponse response) {
    // Get.back();
    ShowToastDialog.showToast("Payment Successful!!");
    walletTopUp();
  }

  void handleExternalWaller(ExternalWalletResponse response) {
    Get.back();
    ShowToastDialog.showToast("Payment Processing!! via");
  }

  void handlePaymentError(PaymentFailureResponse response) {
    Get.back();
    // RazorPayFailedModel lom = RazorPayFailedModel.fromJson(jsonDecode(response.message!.toString()));
    ShowToastDialog.showToast("Payment Failed!!");
  }

  Future<void> xenditPayment(context, amount) async {
    ShowToastDialog.showLoader("Please wait");
    await createXenditInvoice(amount: amount)
        .then((model) {
          if (model.id != null) {
            Get.to(() => XenditScreen(initialURl: model.invoiceUrl ?? '', transId: model.id ?? '', apiKey: paymentModel.value.xendit!.apiKey!.toString()))!.then((value) {
              ShowToastDialog.closeLoader();
              if (value == true) {
                ShowToastDialog.showToast("Payment Successful!!");
                walletTopUp();
              } else {
                ShowToastDialog.closeLoader();
                ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: TranslatedText("Payment Unsuccessful!!"), backgroundColor: Colors.red));
              }
            });
          }
        })
        .catchError((e) {
          ShowToastDialog.closeLoader();
        });
  }

  Future<XenditModel> createXenditInvoice({required var amount}) async {
    const url = 'https://api.xendit.co/v2/invoices';
    var headers = {
      'Content-Type': 'application/json',
      'Authorization': generateBasicAuthHeader(paymentModel.value.xendit!.apiKey!.toString()),
      // 'Cookie': '__cf_bm=yERkrx3xDITyFGiou0bbKY1bi7xEwovHNwxV1vCNbVc-1724155511-1.0.1.1-jekyYQmPCwY6vIJ524K0V6_CEw6O.dAwOmQnHtwmaXO_MfTrdnmZMka0KZvjukQgXu5B.K_6FJm47SGOPeWviQ',
    };

    final body = jsonEncode({
      'external_id': const Uuid().v1(),
      'amount': amount,
      'payer_email': 'customer@domain.com',
      'description': 'Test - VA Successful invoice payment',
      'currency': 'IDR', //IDR, PHP, THB, VND, MYR
    });

    try {
      final response = await http.post(Uri.parse(url), headers: headers, body: body);

      if (response.statusCode == 200 || response.statusCode == 201) {
        XenditModel model = XenditModel.fromJson(jsonDecode(response.body));
        return model;
      } else {
        return XenditModel();
      }
    } catch (e) {
      return XenditModel();
    }
  }

  String generateBasicAuthHeader(String apiKey) {
    String credentials = '$apiKey:';
    String base64Encoded = base64Encode(utf8.encode(credentials));
    return 'Basic $base64Encoded';
  }

  static String accessToken = '';
  static String payToken = '';
  static String orderId = '';
  static String amount = '';
  Future<void> orangeMakePayment({required String amount, required BuildContext context}) async {
    ShowToastDialog.showLoader("Please wait");
    reset();
    var id = const Uuid().v4();
    var paymentURL = await fetchToken(context: context, orderId: id, amount: amount, currency: 'USD');

    if (paymentURL.toString() != '') {
      Get.to(() => OrangeMoneyScreen(initialURl: paymentURL, accessToken: accessToken, amount: amount, orangePay: paymentModel.value.orangePay!, orderId: orderId, payToken: payToken))!.then((value) {
        ShowToastDialog.closeLoader();
        if (value != null) {
          if (value == true) {
            ShowToastDialog.showToast("Payment Successful!!");
            walletTopUp();
          }
        }
      });
    } else {
      ShowToastDialog.closeLoader();
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: TranslatedText("Payment Unsuccessful!!"), backgroundColor: Colors.red));
    }
  }

  Future fetchToken({required String orderId, required String currency, required BuildContext context, required String amount}) async {
    String apiUrl = 'https://api.orange.com/oauth/v3/token';
    Map<String, String> requestBody = {'grant_type': 'client_credentials'};

    var response = await http.post(
      Uri.parse(apiUrl),
      headers: <String, String>{'Authorization': "Basic ${paymentModel.value.orangePay!.auth!}", 'Content-Type': 'application/x-www-form-urlencoded', 'Accept': 'application/json'},
      body: requestBody,
    );

    // Handle the response
    print("================Responce Body : ${response.statusCode}");
    if (response.statusCode == 200) {
      Map<String, dynamic> responseData = jsonDecode(response.body);
      print("================Responce Body : $responseData");
      accessToken = responseData['access_token'];
      // ignore: use_build_context_synchronously
      return await webpayment(context: context, amountData: amount, currency: currency, orderIdData: orderId);
    } else {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          backgroundColor: Color(0xff635bff),
          content: TranslatedText("Something went wrong, please contact admin.", style: TextStyle(fontSize: 17)),
        ),
      );

      return '';
    }
  }

  Future webpayment({required String orderIdData, required BuildContext context, required String currency, required String amountData}) async {
    orderId = orderIdData;
    amount = amountData;
    String apiUrl = paymentModel.value.orangePay?.isSandbox == true ? 'https://api.orange.com/orange-money-webpay/dev/v1/webpayment' : 'https://api.orange.com/orange-money-webpay/cm/v1/webpayment';
    Map<String, String> requestBody = {
      "merchant_key": paymentModel.value.orangePay!.merchantKey ?? '',
      "currency": paymentModel.value.orangePay?.isSandbox == true ? "OUV" : currency,
      "order_id": orderId,
      "amount": amount,
      "reference": 'Y-Note Test',
      "lang": "en",
      "return_url": paymentModel.value.orangePay!.returnUrl!.toString(),
      "cancel_url": paymentModel.value.orangePay!.cancelUrl!.toString(),
      "notif_url": paymentModel.value.orangePay!.notifUrl!.toString(),
    };
    var response = await http.post(
      Uri.parse(apiUrl),
      headers: <String, String>{'Authorization': 'Bearer $accessToken', 'Content-Type': 'application/json', 'Accept': 'application/json'},
      body: json.encode(requestBody),
    );
    // Handle the response
    if (response.statusCode == 201) {
      Map<String, dynamic> responseData = jsonDecode(response.body);
      if (responseData['message'] == 'OK') {
        payToken = responseData['pay_token'];
        return responseData['payment_url'];
      } else {
        return '';
      }
    } else {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          backgroundColor: Color(0xff635bff),
          content: TranslatedText("Something went wrong, please contact admin.", style: TextStyle(fontSize: 17)),
        ),
      );
      return '';
    }
  }

  static void reset() {
    accessToken = '';
    payToken = '';
    orderId = '';
    amount = '';
  }

  Future<void> midtransMakePayment({required String amount, required BuildContext context}) async {
    ShowToastDialog.showLoader("Please wait");
    await createPaymentLink(amount: amount)
        .then((url) {
          if (url != '') {
            Get.to(() => MidtransScreen(initialURl: url))!.then((value) {
              ShowToastDialog.closeLoader();
              if (value == true) {
                ShowToastDialog.showToast("Payment Successful!!");
                walletTopUp();
              } else {
                ShowToastDialog.closeLoader();
                ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: TranslatedText("Payment Unsuccessful!!"), backgroundColor: Colors.red));
              }
            });
          }
        })
        .catchError((e) {
          ShowToastDialog.closeLoader();
        });
  }

  Future<String> createPaymentLink({required var amount}) async {
    var orderId = const Uuid().v1();
    final url = Uri.parse(paymentModel.value.midtrans?.isSandbox == true ? 'https://api.sandbox.midtrans.com/v1/payment-links' : 'https://api.midtrans.com/v1/payment-links');

    final response = await http.post(
      url,
      headers: {'Accept': 'application/json', 'Content-Type': 'application/json', 'Authorization': generateBasicAuthHeader(paymentModel.value.midtrans!.serverKey!)},
      body: jsonEncode({
        'transaction_details': {'order_id': orderId, 'gross_amount': double.parse(amount.toString()).toInt()},
        'usage_limit': 2,
        "callbacks": {"finish": "https://www.google.com?merchant_order_id=$orderId"},
      }),
    );

    if (response.statusCode == 200 || response.statusCode == 201) {
      final responseData = jsonDecode(response.body);
      print('Payment link created: ${responseData['payment_url']}');
      return responseData['payment_url'];
    } else {
      return '';
    }
  }

  Future<void> mtnMomoMakePayment({required String amount}) async {
    ShowToastDialog.showLoader("Please wait..");
    try {
      var paymentURL = await MtnMomoController.apiuserAPI(mtnMomo: paymentModel.value.mtnMomo!);
      if (paymentURL != '') {
        ShowToastDialog.closeLoader();
        Get.to(MtnPaymentScreen(mtnMomoSettingData: paymentModel.value.mtnMomo!, amount: double.parse(amount), currency: 'EUR'))?.then((value) {
          if (value) {
            ShowToastDialog.showToast("Payment Successful!!");
            walletTopUp();
          } else {
            ShowToastDialog.showToast("Payment UnSuccessful!!");
          }
        });
      } else {
        ShowToastDialog.closeLoader();
        ShowToastDialog.showToast("Payment UnSuccessful!!");
      }
    } catch (e, s) {
      ShowToastDialog.closeLoader();
      log("$e \n$s");
      ShowToastDialog.showToast("exception:$e \n$s");
    }
  }

  Future<void> makeInstamojoPayment({required String amount, required String paymentDesc}) async {
    try {
      final token = await InstamojoService.getAccessToken(instamojoModel: paymentModel.value.instamojo!);
      log("token :: $token");
      if (token == null) {
        ShowToastDialog.closeLoader();
        ShowToastDialog.showToast("Unable to initialize payment, credentials are invalid or not authorized. Please check credentials, environment (sandbox/live), and account region.");
        throw Exception("Token is null");
      }

      final paymentUrl = await InstamojoService.createPaymentRequest(accessToken: token, amount: double.parse(amount).toStringAsFixed(2), purpose: paymentDesc);

      if (paymentUrl != null && paymentUrl != 'null') {
        ShowToastDialog.showLoader("Please wait");
        Get.to(WebUrlServiceScreen(initialURl: paymentUrl))?.then((value) {
          ShowToastDialog.closeLoader();
          if (value) {
            ShowToastDialog.showToast("Payment Successful!!");
            walletTopUp();
          } else {
            ShowToastDialog.showToast("Payment UnSuccessful!!");
          }
        });
      } else {
        ShowToastDialog.closeLoader();
        ShowToastDialog.showToast("Unable to initialize payment, credentials are invalid or not authorized. Please check credentials, environment (sandbox/live), and account region.");
      }
    } catch (e) {
      ShowToastDialog.closeLoader();
      ShowToastDialog.showToast("Unable to initialize payment, credentials are invalid or not authorized. Please check credentials, environment (sandbox/live), and account region.");
      print("Payment Error: $e");
    }
  }

  Future<void> makeFoloosiPayment({required String amount, required String paymentDesc}) async {
    if (paymentModel.value.foloosi?.merchantKey == '' || paymentModel.value.foloosi?.merchantKey?.isEmpty == true) {
      ShowToastDialog.showToast("Foloosi merchant key is missing or invalid.");
      return;
    }
    try {
      await FoloosiPlugins.init(json.encode({"merchantKey": paymentModel.value.foloosi?.merchantKey, "customColor": "#1E8449"}));

      FoloosiPlugins.setLogVisible(true);

      final paymentData = {
        "orderId": "ORD${Constant.getUuid()}",
        "orderDescription": paymentDesc,
        "orderAmount": double.parse(amount),
        "country": "ARE",
        "currencyCode": "AED",
        "customer": {"name": userModel.value.fullName, "email": userModel.value.email, "mobile": userModel.value.phoneNumber},
      };

      final result = await FoloosiPlugins.makePayment(json.encode(paymentData));

      if (result != null) {
        ShowToastDialog.showToast("Payment Successful!!");
        walletTopUp();
      }
    } catch (e) {
      ShowToastDialog.showToast("Payment UnSuccessful!!");
    }
  }

  Future<void> makePayMongoPayment({required String amount, required String paymentDesc}) async {
    try {
      if (paymentModel.value.payMongo?.secretKey == '') {
        ShowToastDialog.showToast("PayMongo secret key is missing or invaild.");
        return;
      }
      PayMongoService service = PayMongoService();
      service.secretKey = paymentModel.value.payMongo?.secretKey ?? '';

      final intentRes = await service.createPaymentIntent(amount: amount);

      String intentId = intentRes["data"]["id"];
      String clientKey = intentRes["data"]["attributes"]["client_key"];

      final methodRes = await service.createPaymentMethodGCash(userModel: userModel.value);
      String paymentMethodId = methodRes["data"]["id"];

      final attachRes = await service.attachPaymentMethod(intentId: intentId, paymentMethodId: paymentMethodId, clientKey: clientKey);

      String redirectUrl = attachRes["data"]["attributes"]["next_action"]["redirect"]["url"];
      ShowToastDialog.showLoader("Please wait");
      Get.to(WebUrlServiceScreen(initialURl: redirectUrl))!.then((value) {
        ShowToastDialog.closeLoader();
        if (value) {
          ShowToastDialog.showToast("Payment Successful!!");
          walletTopUp();
        } else {
          ShowToastDialog.showToast("Payment UnSuccessful!!");
        }
      });
    } catch (e) {
      ShowToastDialog.closeLoader();
      print("Payment Error: $e");
    }
  }
}

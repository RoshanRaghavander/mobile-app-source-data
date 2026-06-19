import 'package:flutter/cupertino.dart';
import 'package:get/get.dart';
import '../../../backend/model/bottom_nav_bar/pickup/pickup_checkout_paypal_model.dart';
import '../../../backend/model/bottom_nav_bar/services/service_authorize_submit_model.dart';
import '../../../backend/model/common/common_success_model.dart';

import '../../../language/english.dart';
import '../../../views/bottom_nav_bar/pickup/preview_screen/pickup_authorize_payment_screen.dart';
import '../../../views/congratulation_screen/congratulation_screen.dart';

import '/backend/local_storage/local_storage.dart';

import '/controller/bottom_nav_bar/pick_up/delivery_address/delivery_address_controller.dart';
import '/views/web_payment/web_payment_screen.dart';

import '../../../backend/model/bottom_nav_bar/pickup/pickup_checkout_model.dart';
import '../../../backend/model/bottom_nav_bar/pickup/pickup_preview_model.dart';
import '../../../backend/model/bottom_nav_bar/pickup_model.dart';
import '../../../backend/services/bottom_nav_bar/pickup_api_services.dart';
import '../../../backend/utils/api_method.dart';
import '../../../routes/routes.dart';

class PickupController extends GetxController with PickupApiServices {
  RxList<TextEditingController> nameController = [TextEditingController()].obs;
  RxList<TextEditingController> quantityController =
      [TextEditingController()].obs;
  RxList<TextEditingController> weightController =
      [TextEditingController()].obs;
  final additionalNoteController = TextEditingController();

  final couponCodeController = TextEditingController();

  List<String> area = ["sdsadsa", "sdsdsd", "sdsd"];
  List<String> paymentTypeList = [];
  List<String> paymentMethodList = [];
  List<String> paymentMethodAliasList = [];
  List<String> paymentTypeAliasList = [];
  RxString paymentType = "Select".obs;
  RxString paymentMethodType = "Select".obs;
  RxString paymentMethodTypeAlias = "Select".obs;
  RxString paymentTypeAlias = "Select".obs;
  List<String> year = [];
  List<String> month = [];
  List<String> type = ["sdsadsa", "sdsdsd", "sdsd"];
  RxString selectArea = "Select".obs;
  RxString selectYear = "Select".obs;
  RxString selectMonth = "Select".obs;
  RxString selectType = "Select".obs;
  RxInt selectDate = 0.obs;
  RxInt selectTime = (-1).obs;
  RxBool isSelectDate = true.obs;
  RxBool isSelectTime = true.obs;
  RxBool isVisible = false.obs;
  RxBool isCheck = false.obs;
  RxInt selectIndex = 0.obs;
  RxString identifier = "".obs;

  // authorize
  final cardNumberController = TextEditingController();
  final cardExpiryController = TextEditingController();
  final cardCVCController = TextEditingController();
  var trxID = "".obs;


  void addProduct() {
    nameController.add(TextEditingController());
    quantityController.add(TextEditingController());
    weightController.add(TextEditingController());
  }

  void removeProduct(int index) {
    nameController.removeAt(index);
    quantityController.removeAt(index);
    weightController.removeAt(index);
  }

  /// >> set loading process & PickupModel Model
  final _isLoading = false.obs;
  late PickupModelModel _pickupModelModel;

  /// >> get loading process & PickupModel Model
  bool get isLoading => _isLoading.value;

  PickupModelModel get pickupModelModel => _pickupModelModel;

  ///* PickupModel in process
  Future<PickupModelModel> pickupInsetProcess() async {
    _isLoading.value = true;
    update();
    List<String> name = [];
    List<String> quantity = [];
    List<String> kg = [];

    for (int i = 0; i < nameController.length; i++) {
      name.add(nameController[i].text);
      quantity.add(quantityController[i].text);
      kg.add(weightController[i].text);
    }
    Map<String, dynamic> inputBody = {
      'name': name,
      'quantity': quantity,
      'kg': kg,
      'details': additionalNoteController.text,
    };
    await pickupInsertProcessApi(body: inputBody).then((value) {
      _pickupModelModel = value!;
      identifier.value = _pickupModelModel.data.identifier;
      Get.toNamed(Routes.pickupDeliveryAddressScreen);

      _isLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isLoading.value = false;
    update();
    return _pickupModelModel;
  }

  /// >> set loading process & PickupPreview Model
  final _isPreviewLoading = false.obs;
  late PickupPreviewModel _pickupPreviewModel;

  /// >> get loading process & PickupPreview Model
  bool get isPreviewLoading => _isPreviewLoading.value;

  PickupPreviewModel get pickupPreviewModel => _pickupPreviewModel;

  ///* Get PickupPreview in process
  Future<PickupPreviewModel> pickupPreviewGetProcess(String identifier) async {
    _isPreviewLoading.value = true;
    paymentTypeList.clear();
    paymentMethodAliasList.clear();
    paymentMethodList.clear();
    paymentMethodAliasList.clear();
    paymentMethodList.add("My Wallet");
    paymentMethodAliasList.add("my_wallet");
    update();
    await pickupPreviewGetProcessApi(identifier).then((value) {
      _pickupPreviewModel = value!;
      for (int i = 0; i < _pickupPreviewModel.data.paymentType.length; i++) {
        paymentTypeList.add(_pickupPreviewModel.data.paymentType[i].labelName);
        paymentTypeAliasList.add(_pickupPreviewModel.data.paymentType[i].value);
      }

      for (int j = 0; j < _pickupPreviewModel.data.gateways.length; j++) {
        for (int i = 0;
            i < _pickupPreviewModel.data.gateways[j].currencies.length;
            i++) {
          paymentMethodList
              .add(_pickupPreviewModel.data.gateways[j].currencies[i].name);
          paymentMethodAliasList
              .add(_pickupPreviewModel.data.gateways[j].currencies[i].alias);
        }
      }

      if (LocalStorage.isPickupPreviewScreen()) {
        LocalStorage.isPickupPreviewScreenSuccess(isPick: false)
            .then((value) => Get.toNamed(Routes.pickupPreviewScreen));
      } else {
        Get.toNamed(Routes.pickUpScheduleScreen);
      }
      _isPreviewLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isPreviewLoading.value = false;
    update();
    return _pickupPreviewModel;
  }

  /// >> set loading process & PickUpCheckout Model
  final _isCheckoutLoading = false.obs;
  late PickupCheckoutModel _pickUpCheckoutModel;

  /// >> get loading process & PickUpCheckout Model
  bool get isCheckoutLoading => _isCheckoutLoading.value;

  PickupCheckoutModel get pickUpCheckoutModel => _pickUpCheckoutModel;

  ///* PickUpCheckout in process
  Future<PickupCheckoutModel> pickUpCheckoutProcess() async {
    _isCheckoutLoading.value = true;
    update();
    Map<String, dynamic> inputBody = {
      'payment_type': paymentTypeAlias.value,
      'identifier': identifier.value,
      'schedule_time': LocalStorage.getPickupPreviewTime(),
      'schedule_date': LocalStorage.getPickupPreviewDate(),
      'address':
          Get.find<PickUpDeliveryAddressController>().selectAddressId.value,
      'shortaddress': Get.find<PickUpDeliveryAddressController>()
          .shortAddressController
          .text,
      'fulladdress': Get.find<PickUpDeliveryAddressController>()
          .fullAddressController
          .text,
      'phone': Get.find<PickUpDeliveryAddressController>().phoneController.text,
      'currency': paymentMethodTypeAlias.value,
    };
    await pickUpCheckoutProcessApi(body: inputBody).then((value) {
      _pickUpCheckoutModel = value!;
      Get.to(() => WebPaymentScreen(
          appBarName: paymentMethodType.value,
          subtitle: Strings.yourPaymentIsSuccessful,
          webUri: pickUpCheckoutModel.data.url));

      _isCheckoutLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isCheckoutLoading.value = false;
    update();
    return _pickUpCheckoutModel;
  }

  late CommonSuccessModel _pickupCheckoutCashOnModel;

  CommonSuccessModel get pickupCheckoutCashOnModel =>
      _pickupCheckoutCashOnModel;

  ///* PickUpCheckout in process
  Future<CommonSuccessModel> pickUpCheckoutCashOnProcess() async {
    _isCheckoutLoading.value = true;
    update();
    Map<String, dynamic> inputBody = {
      'payment_type': paymentMethodTypeAlias.value == "my_wallet"
          ? "online_payment"
          : "cash_on_delivery",
      'identifier': identifier.value,
      'schedule_time': LocalStorage.getPickupPreviewTime(),
      'schedule_date': LocalStorage.getPickupPreviewDate(),
      'address':
          Get.find<PickUpDeliveryAddressController>().selectAddressId.value,
      'shortaddress': Get.find<PickUpDeliveryAddressController>()
          .shortAddressController
          .text,
      'fulladdress': Get.find<PickUpDeliveryAddressController>()
          .fullAddressController
          .text,
      'phone': Get.find<PickUpDeliveryAddressController>().phoneController.text,
      'currency': paymentMethodTypeAlias.value,
    };
    await pickUpCheckoutCashOnProcessApi(body: inputBody).then((value) {
      _pickupCheckoutCashOnModel = value!;
      Get.to(
        () => CongratulationScreen(
          route: Routes.bottomNavBarScreen,
          subTitle: Strings.youHavePickupOrderedSuccessfully,
          title: Strings.congratulations,
        ),
      );
      _isCheckoutLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isCheckoutLoading.value = false;
    update();
    return _pickupCheckoutCashOnModel;
  }

  late PickupCheckoutPaypalModel _pickUpCheckoutPaypalModel;

  PickupCheckoutPaypalModel get pickupCheckoutPaypalModel =>
      _pickUpCheckoutPaypalModel;

  ///* PickUpCheckout in process
  Future<PickupCheckoutPaypalModel> pickUpCheckoutPaypalProcess() async {
    _isCheckoutLoading.value = true;
    update();
    Map<String, dynamic> inputBody = {
      'payment_type': paymentTypeAlias.value,
      'identifier': identifier.value,
      'schedule_time': LocalStorage.getPickupPreviewTime(),
      'schedule_date': LocalStorage.getPickupPreviewDate(),
      'address':
          Get.find<PickUpDeliveryAddressController>().selectAddressId.value,
      'shortaddress': Get.find<PickUpDeliveryAddressController>()
          .shortAddressController
          .text,
      'fulladdress': Get.find<PickUpDeliveryAddressController>()
          .fullAddressController
          .text,
      'phone': Get.find<PickUpDeliveryAddressController>().phoneController.text,
      'currency': paymentMethodTypeAlias.value,
    };
    await pickUpCheckoutPaypalProcessApi(body: inputBody).then((value) {
      _pickUpCheckoutPaypalModel = value!;
      var data = _pickUpCheckoutPaypalModel.data.url;
      var paymentURL = ''.obs;

      for (int i = 0; i < data.length; i++) {
        if (data[i].rel.contains('approve')) {
          paymentURL.value = data[i].href;
        }
      }

      Get.to(() => WebPaymentScreen(
          appBarName: paymentType.value,
          subtitle: Strings.yourPaymentIsSuccessful,
          webUri: paymentURL.value));
      _isCheckoutLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isCheckoutLoading.value = false;
    update();
    return _pickUpCheckoutPaypalModel;
  }

  DateTime parseTimeString(String timeString) {
    List<String> parts = timeString.split(' ');
    List<String> timeParts = parts[0].split(':');
    int hours = int.parse(timeParts[0]);
    int minutes = int.parse(timeParts[1]);
    bool isPM = parts[1] == 'PM';
    if (hours == 12 && !isPM) {
      hours = 0;
    } else if (isPM && hours < 12) {
      hours += 12;
    }

    return DateTime(DateTime.now().year, DateTime.now().month,
        DateTime.now().day, hours, minutes);
  }

  RxBool isBeforeTime = false.obs;

  void checkTime(String time) {
    String timeString = time.split(" - ").first.replaceAll(".", ":");
    debugPrint("====> $timeString");
    DateTime currentTime = DateTime.now();
    DateTime comparisonTime = parseTimeString(timeString);
    if (comparisonTime.isBefore(currentTime)) {
      isBeforeTime.value = true;
      debugPrint("if working");
    } else {
      isBeforeTime.value = false;
      debugPrint("else working");
    }
  }


  late ServiceAuthorizeSubmitModel _pickUpCheckoutAuthorizeModel;

  ServiceAuthorizeSubmitModel get pickUpCheckoutAuthorizeModel =>
      _pickUpCheckoutAuthorizeModel;

  ///* PickUpCheckout in process
  Future<ServiceAuthorizeSubmitModel> pickUpCheckoutAuthorizeProcess() async {
    _isCheckoutLoading.value = true;
    update();
    Map<String, dynamic> inputBody = {
      'payment_type': paymentTypeAlias.value,
      'identifier': identifier.value,
      'schedule_time': LocalStorage.getPickupPreviewTime(),
      'schedule_date': LocalStorage.getPickupPreviewDate(),
      'address':
          Get.find<PickUpDeliveryAddressController>().selectAddressId.value,
      'shortaddress': Get.find<PickUpDeliveryAddressController>()
          .shortAddressController
          .text,
      'fulladdress': Get.find<PickUpDeliveryAddressController>()
          .fullAddressController
          .text,
      'phone': Get.find<PickUpDeliveryAddressController>().phoneController.text,
      'currency': paymentMethodTypeAlias.value,
    };
    await pickUpCheckoutAuthorizeProcessApi(body: inputBody).then((value) {
      _pickUpCheckoutAuthorizeModel = value!;
      trxID.value = _pickUpCheckoutAuthorizeModel.data.paymentInformations.trx;
      Get.to(PickupAuthorizeGatewayScreen());
      _isCheckoutLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isCheckoutLoading.value = false;
    update();
    return _pickUpCheckoutAuthorizeModel;
  }


    final _isPickupAuthorizeConfirmLoading = false.obs;
  bool get isPickupAuthorizeConfirmLoading => _isPickupAuthorizeConfirmLoading.value;
  late CommonSuccessModel _commonSuccessModel;
  CommonSuccessModel get commonSuccessModel =>
      _commonSuccessModel;
      
  Future<CommonSuccessModel> pickupAuthorizeConfirmProcess() async {
    _isPickupAuthorizeConfirmLoading.value = true;
    update();
    Map<String, dynamic> inputBody = {
      'identifier': trxID.value,
      'card_number': cardNumberController.text,
      'date': cardExpiryController.text,
      'code': cardCVCController.text,
    };
    await pickUpAuthorizeConfirmProcessApi(body: inputBody).then((value) {
      _commonSuccessModel = value!;
      Get.to(
        () => CongratulationScreen(
          route: Routes.bottomNavBarScreen,
          subTitle: Strings.youHavePickupOrderedSuccessfully,
          title: Strings.congratulations,
        ),
      );
      _isPickupAuthorizeConfirmLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isPickupAuthorizeConfirmLoading.value = false;
    update();
    return _commonSuccessModel;
  }


}

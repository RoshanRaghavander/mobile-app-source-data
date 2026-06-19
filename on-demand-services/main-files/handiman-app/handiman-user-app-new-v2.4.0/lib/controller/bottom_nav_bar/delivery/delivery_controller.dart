import 'package:flutter/cupertino.dart';
import 'package:get/get.dart';

import '../../../backend/model/bottom_nav_bar/delivery/delivery_checkout_paypal_model.dart';
import '../../../backend/model/bottom_nav_bar/services/service_authorize_submit_model.dart';
import '../../../backend/model/common/common_success_model.dart';

import '../../../language/english.dart';
import '../../../views/bottom_nav_bar/delivery/preview_screen/delivery_authorize_payment_screen.dart';
import '../../../views/congratulation_screen/congratulation_screen.dart';
import '../../../views/web_payment/web_payment_screen.dart';
import '/controller/bottom_nav_bar/delivery/delivery_delivery_address_controller.dart';
import 'package:intl/intl.dart';
import '../../../backend/local_storage/local_storage.dart';
import '../../../backend/model/bottom_nav_bar/delivery/delivery_checkout_model.dart';
import '../../../backend/model/bottom_nav_bar/delivery/delivery_preview_model.dart';
import '../../../backend/model/bottom_nav_bar/delivery/insert_delivery_model.dart';
import '../../../backend/services/bottom_nav_bar/delivery_api_services.dart';
import '../../../backend/utils/api_method.dart';
import '../../../routes/routes.dart';

class DeliveryController extends GetxController with DeliveryApiServices {
  RxList<TextEditingController> nameController = [TextEditingController()].obs;
  RxList<TextEditingController> brandNameController =
      [TextEditingController()].obs;
  RxList<TextEditingController> weightController =
      [TextEditingController()].obs;
  TextEditingController additionalNoteController = TextEditingController();
  RxList<TextEditingController> sizeController = [TextEditingController()].obs;
  RxList<TextEditingController> priceController = [TextEditingController()].obs;
  RxList<TextEditingController> quantityController =
      [TextEditingController()].obs;
  RxList<TextEditingController> shopController = [TextEditingController()].obs;
  RxList<TextEditingController> shopAddressController =
      [TextEditingController()].obs;

  final couponCodeController = TextEditingController();
  final zipController = TextEditingController();
  final addressController = TextEditingController();
  final streetController = TextEditingController();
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

  RxInt selectDate = 0.obs;
  RxInt selectTime = (-1).obs;
  RxBool isSelectDate = true.obs;
  RxBool isSelectTime = true.obs;
  RxBool isVisible = false.obs;
  RxBool isCheck = false.obs;
  RxInt selectIndex = 0.obs;

    // authorize
  final cardNumberController = TextEditingController();
  final cardExpiryController = TextEditingController();
  final cardCVCController = TextEditingController();
  var trxID = "".obs;


  @override
  void onInit() {
    super.onInit();
    populateYearList();
    populateMonths();
  }

  void populateYearList() {
    final currentYear = DateTime.now().year;
    year = List.generate(
        currentYear - 1999 + 1, (index) => (2000 + index).toString());
  }

  void populateMonths() {
    for (int monthNumber = 1; monthNumber <= 12; monthNumber++) {
      DateTime currentMonth = DateTime(DateTime.now().year, monthNumber);
      String monthName = DateFormat.MMMM()
          .format(currentMonth);
      month.add(monthName);
    }
  }

  void addProduct() {
    nameController.add(TextEditingController());
    brandNameController.add(TextEditingController());
    weightController.add(TextEditingController());

    sizeController.add(TextEditingController());
    priceController.add(TextEditingController());
    quantityController.add(TextEditingController());
    shopController.add(TextEditingController());
    shopAddressController.add(TextEditingController());
  }

  void removeProduct(int index) {
    nameController.removeAt(index);
    brandNameController.removeAt(index);
    weightController.removeAt(index);
    sizeController.removeAt(index);
    priceController.removeAt(index);
    quantityController.removeAt(index);
    shopController.removeAt(index);
    shopAddressController.removeAt(index);
  }

  /// >> set loading process & InsertDelivery Model
  final _isLoading = false.obs;
  late InsertDeliveryModel _insertDeliveryModel;

  /// >> get loading process & InsertDelivery Model
  bool get isLoading => _isLoading.value;

  InsertDeliveryModel get insertDeliveryModel => _insertDeliveryModel;

  ///* InsertDelivery in process
  Future<InsertDeliveryModel> insertDeliveryProcess() async {
    _isLoading.value = true;
    update();
    List<String> name = [];
    List<String> quantity = [];
    List<String> brandName = [];
    List<String> size = [];
    List<String> price = [];
    List<String> shop = [];
    List<String> shopAddress = [];

    for (int i = 0; i < nameController.length; i++) {
      name.add(nameController[i].text);
      quantity.add(quantityController[i].text);
      brandName.add(brandNameController[i].text);
      size.add(sizeController[i].text);
      price.add(quantityController[i].text);
      shop.add(shopController[i].text);
      shopAddress.add(shopAddressController[i].text);
    }
    Map<String, dynamic> inputBody = {
      'name': name,
      'brand_name': brandName,
      'size': size,
      'price': price,
      'quantity': quantity,
      'shop': shop,
      'shop_address': shopAddress,
      'details': additionalNoteController.text,
    };
    await insertDeliveryProcessApi(body: inputBody).then((value) {
      _insertDeliveryModel = value!;
      debugPrint("🔴🟠🟡🟢🔵🟣 ${_insertDeliveryModel.data.identifier}");
      _isLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isLoading.value = false;
    update();
    return _insertDeliveryModel;
  }

  /// >> set loading process & DeliveryPreview Model
  final _isPreviewLoading = false.obs;
  late DeliveryPreviewModel _deliveryPreviewModel;

  /// >> get loading process & DeliveryPreview Model
  bool get isPreviewLoading => _isPreviewLoading.value;

  DeliveryPreviewModel get deliveryPreviewModel => _deliveryPreviewModel;

  ///* Get DeliveryPreview in process
  Future<DeliveryPreviewModel> deliveryPreviewGetProcess(
      String identifier) async {
    paymentTypeList.clear();
    paymentMethodAliasList.clear();
    paymentMethodList.clear();
    paymentMethodAliasList.clear();
    paymentMethodList.add("My Wallet");
    paymentMethodAliasList.add("my_wallet");
    _isPreviewLoading.value = true;
    update();
    await deliveryPreviewGetProcessApi(identifier).then((value) {
      _deliveryPreviewModel = value!;
      for (int i = 0; i < _deliveryPreviewModel.data.paymentType.length; i++) {
        paymentTypeList
            .add(_deliveryPreviewModel.data.paymentType[i].labelName);
        paymentTypeAliasList
            .add(_deliveryPreviewModel.data.paymentType[i].value);
      }
      for (int j = 0; j < _deliveryPreviewModel.data.gateways.length; j++) {
        for (int i = 0;
            i < _deliveryPreviewModel.data.gateways[j].currencies.length;
            i++) {
          paymentMethodList
              .add(_deliveryPreviewModel.data.gateways[j].currencies[i].name);
          paymentMethodAliasList
              .add(_deliveryPreviewModel.data.gateways[j].currencies[i].alias);
        }
      }

      Get.toNamed(Routes.deliveryDeliveryAddressScreen);
      _isPreviewLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isPreviewLoading.value = false;
    update();
    return _deliveryPreviewModel;
  }

  /// >> set loading process & DeliveryCheckout Model
  final _isCheckoutLoading = false.obs;
  late DeliveryCheckoutModel _deliveryCheckoutModel;

  /// >> get loading process & DeliveryCheckout Model
  bool get isCheckoutLoading => _isCheckoutLoading.value;

  DeliveryCheckoutModel get deliveryCheckoutModel => _deliveryCheckoutModel;

  ///* DeliveryCheckout in process
  Future<DeliveryCheckoutModel> deliveryCheckoutProcess(String ln) async {
    _isCheckoutLoading.value = true;
    update();
    Map<String, dynamic> inputBody = {
      'payment_type': paymentTypeAlias.value,
      'identifier': insertDeliveryModel.data.identifier,
      'schedule_time': LocalStorage.getDeliveryPreviewTime(),
      'schedule_date': LocalStorage.getDeliveryPreviewDate(),
      'address':
          Get.find<DeliveryDeliveryAddressController>().selectAddressId.value,
      'shortaddress': Get.find<DeliveryDeliveryAddressController>()
          .shortAddressController
          .text,
      'fulladdress': Get.find<DeliveryDeliveryAddressController>()
          .fullAddressController
          .text,
      'phone':
          Get.find<DeliveryDeliveryAddressController>().phoneController.text,
      'currency': paymentMethodTypeAlias.value,
    };
    await deliveryCheckoutProcessApi(body: inputBody, ln: ln).then((value) {
      _deliveryCheckoutModel = value!;
      Get.to(() => WebPaymentScreen(
          appBarName: paymentMethodType.value,
          subtitle: Strings.yourPaymentIsSuccessful,
          webUri: deliveryCheckoutModel.data.url));

      _isCheckoutLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isCheckoutLoading.value = false;
    update();
    return _deliveryCheckoutModel;
  }

  /// >> set loading process & DeliveryCheckout Model

  late CommonSuccessModel _deliveryCheckoutCashOnModel;

  CommonSuccessModel get deliveryCashOnModel => _deliveryCheckoutCashOnModel;

  ///* DeliveryCheckout in process
  Future<CommonSuccessModel> deliveryCheckoutCashOnProcess(String ln) async {
    _isCheckoutLoading.value = true;
    update();
    Map<String, dynamic> inputBody = {
      'payment_type': paymentMethodTypeAlias.value == "my_wallet"
          ? "online_payment"
          : "cash_on_delivery",
      'identifier': insertDeliveryModel.data.identifier,
      'schedule_time': LocalStorage.getDeliveryPreviewTime(),
      'schedule_date': LocalStorage.getDeliveryPreviewDate(),
      'address':
          Get.find<DeliveryDeliveryAddressController>().selectAddressId.value,
      'shortaddress': Get.find<DeliveryDeliveryAddressController>()
          .shortAddressController
          .text,
      'fulladdress': Get.find<DeliveryDeliveryAddressController>()
          .fullAddressController
          .text,
      'phone':
          Get.find<DeliveryDeliveryAddressController>().phoneController.text,
      'currency': paymentMethodTypeAlias.value,
    };

    await deliveryCashOnCheckoutProcessApi(body: inputBody, ln: ln)
        .then((value) {
      _deliveryCheckoutCashOnModel = value!;

      Get.to(
        () => CongratulationScreen(
          route: Routes.bottomNavBarScreen,
          subTitle: Strings.youHaveDeliveryOrderedSuccessfully,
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
    return _deliveryCheckoutCashOnModel;
  }

  late DeliveryCheckoutPaypalModel _deliveryCheckoutPaypalModel;

  DeliveryCheckoutPaypalModel get deliveryCheckoutPaypalModel =>
      _deliveryCheckoutPaypalModel;

  ///* DeliveryCheckout in process
  Future<DeliveryCheckoutPaypalModel> deliveryCheckoutPaypalProcess(
      String ln) async {
    _isCheckoutLoading.value = true;
    update();
    Map<String, dynamic> inputBody = {
      'payment_type': paymentTypeAlias.value,
      'identifier': insertDeliveryModel.data.identifier,
      'schedule_time': LocalStorage.getDeliveryPreviewTime(),
      'schedule_date': LocalStorage.getDeliveryPreviewDate(),
      'address':
          Get.find<DeliveryDeliveryAddressController>().selectAddressId.value,
      'shortaddress': Get.find<DeliveryDeliveryAddressController>()
          .shortAddressController
          .text,
      'fulladdress': Get.find<DeliveryDeliveryAddressController>()
          .fullAddressController
          .text,
      'phone':
          Get.find<DeliveryDeliveryAddressController>().phoneController.text,
      'currency': paymentMethodTypeAlias.value,
    };
    await deliveryCheckoutPaypalProcessApi(body: inputBody, ln: ln)
        .then((value) {
      _deliveryCheckoutPaypalModel = value!;

      var data = _deliveryCheckoutPaypalModel.data.url;
      var paymentURL = ''.obs;

      for (int i = 0; i < data.length; i++) {
        if (data[i].rel.contains('approve')) {
          paymentURL.value = data[i].href;
        }
      }
      Get.to(() => WebPaymentScreen(
          appBarName: paymentType.value,
          subtitle: Strings.yourPaymentIsSuccessful,
          webUri: deliveryCheckoutModel.data.url));
      _isCheckoutLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isCheckoutLoading.value = false;
    update();
    return _deliveryCheckoutPaypalModel;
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

    late ServiceAuthorizeSubmitModel _deliveryCheckoutAuthorizeModel;

  ServiceAuthorizeSubmitModel get deliveryCheckoutAuthorizeModel =>
      _deliveryCheckoutAuthorizeModel;

  ///* DeliveryCheckout in process
  Future<ServiceAuthorizeSubmitModel> deliveryCheckoutAuthorizeProcess() async {
    _isCheckoutLoading.value = true;
    update();
    Map<String, dynamic> inputBody = {
      'payment_type': paymentTypeAlias.value,
      'identifier': insertDeliveryModel.data.identifier,
      'schedule_time': LocalStorage.getDeliveryPreviewTime(),
      'schedule_date': LocalStorage.getDeliveryPreviewDate(),
      'address':
          Get.find<DeliveryDeliveryAddressController>().selectAddressId.value,
      'shortaddress': Get.find<DeliveryDeliveryAddressController>()
          .shortAddressController
          .text,
      'fulladdress': Get.find<DeliveryDeliveryAddressController>()
          .fullAddressController
          .text,
      'phone':
          Get.find<DeliveryDeliveryAddressController>().phoneController.text,
      'currency': paymentMethodTypeAlias.value,
    };
    await deliveryAuthorizeSubmitApi(body: inputBody)
        .then((value) {
      _deliveryCheckoutAuthorizeModel = value!;
      trxID.value = _deliveryCheckoutAuthorizeModel.data.paymentInformations.trx;
      Get.to(DeliveryAuthorizeScreen());
      _isCheckoutLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isCheckoutLoading.value = false;
    update();
    return _deliveryCheckoutAuthorizeModel;
  }



    final _isDeliveryAuthorizeConfirmLoading = false.obs;
  bool get isDeliveryAuthorizeConfirmLoading => _isDeliveryAuthorizeConfirmLoading.value;
  late CommonSuccessModel _commonSuccessModel;
  CommonSuccessModel get commonSuccessModel =>
      _commonSuccessModel;
      
  Future<CommonSuccessModel> deliveryAuthorizeConfirmProcess() async {
    _isDeliveryAuthorizeConfirmLoading.value = true;
    update();
    Map<String, dynamic> inputBody = {
      'identifier': trxID.value,
      'card_number': cardNumberController.text,
      'date': cardExpiryController.text,
      'code': cardCVCController.text,
    };
    await deliveryAuthorizeConfirmApi(body: inputBody).then((value) {
      _commonSuccessModel = value!;
      Get.to(
        () => CongratulationScreen(
          route: Routes.bottomNavBarScreen,
          subTitle: Strings.youHaveDeliveryOrderedSuccessfully,
          title: Strings.congratulations,
        ),
      );
      _isDeliveryAuthorizeConfirmLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isDeliveryAuthorizeConfirmLoading.value = false;
    update();
    return _commonSuccessModel;
  }



}

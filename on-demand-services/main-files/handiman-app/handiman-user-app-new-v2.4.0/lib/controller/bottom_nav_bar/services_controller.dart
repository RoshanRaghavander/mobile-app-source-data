import 'dart:convert';
import 'package:flutter/cupertino.dart';
import 'package:get/get.dart';
import 'package:uuid/uuid.dart';

import '../../backend/model/bottom_nav_bar/home/search_get_model.dart';
import '../../backend/model/bottom_nav_bar/home/search_submit_model.dart';

import '../../backend/model/bottom_nav_bar/services/coupon_code_model.dart';
import '../../backend/model/bottom_nav_bar/services/service_authorize_submit_model.dart';
import '../../backend/model/bottom_nav_bar/services/service_checkout_paypal_model.dart';
import '../../backend/model/common/common_success_model.dart';
import '../../backend/services/bottom_nav_bar/home_api_services.dart';
import '../../language/english.dart';
import '../../utils/service_item_storage.dart';
import '../../views/bottom_nav_bar/services/schedule/preview/service_authorize_screen.dart';
import '../../views/congratulation_screen/congratulation_screen.dart';
import '/backend/services/dashboard/dashboard_api_services.dart';
import '/controller/bottom_nav_bar/service/service_delivery_address_controller.dart';
import 'package:intl/intl.dart';

import '../../backend/local_storage/local_storage.dart';

import '../../backend/model/bottom_nav_bar/services/service_checkout_model.dart';
import '../../backend/model/bottom_nav_bar/services/service_details_model.dart';
import '../../backend/model/bottom_nav_bar/services/service_model.dart';
import '../../backend/model/bottom_nav_bar/services/service_preview_model.dart';

import '../../backend/utils/api_method.dart';
import '../../model/service_checkout_item_add_model.dart';

import '../../routes/routes.dart';
import '../../views/web_payment/web_payment_screen.dart';

class ServicesController extends GetxController with DashboardApiServices {
  final couponCodeController = TextEditingController();
  final searchController = TextEditingController();
  List<String> area = [];
  List<String> areaId = [];
  List<String> type = [];
  List<String> typeId = [];
  List<String> year = [];
  List<String> month = [];
  RxString selectArea = "Select".obs;
  RxString selectAreaId = "".obs;
  RxString selectType = "Select".obs;
  RxString selectTypeId = "".obs;
  RxString selectYear = "Select".obs;
  RxString selectMonth = "Select".obs;

  RxInt selectDate = 0.obs;
  RxInt selectTime = (-1).obs;
  RxBool isSelectDate = true.obs;
  RxBool isSelectTime = true.obs;
  RxBool isVisible = false.obs;
  RxBool isCheck = false.obs;
  RxBool isCheckout = false.obs;
  RxInt selectIndex = 0.obs;
  List<String> paymentTypeList = [];
  List<String> paymentMethodList = [];
  List<String> paymentMethodAliasList = [];
  List<String> paymentTypeAliasList = [];
  RxString paymentType = "Select".obs;
  RxString paymentMethodType = "Select".obs;
  RxString paymentMethodTypeAlias = "Select".obs;
  RxString paymentTypeAlias = "Select".obs;
  RxString couponAmount = "0.00".obs;
  RxInt totalAmount = 0.obs;
  RxDouble totalMoney = 0.0.obs;
  List<ServiceCheckoutItemAddModel> serviceInfoList = [];
  List<ServiceCheckoutItemAddModel> serviceCartList = [];
  int vendorId = 1000;
  RxInt selectInt = (-1).obs;

  RxInt keyIndexServiceItem = 150.obs;

  RxList serviceItemMap = [].obs;

  var feesAndCharges = [].obs;

  RxList<dynamic> selectedItem = [].obs;

  RxBool isSearch = false.obs;

  // authorize
  final cardNumberController = TextEditingController();
  final cardExpiryController = TextEditingController();
  final cardCVCController = TextEditingController();
  var identifier = "".obs;


  @override
  void onInit() {
    super.onInit();
    serviceGetProcess();
    searchGetGetProcess(LocalStorage.getLanguage().first);
    if(LocalStorage.isLoggedIn()) {
      servicePreviewGetProcess();
    }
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

  void checkoutList() {
    var data = serviceModel.data.categories;
    serviceInfoList.clear();
    for (int i = 0; i < serviceItemMap.length; i++) {
      final map = serviceItemMap[i];
      map.forEach((key, value) {
        if (value.value != 0) {
          for (int k = 0; k < data.length; k++) {
            for (int j = 0; j < data[k].service.length; j++) {
              if (data[k].service[j].id == key) {
                serviceInfoList.add(
                  ServiceCheckoutItemAddModel(
                    rowId: const Uuid().v1(),
                    name: data[k].service[j].serviceName,
                    id: data[k].service[j].id,
                    qty: value.value,
                    price: data[k].service[j].price,
                    options: Options(
                      thumbnail: data[k].service[j].thumbnail,
                      item: data[k].service[j].item,
                      cat_id: data[k].service[j].categoryId,
                      user_id: data[k].service[j].id,
                      vendor_id: data[k].service[j].vendorId,
                      main_amount: int.parse(
                        data[k].service[j].price.toString(),
                      ),
                    ),
                    tax: '0.00',
                    subtotal:
                        "${double.parse(data[k].service[j].price.toString()) * value.value + (((double.parse(data[k].fees.userPercentCharge.toString()) / 100) * double.parse(data[k].service[j].price) * value.value) + double.parse(data[k].fees.userFixedCharge.toString()))}",
                  ),
                );
              }
            }
          }
        }
      });
    }
    final jsonList =
    jsonEncode(serviceInfoList.map((item) => item.toJson()).toList());

    ServiceStorage.storage.write('service_info_list_key', jsonList);
    //todo check and remove

    // LocalStorage.saveCheckoutData(serviceList: serviceInfoList);
  }

  void checkoutCartList() {
    serviceCartList.clear();
    var data = serviceModel.data.categories;
    for (int i = 0; i < serviceItemMap.length; i++) {
      final map = serviceItemMap[i];
      map.forEach((key, value) {
        if (value.value != 0) {
          for (int k = 0; k < data.length; k++) {
            for (int j = 0; j < data[k].service.length; j++) {
              if (data[k].service[j].id == key) {
                serviceCartList.add(
                  ServiceCheckoutItemAddModel(
                    rowId: const Uuid().v1(),
                    id: data[k].service[j].id,
                    name: data[k].service[j].serviceName,
                    qty: value.value,
                    price: data[k].service[j].price,
                    options: Options(
                      thumbnail: data[k].service[j].thumbnail,
                      item: data[k].service[j].item,
                      cat_id: data[k].service[j].categoryId,
                      user_id: data[k].service[j].id,
                      vendor_id: data[k].service[j].vendorId,
                      main_amount: int.parse(
                        data[k].service[j].price.toString(),
                      ),
                    ),
                    tax: '0.00',
                    subtotal:
                        "${double.parse(data[k].service[j].price.toString()) * value.value + (((double.parse(data[k].fees.userPercentCharge.toString()) / 100) * double.parse(data[k].service[j].price) * value.value) + double.parse(data[k].fees.userFixedCharge.toString()))}",
                  ),
                );
              }
            }
          }
        }
      });
    }

    final jsonList =
        jsonEncode(serviceCartList.map((item) => item.toJson()).toList());

    ServiceStorage.storage.write('service_info_list_key', jsonList);
  }

  /// >> set loading process & Service Model
  final _isServiceLoading = false.obs;
  late ServiceModel _serviceModel;

  /// >> get loading process & Service Model
  bool get isServiceLoading => _isServiceLoading.value;

  ServiceModel get serviceModel => _serviceModel;

  ///* Get Service in process
  Future<ServiceModel> serviceGetProcess() async {
    _isServiceLoading.value = true;
    update();
    await serviceGetProcessApi().then((value) {
      _serviceModel = value!;

      for (int j = 0; j < _serviceModel.data.categories.length; j++) {
        for (int i = 0;
            i < _serviceModel.data.categories[j].service.length;
            i++) {
          serviceItemMap.add({
            int.parse(
                    _serviceModel.data.categories[j].service[i].id.toString()):
                0.obs
          });
          debugPrint(_serviceModel.data.categories[j].service[i].id.toString());
        }
      }

      debugPrint("💚✅🎄🍀🌲🐍 ==> ${serviceItemMap.length.toString()}");
      debugPrint("💚✅🎄🍀🌲🐍 amount length $serviceItemMap, ");
      _isServiceLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isServiceLoading.value = false;
    update();
    return _serviceModel;
  }

  RxString serviceId = "".obs;

  /// >> set loading process & ServiceDetails Model
  final _isServiceDetailsLoading = false.obs;
  late ServiceDetailsModel _serviceDetailsModel;

  /// >> get loading process & ServiceDetails Model
  bool get isServiceDetailsLoading => _isServiceDetailsLoading.value;

  ServiceDetailsModel get serviceDetailsModel => _serviceDetailsModel;

  ///* Get ServiceDetails in process
  Future<ServiceDetailsModel> serviceDetailsGetProcess(String id) async {
    _isServiceDetailsLoading.value = true;
    update();
    await serviceDetailsGetProcessApi(id).then((value) {
      _serviceDetailsModel = value!;
      Get.toNamed(Routes.serviceItemScreen);
      _isServiceDetailsLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isServiceDetailsLoading.value = false;
    update();
    return _serviceDetailsModel;
  }

  /// >> set loading process & ServiceCheckout Model
  final _isCheckoutLoading = false.obs;
  late ServiceCheckoutModel _serviceCheckoutModel;

  /// >> get loading process & ServiceCheckout Model
  bool get isCheckoutLoading => _isCheckoutLoading.value;

  ServiceCheckoutModel get serviceCheckoutModel => _serviceCheckoutModel;

  ///* ServiceCheckout in process
  Future<ServiceCheckoutModel> serviceCheckoutProcess() async {
    _isCheckoutLoading.value = true;
    List<Map<String, dynamic>> jsonList =
        serviceInfoList.map((item) => item.toJson()).toList();
    String jsonString = jsonEncode(jsonList);
    update();
    Map<String, dynamic> inputBody = {
      'payment_type': paymentTypeAlias.value,
      'schedule_time': LocalStorage.getServicePreviewTime(),
      'schedule_date': LocalStorage.getServicePreviewDate(),
      'address':
          Get.find<ServiceDeliveryAddressController>().selectAddressId.value,
      'currency': paymentMethodTypeAlias.value,
      'card_info': jsonString,
      'coupon_amount': isCheck.value ? couponAmount.value : "0.00"
    };
    await serviceCheckoutProcessApi(body: inputBody).then((value) {
      _serviceCheckoutModel = value!;
      LocalStorage.isServiceScheduleFromPreviewSuccess(isFromPreview: false);
      ServiceStorage.storage.remove('service_info_list_key');
      Get.to(() => WebPaymentScreen(
            appBarName: paymentType.value,
            webUri: serviceCheckoutModel.data.url,
            subtitle: Strings.yourPaymentIsSuccessful,
          ));
      _isCheckoutLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isCheckoutLoading.value = false;
    update();
    return _serviceCheckoutModel;
  }

  late CommonSuccessModel _serviceCheckoutCashOnModel;

  CommonSuccessModel get serviceCheckoutCashOnModel =>
      _serviceCheckoutCashOnModel;

  ///* ServiceCheckout in process
  Future<CommonSuccessModel> serviceCheckoutCashOnProcess() async {
    _isCheckoutLoading.value = true;
    List<Map<String, dynamic>> jsonList =
        serviceInfoList.map((item) => item.toJson()).toList();
    String jsonString = jsonEncode(jsonList);
    update();
    Map<String, dynamic> inputBody = {
      'payment_type': paymentMethodTypeAlias.value == "my_wallet"
          ? "online_payment"
          : "cash_on_delivery",
      'schedule_time': LocalStorage.getServicePreviewTime(),
      'schedule_date': LocalStorage.getServicePreviewDate(),
      'address':
          Get.find<ServiceDeliveryAddressController>().selectAddressId.value,
      'currency': paymentMethodTypeAlias.value,
      'card_info': jsonString,
      'coupon_amount': isCheck.value ? couponAmount.value : "0.00"
    };
    await serviceCheckoutCashOnProcessApi(body: inputBody).then((value) {
      _serviceCheckoutCashOnModel = value!;
      LocalStorage.isServiceScheduleFromPreviewSuccess(isFromPreview: false);
      ServiceStorage.storage.remove('service_info_list_key');
      Get.to(
        () => CongratulationScreen(
          route: Routes.bottomNavBarScreen,
          subTitle: Strings.youHaveServiceOrderedSuccessfully,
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
    return _serviceCheckoutCashOnModel;
  }

  /// >> set loading process & ServicePreview Model
  final _isPreviewLoading = false.obs;
  late ServicePreviewModel _servicePreviewModel;

  /// >> get loading process & ServicePreview Model
  bool get isPreviewLoading => _isPreviewLoading.value;

  ServicePreviewModel get servicePreviewModel => _servicePreviewModel;

  ///* Get ServicePreview in process
  Future<ServicePreviewModel> servicePreviewGetProcess() async {
    paymentTypeList.clear();
    paymentMethodAliasList.clear();
    paymentMethodList.clear();
    paymentMethodAliasList.clear();
    paymentMethodList.add("My Wallet");
    paymentMethodAliasList.add("my_wallet");

    _isPreviewLoading.value = true;
    update();

    await servicePreviewGetProcessApi().then((value) {
      _servicePreviewModel = value!;

      for (int i = 0; i < _servicePreviewModel.data.paymentType.length; i++) {
        paymentTypeList.add(_servicePreviewModel.data.paymentType[i].labelName);
        paymentTypeAliasList
            .add(_servicePreviewModel.data.paymentType[i].value);
      }

      for (int j = 0; j < _servicePreviewModel.data.gateways.length; j++) {
        for (int i = 0;
            i < _servicePreviewModel.data.gateways[j].currencies.length;
            i++) {
          paymentMethodList
              .add(_servicePreviewModel.data.gateways[j].currencies[i].name);
          paymentMethodAliasList
              .add(_servicePreviewModel.data.gateways[j].currencies[i].alias);
        }
      }

      _isPreviewLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isPreviewLoading.value = false;
    update();
    return _servicePreviewModel;
  }

  /// >> set loading process & ServiceCoupon Model

  final _isCouponLoading = false.obs;
  late CouponCodeModel _serviceCouponModel;

  /// >> get loading process & ServiceCoupon Model
  bool get isCouponLoading => _isCouponLoading.value;

  CouponCodeModel get serviceCouponModel => _serviceCouponModel;

  ///* ServiceCoupon in process
  Future<CouponCodeModel> serviceCouponProcess() async {
    _isCouponLoading.value = true;
    update();
    Map<String, dynamic> inputBody = {
      'coupon': couponCodeController.text,
    };
    await serviceCouponProcessApi(body: inputBody).then((value) {
      _serviceCouponModel = value!;
      couponAmount.value = serviceCouponModel.data.coupon.amount;
      _isCouponLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isCouponLoading.value = false;
    update();
    return _serviceCouponModel;
  }

  /// >> set loading process & SearchGet Model
  final _isSearchLoading = false.obs;
  late SearchGetModel _searchGetModel;

  /// >> get loading process & SearchGet Model
  bool get isSearchLoading => _isSearchLoading.value;

  SearchGetModel get searchGetModel => _searchGetModel;

  ///* Get SearchGet in process
  Future<SearchGetModel> searchGetGetProcess(String ln) async {
    _isSearchLoading.value = true;
    update();
    await HomeApiServices.searchGetGetProcessApi(ln).then((value) {
      _searchGetModel = value!;
      area.clear();
      areaId.clear();
      type.clear();
      typeId.clear();

      for (int i = 0; i < searchGetModel.data.state.length; i++) {
        debugPrint(
            ">>>>>>>>>>>>>> ${searchGetModel.data.state[i].name.toString()}");
        area.add(searchGetModel.data.state[i].name.toString());
        areaId.add(searchGetModel.data.state[i].id.toString());
        type.add(searchGetModel.data.state[i].city["name"].toString());
        typeId.add(searchGetModel.data.state[i].city['id'].toString());
      }
      _isSearchLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isSearchLoading.value = false;
    update();
    return _searchGetModel;
  }

  /// >> set loading process & SearchSubmit Model
  final _isSearchSubmitLoading = false.obs;
  late SearchSubmitModel _searchSubmitModel;

  /// >> get loading process & SearchSubmit Model
  bool get isSearchSubmitLoading => _isSearchSubmitLoading.value;

  SearchSubmitModel get searchSubmitModel => _searchSubmitModel;

  ///* Get SearchSubmit in process
  Future<SearchSubmitModel> searchSubmitGetProcess(
      String state, city, service, ln) async {
    _isSearchSubmitLoading.value = true;
    update();
    await HomeApiServices.searchSubmitGetProcessApi(state, city, service, ln)
        .then((value) {
      _searchSubmitModel = value!;
      _isSearchSubmitLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isSearchSubmitLoading.value = false;
    update();
    return _searchSubmitModel;
  }

  void typeListFillUpProcess() {
    type.clear();
    for (int i = 0; i < area.length; i++) {
      debugPrint("working ");
      if (area[i] == selectArea.value) {
        for (int j = 0; j < searchGetModel.data.state.length; j++) {
          debugPrint("🎮🕹️👾 ${searchGetModel.data.state[i].city['name']}");
          type.add(searchGetModel.data.state[i].city['name']);
        }
        debugPrint("💯🚀🎯 ${type.first}");
        break;
      }
    }
  }

  /// >> set loading process & ServiceCheckout Model
  late ServiceCheckoutPaypalModel _serviceCheckoutPaypalModel;
  ServiceCheckoutPaypalModel get serviceCheckoutPaypalModel =>
      _serviceCheckoutPaypalModel;

  ///* ServiceCheckout in process
  Future<ServiceCheckoutPaypalModel> serviceCheckoutPaypalProcess() async {
    _isCheckoutLoading.value = true;
    List<Map<String, dynamic>> jsonList =
        serviceInfoList.map((item) => item.toJson()).toList();
    String jsonString = jsonEncode(jsonList);
    update();
    Map<String, dynamic> inputBody = {
      'payment_type': paymentTypeAlias.value,
      'schedule_time': LocalStorage.getServicePreviewTime(),
      'schedule_date': LocalStorage.getServicePreviewDate(),
      'address':
          Get.find<ServiceDeliveryAddressController>().selectAddressId.value,
      'currency': paymentMethodTypeAlias.value,
      'card_info': jsonString,
      'coupon_amount': isCheck.value ? couponAmount.value : "0.00"
    };
    await serviceCheckoutPaypalProcessApi(body: inputBody).then((value) {
      _serviceCheckoutPaypalModel = value!;
      LocalStorage.isServiceScheduleFromPreviewSuccess(isFromPreview: false);
      var data = serviceCheckoutPaypalModel.data.url;
      ServiceStorage.storage.remove('service_info_list_key');
      var paymentURL = ''.obs;

      for (int i = 0; i < data.length; i++) {
        if (data[i].rel.contains('approve')) {
          paymentURL.value = data[i].href;
        }
      }

      Get.to(() => WebPaymentScreen(
          appBarName: paymentType.value,
          webUri: paymentURL.value,
          subtitle: Strings.yourPaymentIsSuccessful));
      _isCheckoutLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isCheckoutLoading.value = false;
    update();
    return _serviceCheckoutPaypalModel;
  }

  List<String> dates = [];

  List<String> generateDates(int numberOfDays) {
    dates.clear();
    DateTime now = DateTime.now();
    for (int i = 0; i < numberOfDays; i++) {
      DateTime date = now.add(Duration(days: i));
      String formattedDate = DateFormat('dd-MM-yyyy').format(date);
      dates.add(formattedDate);
    }
    return dates;
  }

  final reviewController = TextEditingController();

  /// >> set loading process & SearchSubmit Model
  final _isReviewLoading = false.obs;
  late CommonSuccessModel _serviceReviewModel;

  /// >> get loading process & SearchSubmit Model
  bool get isReviewLoading => _isReviewLoading.value;

  CommonSuccessModel get reviewModel => _serviceReviewModel;

  ///* Get SearchSubmit in process
  Future<CommonSuccessModel> reviewSubmitProcess() async {
    _isReviewLoading.value = true;
    update();
    await insertReviewApi(body: {
      "service_id": serviceId.value,
      "review": reviewController.text,
    }).then((value) {
      _serviceReviewModel = value!;
      _isReviewLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isReviewLoading.value = false;
    update();
    return _serviceReviewModel;
  }

  // Authorize submit
  late ServiceAuthorizeSubmitModel _serviceAuthorizeCheckoutModel;
  ServiceAuthorizeSubmitModel get serviceAuthorizeCheckoutModel =>
      _serviceAuthorizeCheckoutModel;

  Future<ServiceAuthorizeSubmitModel> serviceAuthorizeCheckoutProcess() async {
    _isCheckoutLoading.value = true;
    List<Map<String, dynamic>> jsonList =
        serviceInfoList.map((item) => item.toJson()).toList();
    String jsonString = jsonEncode(jsonList);
    update();
    Map<String, dynamic> inputBody = {
      'payment_type': paymentTypeAlias.value,
      'schedule_time': LocalStorage.getServicePreviewTime(),
      'schedule_date': LocalStorage.getServicePreviewDate(),
      'address':
          Get.find<ServiceDeliveryAddressController>().selectAddressId.value,
      'currency': paymentMethodTypeAlias.value,
      'card_info': jsonString,
      'coupon_amount': isCheck.value ? couponAmount.value : "0.00"
    };
    await serviceAuthorizeCheckoutProcessApi(body: inputBody).then((value) {
      _serviceAuthorizeCheckoutModel = value!;
      identifier.value = _serviceAuthorizeCheckoutModel.data.paymentInformations.trx;
     Get.to(ServiceAuthorizeGatewayScreen());
      _isCheckoutLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isCheckoutLoading.value = false;
    update();
    return _serviceAuthorizeCheckoutModel;
  }
  
  
  final _isServiceAuthorizeConfirmLoading = false.obs;
  bool get isServiceAuthorizeConfirmLoading => _isServiceAuthorizeConfirmLoading.value;
  late CommonSuccessModel _commonSuccessModel;
  CommonSuccessModel get commonSuccessModel =>
      _commonSuccessModel;
      
  Future<CommonSuccessModel> serviceAuthorizeConfirmProcess() async {
    _isServiceAuthorizeConfirmLoading.value = true;
    update();
    Map<String, dynamic> inputBody = {
      'identifier': identifier.value,
      'card_number': cardNumberController.text,
      'date': cardExpiryController.text,
      'code': cardCVCController.text,
    };
    await serviceAuthorizeConfirmApi(body: inputBody).then((value) {
      _commonSuccessModel = value!;
      Get.to(
        () => CongratulationScreen(
          route: Routes.bottomNavBarScreen,
          subTitle: Strings.youHaveServiceOrderedSuccessfully,
          title: Strings.congratulations,
        ),
      );
      _isServiceAuthorizeConfirmLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isServiceAuthorizeConfirmLoading.value = false;
    update();
    return _commonSuccessModel;
  }
}

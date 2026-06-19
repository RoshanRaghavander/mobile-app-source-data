import 'package:flutter/cupertino.dart';
import 'package:get/get.dart';

import '../../../../backend/model/dashboard/address_list_model.dart';
import '../../../../backend/services/bottom_nav_bar/pickup_api_services.dart';
import '../../../../backend/services/dashboard/dashboard_api_services.dart';
import '../../../../backend/utils/api_method.dart';

class PickUpDeliveryAddressController extends GetxController
    with PickupApiServices {
  List<String> area = ["Ney York", "Montril", "Paris"];
  List<String> country = ["Bangladesh", "India", "Australia"];
  List<String> state = ["Dhaka", "Rangpur", "Chittagong"];
  List<String> addressType = ["Dhaka", "Rangpur", "Chittagong"];
  RxString selectArea = "Select".obs;
  RxString selectType = "Select".obs;
  RxString selectCountry = "Select".obs;
  RxString selectState = "Select".obs;
  final streetController = TextEditingController();
  final shortAddressController = TextEditingController();
  final fullAddressController = TextEditingController();
  final phoneController = TextEditingController();
  final zipController = TextEditingController();

  @override
  void onInit() {
    super.onInit();
    addressListGetProcess().then((value) => fillUpAddressList());
  }

  void fillUpAddressList() {
    var data = addressListModel.data;
    for (int i = 0; i < data.length; i++) {
      addressList.add("${data[i].addressType} (${data[i].address})");
      addressIdList.add(data[i].id.toString());
    }
  }

  List<String> addressList = [];
  List<String> addressListType = ["Home", "Office"];
  RxString selectAddress = "Select".obs;
  RxString selectAddressType = "Select".obs;
  List<String> addressIdList = [];
  RxString selectAddressId = "Select".obs;

  /// >> set loading process & AddressList Model
  final _isAddressLoading = false.obs;
  late AddressListModel _addressListModel;

  /// >> get loading process & AddressList Model
  bool get isAddressLoading => _isAddressLoading.value;

  AddressListModel get addressListModel => _addressListModel;

  ///* Get AddressList in process
  Future<AddressListModel> addressListGetProcess() async {
    _isAddressLoading.value = true;
    update();
    await DashboardApiServices.addressListProcessApi().then((value) {
      _addressListModel = value!;
      _isAddressLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isAddressLoading.value = false;
    update();
    return _addressListModel;
  }
}

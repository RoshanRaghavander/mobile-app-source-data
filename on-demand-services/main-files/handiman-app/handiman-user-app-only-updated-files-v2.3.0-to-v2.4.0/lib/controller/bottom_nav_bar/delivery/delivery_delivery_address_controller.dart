import 'package:flutter/cupertino.dart';
import 'package:get/get.dart';
import '../../../backend/model/dashboard/address_list_model.dart';
import '../../../backend/services/dashboard/dashboard_api_services.dart';

import '../../../backend/utils/api_method.dart';
import '/backend/services/bottom_nav_bar/delivery_api_services.dart';

class DeliveryDeliveryAddressController extends GetxController
    with DeliveryApiServices {
  final shortAddressController = TextEditingController();
  final fullAddressController = TextEditingController();
  final phoneController = TextEditingController();

  List<String> addressList = [];
  RxString selectAddress = "Select".obs;
  RxString selectAddressId = "Select".obs;
  List<String> addressIdList = [];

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

import 'package:get/get.dart';
import '../../../backend/model/dashboard/address_list_model.dart';
import '../../../backend/utils/api_method.dart';

import '/backend/services/dashboard/dashboard_api_services.dart';

class ServiceDeliveryAddressController extends GetxController
    with DashboardApiServices {
  @override
  void onInit() {
    super.onInit();
    addressListGetProcess().then((value) => fillUpAddressList());
  }

  @override
  void dispose() {
    super.dispose();
    addressIdList.clear();
    addressList.clear();
  }

  void fillUpAddressList() {
    var data = addressListModel.data;
    for (int i = 0; i < data.length; i++) {
      addressList.add("${data[i].addressType} (${data[i].address})");

      addressIdList.add(data[i].id.toString());
    }
  }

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

  List<String> addressList = [];
  RxString selectAddress = "Select".obs;
  List<String> addressIdList = [];
  RxString selectAddressId = "Select".obs;
}

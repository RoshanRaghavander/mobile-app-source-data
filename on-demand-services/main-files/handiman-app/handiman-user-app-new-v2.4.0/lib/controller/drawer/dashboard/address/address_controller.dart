import 'package:get/get.dart';
import '/backend/services/dashboard/dashboard_api_services.dart';

import '../../../../backend/model/dashboard/address_list_model.dart';
import '../../../../backend/utils/api_method.dart';

class AddressController extends GetxController with DashboardApiServices {
  @override
  void onInit() {
    addressListGetProcess();
    super.onInit();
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

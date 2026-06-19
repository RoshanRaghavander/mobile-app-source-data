import 'package:flutter/cupertino.dart';
import 'package:get/get.dart';
import '/backend/model/common/common_success_model.dart';
import '/backend/services/dashboard/dashboard_api_services.dart';

import '../../../backend/utils/api_method.dart';
import '../../../routes/routes.dart';

class SignUpAddressController extends GetxController with DashboardApiServices {
  List<String> area = ["Home", "Work"];
  List<String> type = ["sdsadsa", "sdsdsd", "sdsd"];
  RxString selectArea = "Select".obs;
  RxString selectType = "Select".obs;
  final streetController = TextEditingController();
  final zipController = TextEditingController();
  final addressController = TextEditingController();
  final fullAddressController = TextEditingController();
  final flatNoController = TextEditingController();
  final phoneController = TextEditingController();
  final googleMapLink = TextEditingController();

  /// >> set loading process & AddAddress Model
  final _isLoading = false.obs;
  late CommonSuccessModel _addAddressModel;

  /// >> get loading process & AddAddress Model
  bool get isLoading => _isLoading.value;

  CommonSuccessModel get addAddressModel => _addAddressModel;

  ///* AddAddress in process
  Future<CommonSuccessModel> addAddressProcess() async {
    _isLoading.value = true;
    update();
    Map<String, dynamic> inputBody = {
      'address': fullAddressController.text,
      'landmark': flatNoController.text,
      'mobile': phoneController.text,
      'address_type': selectArea.value == "Home" ? "Home" : "Work",
      'google_map': googleMapLink.text,
    };
    await addAddressProcessApi(body: inputBody).then((value) {
      _addAddressModel = value!;
      Get.offAllNamed(Routes.bottomNavBarScreen);
      _isLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isLoading.value = false;
    update();
    return _addAddressModel;
  }
}

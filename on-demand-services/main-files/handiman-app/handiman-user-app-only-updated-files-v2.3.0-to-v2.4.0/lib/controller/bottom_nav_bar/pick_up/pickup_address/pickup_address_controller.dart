import 'package:flutter/cupertino.dart';
import 'package:get/get.dart';

import '/backend/model/common/common_success_model.dart';

import '../../../../backend/services/bottom_nav_bar/pickup_api_services.dart';
import '../../../../backend/utils/api_method.dart';

class PickupAddressController extends GetxController with PickupApiServices {
  final addressController = TextEditingController();
  final landController = TextEditingController();
  final mobileController = TextEditingController();
  final addressTypeController = TextEditingController();
  final googleMapController = TextEditingController();

  List<String> addressType = ["Home", "Office"];

  RxString selectType = "".obs;

  /// >> set loading process & PickupAddress Model
  final _isAddressLoading = false.obs;
  late CommonSuccessModel _pickupAddressModel;

  /// >> get loading process & PickupAddress Model
  bool get isAddressLoading => _isAddressLoading.value;

  CommonSuccessModel get pickupAddressModel => _pickupAddressModel;

  ///* PickupAddress in process
  Future<CommonSuccessModel> pickupAddressProcess() async {
    _isAddressLoading.value = true;
    update();
    Map<String, dynamic> inputBody = {
      'address': addressController.text,
      'landmark': landController.text,
      'mobile': mobileController.text,
      'address_type': selectType.value,
      'google_map': googleMapController.text,
    };
    await pickupAddressProcessApi(body: inputBody).then((value) {
      _pickupAddressModel = value!;
      _isAddressLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isAddressLoading.value = false;
    update();
    return _pickupAddressModel;
  }
}

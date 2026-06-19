import 'package:flutter/material.dart';
import 'package:tiffinking/app/data/model/response/delivery_area_details_model.dart';
import 'package:get/get.dart';
import '../../../../main.dart';
import '../../../data/model/response/address_model.dart';
import '../../../data/model/response/delivery_area_model.dart';
import '../../../data/repository/address_repo.dart';

class CheckoutController extends GetxController {
  AddressModel addressData = AddressModel();
  List<Area> areaList = [];
  AreaDetails areaDetailsData = AreaDetails();

  String countryCode = "+880";
  double areaDeliveryCharge = 0;

  TextEditingController homeOrOfficeController = TextEditingController();
  TextEditingController fullAddressController = TextEditingController();
  TextEditingController areaController = TextEditingController();
  TextEditingController phoneNumberController = TextEditingController();

  @override
  void onInit() {
    if (box.read('isLogedIn')) {
      getAddress();
    }
    super.onInit();
  }

  getAddress() async {
    var addressData = await AddressRepo.getAddress();
    if (addressData != null) {
      addressData = addressData;
      homeOrOfficeController.text = addressData.data?.name ?? '';
      fullAddressController.text = addressData.data?.address ?? '';
      areaController.text =
          (addressData.data?.areaId.toString() != 'null'
              ? addressData.data?.areaId.toString()
              : '0')!;
      phoneNumberController.text = addressData.data?.phone ?? '';
      countryCode = addressData.data?.countryCode ?? '+880';
      update();
    }
    update();
  }

  getAreas() async {
    var areaData = await AddressRepo.getAreas();
    if (areaData != null) {
      areaList = areaData.data!;
      update();
    }
    update();
  }

  getAreaDetails({required int id}) async {
    var areaDetailsData = await AddressRepo.getAreaDetails(id: id);
    if (areaDetailsData != null) {
      areaDetailsData = areaDetailsData;
      areaDeliveryCharge = areaDetailsData.data?.convertDeliveryCharge ?? 0;
      update();
    }
    update();
  }
}

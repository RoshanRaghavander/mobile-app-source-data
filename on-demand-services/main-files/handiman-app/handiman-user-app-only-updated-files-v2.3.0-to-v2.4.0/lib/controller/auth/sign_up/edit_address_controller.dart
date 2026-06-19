import '../../../backend/model/common/common_success_model.dart';
import '../../../routes/routes.dart';
import '/backend/local_storage/local_storage.dart';
import '/backend/services/dashboard/dashboard_api_services.dart';

import '../../../backend/model/dashboard/edit_address_model.dart';
import '../../../backend/utils/api_method.dart';
import '../../../utils/basic_screen_imports.dart';

class EditAddressController extends GetxController with DashboardApiServices {
  final fullAddressController = TextEditingController();
  final flatNoController = TextEditingController();
  final phoneController = TextEditingController();
  final googleMapLink = TextEditingController();
  List<String> area = ["Home", "Office"];
  RxString selectArea = "Search".obs;

  @override
  void onInit() {
    super.onInit();
    editAddressGetGetProcess(LocalStorage.getAddressId());
  }

  /// >> set loading process & EditAddressGet Model
  final _isLoading = false.obs;
  late EditAddressGetModel _editAddressGetModel;

  /// >> get loading process & EditAddressGet Model
  bool get isLoading => _isLoading.value;

  EditAddressGetModel get editAddressGetModel => _editAddressGetModel;

  ///* Get EditAddressGet in process
  Future<EditAddressGetModel> editAddressGetGetProcess(String id) async {
    _isLoading.value = true;
    update();
    await editAddressGetGetProcessApi(id).then((value) {
      _editAddressGetModel = value!;
      var data = editAddressGetModel.data;
      fullAddressController.text = data!.address!;
      flatNoController.text = data.landmark!;
      phoneController.text = data.mobile!;
      googleMapLink.text = data.googleMap!;
      selectArea.value = data.addressType!;
      _isLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isLoading.value = false;
    update();
    return _editAddressGetModel;
  }

  /// >> set loading process & UpdateAddress Model
  final _isUpdateLoading = false.obs;
  late CommonSuccessModel _updateAddressModel;

  /// >> get loading process & UpdateAddress Model
  bool get isUpdateLoading => _isUpdateLoading.value;

  CommonSuccessModel get updateAddressModel => _updateAddressModel;

  ///* UpdateAddress in process
  Future<CommonSuccessModel> updateAddressProcess() async {
    _isUpdateLoading.value = true;
    update();
    Map<String, dynamic> inputBody = {
      'address': fullAddressController.text,
      'landmark': flatNoController.text,
      'mobile': phoneController.text,
      'address_type': selectArea.value == "Home" ? "Home" : "Work",
      'google_map': googleMapLink.text,
      'target': LocalStorage.getAddressId(),
    };
    await updateAddressProcessApi(body: inputBody).then((value) {
      _updateAddressModel = value!;
      _isUpdateLoading.value = false;

      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isUpdateLoading.value = false;
    update();
    return _updateAddressModel;
  }

  /// >> set loading process & AddressDelete Model
  final _isDeleteLoading = false.obs;
  late CommonSuccessModel _addressDeleteModel;

  /// >> get loading process & AddressDelete Model
  bool get isDeleteLoading => _isDeleteLoading.value;

  CommonSuccessModel get addressDeleteModel => _addressDeleteModel;

  ///* AddressDelete in process
  Future<CommonSuccessModel> addressDeleteProcess() async {
    _isDeleteLoading.value = true;
    update();
    Map<String, dynamic> inputBody = {
      "target": LocalStorage.getAddressId(),
    };
    await addressDeleteProcessApi(body: inputBody).then((value) {
      _addressDeleteModel = value!;
      Get.offAllNamed(Routes.bottomNavBarScreen);
      _isDeleteLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isDeleteLoading.value = false;
    update();
    return _addressDeleteModel;
  }
}

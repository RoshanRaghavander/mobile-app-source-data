import 'package:get/get.dart';
import '/backend/services/dashboard/dashboard_api_services.dart';

import '../../../backend/model/dashboard/dashboard_info_model.dart';
import '../../../backend/utils/api_method.dart';

class DashboardController extends GetxController {
  @override
  void onInit() {
    super.onInit();
    dashboardGetProcess();
  }

  /// >> set loading process & Dashboard Model
  final _isLoading = false.obs;
  late DashboardModel _dashboardModel;

  /// >> get loading process & Dashboard Model
  bool get isAddressLoading => _isLoading.value;

  DashboardModel get dashboardModel => _dashboardModel;

  ///* Get Dashboard in process
  Future<DashboardModel> dashboardGetProcess() async {
    _isLoading.value = true;
    update();
    await DashboardApiServices.dashboardInfoApi().then((value) {
      _dashboardModel = value!;
      _isLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isLoading.value = false;
    update();
    return _dashboardModel;
  }
}

import 'package:get/get.dart';
import 'package:ovoride_driver/core/utils/my_strings.dart';
import 'package:ovoride_driver/data/model/global/response_model/response_model.dart';
import 'package:ovoride_driver/data/model/global/ride/app_service_model.dart';
import 'package:ovoride_driver/data/model/kyc/kyc_pending_data_model.dart';
import 'package:ovoride_driver/data/model/vehicle_verification/vehicle_verification_model.dart';
import 'package:ovoride_driver/data/repo/driver_and_vehicle_info/driver_and_vehicle_info_repo.dart';
import 'package:ovoride_driver/presentation/components/snack_bar/show_custom_snackbar.dart';

class DriverAndVehicleInfoController extends GetxController {
  DriverAndVehicleInfoController({required this.repo});

  final DriverAndVehicleInfoRepo repo;

  bool isLoading = true;

  List<KycPendingData> driverInfoList = [];
  List<KycPendingData> vehicleInfoList = [];
  List<KycPendingData> vehicleDynamicDataList = [];

  String driverFilePath = '';
  String vehicleFilePath = '';
  String serviceImagePath = '';
  String brandImagePath = '';

  String zone = '';

  bool isDriverPending = false;
  bool isVehiclePending = false;

  AppService selectedService = AppService(id: '-1');
  PendingVehicleData? pendingVehicleData;

  Future<void> loadDriverAndVehicleInfo() async {
    vehicleInfoList.clear();
    vehicleFilePath = '';
    serviceImagePath = '';
    brandImagePath = '';
    isVehiclePending = false;
    selectedService = AppService(id: '-1');
    pendingVehicleData = null;
    driverInfoList.clear();
    driverFilePath = '';
    zone = '';

    isLoading = true;
    update();

    ResponseModel responseModel = await repo.getVehicleAndDriverInfoData();

    if (responseModel.statusCode == 200) {
      VehicleKycResponseModel response = VehicleKycResponseModel.fromJson(
        responseModel.responseJson,
      );

      if (response.status?.toLowerCase() == MyStrings.success.toLowerCase()) {
        vehicleFilePath = response.data?.path ?? '';
        serviceImagePath = response.data?.serviceImagePath ?? '';
        brandImagePath = response.data?.brandImagePath ?? '';
        vehicleInfoList.addAll(response.data?.vehicleData ?? []);
        vehicleDynamicDataList = response.data?.pendingVehicleData?.dynamicData ?? [];
        if (response.data?.selectedServices != null) {
          selectedService = response.data!.selectedServices!;
        }
        pendingVehicleData = response.data?.pendingVehicleData;

        //driver info
        driverFilePath = response.data?.path ?? '';
        driverInfoList.addAll(response.data?.documentData?.first ?? []);
        zone = response.data?.zone?.name ?? '';
      }
    } else {
      CustomSnackBar.error(errorList: [responseModel.message]);
    }

    isLoading = false;
    update();
  }
}

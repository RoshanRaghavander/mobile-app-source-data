import 'package:ovoride_driver/core/utils/method.dart';
import 'package:ovoride_driver/core/utils/url_container.dart';
import 'package:ovoride_driver/data/model/global/response_model/response_model.dart';
import 'package:ovoride_driver/data/services/api_client.dart';

class DriverAndVehicleInfoRepo {
  DriverAndVehicleInfoRepo({required this.apiClient});

  final ApiClient apiClient;

  Future<ResponseModel> getVehicleAndDriverInfoData() async {
    final String url = '${UrlContainer.baseUrl}${UrlContainer.vehicleAndDocumentDataUrl}';

    return await apiClient.request(
      url,
      Method.getMethod,
      null,
      passHeader: true,
    );
  }
}

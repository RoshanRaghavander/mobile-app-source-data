import 'dart:convert';
import '../../../util/api-list.dart';
import '../api/server.dart';
import '../model/response/address_model.dart';
import '../model/response/delivery_area_details_model.dart';
import '../model/response/delivery_area_model.dart';

class AddressRepo {
  static Server server = Server();
  static AddressModel addressModel = AddressModel();
  static DeliveryAreaModel deliveryAreaModel = DeliveryAreaModel();
  static DeliveryAreaDetailsModel deliveryAreaDetailsModel =
      DeliveryAreaDetailsModel();

  static Future<AddressModel?> getAddress() async {
    try {
      await server
          .getRequest(
        endPoint: APIList.address,
      )
          .then((response) {
        if (response != null && response.statusCode == 200) {
          final jsonResponse = json.decode(response.body);
          addressModel = AddressModel.fromJson(jsonResponse);
          return addressModel;
        }
      });
      return addressModel;
    } catch (e) {
      return null;
    }
  }

  static Future<DeliveryAreaModel?> getAreas() async {
    try {
      await server
          .getRequest(
        endPoint: APIList.deliveryArea,
      )
          .then((response) {
        if (response != null && response.statusCode == 200) {
          final jsonResponse = json.decode(response.body);
          deliveryAreaModel = DeliveryAreaModel.fromJson(jsonResponse);
          return deliveryAreaModel;
        }
      });
      return deliveryAreaModel;
    } catch (e) {
      return null;
    }
  }

  static Future<DeliveryAreaDetailsModel?> getAreaDetails(
      {required int id}) async {
    try {
      await server
          .getRequest(
        endPoint: '${APIList.deliveryAreaDetails}$id',
      )
          .then((response) {
        if (response != null && response.statusCode == 200) {
          final jsonResponse = json.decode(response.body);
          deliveryAreaDetailsModel =
              DeliveryAreaDetailsModel.fromJson(jsonResponse);
          return deliveryAreaDetailsModel;
        }
      });
      return deliveryAreaDetailsModel;
    } catch (e) {
      return null;
    }
  }
}

import 'dart:convert';

import 'package:get/get.dart';
import '../../../../util/api-list.dart';
import '../../../../util/constant.dart';
import '../../../../widget/custom_snackbar.dart';
import '../../../data/api/server.dart';
import '../../../data/model/response/order_details_model.dart';
import '../../cart/controllers/cart_controller.dart';
import '../../home/controllers/home_controller.dart';

class PlaceOrderController extends GetxController {
  static Server server = Server();
  OrderDetailsModel orderDetailsModel = OrderDetailsModel();
  OrderDetailsData orderDetailsData = OrderDetailsData();
  bool loader = false;

  @override
  // ignore: unnecessary_overrides
  void onInit() {
    super.onInit();
  }

  Future<OrderDetailsModel> placeOrderPost(
    placeOrderModel,
    Function callback,
  ) async {
    loader = true;
    update();

    Map body = {
      "delivery_charge": placeOrderModel.deliveryCharge,
      "subtotal": placeOrderModel.subtotal,
      "total": placeOrderModel.total,
      "discount": placeOrderModel.discount,
      "source": 10,
      "items": json.encode(placeOrderModel.items).toString(),
      "meal_types": json.encode(placeOrderModel.mealTypes).toString(),
      "number_of_days": placeOrderModel.numberOfDays,
      "delivery_dates": json.encode(placeOrderModel.dates),
      "name": placeOrderModel.name,
      "address": placeOrderModel.address,
      "area": placeOrderModel.area,
      "cart_total": placeOrderModel.cartTotal,
      "country_code": placeOrderModel.countryCode,
      "phone": placeOrderModel.phone,
      "total_tax": placeOrderModel.totalTax,
      "order_type": placeOrderModel.orderType,
    };

    String jsonBody = json.encode(body);
    server.postRequestWithToken(endPoint: APIList.order, body: jsonBody).then((
      response,
    ) {
      if (response != null && response.statusCode == 201) {
        loader = false;
        update();
        Get.find<CartController>().cart.clear();
        final jsonResponse = json.decode(response.body);
        orderDetailsModel = OrderDetailsModel.fromJson(jsonResponse);
        orderDetailsData = orderDetailsModel.data!;
        Get.find<HomeController>().getActiveOrderList();
        update();

        Future.delayed(const Duration(seconds: 2), () {
          callback(true, orderDetailsData);
        });

        update();
      } else {
        final jsonResponse = json.decode(response.body);
        customSnackbar("ERROR".tr, jsonResponse["message"], AppColor.error);
        update();
        Future.delayed(const Duration(milliseconds: 1000), () {
          loader = false;
          update();
        });
      }
    });
    update();
    return orderDetailsModel;
  }
}

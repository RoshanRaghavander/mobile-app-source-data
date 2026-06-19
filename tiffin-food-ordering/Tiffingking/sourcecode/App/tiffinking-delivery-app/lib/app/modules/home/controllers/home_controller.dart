// ignore_for_file: body_might_complete_normally_nullable
import 'dart:convert';
import 'package:get/get.dart';
import 'package:get_storage/get_storage.dart';
import '../../../../util/api-list.dart';
import '../../../data/api/server.dart';
import '../../../data/model/response/category_model.dart';
import '../../../data/model/response/count_model.dart';
import '../../../data/model/response/order_details.dart';
import '../../../data/model/response/order_model.dart';
import '../../../data/repository/cayegory_repo.dart';
import '../../../data/repository/order_list_repo.dart';
import '../../home/views/order_details_view.dart';
import '../views/confirm_delivery_view.dart';

class HomeController extends GetxController {
  final box = GetStorage();
  static Server server = Server();
  List<CategoryData> categoryDataList = <CategoryData>[];
  List<OrderListData> orderListData = <OrderListData>[];
  List<OrderListData> orderHistoryListData = <OrderListData>[];
  List<OrderListData> activeOrderList = <OrderListData>[];
  List<OrderListData> previousOrderList = <OrderListData>[];
  OrderDetailsData orderDetailsData = OrderDetailsData();
  OrderDetailsModel orderDetailsModel = OrderDetailsModel();

  int selectedIndex = 0;

  CountModel countModel = CountModel();
  CountData countData = CountData();

  bool activeloader = false;
  bool historyloader = false;
  bool menuLoader = false;
  bool orderDetailsLoader = false;
  bool orderConfirmLoader = false;
  bool orderCountLoader = false;
  int? orderId;

  @override
  void onInit() {
    getCategoryList();
    if (categoryDataList.isNotEmpty) {
      getOrderList(categoryID: categoryDataList[0].id ?? 0);
      getOrderHistoryList(categoryID: categoryDataList[0].id ?? 0);
    } else {
      getOrderList(categoryID: 0);
    }

    getOrderCount();
    super.onInit();
  }

  getCategoryList() async {
    menuLoader = true;
    update();
    var categoryData = await CategoryRepo.getCategory();
    if (categoryData != null) {
      categoryDataList = categoryData.data!;
      menuLoader = false;
      update();
    } else {
      menuLoader = false;
      update();
    }
  }

  void getOrderList({required int categoryID}) async {
    activeloader = true;
    update();
    if (box.read('isLogedIn') != null && box.read('isLogedIn') != false) {
      var myOrderData = await OrderRepo.getOrderList(categoryID: categoryID);
      if (myOrderData != null) {
        orderListData = myOrderData.data ?? [];

        activeOrderList =
            orderListData
                .where(
                  (element) =>
                      element.orderHistory != null
                          ? element.orderHistory?.status != 10 &&
                              element.orderHistory?.status != 19
                          : element.status != 10 && element.status != 19,
                )
                .toList();
        update();
        activeloader = false;
        update();
      } else {
        activeloader = false;
        update();
      }
    } else {
      activeloader = false;
      update();
    }
  }

  void getOrderHistoryList({required int categoryID}) async {
    historyloader = true;
    update();
    if (box.read('isLogedIn') != null && box.read('isLogedIn') != false) {
      var myOrderData = await OrderRepo.getOrderHistoryList(
        categoryID: categoryID,
      );
      if (myOrderData != null) {
        orderHistoryListData = myOrderData.data ?? [];

        previousOrderList =
            orderHistoryListData
                .where(
                  (element) =>
                      element.orderHistory != null
                          ? element.orderHistory?.status == 10 ||
                              element.orderHistory?.status == 19
                          : element.status == 10 || element.status == 19,
                )
                .toList();
        update();
        historyloader = false;
        update();
      } else {
        historyloader = false;
        update();
      }
    } else {
      historyloader = false;
      update();
    }
  }

  Future<OrderDetailsModel?> getOrderDetails({required int id}) async {
    orderDetailsLoader = true;
    update();
    try {
      await server.getRequest(endPoint: '${APIList.orderDetails!}$id').then((
        response,
      ) {
        if (response != null && response.statusCode == 200) {
          final jsonResponse = json.decode(response.body);

          orderDetailsModel = OrderDetailsModel.fromJson(jsonResponse);
          orderDetailsData = orderDetailsModel.data!;
          update();
          orderDetailsLoader = false;
          update();
          Get.to(() => OrderDetailsView());
          return orderDetailsModel;
        } else {
          orderDetailsLoader = false;
          update();
        }
      });
      return orderDetailsModel;
    } catch (e) {
      orderDetailsLoader = false;
      update();
    }
  }

  confirmOrderDelivery({required int id}) async {
    Get.back();
    orderConfirmLoader = true;
    update();
    Map body = {'status': 10};
    String jsonBody = json.encode(body);
    try {
      await server
          .postRequestWithToken(
            endPoint: APIList.changeOrderStatus! + id.toString(),
            body: jsonBody,
          )
          .then((response) {
            if (response != null && response.statusCode == 200) {
              orderDetailsLoader = false;
              update();
              getOrderList(categoryID: id);
              update();
              Get.offAll(() => const ConfirmDeliveryView());
            } else {
              orderDetailsLoader = false;
              update();
            }
          });
    } catch (e) {
      orderDetailsLoader = false;
      update();
    }
    orderConfirmLoader = false;
    update();
  }

  Future<CountModel?> getOrderCount() async {
    orderCountLoader = true;
    update();
    try {
      await server.getRequest(endPoint: APIList.orderCount!).then((response) {
        if (response != null && response.statusCode == 200) {
          final jsonResponse = json.decode(response.body);
          countModel = CountModel.fromJson(jsonResponse);
          countData = countModel.data!;
          orderCountLoader = false;
          update();
          return countModel;
        } else {
          orderCountLoader = false;
          update();
        }
      });
      return countModel;
    } catch (e) {
      orderCountLoader = false;
      update();
    }
  }
}

import 'dart:convert';

import '/backend/utils/custom_loading_api.dart';
import '/controller/bottom_nav_bar/services_controller.dart';
import '/widgets/no_data_found/no_data_found_widget.dart';
import '../../../../backend/local_storage/local_storage.dart';
import '../../../../model/service_checkout_item_add_model.dart';
import '../../../../routes/routes.dart';
import '../../../../utils/basic_screen_imports.dart';
import '../../../../utils/service_item_storage.dart';
import '../../../../widgets/cart/cart_item_widget.dart';

class CartScreenMobile extends StatelessWidget {
  CartScreenMobile({super.key});

  final serviceController = Get.find<ServicesController>();

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: PrimaryAppBar(
        Strings.cart,
        onTap: () {
          Get.close(1);
        },
      ),
      body: Obx(() => serviceController.isServiceLoading
          ? const CustomLoadingAPI()
          : _bodyWidget(context)),
    );
  }

  SingleChildScrollView _bodyWidget(BuildContext context) {
    final jsonListNew = ServiceStorage.storage.read('service_info_list_key');
    List<ServiceCheckoutItemAddModel> decodedList = [];
    if (jsonListNew != null) {
      decodedList = (jsonDecode(jsonListNew) as List)
          .map((item) => ServiceCheckoutItemAddModel.fromJson(item))
          .toList();
    }

    var data = decodedList;

    return SingleChildScrollView(
      child: Column(
        children: [
          data.isEmpty
              ? SizedBox(
                  height: MediaQuery.sizeOf(context).height * 0.7,
                  child: const NoDataFoundWidget(),
                )
              : ListView.builder(
                  padding: EdgeInsets.symmetric(
                      horizontal: Dimensions.widthSize * 2),
                  itemCount: data.length,
                  physics: const BouncingScrollPhysics(),
                  shrinkWrap: true,
                  itemBuilder: (context, index) {
                    return Obx(() {
                      var data2 =
                          serviceController.serviceModel.data.categories;

                      var serviceList = [].obs;
                      for (int i = 0; i < data2.length; i++) {
                        for (int j = 0; j < data.length; j++) {
                          if (data[j].options.cat_id == data2[i].id) {
                            serviceList.add(data2[i].name);
                          }
                        }
                      }

                      if (serviceController.totalAmount.value == 0) {
                        serviceController.vendorId = 1000;
                      }
                      int keyIndex = serviceController.serviceItemMap
                          .indexWhere(
                              (map) => map.keys.first == data[index].id);
                      return CartItemWidget(
                        isShowingButton: true,
                        onTapPlus: () {
                          if (keyIndex != -1) {
                            serviceController.serviceItemMap[keyIndex]
                                    [data[index].id] =
                                (serviceController.serviceItemMap[keyIndex]
                                            [data[index].id] ??
                                        0.obs) +
                                    1;
                          }
                          serviceController.totalAmount.value++;
                          serviceController.checkoutList();
                          serviceController.totalMoney.value =
                              serviceController.totalMoney.value +
                                  double.parse(data[index].price);
                        },
                        onTapMinus: () {
                          if (serviceController
                                  .serviceItemMap[keyIndex][data[index].id]
                                  .value >
                              0) {
                            if (keyIndex != -1) {
                              serviceController.serviceItemMap[keyIndex]
                                      [data[index].id] =
                                  (serviceController.serviceItemMap[keyIndex]
                                              [data[index].id] ??
                                          0.obs) -
                                      1;
                            }
                            serviceController.totalAmount.value--;
                            serviceController.checkoutList();
                            serviceController.totalMoney.value =
                                serviceController.totalMoney.value -
                                    double.parse(data[index].price);
                            debugPrint("working");
                          }
                        },
                        number: serviceController
                            .serviceItemMap[keyIndex][data[index].id].value,
                        service: data[index].name,
                        serviceTitle: serviceList[index],
                        price:
                            "${data[index].price} ${Get.find<ServicesController>().serviceModel.data.currencyCode}",
                      );
                    });
                  }),
          verticalSpace(Dimensions.heightSize * 3.33),
          _buttonWidget(context)
        ],
      ),
    );
  }

  Visibility _buttonWidget(BuildContext context) {
    final jsonListNew = ServiceStorage.storage.read('service_info_list_key');
    List<ServiceCheckoutItemAddModel> decodedList = [];
    if (jsonListNew != null) {
      decodedList = (jsonDecode(jsonListNew) as List)
          .map((item) => ServiceCheckoutItemAddModel.fromJson(item))
          .toList();
    }

    var data = decodedList;
    return Visibility(
      visible: data.isNotEmpty && serviceController.totalAmount.value != 0,
      child: PrimaryButton(
        title: Strings.checkout,
        onPressed: () {
          serviceController.checkoutList();
          serviceController.vendorId = data.first.options.vendor_id;

          if (LocalStorage.isServiceScheduleScreenFromPreview()) {
            Get.toNamed(Routes.previewScreen)?.then(
              (value) => LocalStorage.isServiceScheduleFromPreviewSuccess(
                isFromPreview: false,
              ),
            );
          } else {
            LocalStorage.isServiceScheduleFromPreviewSuccess(
              isFromPreview: false,
            ).then((value) => Get.toNamed(Routes.serviceDeliveryScreen));
          }

          LocalStorage.isFromCartSuccess(id: true);
        },
        borderColor: Theme.of(context).primaryColor,
        buttonColor: Theme.of(context).primaryColor,
      ).paddingSymmetric(
          horizontal: Dimensions.widthSize * 2,
          vertical: Dimensions.heightSize),
    );
  }
}

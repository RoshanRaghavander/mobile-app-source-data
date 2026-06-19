import '/controller/bottom_nav_bar/home_controller.dart';

import '../../../../backend/utils/custom_snackbar.dart';
import '../../../../language/language_controller.dart';
import '../../../../routes/routes.dart';
import '/backend/utils/custom_loading_api.dart';
import 'package:intl/intl.dart';

import '../../../../../utils/basic_screen_imports.dart';
import '../../../../../widgets/preview/order_summary_widget.dart';
import '../../../../backend/local_storage/local_storage.dart';
import '../../../../controller/bottom_nav_bar/delivery/delivery_delivery_address_controller.dart';
import '../../../../widgets/drop_down/custom_drop_down_button.dart';
import '../../../../widgets/pick_up/product_details_widget.dart';
import '/controller/bottom_nav_bar/delivery/delivery_controller.dart';
import '/widgets/schdule/schedule_widget.dart';

class DeliveryPreviewScreenMobile extends StatelessWidget {
  DeliveryPreviewScreenMobile({super.key});

  final controller = Get.put(DeliveryController());
  final deliveryAddressController =
      Get.put(DeliveryDeliveryAddressController());

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: PrimaryAppBar(
        Strings.preview,
        onTap: () {
          Get.close(1);
        },
      ),
      body: _bodyWidget(context),
    );
  }

  Padding _bodyWidget(BuildContext context) {
    return Padding(
      padding: EdgeInsets.symmetric(horizontal: Dimensions.widthSize * 1.7),
      child: SingleChildScrollView(
        physics: const BouncingScrollPhysics(),
        child: Column(
          children: [
            ScheduleWidget(
              isShowingButton: true,
              onTap: () {
                Get.toNamed(Routes.deliveryScheduleScreen);
              },
              text1: Strings.schedule,
              text2:
                  "${Get.find<LanguageController>().getTranslation(Strings.expertWillArrive)} ${LocalStorage.getDeliveryPreviewTime().split("-").last}",
              text3: LocalStorage.getDeliveryPreviewTime(),
              text4: DateFormat("dd MMMM yyyy").format(DateFormat("dd-MM-yyyy")
                  .parse(LocalStorage.getDeliveryPreviewDate())),
            ),
            ScheduleWidget(
              isShowingButton: true,
              onTap: () {
                Get.toNamed(Routes.deliveryDeliveryAddressScreen);
              },
              text1: Strings.address,
              text2:
                  "${Get.find<LanguageController>().getTranslation(Strings.expertWillArrive)} ${LocalStorage.getDeliveryPreviewTime().split("-").last}",
              text3: deliveryAddressController.selectAddress.value,
              text4:
                  "${deliveryAddressController.fullAddressController.text}  ${deliveryAddressController.shortAddressController.text}",
            ),
            _productDetailsListWidget(context),
            _orderSummaryWidget(context),
            verticalSpace(Dimensions.heightSize),
            _paymentTypeWidget(context),
            _paymentWidget(context),
            verticalSpace(Dimensions.heightSize),
            verticalSpace(Dimensions.heightSize * 3.33),
            _buttonWidget(context),
            verticalSpace(Dimensions.heightSize * 1.33)
          ],
        ),
      ),
    );
  }

  Obx _buttonWidget(BuildContext context) {
    return Obx(() => controller.isCheckoutLoading
        ? const CustomLoadingAPI()
        : PrimaryButton(
            title: Strings.confirm,
            onPressed: () {
              if (controller.paymentType.contains("Search")) {
                CustomSnackBar.error(Strings.pleaseSelectAPaymentType);
              } else {
                if (controller.paymentType.contains("Online")) {
                  if (controller.paymentMethodTypeAlias.contains("paypal")) {
                    controller.deliveryCheckoutPaypalProcess("en");
                  } else if (controller.paymentMethodTypeAlias
                      .contains("authorize")) {
                    controller.deliveryCheckoutAuthorizeProcess();
                  }
                  else if (controller.paymentMethodTypeAlias
                      .contains("wallet")) {
                    controller.deliveryCheckoutCashOnProcess("en");
                  } else {
                    controller.deliveryCheckoutProcess("en");
                  }
                } else {
                  controller.deliveryCheckoutCashOnProcess("en");
                }
              }
            },
            borderColor: Theme.of(context).primaryColor,
            buttonColor: Theme.of(context).primaryColor));
  }

  CustomDropDownButton _paymentTypeWidget(BuildContext context) {
    return CustomDropDownButton(
      itemsList: controller.paymentTypeList,
      selectMethod: controller.paymentType,
      onChanged: (p0) {
        controller.paymentType.value = p0!;
        for (int i = 0; i < controller.paymentTypeList.length; i++) {
          if (controller.paymentTypeList[i]
              .contains(controller.paymentType.value)) {
            controller.paymentTypeAlias.value =
                controller.paymentTypeAliasList[i];
          }
        }
      },
      label: Strings.paymentMethod,
      maxHeight: MediaQuery.sizeOf(context).height * 0.33,
    );
  }

  Obx _paymentWidget(BuildContext context) {
    return Obx(() => controller.paymentType.contains("Online")
        ? CustomDropDownButton(
            itemsList: controller.paymentMethodList,
            selectMethod: controller.paymentMethodType,
            onChanged: (p0) {
              controller.paymentMethodType.value = p0!;
              for (int i = 0; i < controller.paymentMethodList.length; i++) {
                if (controller.paymentMethodList[i]
                    .contains(controller.paymentMethodType.value)) {
                  controller.paymentMethodTypeAlias.value =
                      controller.paymentMethodAliasList[i];
                }
              }
            },
            label: '',
            maxHeight: MediaQuery.sizeOf(context).height * 0.33,
          )
        : Container());
  }

  ListView _productDetailsListWidget(BuildContext context) {
    var data = controller.insertDeliveryModel.data.orderInfo.order;
    return ListView.builder(
        itemCount: data.length,
        physics: const NeverScrollableScrollPhysics(),
        shrinkWrap: true,
        itemBuilder: (context, index) {
          return ProductDetailsWidget(
            text1: Strings.productsDetails,
            text2: data[index].name,
            text3: data[index].quantity,
            text4: data[index].size,
          );
        });
  }

  OrderSummaryWidget _orderSummaryWidget(BuildContext context) {
    var data = controller.insertDeliveryModel.data.orderInfo.order;
    var currency = Get.find<HomeController>().homeModel.data.currencyCode;
    var number = 0.0;
    double price = 0.0;
    for (int i = 0; i < controller.priceController.length; i++) {
      price = price + double.parse(controller.priceController[i].text);
    }
    double fees =
        double.parse(controller.deliveryPreviewModel.data.fixedCharge.toString()) +
            (double.parse(controller.deliveryPreviewModel.data.percentCharge.toString()) /
                100.00 *
                price);
    for (int i = 0; i < data.length; i++) {
      number = number + double.parse(data[i].price.toString());
    }
    return OrderSummaryWidget(
      text1: Strings.orderSummary,
      text4: "${number.toStringAsFixed(2)} $currency",
      text3: '${fees.toStringAsFixed(2)} $currency',
      text2: "${price.toStringAsFixed(2)} $currency",
      heading1: Strings.possiblePrice,
      heading2: Strings.deliveryCharges,
      heading3: Strings.feesAndCharge,
      text5: "${(number + fees + price).toStringAsFixed(2)} $currency",
    );
  }
}

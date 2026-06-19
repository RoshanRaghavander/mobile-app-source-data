import '/controller/bottom_nav_bar/home_controller.dart';

import '/language/language_controller.dart';

import '../../../../backend/utils/custom_snackbar.dart';
import '../../../../routes/routes.dart';
import '/backend/utils/custom_loading_api.dart';
import '/backend/local_storage/local_storage.dart';
import 'package:intl/intl.dart';
import '../../../../controller/bottom_nav_bar/pick_up/delivery_address/delivery_address_controller.dart';
import '/controller/bottom_nav_bar/pick_up/pickup_controller.dart';
import '../../../../../utils/basic_screen_imports.dart';
import '../../../../../widgets/inputs/primary_text_input_area_widget.dart';
import '../../../../../widgets/preview/order_summary_widget.dart';
import '../../../../widgets/drop_down/custom_drop_down_button.dart';
import '../../../../widgets/pick_up/product_details_widget.dart';
import '/widgets/schdule/schedule_widget.dart';

class PickupPreviewScreenMobile extends StatelessWidget {
  PickupPreviewScreenMobile({super.key});

  final controller = Get.put(PickupController());
  final deliveryAddressController = Get.put(PickUpDeliveryAddressController());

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
                Get.toNamed(Routes.pickUpScheduleScreen);
              },
              text1: Strings.schedule,
              text2:
                  "${Get.find<LanguageController>().getTranslation(Strings.expertWillArrive)} ${LocalStorage.getPickupPreviewTime().split('-').last}",
              text3: LocalStorage.getPickupPreviewTime(),
              text4: DateFormat("dd MMMM yyyy").format(DateFormat("dd-MM-yyyy")
                  .parse(LocalStorage.getPickupPreviewDate())),
            ),
            ScheduleWidget(
              isShowingButton: true,
              onTap: () {
                LocalStorage.isPickupPreviewScreenSuccess(isPick: true);
                Get.toNamed(Routes.pickupDeliveryAddressScreen);
              },
              text1: Strings.pickupAddress,
              text2:
                  "${Get.find<LanguageController>().getTranslation(Strings.expertWillArrive)} ${LocalStorage.getPickupPreviewTime().split('-').last}",
              text3: deliveryAddressController.selectAddress.value,
              text4:
                  "${deliveryAddressController.shortAddressController.text}, ${deliveryAddressController.fullAddressController.text}",
            ),
            _productDetailsWidget(context),
            _orderSummaryWidget(context),
            verticalSpace(Dimensions.heightSize),
            _paymentTypeWidget(context),
            _paymentWidget(context),
            verticalSpace(Dimensions.heightSize),
            _inputField(context),
            verticalSpace(Dimensions.heightSize * 3.33),
            _buttonWidget(context),
            verticalSpace(Dimensions.heightSize * 1.33)
          ],
        ),
      ),
    );
  }

  Obx _buttonWidget(BuildContext context) {
    return Obx(
      () => controller.isLoading
          ? const CustomLoadingAPI()
          : PrimaryButton(
              title: Strings.confirm,
              onPressed: () {
                if (controller.paymentType.contains("Search")) {
                  CustomSnackBar.error(Strings.pleaseSelectAPaymentType);
                } else {
                  if (controller.paymentType.contains("Online")) {
                    if (controller.paymentMethodTypeAlias.contains("paypal")) {
                      controller.pickUpCheckoutPaypalProcess();
                    }else if(controller.paymentMethodTypeAlias.contains("authorize")){
                      controller.pickUpCheckoutAuthorizeProcess();
                    }
                    
                     else if (controller.paymentMethodTypeAlias
                        .contains("wallet")) {
                      controller.pickUpCheckoutCashOnProcess();
                    } else {
                      controller.pickUpCheckoutProcess();
                    }
                  } else {
                    controller.pickUpCheckoutCashOnProcess();
                  }
                }
              },
              borderColor: Theme.of(context).primaryColor,
              buttonColor: Theme.of(context).primaryColor,
            ),
    );
  }

  Obx _inputField(BuildContext context) {
    return Obx(
      () => controller.isCheck.value
          ? Row(
              children: [
                Expanded(
                  flex: 4,
                  child: PrimaryTextAreaInputWidget(
                    controller: controller.couponCodeController,
                    hintText: Strings.enterCouponCode,
                    color: CustomColor.primaryInputTextFieldColor,
                    borderColor: Colors.transparent,
                    height: Dimensions.heightSize * 4.333,
                  ),
                ),
                horizontalSpace(Dimensions.widthSize),
                Expanded(
                  flex: 1,
                  child: Container(
                    height: Dimensions.heightSize * 4.333,
                    decoration: BoxDecoration(
                        borderRadius: BorderRadius.all(
                          Radius.circular(Dimensions.radius * 0.5),
                        ),
                        color: Theme.of(context).primaryColor),
                    child: const Icon(
                      Icons.add,
                      color: CustomColor.whiteColor,
                    ),
                  ),
                ),
              ],
            ).paddingOnly(top: Dimensions.heightSize)
          : Container(),
    );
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

  ListView _productDetailsWidget(BuildContext context) {
    var data = controller.pickupModelModel.data.orderInfo;
    return ListView.builder(
      shrinkWrap: true,
      physics: const NeverScrollableScrollPhysics(),
      itemCount: data.order.length,
      itemBuilder: (context, index) => ProductDetailsWidget(
        text1: Strings.productsDetails,
        text2: data.order[index].name,
        text3: data.order[index].quantity,
        text4: data.order[index].kg,
      ),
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

  OrderSummaryWidget _orderSummaryWidget(BuildContext context) {
    return OrderSummaryWidget(
      text1: Strings.orderSummary,
      text2:
          "${double.parse(controller.pickupPreviewModel.data.fixedCharge.toString()).toStringAsFixed(2)} ${Get.find<HomeController>().homeModel.data.currencyCode}",
      text3: '',
      text4: '',
      heading1: Strings.deliveryCharges,
      heading2: '',
      heading3: '',
      text5:
          "${double.parse(controller.pickupPreviewModel.data.fixedCharge.toString()).toStringAsFixed(2)} ${Get.find<HomeController>().homeModel.data.currencyCode}",
    );
  }
}

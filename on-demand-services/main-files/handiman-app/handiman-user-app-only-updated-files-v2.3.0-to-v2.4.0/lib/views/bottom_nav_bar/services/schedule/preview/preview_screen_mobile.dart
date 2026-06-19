import 'package:intl/intl.dart';

import '/backend/local_storage/local_storage.dart';
import '/backend/utils/custom_loading_api.dart';
import '/backend/utils/custom_snackbar.dart';
import '/controller/bottom_nav_bar/service/service_delivery_address_controller.dart';
import '/controller/bottom_nav_bar/services_controller.dart';
import '/language/language_controller.dart';
import '/widgets/schdule/schedule_widget.dart';
import '/widgets/text_labels/title_heading5_widget.dart';
import '../../../../../routes/routes.dart';
import '../../../../../utils/basic_screen_imports.dart';
import '../../../../../widgets/drop_down/custom_drop_down_button.dart';
import '../../../../../widgets/inputs/primary_text_input_area_widget.dart';
import '../../../../../widgets/preview/order_summary_widget.dart';
import '../../../../../widgets/preview/service_item_preview_widget.dart';

class PreviewScreenMobile extends StatelessWidget {
  PreviewScreenMobile({super.key});

  final controller = Get.find<ServicesController>();
  final addressController = Get.put(ServiceDeliveryAddressController());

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
                Get.toNamed(Routes.scheduleScreen);
              },
              text1: Strings.schedule,
              text2:
                  "${Get.find<LanguageController>().getTranslation(Strings.expertWillArrive)} ${LocalStorage.getServicePreviewTime().split("-").last}",
              text3: LocalStorage.getServicePreviewTime(),
              text4: DateFormat("dd MMMM yyyy").format(DateFormat("dd-MM-yyyy")
                  .parse(LocalStorage.getServicePreviewDate())),
            ),
            ScheduleWidget(
              isShowingButton: true,
              onTap: () {
                LocalStorage.isServiceScheduleFromPreviewSuccess(
                    isFromPreview: true);
                Get.toNamed(Routes.serviceDeliveryScreen);
              },
              text1: Strings.deliveryAddress,
              text2:
                  "${Get.find<LanguageController>().getTranslation(Strings.expertWillArrive)} ${LocalStorage.getServicePreviewTime().split("-").last}",
              text3: Get.find<ServiceDeliveryAddressController>()
                  .selectAddress
                  .value,
              text4: "",
            ),
            _serviceItemPreviewListWidget(context),
            _orderSummaryWidget(context),
            _voucherCheckboxWidget(context),
            _inputField(context),
            verticalSpace(Dimensions.heightSize),
            _paymentTypeWidget(context),
            _paymentWidget(context),
            verticalSpace(Dimensions.heightSize * 3.33),
            _buttonWidget(context),
            verticalSpace(Dimensions.heightSize * 1.33)
          ],
        ),
      ),
    );
  }

  Row _voucherCheckboxWidget(BuildContext context) {
    return Row(
      children: [
        Obx(
          () => SizedBox(
            height: 24.h,
            width: 24.w,
            child: Transform.scale(
              scale: 0.85,
              child: Checkbox(
                value: controller.isCheck.value,
                onChanged: (value) {
                  controller.isCheck.value = value!;
                },
                activeColor: Theme.of(context).primaryColor,
                checkColor: controller.isCheck.value
                    ? Theme.of(context).colorScheme.surface
                    : null,
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(Dimensions.radius * 0.5),
                ),
                side: BorderSide(
                  color: Get.isDarkMode
                      ? CustomColor.primaryDarkTextColor.withValues(alpha:0.50)
                      : CustomColor.primaryLightTextColor.withValues(alpha:0.50),
                ),
              ),
            ),
          ),
        ),
        const TitleHeading5Widget(
          text: Strings.doYouHaveVoucher,
          fontWeight: FontWeight.w500,
          color: CustomColor.secondaryLightTextColor,
        )
      ],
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
                    controller.serviceCheckoutPaypalProcess();
                  } else if(controller.paymentMethodTypeAlias.contains("authorize")){
                    controller.serviceAuthorizeCheckoutProcess();
                  }
                  else if (controller.paymentMethodTypeAlias
                      .contains("wallet")) {
                    debugPrint("sss");
                    controller.serviceCheckoutCashOnProcess();
                  } else {
                    debugPrint("this payment method works");
                    controller.serviceCheckoutProcess();
                  }
                } else {
                  controller.serviceCheckoutCashOnProcess();
                }
              }
            },
            borderColor: Theme.of(context).primaryColor,
            buttonColor: Theme.of(context).primaryColor));
  }

  Obx _inputField(BuildContext context) {
    return Obx(() => Visibility(
          child: controller.isCheck.value
              ? Row(
                  children: [
                    Expanded(
                      flex: 5,
                      child: PrimaryTextAreaInputWidget(
                        controller: controller.couponCodeController,
                        hintText: Strings.enterCouponCode,
                        color: CustomColor.primaryInputTextFieldColor,
                        borderColor: Colors.transparent,
                        height: Dimensions.heightSize * 4.333,
                      ),
                    ),
                    horizontalSpace(Dimensions.widthSize),
                    Obx(() => controller.isCouponLoading
                        ? const CustomLoadingAPI()
                        : Expanded(
                            flex: 1,
                            child: GestureDetector(
                              onTap: () {
                                controller.serviceCouponProcess();
                              },
                              child: Container(
                                height: Dimensions.heightSize * 4,
                                decoration: BoxDecoration(
                                  borderRadius: BorderRadius.all(
                                    Radius.circular(Dimensions.radius * 0.5),
                                  ),
                                  color: Theme.of(context).primaryColor,
                                ),
                                child: const Icon(
                                  Icons.add,
                                  color: CustomColor.whiteColor,
                                ),
                              ).paddingOnly(bottom: 7.h),
                            ),
                          )),
                  ],
                ).paddingOnly(top: Dimensions.heightSize)
              : Container(),
        ));
  }

  ListView _serviceItemPreviewListWidget(BuildContext context) {
    var data = controller.serviceInfoList;
    var data2 = controller.serviceModel.data.categories;
    var currencyCode = controller
        .servicePreviewModel.data.gateways.first.currencies.first.currencyCode;
    return ListView.builder(
      shrinkWrap: true,
      physics: const NeverScrollableScrollPhysics(),
      itemCount: data.length,
      itemBuilder: (context, index) {
        RxString catName = ''.obs;
        for (int i = 0; i < data2.length; i++) {
          if (data2[i].id == data[index].options.cat_id) {
            catName.value = data2[i].name;
          }
        }
        return ServiceItemPreviewWidget(
          onTap: () {
            Get.toNamed(Routes.bottomNavBarScreen);
            LocalStorage.isServiceScheduleFromPreviewSuccess(
                isFromPreview: true);
          },
          text1: data[index].name,
          text2: catName.value,
          text3:
              '${data[index].qty} ${Get.find<LanguageController>().getTranslation(Strings.service)}',
          text4: "${data[index].price} $currencyCode",
        );
      },
    );
  }

  Obx _orderSummaryWidget(BuildContext context) {
    var currencyCode = controller
        .servicePreviewModel.data.gateways.first.currencies.first.currencyCode;
    // var data = LocalStorage.isFromCart()
    //     ? controller.serviceCartList
    //     : controller.serviceInfoList;
    var data = controller.serviceInfoList;
    var totalPrice = 0.0;
    var mainAmount = 0.0;
    for (int i = 0; i < data.length; i++) {
      totalPrice = totalPrice + double.parse(data[i].subtotal);
      mainAmount = mainAmount +
          (double.parse(data[i].options.main_amount.toString()) *
              double.parse(data[i].qty.toString()));
    }
    return Obx(
      () => controller.isCouponLoading
          ? OrderSummaryWidget(
              text1: Strings.orderSummary,
              text2: "${mainAmount.toStringAsFixed(2)} $currencyCode",
              text3:
                  '${(totalPrice - mainAmount - double.parse(controller.couponAmount.value)).toStringAsFixed(2)} $currencyCode',
              text4:
                  '${double.parse(controller.couponAmount.value).toStringAsFixed(2)} $currencyCode',
              heading1: Strings.totalItemPrice,
              heading2: Strings.feesAndCharge,
              heading3: Strings.discount,
              text5: "${totalPrice.toStringAsFixed(2)} $currencyCode",
            )
          : OrderSummaryWidget(
              text1: Strings.orderSummary,
              text2: "${mainAmount.toStringAsFixed(2)} $currencyCode",
              text3:
                  '${(totalPrice - mainAmount).toStringAsFixed(2)} $currencyCode',
              text4:
                  '${double.parse(controller.couponAmount.value).toStringAsFixed(2)} $currencyCode',
              heading1: Strings.totalItemPrice,
              heading2: Strings.feesAndCharge,
              heading3: Strings.discount,
              text5:
                  "${(totalPrice - double.parse(controller.couponAmount.value)).toStringAsFixed(2)} $currencyCode",
            ),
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
}

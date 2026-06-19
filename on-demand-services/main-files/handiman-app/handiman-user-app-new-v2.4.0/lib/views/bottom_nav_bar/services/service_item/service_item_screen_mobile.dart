import 'dart:convert';
import 'dart:ui';

import 'package:cached_network_image/cached_network_image.dart';
import 'package:flutter/foundation.dart';
import 'package:flutter_html/flutter_html.dart';
import 'package:shimmer/shimmer.dart';

import '../../../../controller/basic_settings/basic_settings_controller.dart';
import '/controller/bottom_nav_bar/services_controller.dart';
import '/language/language_controller.dart';
import '/widgets/no_data_found/no_data_found_widget.dart';
import '/widgets/text_labels/title_heading5_widget.dart';
import '../../../../backend/local_storage/local_storage.dart';
import '../../../../backend/utils/custom_loading_api.dart';
import '../../../../backend/utils/custom_snackbar.dart';
import '../../../../routes/routes.dart';
import '../../../../utils/basic_screen_imports.dart';
import '../../../../widgets/common/custom_container.dart';
import '../../../../widgets/services/review_widget.dart';
import '../../login_required_dialog.dart';

//ignore: must_be_immutable
class ServiceItemScreenMobile extends StatelessWidget {
  ServiceItemScreenMobile({super.key});

  final controller = Get.find<ServicesController>();
  RxBool isAddToCart = false.obs;

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: PrimaryAppBar(
        controller.serviceDetailsModel.data.serviceDetails.serviceName,
        onTap: () {
          Get.close(1);
        },
      ),
      body: _bodyWidget(context),
    );
  }

  Padding _bodyWidget(BuildContext context) {
    if (controller.totalAmount.value == 0) {
      controller.vendorId = 1000;
    }
    return Padding(
      padding: EdgeInsets.symmetric(horizontal: Dimensions.widthSize * 2),
      child: SingleChildScrollView(
        child: Column(
          crossAxisAlignment: crossStart,
          children: [
            _imageWidget(context),
            verticalSpace(Dimensions.heightSize * 1.33),
            _titleWidget(context),
            verticalSpace(Dimensions.heightSize * 1.33),
            Html(
              data: """
              ${controller.serviceDetailsModel.data.serviceDetails.details}
              """,
              shrinkWrap: true,
              style: {
                "p.fancy": Style(
                  textAlign: TextAlign.center,
                  backgroundColor: Colors.green,
                  color: Colors.blue,
                  margin:
                      Margins(left: Margin(50, Unit.px), right: Margin.auto()),
                  width: Width(300, Unit.px),
                  fontWeight: FontWeight.w900,
                ),
              },
            ),
            _reviewWidget(context),
            verticalSpace(Dimensions.heightSize),
            _buttonsWidget(context),
          ],
        ),
      ),
    );
  }

  CachedNetworkImage _imageWidget(BuildContext context) {
    var imagePath =
        "${Get.find<BasicSettingsController>().baseUrl.value}${controller.serviceDetailsModel.data.serviceImagePath}/${controller.serviceDetailsModel.data.serviceDetails.image}";
    return CachedNetworkImage(
      imageUrl: imagePath,
      width: MediaQuery.of(context).size.width,
      height: MediaQuery.sizeOf(context).height * 0.25,
      fit: BoxFit.cover,
      imageBuilder: (context, imageProvider) {
        return Container(
          height: 110.h,
          width: MediaQuery.sizeOf(context).width * 0.48,
          decoration: BoxDecoration(
            borderRadius: BorderRadius.all(
              Radius.circular(
                Dimensions.radius,
              ),
            ),
            image: DecorationImage(
              image: imageProvider,
              fit: BoxFit.cover,
            ),
          ),
        );
      },
      placeholder: (context, url) {
        return Shimmer.fromColors(
          baseColor: CustomColor.primaryLightColor,
          highlightColor: CustomColor.primaryLightColor.withValues(alpha:0.3),
          child: Container(
            height: 110.h,
            width: MediaQuery.sizeOf(context).width * 0.48,
            decoration: BoxDecoration(
              color: CustomColor.primaryLightColor,
              borderRadius: BorderRadius.all(
                Radius.circular(
                  Dimensions.radius,
                ),
              ),
            ),
          ),
        );
      },
    );
  }

  Column _titleWidget(BuildContext context) {
    var data = controller.serviceDetailsModel.data;
    return Column(
      crossAxisAlignment: crossStart,
      children: [
        Row(
          mainAxisAlignment: mainSpaceBet,
          children: [
            SizedBox(
                width: MediaQuery.sizeOf(context).width * 0.6,
                child: TitleHeading3Widget(
                  text: data.serviceDetails.serviceName,
                  maxLines: 2,
                  textOverflow: TextOverflow.ellipsis,
                )),
            Row(
              children: [
                TitleHeading3Widget(
                  text: "${data.serviceDetails.price} ${data.currencyCode}",
                  color: CustomColor.primaryLightColor,
                ),
              ],
            )
          ],
        ),
        Row(
          mainAxisAlignment: mainSpaceBet,
          children: const [
            TitleHeading5Widget(
              text: Strings.serviceName,
              color: CustomColor.secondaryLightTextColor,
            ),
            TitleHeading5Widget(
              text: Strings.serviceCharge,
              color: CustomColor.secondaryLightTextColor,
            ),
          ],
        ),
        TitleHeading5Widget(
            text:
                "${Get.find<LanguageController>().getTranslation(Strings.vendorName)}: ${data.serviceDetails.vendor.toString()}")
      ],
    );
  }

  Column _reviewWidget(BuildContext context) {
    var data = controller.serviceDetailsModel.data.reviews;
    var imagePath =
        "${Get.find<BasicSettingsController>().baseUrl.value}${controller.serviceDetailsModel.data.userImage}";
    return Column(
      crossAxisAlignment: crossStart,
      children: [
        Row(
          mainAxisAlignment: mainSpaceBet,
          children: [
            const TitleHeading3Widget(text: Strings.customerReview),
            GestureDetector(
              onTap: () {
                if (LocalStorage.isLoggedIn()) {
                  addReviewDialog(context);
                } else {
                  loginRequiredDialog(context);
                }
              },
              child: const TitleHeading3Widget(text: Strings.addReview),
            ),
          ],
        ),
        verticalSpace(Dimensions.heightSize * 1.33),
        SizedBox(
          height: MediaQuery.sizeOf(context).height * 0.15,
          child: data.isEmpty
              ? const NoDataFoundWidget()
              : ListView.builder(
                  scrollDirection: Axis.horizontal,
                  itemCount: data.length,
                  itemBuilder: (context, index) => ReviewWidget(
                    image: data[index].image == ""
                        ? "${Get.find<BasicSettingsController>().baseUrl.value}${controller.serviceDetailsModel.data.defaultImage}"
                        : '$imagePath/${data[index].image}',
                    review: data[index].comment,
                    name: data[index].name,
                  ),
                ),
        )
      ],
    );
  }

  Column _buttonsWidget(BuildContext context) {
    debugPrint("🔥🔥🔥 🌞🧃🍄🌱🍓 ${controller.selectIndex.value}");
    debugPrint(
        "🎐🫧🦋🧿💠🌀🎐🫧🦋🧿💠🌀 ${controller.keyIndexServiceItem.value}");

    return Column(
      children: [
        _addToCartButtonWidget(context),
        _checkoutButtonWidget(context),
        verticalSpace(Dimensions.heightSize),
        _addMoreServiceButtonWidget(context),
      ],
    );
  }

  Obx _checkoutButtonWidget(BuildContext context) {
    return Obx(() {
      return Visibility(
        visible: isAddToCart.isTrue,
        child: Column(
          children: [
            GestureDetector(
              onTap: () {
                LocalStorage.isFromCartSuccess(id: false);
                controller.checkoutList();
                List<Map<String, dynamic>> jsonList = controller.serviceInfoList
                    .map((item) => item.toJson())
                    .toList();
                String jsonString = jsonEncode(jsonList);
                if (kDebugMode) {
                  print("🎨🎨🎨🎨🎨🎨🎨 $jsonString");
                }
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
              },
              child: Container(
                height: Dimensions.heightSize * 4.333,
                padding:
                    EdgeInsets.symmetric(horizontal: Dimensions.widthSize * 2),
                decoration: BoxDecoration(
                  color: Theme.of(context).primaryColor,
                  borderRadius: BorderRadius.all(
                    Radius.circular(Dimensions.radius),
                  ),
                ),
                child: Row(
                  mainAxisAlignment: mainSpaceBet,
                  children: [
                    Container(
                      height: Dimensions.heightSize * 1.9,
                      padding: EdgeInsets.symmetric(
                          horizontal: Dimensions.widthSize * 0.5),
                      decoration: BoxDecoration(
                        border: Border.all(
                          color: CustomColor.whiteColor,
                        ),
                        borderRadius: BorderRadius.all(
                          Radius.circular(Dimensions.radius),
                        ),
                      ),
                      child: Center(
                        child: TitleHeading5Widget(
                          text:
                              "${controller.totalAmount.value} ${Get.find<LanguageController>().getTranslation(Strings.services)}",
                          color: CustomColor.whiteColor,
                          fontSize: Dimensions.headingTextSize6,
                          fontWeight: FontWeight.w600,
                        ),
                      ),
                    ),
                    const TitleHeading3Widget(
                      text: Strings.checkout,
                      color: CustomColor.whiteColor,
                    ),
                    TitleHeading5Widget(
                      text: controller.totalMoney.value.toStringAsFixed(2),
                      color: CustomColor.whiteColor,
                      fontSize: Dimensions.headingTextSize6,
                      fontWeight: FontWeight.w600,
                    ),
                  ],
                ),
              ),
            ),
          ],
        ),
      );
    });
  }

  Obx _addMoreServiceButtonWidget(BuildContext context) {
    return Obx(
      () => Visibility(
        visible: isAddToCart.isTrue,
        child: Column(
          children: [
            GestureDetector(
              onTap: () {
                Get.close(1);
              },
              child: Container(
                height: Dimensions.heightSize * 4.333,
                padding:
                    EdgeInsets.symmetric(horizontal: Dimensions.widthSize * 2),
                decoration: BoxDecoration(
                  color: CustomColor.whiteColor,
                  border: Border.all(color: CustomColor.primaryLightColor),
                  borderRadius: BorderRadius.all(
                    Radius.circular(Dimensions.radius),
                  ),
                ),
                child: const Center(
                  child: TitleHeading3Widget(
                    text: Strings.addMoreServices,
                    color: CustomColor.primaryLightColor,
                  ),
                ),
              ),
            ),
            verticalSpace(Dimensions.heightSize * 2)
          ],
        ),
      ),
    );
  }

  Obx _addToCartButtonWidget(BuildContext context) {
    var data = controller.serviceDetailsModel.data.serviceDetails;

    RxInt selectInt = 150.obs;
    return Obx(
      () => Visibility(
          visible: isAddToCart.isFalse,
          child: Column(
            children: [
              GestureDetector(
                onTap: () {
                  if (!LocalStorage.isLoggedIn()) {
                    loginRequiredDialog(context);
                  } else {
                    isAddToCart.value = true;
                    if (controller.vendorId == 1000) {
                      debugPrint("Step 1");
                      if (controller.keyIndexServiceItem.value != -1) {
                        debugPrint("Step 1.1");
                        controller.serviceItemMap[controller.keyIndexServiceItem
                            .value][data.id] = (controller.serviceItemMap[
                                        controller.keyIndexServiceItem.value]
                                    [data.id] ??
                                0.obs) +
                            1;
                      }

                      controller.vendorId = data.vendorId;
                      selectInt.value = controller.selectIndex.value;

                      controller.totalAmount.value++;
                      controller.totalMoney.value =
                          controller.totalMoney.value +
                              double.parse(data.price);
                    } else if (controller.vendorId == data.vendorId &&
                        controller.vendorId != 1000) {
                      debugPrint("Step 2");
                      if (controller.keyIndexServiceItem.value != -1) {
                        debugPrint("Step 2.1");
                        controller.serviceItemMap[controller.keyIndexServiceItem
                            .value][data.id] = (controller.serviceItemMap[
                                        controller.keyIndexServiceItem.value]
                                    [data.id] ??
                                0.obs) +
                            1;
                      }

                      controller.vendorId = data.vendorId;
                      selectInt.value = controller.selectIndex.value;
                      if (kDebugMode) {
                        print(controller.serviceItemMap);
                      }

                      controller.totalAmount.value++;
                      controller.totalMoney.value =
                          controller.totalMoney.value +
                              double.parse(data.price);
                    } else {
                      debugPrint("Step 3");
                      isAddToCart.value = false;
                      CustomSnackBar.error(
                        Strings.pleaseSelectFromSameVendor,
                      );
                    }
                    controller.checkoutList();
                  }
                },
                child: Container(
                  height: Dimensions.heightSize * 4.333,
                  padding: EdgeInsets.symmetric(
                      horizontal: Dimensions.widthSize * 2),
                  decoration: BoxDecoration(
                    color: CustomColor.primaryLightColor,
                    border: Border.all(color: CustomColor.primaryLightColor),
                    borderRadius: BorderRadius.all(
                      Radius.circular(Dimensions.radius),
                    ),
                  ),
                  child: const Center(
                    child: TitleHeading3Widget(
                      text: Strings.addToCart,
                      color: CustomColor.whiteColor,
                    ),
                  ),
                ),
              ),
            ],
          )),
    );
  }

  void addReviewDialog(BuildContext context) {
    showDialog(
      context: context,
      barrierDismissible: false,
      builder: (BuildContext context) {
        return BackdropFilter(
          filter: ImageFilter.blur(
            sigmaX: 5,
            sigmaY: 5,
          ),
          child: Dialog(
            backgroundColor: Theme.of(context).colorScheme.surface,
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(Dimensions.radius),
            ),
            child: Padding(
              padding: EdgeInsets.all(Dimensions.paddingSize),
              child: Column(
                crossAxisAlignment: crossStart,
                mainAxisSize: mainMin,
                children: [
                  const TitleHeading2Widget(
                    text: Strings.customerReview,
                    textAlign: TextAlign.start,
                  ),
                  Padding(
                    padding: EdgeInsets.symmetric(
                      horizontal: Dimensions.paddingSize * 0.5,
                      vertical: Dimensions.paddingSize,
                    ),
                    child: TextFormField(
                      style: CustomStyle.lightHeading4TextStyle,
                      controller: controller.reviewController,
                      textAlign: TextAlign.center,
                      decoration: InputDecoration(
                        enabledBorder: UnderlineInputBorder(
                          borderSide: BorderSide(
                              color: CustomColor.primaryLightTextColor
                                  .withValues(alpha:.30)), // Set the line color here
                        ),
                        hintText: Get.find<LanguageController>()
                            .getTranslation(Strings.writeHere),
                        hintStyle: TextStyle(
                          fontSize: Dimensions.headingTextSize3 * 0.8,
                          color: CustomColor.primaryLightTextColor
                              .withValues(alpha:.30),
                          fontWeight: FontWeight.w500,
                        ),
                      ),
                    ),
                  ),
                  verticalSpace(Dimensions.heightSize),
                  Row(
                    children: [
                      Expanded(
                        child: InkWell(
                          onTap: () {
                            Get.close(1);
                          },
                          child: CustomContainer(
                            height: Dimensions.buttonHeight * 0.7,
                            borderRadius: Dimensions.radius * 0.8,
                            color: Get.isDarkMode
                                ? CustomColor.primaryBGLightColor
                                    .withValues(alpha:0.15)
                                : CustomColor.primaryBGDarkColor
                                    .withValues(alpha:0.15),
                            child: const TitleHeading4Widget(
                              text: Strings.cancel,
                              fontWeight: FontWeight.w500,
                            ),
                          ),
                        ),
                      ),
                      horizontalSpace(Dimensions.widthSize),
                      Expanded(
                        child: InkWell(
                          onTap: () {
                            controller.reviewSubmitProcess();
                            Get.close(1);
                          },
                          child: Obx(
                            () => controller.isReviewLoading
                                ? const CustomLoadingAPI()
                                : CustomContainer(
                                    height: Dimensions.buttonHeight * 0.7,
                                    borderRadius: Dimensions.radius * 0.8,
                                    color: Theme.of(context).primaryColor,
                                    child: const TitleHeading4Widget(
                                      text: Strings.send,
                                      color: CustomColor.whiteColor,
                                      fontWeight: FontWeight.w500,
                                    ),
                                  ),
                          ),
                        ),
                      ),
                    ],
                  ).paddingAll(Dimensions.paddingSize * 0.5),
                ],
              ),
            ),
          ),
        );
      },
    );
  }
}

// ignore_for_file: sort_child_properties_last, must_be_immutable, unrelated_type_equality_checks, prefer_interpolation_to_compose_strings, use_build_context_synchronously

import 'package:cached_network_image/cached_network_image.dart';
import 'package:flutter/material.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:flutter_svg/svg.dart';
import 'package:get/get.dart';
import 'package:shimmer/shimmer.dart';
import 'package:url_launcher/url_launcher.dart';
import '../../../../util/constant.dart';
import '../../../../util/style.dart';
import '../../../../widgets/loader.dart';
import '../controllers/home_controller.dart';
import '../widget/confirm_delivery_popup.dart';
import '../widget/order_status_widget.dart';

class OrderDetailsView extends StatefulWidget {
  const OrderDetailsView({super.key});

  @override
  State<OrderDetailsView> createState() => _OrderDetailsViewState();
}

class _OrderDetailsViewState extends State<OrderDetailsView> {
  bool isOrderRejected = false;

  @override
  Widget build(BuildContext context) {
    return GetBuilder<HomeController>(
      builder:
          (homeController) => Stack(
            children: [
              Scaffold(
                backgroundColor: Colors.white,
                appBar: AppBar(
                  titleSpacing: -5,
                  title: Text(
                    'ORDER_DETAILS'.tr,
                    style: TextStyle(
                      fontFamily: "Rubik",
                      fontWeight: FontWeight.w700,
                      fontSize: 20.sp,
                      color: Colors.black,
                    ),
                  ),
                  centerTitle: false,
                  elevation: 0,
                  backgroundColor: Colors.white,
                  leading: IconButton(
                    icon: SvgPicture.asset(Images.back),
                    onPressed: () {
                      Get.back();
                    },
                  ),
                ),
                body: Stack(
                  children: [
                    RefreshIndicator(
                      color: AppColor.primaryColor,
                      onRefresh: () async {
                        homeController.getOrderDetails(
                          id: homeController.orderDetailsData.id!,
                        );
                      },
                      child: SingleChildScrollView(
                        physics: const BouncingScrollPhysics(),
                        scrollDirection: Axis.vertical,
                        child: Column(
                          children: [
                            Padding(
                              padding: EdgeInsets.all(16.r),
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  headerSection(),
                                  addressSection(),
                                  paymentInfo(),
                                  orderSummary(),
                                  SizedBox(height: 120.h),
                                ],
                              ),
                            ),
                          ],
                        ),
                      ),
                    ),
                    homeController.orderDetailsData.orderHistory != null
                        ? homeController
                                        .orderDetailsData
                                        .orderHistory
                                        ?.status ==
                                    10 ||
                                homeController
                                        .orderDetailsData
                                        .orderHistory
                                        ?.status ==
                                    13 ||
                                homeController
                                        .orderDetailsData
                                        .orderHistory
                                        ?.status ==
                                    16 ||
                                homeController
                                        .orderDetailsData
                                        .orderHistory
                                        ?.status ==
                                    19
                            ? const SizedBox.expand()
                            : Positioned(
                              bottom: 0.h,
                              child: Container(
                                decoration: BoxDecoration(
                                  borderRadius: BorderRadius.circular(16.r),
                                  color: Colors.white,
                                  boxShadow: [
                                    BoxShadow(
                                      color: AppColor.itembg.withValues(
                                        alpha: 1,
                                      ),
                                      offset: const Offset(6.0, 0.0),
                                      blurRadius: 10.0,
                                      spreadRadius: 3,
                                    ),
                                  ],
                                ),
                                child: SizedBox(
                                  width: Get.width,
                                  child: Padding(
                                    padding: EdgeInsets.symmetric(
                                      horizontal: 16.h,
                                      vertical: 10,
                                    ),
                                    child: Column(
                                      crossAxisAlignment:
                                          CrossAxisAlignment.center,
                                      mainAxisAlignment:
                                          MainAxisAlignment.center,
                                      children: [
                                        Padding(
                                          padding: EdgeInsets.only(top: 8.h),
                                          child: ElevatedButton(
                                            onPressed: () {
                                              confirmDeliveryPopUp(
                                                context: context,
                                                homeController: homeController,
                                                orderID:
                                                    homeController
                                                        .orderDetailsData
                                                        .id ??
                                                    0,
                                              ).show();
                                            },
                                            style: ElevatedButton.styleFrom(
                                              elevation: 0,
                                              backgroundColor: Colors.green,
                                              minimumSize: Size(
                                                Get.width,
                                                48.h,
                                              ),
                                              shape: RoundedRectangleBorder(
                                                borderRadius:
                                                    BorderRadius.circular(26.r),
                                              ),
                                            ),
                                            child: Text(
                                              "CONFIRM_DELIVERY".tr,
                                              style: fontMedium,
                                            ),
                                          ),
                                        ),
                                      ],
                                    ),
                                  ),
                                ),
                              ),
                            )
                        : homeController.orderDetailsData.status == 10 ||
                            homeController.orderDetailsData.status == 13 ||
                            homeController.orderDetailsData.status == 16 ||
                            homeController.orderDetailsData.status == 19
                        ? const SizedBox.expand()
                        : Positioned(
                          bottom: 0.h,
                          child: Container(
                            decoration: BoxDecoration(
                              borderRadius: BorderRadius.circular(16.r),
                              color: Colors.white,
                              boxShadow: [
                                BoxShadow(
                                  color: AppColor.itembg.withValues(alpha: 1),
                                  offset: const Offset(6.0, 0.0),
                                  blurRadius: 10.0,
                                  spreadRadius: 3,
                                ),
                              ],
                            ),
                            child: SizedBox(
                              width: Get.width,
                              child: Padding(
                                padding: EdgeInsets.symmetric(
                                  horizontal: 16.h,
                                  vertical: 10,
                                ),
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.center,
                                  mainAxisAlignment: MainAxisAlignment.center,
                                  children: [
                                    Padding(
                                      padding: EdgeInsets.only(top: 8.h),
                                      child: ElevatedButton(
                                        onPressed: () {
                                          confirmDeliveryPopUp(
                                            context: context,
                                            homeController: homeController,
                                            orderID:
                                                homeController
                                                    .orderDetailsData
                                                    .id ??
                                                0,
                                          ).show();
                                        },
                                        style: ElevatedButton.styleFrom(
                                          elevation: 0,
                                          backgroundColor: Colors.green,
                                          minimumSize: Size(Get.width, 48.h),
                                          shape: RoundedRectangleBorder(
                                            borderRadius: BorderRadius.circular(
                                              26.r,
                                            ),
                                          ),
                                        ),
                                        child: Text(
                                          "CONFIRM_DELIVERY".tr,
                                          style: fontMedium,
                                        ),
                                      ),
                                    ),
                                  ],
                                ),
                              ),
                            ),
                          ),
                        ),
                  ],
                ),
              ),
              homeController.orderConfirmLoader
                  ? Positioned(
                    child: Container(
                      height: MediaQuery.of(context).size.height,
                      width: MediaQuery.of(context).size.width,
                      color: Colors.white60,
                      child: const Center(child: LoaderCircle()),
                    ),
                  )
                  : const SizedBox.shrink(),
            ],
          ),
    );
  }
}

Widget orderSummary() {
  return GetBuilder<HomeController>(
    builder:
        (homeController) => Container(
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(16.r),
            color: Colors.white,
            boxShadow: [
              BoxShadow(
                color: AppColor.itembg,
                offset: const Offset(0.0, 0.0),
                blurRadius: 5.0.r,
                spreadRadius: 1.0.r,
              ),
            ],
          ),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Center(
                child: Padding(
                  padding: EdgeInsets.all(12.r),
                  child: Text("ORDER_SUMMARY".tr, style: fontMedium),
                ),
              ),
              SizedBox(height: 4.h),
              ListView.builder(
                primary: false,
                shrinkWrap: true,
                itemCount: homeController.orderDetailsData.orderItems!.length,
                itemBuilder: (BuildContext context, index) {
                  return Padding(
                    padding: const EdgeInsets.only(left: 8, right: 8),
                    child: Column(
                      children: [
                        SizedBox(
                          height: 65.h,
                          child: Row(
                            children: [
                              Stack(
                                children: [
                                  Padding(
                                    padding: EdgeInsets.only(
                                      left: 8.w,
                                      right: 8.w,
                                    ),
                                    child: SizedBox(
                                      width: 60.w,
                                      height: 70.h,
                                      child: ClipRRect(
                                        borderRadius: BorderRadius.all(
                                          Radius.circular(8.r),
                                        ),
                                        child: CachedNetworkImage(
                                          imageUrl:
                                              homeController
                                                  .orderDetailsData
                                                  .orderItems![index]
                                                  .itemImage!,
                                          imageBuilder:
                                              (context, imageProvider) =>
                                                  Container(
                                                    decoration: BoxDecoration(
                                                      image: DecorationImage(
                                                        image: imageProvider,
                                                        fit: BoxFit.cover,
                                                      ),
                                                    ),
                                                  ),
                                          placeholder:
                                              (context, url) =>
                                                  Shimmer.fromColors(
                                                    child: Container(
                                                      height: 130,
                                                      width: 200,
                                                      color: Colors.grey,
                                                    ),
                                                    baseColor:
                                                        Colors.grey[300]!,
                                                    highlightColor:
                                                        Colors.grey[400]!,
                                                  ),
                                          errorWidget:
                                              (context, url, error) =>
                                                  const Icon(Icons.error),
                                        ),
                                      ),
                                    ),
                                  ),
                                  Positioned(
                                    top: 22.h,
                                    child: ClipRRect(
                                      borderRadius: BorderRadius.circular(20.r),
                                      child: Container(
                                        height: 20.r,
                                        width: 20.r,
                                        color: AppColor.fontColor,
                                        child: Align(
                                          alignment: Alignment.center,
                                          child: Text(
                                            homeController
                                                .orderDetailsData
                                                .orderItems![index]
                                                .quantity!
                                                .toString(),
                                            style: const TextStyle(
                                              color: Colors.white,
                                            ),
                                          ),
                                        ),
                                      ),
                                    ),
                                  ),
                                ],
                              ),
                              SizedBox(width: 10.w),
                              SizedBox(
                                height: 70.h,
                                width: 200.w,
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Text(
                                      homeController
                                          .orderDetailsData
                                          .orderItems![index]
                                          .itemName!,
                                      style: TextStyle(
                                        fontSize: 14.sp,
                                        fontWeight: FontWeight.w500,
                                      ),
                                      maxLines: 1,
                                      overflow: TextOverflow.ellipsis,
                                    ),
                                    SizedBox(height: 2.h),
                                    homeController
                                                .orderDetailsData
                                                .orderItems![index]
                                                .itemVariations !=
                                            null
                                        ? SizedBox(
                                          width: 240.w,
                                          height: 16.h,
                                          child: ListView.builder(
                                            scrollDirection: Axis.horizontal,
                                            shrinkWrap: true,
                                            itemCount:
                                                homeController
                                                    .orderDetailsData
                                                    .orderItems![index]
                                                    .itemVariations!
                                                    .length,
                                            itemBuilder: (
                                              BuildContext context,
                                              i,
                                            ) {
                                              final isLast =
                                                  i ==
                                                  homeController
                                                          .orderDetailsData
                                                          .orderItems![index]
                                                          .itemVariations!
                                                          .length -
                                                      1;
                                              return Text(
                                                index ==
                                                        homeController
                                                                .orderDetailsData
                                                                .orderItems![index]
                                                                .itemVariations!
                                                                .length -
                                                            1
                                                    ? "${homeController.orderDetailsData.orderItems![index].itemVariations![i].variationName} : ${homeController.orderDetailsData.orderItems![index].itemVariations![i].name}${isLast ? '' : ', '}"
                                                    : "${homeController.orderDetailsData.orderItems![index].itemVariations![i].variationName} : ${homeController.orderDetailsData.orderItems![index].itemVariations![i].name}${isLast ? '' : ', '}",
                                                style: TextStyle(
                                                  fontFamily: 'Rubik',
                                                  fontSize: 12.sp,
                                                  fontWeight: FontWeight.w400,
                                                  color: AppColor.gray,
                                                ),
                                                overflow: TextOverflow.ellipsis,
                                                maxLines: 2,
                                              );
                                            },
                                          ),
                                        )
                                        : const SizedBox.shrink(),
                                    SizedBox(height: 4.h),
                                    Text(
                                      homeController
                                          .orderDetailsData
                                          .orderItems![index]
                                          .price!
                                          .toString(),
                                      style: fontMediumProWithCurrency,
                                    ),
                                  ],
                                ),
                              ),
                            ],
                          ),
                        ),
                        Padding(
                          padding: EdgeInsets.only(left: 10.w),
                          child: orderItemInstructionSection(index),
                        ),
                        const Divider(),
                      ],
                    ),
                  );
                },
              ),
              Padding(
                padding: EdgeInsets.only(
                  left: 12.w,
                  right: 12.w,
                  top: 16.h,
                  bottom: 12.h,
                ),
                child: Container(
                  decoration: BoxDecoration(
                    borderRadius: BorderRadius.circular(12.r),
                    border: Border.all(color: AppColor.itembg),
                  ),
                  child: Column(
                    children: [
                      Padding(
                        padding: EdgeInsets.all(8.0.r),
                        child: Row(
                          children: [
                            Text('SUBTOTAL'.tr, style: fontRegularLite),
                            const Spacer(),
                            Text(
                              homeController
                                  .orderDetailsData
                                  .subtotalCurrencyPrice
                                  .toString(),
                              style: fontRegularLite,
                            ),
                          ],
                        ),
                      ),
                      Padding(
                        padding: EdgeInsets.all(8.0.r),
                        child: Row(
                          children: [
                            Text('TAX'.tr, style: fontRegularLite),
                            const Spacer(),
                            Text(
                              homeController
                                  .orderDetailsData
                                  .totalTaxCurrencyPrice
                                  .toString(),
                              style: fontRegularLite,
                            ),
                          ],
                        ),
                      ),
                      Padding(
                        padding: EdgeInsets.all(8.0.r),
                        child: Row(
                          children: [
                            Text('DELIVERY_CHARGE'.tr, style: fontRegularLite),
                            const Spacer(),
                            Text(
                              homeController
                                  .orderDetailsData
                                  .deliveryChargeCurrencyPrice
                                  .toString(),
                              style: fontRegularBoldGreen,
                            ),
                          ],
                        ),
                      ),
                      Container(color: AppColor.dividerColor, height: 1.h),
                      Padding(
                        padding: EdgeInsets.all(8.0.r),
                        child: Row(
                          children: [
                            Text('GRAND_TOTAL'.tr, style: fontRegularBold),
                            const Spacer(),
                            Text(
                              homeController.orderDetailsData.totalCurrencyPrice
                                  .toString(),
                              style: fontRegularBold,
                            ),
                          ],
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            ],
          ),
        ),
  );
}

Widget headerSection() {
  return GetBuilder<HomeController>(
    builder:
        (homeController) => Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Text('ORDER_ID'.tr, style: fontMedium),
                Text(
                  "#" +
                      homeController.orderDetailsData.orderSerialNo.toString(),
                  style: TextStyle(
                    fontFamily: 'Rubik',
                    fontWeight: FontWeight.w500,
                    fontSize: Dimensions.fontSizeLarge.sp,
                    color: AppColor.activeTxtColor,
                  ),
                ),
                SizedBox(width: 10.h),
                if (homeController.orderDetailsData.status == 1)
                  orderStatus(
                    homeController.orderDetailsData.statusName,
                    AppColor.pending,
                    AppColor.pendingText,
                  ),
                if (homeController.orderDetailsData.status == 4)
                  orderStatus(
                    homeController.orderDetailsData.statusName,
                    AppColor.preparing,
                    AppColor.preparingText,
                  ),
                if (homeController.orderDetailsData.status == 7)
                  orderStatus(
                    homeController.orderDetailsData.statusName,
                    AppColor.activeTxtColor.withValues(alpha: 0.1),
                    AppColor.activeTxtColor,
                  ),

                if (homeController.orderDetailsData.status == 10)
                  orderStatus(
                    homeController.orderDetailsData.statusName,
                    AppColor.primaryColor.withValues(alpha: 0.1),
                    AppColor.primaryColor,
                  ),

                if (homeController.orderDetailsData.status == 13)
                  orderStatus(
                    homeController.orderDetailsData.statusName,
                    AppColor.canceled,
                    AppColor.error,
                  ),
                if (homeController.orderDetailsData.status == 16)
                  orderStatus(
                    homeController.orderDetailsData.statusName,
                    AppColor.canceled,
                    AppColor.error,
                  ),
                if (homeController.orderDetailsData.status == 19)
                  orderStatus(
                    homeController.orderDetailsData.statusName,
                    AppColor.canceled,
                    AppColor.error,
                  ),
              ],
            ),
            SizedBox(height: 8.h),
            Text(
              homeController.orderDetailsData.orderDatetime.toString(),
              style: TextStyle(
                color: Colors.grey,
                fontSize: 13.sp,
                fontWeight: FontWeight.w400,
              ),
            ),
            SizedBox(height: 8.h),
            Row(
              children: [
                Text('MEAL_TYPE'.tr, style: fontRegularBold),
                SizedBox(width: 3.w),
                Container(
                  decoration: BoxDecoration(
                    color: AppColor.mealColor,
                    borderRadius: BorderRadius.circular(10),
                  ),
                  child: Padding(
                    padding: EdgeInsets.all(3.r),
                    child: Text(
                      homeController.orderDetailsData.categoryName ?? '',
                      style: TextStyle(
                        fontFamily: 'Rubik',
                        fontSize: 10.sp,
                        fontWeight: FontWeight.w500,
                        color: AppColor.mealTextColor,
                      ),
                      maxLines: 1,
                      overflow: TextOverflow.ellipsis,
                    ),
                  ),
                ),
              ],
            ),
            SizedBox(height: 32.h),
          ],
        ),
  );
}

Widget paymentInfo() {
  return GetBuilder<HomeController>(
    builder:
        (homeController) => Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text('PAYMENT_INFO'.tr, style: fontMedium),
            SizedBox(height: 8.h),
            Row(
              children: [
                Text(
                  'METHOD'.tr + " : ",
                  style: TextStyle(
                    fontSize: 12.sp,
                    fontFamily: "Rubik",
                    fontWeight: FontWeight.w500,
                    color: Colors.grey,
                  ),
                ),
                if (homeController.orderDetailsData.transaction != null)
                  Text(
                    homeController.orderDetailsData.transaction!.paymentMethod
                        .toString(),
                    style: TextStyle(
                      fontFamily: "Rubik",
                      fontSize: 12.sp,
                      fontWeight: FontWeight.w500,
                    ),
                  ),
                if (homeController.orderDetailsData.source == '10' &&
                        homeController.orderDetailsData.transaction == null ||
                    homeController.orderDetailsData.source == '5' &&
                        homeController.orderDetailsData.transaction == null ||
                    homeController.orderDetailsData.source == '15' &&
                        homeController.orderDetailsData.transaction == null)
                  Text(
                    homeController.orderDetailsData.posPaymentMethod
                                .toString() ==
                            '1'
                        ? "CASH".tr
                        : homeController.orderDetailsData.posPaymentMethod
                                .toString() ==
                            '2'
                        ? "CARD".tr
                        : homeController.orderDetailsData.posPaymentMethod
                                .toString() ==
                            '3'
                        ? "MOBILE_BANKING".tr
                        : homeController.orderDetailsData.posPaymentMethod
                                .toString() ==
                            '4'
                        ? "OTHER".tr
                        : "CASH_ON_DELIVERY".tr,
                    style: TextStyle(
                      fontFamily: "Rubik",
                      fontSize: 12.sp,
                      fontWeight: FontWeight.w500,
                    ),
                  ),
              ],
            ),
            SizedBox(height: 8.h),
            Row(
              children: [
                Text(
                  'STATUS'.tr + " : ",
                  style: TextStyle(
                    fontSize: 12.sp,
                    fontFamily: "Rubik",
                    fontWeight: FontWeight.w500,
                    color: Colors.grey,
                  ),
                ),
                if (homeController.orderDetailsData.paymentStatus == 5)
                  Text(
                    'PAID'.tr,
                    style: TextStyle(
                      fontFamily: "Rubik",
                      fontSize: 12.sp,
                      fontWeight: FontWeight.w500,
                      color: AppColor.success,
                    ),
                  ),
                if (homeController.orderDetailsData.paymentStatus == 10)
                  Text(
                    'UNPAID'.tr,
                    style: TextStyle(
                      fontFamily: "Rubik",
                      fontSize: 12.sp,
                      fontWeight: FontWeight.w500,
                      color: AppColor.error,
                    ),
                  ),
              ],
            ),
            SizedBox(height: 20.h),
          ],
        ),
  );
}

Widget addressSection() {
  return GetBuilder<HomeController>(
    builder:
        (homeController) => Padding(
          padding: EdgeInsets.only(bottom: 24.h),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Row(
                    children: [
                      Container(
                        height: 40.r,
                        width: 40.r,
                        decoration: BoxDecoration(
                          color: AppColor.dividerColor,
                          shape: BoxShape.circle,
                        ),
                        child: Center(
                          child: SvgPicture.asset(
                            Images.building,
                            height: 20.h,
                          ),
                        ),
                      ),
                      SizedBox(width: 12.w),
                      Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            "HOUSE/OFFICE".tr,
                            style: TextStyle(
                              fontFamily: 'Rubik',
                              fontSize: 10.sp,
                              color: AppColor.gray,
                              fontWeight: FontWeight.w400,
                            ),
                          ),
                          Text(
                            homeController.orderDetailsData.orderAddress!.name
                                .toString(),
                            style: TextStyle(
                              fontFamily: 'Rubik',
                              fontSize: 14.sp,
                              fontWeight: FontWeight.w500,
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                  GestureDetector(
                    onTap: () async {
                      final call = Uri.parse(
                        'tel:${homeController.orderDetailsData.orderAddress!.phone}',
                      );
                      if (await canLaunchUrl(call)) {
                        launchUrl(call);
                      } else {
                        throw 'Could not launch $call';
                      }
                    },
                    child: SvgPicture.asset(Images.iconCall, height: 40.h),
                  ),
                ],
              ),
              SizedBox(height: 16.h),
              Text('DELIVERY_ADDRESS'.tr, style: fontMedium),
              SizedBox(height: 6.h),
              Row(
                children: [
                  SvgPicture.asset(
                    Images.iconLocation,
                    height: 15.h,
                    width: 15.w,
                    colorFilter: ColorFilter.mode(
                      AppColor.primaryColor,
                      BlendMode.srcIn,
                    ),
                  ),
                  SizedBox(width: 10.w),
                  Flexible(
                    child: Text(
                      homeController.orderDetailsData.orderAddress!.address
                          .toString(),
                      style: fontRegular,
                      overflow: TextOverflow.ellipsis,
                      maxLines: 3,
                    ),
                  ),
                ],
              ),
            ],
          ),
        ),
  );
}

Widget orderItemInstructionSection(int i) {
  final homeController = Get.find<HomeController>();
  return Column(
    children: [
      homeController.orderDetailsData.orderItems![i].instruction != null &&
              homeController
                  .orderDetailsData
                  .orderItems![i]
                  .instruction!
                  .isNotEmpty
          ? Row(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                "INSTRUCTION".tr + ' : ',
                style: TextStyle(
                  fontFamily: 'Rubik',
                  fontSize: 12.sp,
                  fontWeight: FontWeight.w500,
                ),
              ),
              Expanded(
                child: Column(
                  children: [
                    Text(
                      homeController.orderDetailsData.orderItems![i].instruction
                          .toString(),
                      style: TextStyle(
                        fontFamily: 'Rubik',
                        fontSize: 12.sp,
                        fontWeight: FontWeight.w400,
                        color: AppColor.gray,
                      ),
                    ),
                  ],
                ),
              ),
            ],
          )
          : const SizedBox.shrink(),
    ],
  );
}

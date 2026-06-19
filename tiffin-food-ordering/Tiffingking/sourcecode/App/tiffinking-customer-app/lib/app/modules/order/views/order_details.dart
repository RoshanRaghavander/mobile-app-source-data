// ignore_for_file: sort_child_properties_last, unrelated_type_equality_checks, prefer_interpolation_to_compose_strings, unused_element, prefer_const_constructors
import 'package:cached_network_image/cached_network_image.dart';
import 'package:flutter/material.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:flutter_svg/svg.dart';
import 'package:get/get.dart';
import 'package:intl/intl.dart';
import 'package:shimmer/shimmer.dart';
import 'package:url_launcher/url_launcher.dart';
import '../../../../util/constant.dart';
import '../../../../util/style.dart';
import '../../../../widget/loader.dart';
import '../../payment/views/payment_view.dart';
import '../../splash/controllers/splash_controller.dart';
import '../controllers/order_controller.dart';

class OrderDetailsView extends StatefulWidget {
  final int? orderId;
  const OrderDetailsView({super.key, this.orderId});

  @override
  State<OrderDetailsView> createState() => _StatusViewViewState();
}

class _StatusViewViewState extends State<OrderDetailsView> {
  OrderController orderController = Get.put(OrderController());
  SplashController splashController = Get.put(SplashController());

  @override
  void initState() {
    super.initState();
    splashController.getConfiguration();
  }

  @override
  void dispose() {
    orderController.orderNotificationId.value = "null";
    orderController.activeStep.value = 0;
    super.dispose();
  }

  Map<String, List<String>> groupedDates(List<String> dateLists) {
    List<String> months = [
      'January',
      'February',
      'March',
      'April',
      'May',
      'June',
      'July',
      'August',
      'September',
      'October',
      'November',
      'December',
    ];

    return dateLists.fold<Map<String, List<String>>>({}, (grouped, dateStr) {
      DateTime date = DateTime.parse(dateStr);
      String monthYear = '${months[date.month - 1]}, ${date.year}';

      if (!grouped.containsKey(monthYear)) {
        grouped[monthYear] = [];
      }
      grouped[monthYear]?.add(dateStr);
      return grouped;
    });
  }

  @override
  Widget build(BuildContext context) {
    @override
    void initState() {
      splashController.getConfiguration();
      orderController.getOrderDetails(
        orderController.orderDetailsData.value.id!,
      );
      super.initState();
    }

    final Map<String, List<String>> grouped = groupedDates(
      orderController.dateLists,
    );

    return Obx(() {
      if (orderController.orderNotificationId.value.toString() ==
          orderController.orderDetailsData.value.id.toString()) {
        orderController.getOrderDetails(widget.orderId!);
        orderController.orderNotificationId.value = "";
      }

      return Scaffold(
        backgroundColor: Colors.white,
        appBar: AppBar(
          titleSpacing: -5.h,
          title: Text(
            'ORDER_STATUS'.tr,
            style: TextStyle(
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
                await orderController.getOrderDetails(
                  orderController.orderDetailsData.value.id!,
                );
              },
              child: Stack(
                children: [
                  SingleChildScrollView(
                    physics: const BouncingScrollPhysics(),
                    scrollDirection: Axis.vertical,
                    child: Padding(
                      padding: EdgeInsets.only(bottom: 60.h),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Padding(
                            padding: EdgeInsets.all(16.r),
                            child: Container(
                              decoration: BoxDecoration(
                                color: Colors.white,
                                borderRadius: BorderRadius.circular(16.r),
                                boxShadow: [
                                  BoxShadow(
                                    color: Colors.black.withValues(alpha: 0.04),
                                    offset: Offset(0, 6),
                                    blurRadius: 32.r,
                                  ),
                                ],
                              ),
                              child: Column(
                                children: [
                                  Padding(
                                    padding: EdgeInsets.all(12.r),
                                    child: Column(
                                      crossAxisAlignment:
                                          CrossAxisAlignment.start,
                                      children: [
                                        Row(
                                          children: [
                                            Text(
                                              'ORDER_ID'.tr,
                                              style: fontMedium,
                                            ),
                                            Text(
                                              '#${orderController.orderDetailsData.value.orderSerialNo.toString()}',
                                              style: TextStyle(
                                                fontFamily: 'Rubik',
                                                fontWeight: FontWeight.w500,
                                                fontSize:
                                                    Dimensions.fontSizeLarge.sp,
                                                color: AppColor.activeTxtColor,
                                              ),
                                            ),
                                            SizedBox(width: 5.w),
                                            if (orderController
                                                    .orderDetailsData
                                                    .value
                                                    .status ==
                                                1)
                                              orderStatus(
                                                orderController
                                                    .orderDetailsData
                                                    .value
                                                    .statusName,
                                                AppColor.pending,
                                                AppColor.pendingText,
                                              ),
                                            if (orderController
                                                    .orderDetailsData
                                                    .value
                                                    .status ==
                                                4)
                                              orderStatus(
                                                orderController
                                                    .orderDetailsData
                                                    .value
                                                    .statusName,
                                                AppColor.preparing,
                                                AppColor.preparingText,
                                              ),
                                            if (orderController
                                                    .orderDetailsData
                                                    .value
                                                    .status ==
                                                7)
                                              orderStatus(
                                                orderController
                                                    .orderDetailsData
                                                    .value
                                                    .statusName,
                                                AppColor.activeTxtColor
                                                    .withValues(alpha: 0.1),
                                                AppColor.activeTxtColor,
                                              ),

                                            if (orderController
                                                    .orderDetailsData
                                                    .value
                                                    .status ==
                                                10)
                                              orderStatus(
                                                orderController
                                                    .orderDetailsData
                                                    .value
                                                    .statusName,
                                                AppColor.primaryColor
                                                    .withValues(alpha: 0.1),
                                                AppColor.primaryColor,
                                              ),

                                            if (orderController
                                                    .orderDetailsData
                                                    .value
                                                    .status ==
                                                13)
                                              orderStatus(
                                                orderController
                                                    .orderDetailsData
                                                    .value
                                                    .statusName,
                                                AppColor.canceled,
                                                AppColor.error,
                                              ),
                                            if (orderController
                                                    .orderDetailsData
                                                    .value
                                                    .status ==
                                                16)
                                              orderStatus(
                                                orderController
                                                    .orderDetailsData
                                                    .value
                                                    .statusName,
                                                AppColor.canceled,
                                                AppColor.error,
                                              ),
                                            if (orderController
                                                    .orderDetailsData
                                                    .value
                                                    .status ==
                                                19)
                                              orderStatus(
                                                orderController
                                                    .orderDetailsData
                                                    .value
                                                    .statusName,
                                                AppColor.canceled,
                                                AppColor.error,
                                              ),
                                          ],
                                        ),
                                        SizedBox(height: 8.h),
                                        Text(
                                          orderController
                                              .orderDetailsData
                                              .value
                                              .orderDatetime
                                              .toString(),
                                          style: TextStyle(
                                            color: Colors.grey,
                                            fontFamily: "Rubik",
                                            fontSize: 13.sp,
                                            fontWeight: FontWeight.w400,
                                          ),
                                        ),
                                        SizedBox(height: 8.h),
                                        Row(
                                          children: [
                                            Text(
                                              'MEAL_TYPE'.tr,
                                              style: fontRegularBold,
                                            ),
                                            SizedBox(width: 3.w),
                                            SizedBox(
                                              height: 20.h,
                                              child: ListView.builder(
                                                shrinkWrap: true,
                                                scrollDirection:
                                                    Axis.horizontal,
                                                itemCount:
                                                    orderController
                                                        .orderDetailsData
                                                        .value
                                                        .mealTypes
                                                        ?.length,
                                                itemBuilder: (context, index) {
                                                  return Padding(
                                                    padding: EdgeInsets.only(
                                                      right: 5.w,
                                                    ),
                                                    child: Container(
                                                      decoration: BoxDecoration(
                                                        color:
                                                            AppColor.mealColor,
                                                        borderRadius:
                                                            BorderRadius.circular(
                                                              10,
                                                            ),
                                                      ),
                                                      child: Padding(
                                                        padding: EdgeInsets.all(
                                                          3.r,
                                                        ),
                                                        child: Text(
                                                          orderController
                                                                  .orderDetailsData
                                                                  .value
                                                                  .mealTypes?[index]
                                                                  .categoryName
                                                                  .toString() ??
                                                              '',
                                                          style: TextStyle(
                                                            fontFamily: 'Rubik',
                                                            fontSize: 10.sp,
                                                            fontWeight:
                                                                FontWeight.w500,
                                                            color:
                                                                AppColor
                                                                    .mealTextColor,
                                                          ),
                                                          maxLines: 1,
                                                          overflow:
                                                              TextOverflow
                                                                  .ellipsis,
                                                        ),
                                                      ),
                                                    ),
                                                  );
                                                },
                                              ),
                                            ),
                                          ],
                                        ),
                                        SizedBox(height: 8.h),
                                        Row(
                                          children: [
                                            Text(
                                              'SELECTED_DATES'.tr + ': ',
                                              style: fontRegularBold,
                                            ),
                                          ],
                                        ),
                                        SizedBox(height: 8.h),
                                        ListView.builder(
                                          shrinkWrap: true,
                                          padding: EdgeInsets.zero,
                                          physics:
                                              const NeverScrollableScrollPhysics(),
                                          itemCount: grouped.length,
                                          itemBuilder: (context, index) {
                                            String monthYear = grouped.keys
                                                .elementAt(index);
                                            List<String> dates =
                                                grouped[monthYear]!;

                                            return Padding(
                                              padding: EdgeInsets.only(
                                                bottom: 12.h,
                                              ),
                                              child: Column(
                                                crossAxisAlignment:
                                                    CrossAxisAlignment.start,
                                                children: [
                                                  Text(
                                                    monthYear,
                                                    style: fontProfileLite,
                                                  ),
                                                  SizedBox(height: 4.h),
                                                  Wrap(
                                                    children:
                                                        dates.map((dateStr) {
                                                          DateTime date =
                                                              DateTime.parse(
                                                                dateStr,
                                                              );
                                                          String formattedDate =
                                                              DateFormat(
                                                                'dd',
                                                              ).format(date);
                                                          return Padding(
                                                            padding:
                                                                EdgeInsets.only(
                                                                  right: 8.w,
                                                                  bottom: 8.h,
                                                                ),
                                                            child: Container(
                                                              decoration: BoxDecoration(
                                                                color:
                                                                    AppColor
                                                                        .dividerColor,
                                                                borderRadius:
                                                                    BorderRadius.circular(
                                                                      4.r,
                                                                    ),
                                                              ),
                                                              child: Padding(
                                                                padding:
                                                                    EdgeInsets.only(
                                                                      left: 6.w,
                                                                      right:
                                                                          6.w,
                                                                      top: 3.h,
                                                                      bottom:
                                                                          3.h,
                                                                    ),
                                                                child: Text(
                                                                  formattedDate,
                                                                ),
                                                              ),
                                                            ),
                                                          );
                                                        }).toList(),
                                                  ),
                                                ],
                                              ),
                                            );
                                          },
                                        ),
                                      ],
                                    ),
                                  ),
                                  Container(
                                    color: AppColor.dividerColor,
                                    height: 1.h,
                                  ),
                                  Padding(
                                    padding: EdgeInsets.all(12.r),
                                    child: Row(
                                      mainAxisAlignment:
                                          MainAxisAlignment.spaceBetween,
                                      children: [
                                        Expanded(
                                          child: Column(
                                            crossAxisAlignment:
                                                CrossAxisAlignment.start,
                                            children: [
                                              Text(
                                                splashController
                                                    .configData
                                                    .companyName
                                                    .toString(),
                                                style: fontMedium,
                                              ),
                                              SizedBox(height: 12.h),
                                              Row(
                                                crossAxisAlignment:
                                                    CrossAxisAlignment.start,
                                                children: [
                                                  SvgPicture.asset(
                                                    Images.locationIcon,
                                                    height: 12.h,
                                                  ),
                                                  SizedBox(width: 8.w),
                                                  Expanded(
                                                    child: Column(
                                                      crossAxisAlignment:
                                                          CrossAxisAlignment
                                                              .start,
                                                      children: [
                                                        Text(
                                                          splashController
                                                              .configData
                                                              .companyAddress
                                                              .toString(),
                                                          style: fontRegular,
                                                        ),
                                                      ],
                                                    ),
                                                  ),
                                                ],
                                              ),
                                            ],
                                          ),
                                        ),
                                        GestureDetector(
                                          onTap: () async {
                                            final call = Uri.parse(
                                              'tel:${Get.find<SplashController>().countryInfoData.callingCode! + Get.find<SplashController>().configData.companyPhone.toString()}',
                                            );
                                            if (await canLaunchUrl(call)) {
                                              launchUrl(call);
                                            } else {
                                              throw 'Could not launch $call';
                                            }
                                          },
                                          child: Container(
                                            height: 35.r,
                                            width: 35.r,
                                            decoration: BoxDecoration(
                                              color: AppColor.viewAllbg,
                                              shape: BoxShape.circle,
                                            ),
                                            child: Padding(
                                              padding: const EdgeInsets.all(
                                                5.0,
                                              ),
                                              child: SvgPicture.asset(
                                                Images.call,
                                              ),
                                            ),
                                          ),
                                        ),
                                      ],
                                    ),
                                  ),
                                ],
                              ),
                            ),
                          ),
                          Padding(
                            padding: EdgeInsets.only(left: 16.w, right: 16.w),
                            child: Container(
                              decoration: BoxDecoration(
                                color: Colors.white,
                                borderRadius: BorderRadius.circular(16.r),
                                boxShadow: [
                                  BoxShadow(
                                    color: Colors.black.withValues(alpha: 0.04),
                                    offset: Offset(0, 6),
                                    blurRadius: 32.r,
                                  ),
                                ],
                              ),
                              child: Column(
                                children: [
                                  Padding(
                                    padding: EdgeInsets.all(12.r),
                                    child: Column(
                                      crossAxisAlignment:
                                          CrossAxisAlignment.start,
                                      children: [
                                        Text(
                                          'DELIVERY_ADDRESS'.tr,
                                          style: fontMedium,
                                        ),
                                        SizedBox(height: 12.h),
                                        Row(
                                          crossAxisAlignment:
                                              CrossAxisAlignment.start,
                                          children: [
                                            SvgPicture.asset(
                                              Images.call,
                                              color: AppColor.gray,
                                              height: 12.h,
                                            ),
                                            SizedBox(width: 8.w),
                                            Expanded(
                                              child: Column(
                                                crossAxisAlignment:
                                                    CrossAxisAlignment.start,
                                                children: [
                                                  Text(
                                                    orderController
                                                        .orderDetailsData
                                                        .value
                                                        .orderAddress!
                                                        .phone
                                                        .toString(),
                                                    style: fontRegular,
                                                  ),
                                                ],
                                              ),
                                            ),
                                          ],
                                        ),
                                        SizedBox(height: 8.h),
                                        Row(
                                          crossAxisAlignment:
                                              CrossAxisAlignment.start,
                                          children: [
                                            SvgPicture.asset(
                                              Images.locationIcon,
                                              height: 12.h,
                                            ),
                                            SizedBox(width: 8.w),
                                            Expanded(
                                              child: Column(
                                                crossAxisAlignment:
                                                    CrossAxisAlignment.start,
                                                children: [
                                                  Text(
                                                    orderController
                                                            .orderDetailsData
                                                            .value
                                                            .orderAddress!
                                                            .name
                                                            .toString() +
                                                        ', ' +
                                                        orderController
                                                            .orderDetailsData
                                                            .value
                                                            .orderAddress!
                                                            .address
                                                            .toString(),
                                                    style: fontRegular,
                                                  ),
                                                ],
                                              ),
                                            ),
                                          ],
                                        ),
                                      ],
                                    ),
                                  ),
                                ],
                              ),
                            ),
                          ),
                          if (orderController.orderDetailsData.value.status ==
                              19)
                            Padding(
                              padding: EdgeInsets.only(
                                left: 16.w,
                                right: 16.w,
                                top: 16.h,
                              ),
                              child: Container(
                                decoration: BoxDecoration(
                                  color: Colors.white,
                                  borderRadius: BorderRadius.circular(16.r),
                                  boxShadow: [
                                    BoxShadow(
                                      color: Colors.black.withValues(
                                        alpha: 0.04,
                                      ),
                                      offset: Offset(0, 6),
                                      blurRadius: 32.r,
                                    ),
                                  ],
                                ),
                                child: Column(
                                  children: [
                                    Padding(
                                      padding: EdgeInsets.all(12.r),
                                      child: Column(
                                        crossAxisAlignment:
                                            CrossAxisAlignment.start,
                                        children: [
                                          Text(
                                            'REJECT_REASON'.tr,
                                            style: fontMedium,
                                          ),
                                          SizedBox(height: 8.h),
                                          Row(
                                            crossAxisAlignment:
                                                CrossAxisAlignment.start,
                                            children: [
                                              SvgPicture.asset(
                                                Images.locationIcon,
                                                height: 12.h,
                                              ),
                                              SizedBox(width: 8.w),
                                              Expanded(
                                                child: Column(
                                                  crossAxisAlignment:
                                                      CrossAxisAlignment.start,
                                                  children: [
                                                    Text(
                                                      orderController
                                                          .orderDetailsData
                                                          .value
                                                          .reason,
                                                      style: fontRegular,
                                                    ),
                                                  ],
                                                ),
                                              ),
                                            ],
                                          ),
                                        ],
                                      ),
                                    ),
                                  ],
                                ),
                              ),
                            ),
                          Padding(
                            padding: EdgeInsets.all(16.r),
                            child: Container(
                              decoration: BoxDecoration(
                                color: Colors.white,
                                borderRadius: BorderRadius.circular(16.r),
                                boxShadow: [
                                  BoxShadow(
                                    color: Colors.black.withValues(alpha: 0.04),
                                    offset: Offset(0, 6),
                                    blurRadius: 32.r,
                                  ),
                                ],
                              ),
                              child: Column(
                                children: [
                                  Padding(
                                    padding: EdgeInsets.all(12.r),
                                    child: Column(
                                      crossAxisAlignment:
                                          CrossAxisAlignment.start,
                                      children: [
                                        Text(
                                          'PAYMENT_INFO'.tr,
                                          style: fontMedium,
                                        ),
                                        SizedBox(height: 8.h),
                                        Row(
                                          crossAxisAlignment:
                                              CrossAxisAlignment.start,
                                          children: [
                                            Text(
                                              'METHOD'.tr,
                                              style: TextStyle(
                                                fontSize: 12.sp,
                                                fontFamily: "Rubik",
                                                fontWeight: FontWeight.w500,
                                                color: Colors.grey,
                                              ),
                                            ),
                                            if (orderController
                                                    .orderDetailsData
                                                    .value
                                                    .transaction !=
                                                null)
                                              Expanded(
                                                child: Column(
                                                  crossAxisAlignment:
                                                      CrossAxisAlignment.start,
                                                  children: [
                                                    Text(
                                                      orderController
                                                              .orderDetailsData
                                                              .value
                                                              .transaction!
                                                              .paymentMethod
                                                              .toString() +
                                                          ' (${orderController.orderDetailsData.value.transaction!.transactionNo.toString()})',
                                                      style: TextStyle(
                                                        fontFamily: "Rubik",
                                                        fontSize: 12.sp,
                                                        fontWeight:
                                                            FontWeight.w500,
                                                      ),
                                                    ),
                                                  ],
                                                ),
                                              ),
                                            if (orderController
                                                            .orderDetailsData
                                                            .value
                                                            .orderType ==
                                                        20 &&
                                                    orderController
                                                            .orderDetailsData
                                                            .value
                                                            .transaction ==
                                                        null ||
                                                orderController
                                                            .orderDetailsData
                                                            .value
                                                            .orderType ==
                                                        10 &&
                                                    orderController
                                                            .orderDetailsData
                                                            .value
                                                            .transaction ==
                                                        null ||
                                                orderController
                                                            .orderDetailsData
                                                            .value
                                                            .orderType ==
                                                        5 &&
                                                    orderController
                                                            .orderDetailsData
                                                            .value
                                                            .transaction ==
                                                        null ||
                                                orderController
                                                            .orderDetailsData
                                                            .value
                                                            .orderType ==
                                                        15 &&
                                                    orderController
                                                            .orderDetailsData
                                                            .value
                                                            .transaction ==
                                                        null)
                                              Text(
                                                orderController
                                                            .orderDetailsData
                                                            .value
                                                            .posPaymentMethod ==
                                                        1
                                                    ? "CASH".tr
                                                    : orderController
                                                            .orderDetailsData
                                                            .value
                                                            .posPaymentMethod ==
                                                        2
                                                    ? "CARD".tr +
                                                        " (${orderController.orderDetailsData.value.posPaymentNote})"
                                                    : orderController
                                                            .orderDetailsData
                                                            .value
                                                            .posPaymentMethod ==
                                                        3
                                                    ? "MOBILE_BANKING".tr +
                                                        " (${orderController.orderDetailsData.value.posPaymentNote})"
                                                    : orderController
                                                            .orderDetailsData
                                                            .value
                                                            .posPaymentMethod ==
                                                        4
                                                    ? "OTHER".tr +
                                                        " (${orderController.orderDetailsData.value.posPaymentNote})"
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
                                              'STATUS'.tr,
                                              style: TextStyle(
                                                fontSize: 12.sp,
                                                fontFamily: "Rubik",
                                                fontWeight: FontWeight.w500,
                                                color: Colors.grey,
                                              ),
                                            ),
                                            if (orderController
                                                    .orderDetailsData
                                                    .value
                                                    .paymentStatus ==
                                                5)
                                              Text(
                                                'PAID'.tr,
                                                style: TextStyle(
                                                  fontFamily: "Rubik",
                                                  fontSize: 12.sp,
                                                  fontWeight: FontWeight.w500,
                                                  color: AppColor.success,
                                                ),
                                              ),
                                            if (orderController
                                                    .orderDetailsData
                                                    .value
                                                    .paymentStatus ==
                                                10)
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
                                        if (orderController
                                                    .orderDetailsData
                                                    .value
                                                    .paymentStatus !=
                                                5 &&
                                            orderController
                                                    .orderDetailsData
                                                    .value
                                                    .status !=
                                                16 &&
                                            splashController
                                                    .configData
                                                    .siteOnlinePaymentGateway
                                                    .toString() ==
                                                '5')
                                          Padding(
                                            padding: EdgeInsets.only(
                                              left: 4.w,
                                              right: 4.w,
                                            ),
                                            child: ElevatedButton(
                                              onPressed: () {
                                                Get.to(
                                                  () => PaymentView(
                                                    orderId: widget.orderId,
                                                  ),
                                                );
                                              },
                                              style: ElevatedButton.styleFrom(
                                                elevation: 0,
                                                backgroundColor:
                                                    AppColor.primaryColor,
                                                minimumSize: Size(
                                                  double.infinity.w,
                                                  48.h,
                                                ),
                                                shape: RoundedRectangleBorder(
                                                  borderRadius:
                                                      BorderRadius.circular(
                                                        24.r,
                                                      ),
                                                ),
                                              ),
                                              child: Text(
                                                "PAY_NOW".tr,
                                                style: fontMedium,
                                              ),
                                            ),
                                          ),
                                      ],
                                    ),
                                  ),
                                ],
                              ),
                            ),
                          ),
                          Padding(
                            padding: EdgeInsets.only(
                              left: 16.w,
                              right: 16.w,
                              bottom: 20.h,
                            ),
                            child: Container(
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
                                children: [
                                  Padding(
                                    padding: EdgeInsets.all(12.r),
                                    child: Column(
                                      crossAxisAlignment:
                                          CrossAxisAlignment.start,
                                      children: [
                                        Center(
                                          child: Text(
                                            "CART_SUMMARY".tr,
                                            style: fontMedium,
                                          ),
                                        ),
                                        SizedBox(height: 16.h),
                                        ListView.builder(
                                          primary: false,
                                          shrinkWrap: true,
                                          itemCount:
                                              orderController
                                                  .orderDetailsData
                                                  .value
                                                  .orderItems!
                                                  .length,
                                          itemBuilder: (
                                            BuildContext context,
                                            index,
                                          ) {
                                            return Column(
                                              children: [
                                                SizedBox(
                                                  height: 80.h,
                                                  child: Row(
                                                    children: [
                                                      Stack(
                                                        children: [
                                                          Padding(
                                                            padding:
                                                                EdgeInsets.only(
                                                                  left: 8.w,
                                                                  right: 8.w,
                                                                ),
                                                            child: SizedBox(
                                                              width: 70.w,
                                                              height: 80.h,
                                                              child: ClipRRect(
                                                                borderRadius:
                                                                    BorderRadius.all(
                                                                      Radius.circular(
                                                                        8.r,
                                                                      ),
                                                                    ),
                                                                child: CachedNetworkImage(
                                                                  imageUrl:
                                                                      orderController
                                                                          .orderDetailsData
                                                                          .value
                                                                          .orderItems![index]
                                                                          .itemImage!,
                                                                  imageBuilder:
                                                                      (
                                                                        context,
                                                                        imageProvider,
                                                                      ) => Container(
                                                                        decoration: BoxDecoration(
                                                                          image: DecorationImage(
                                                                            image:
                                                                                imageProvider,
                                                                            fit:
                                                                                BoxFit.cover,
                                                                          ),
                                                                        ),
                                                                      ),
                                                                  placeholder:
                                                                      (
                                                                        context,
                                                                        url,
                                                                      ) => Shimmer.fromColors(
                                                                        child: Container(
                                                                          height:
                                                                              130,
                                                                          width:
                                                                              200,
                                                                          color:
                                                                              Colors.grey,
                                                                        ),
                                                                        baseColor:
                                                                            Colors.grey[300]!,
                                                                        highlightColor:
                                                                            Colors.grey[400]!,
                                                                      ),
                                                                  errorWidget:
                                                                      (
                                                                        context,
                                                                        url,
                                                                        error,
                                                                      ) => const Icon(
                                                                        Icons
                                                                            .error,
                                                                      ),
                                                                ),
                                                              ),
                                                            ),
                                                          ),
                                                          Positioned(
                                                            top: 32.h,
                                                            child: ClipRRect(
                                                              borderRadius:
                                                                  BorderRadius.circular(
                                                                    20.r,
                                                                  ),
                                                              child: Container(
                                                                height: 20.r,
                                                                width: 20.r,
                                                                color:
                                                                    AppColor
                                                                        .fontColor,
                                                                child: Align(
                                                                  alignment:
                                                                      Alignment
                                                                          .center,
                                                                  child: Text(
                                                                    orderController
                                                                        .orderDetailsData
                                                                        .value
                                                                        .orderItems![index]
                                                                        .quantity!
                                                                        .toString(),
                                                                    style: const TextStyle(
                                                                      color:
                                                                          Colors
                                                                              .white,
                                                                    ),
                                                                  ),
                                                                ),
                                                              ),
                                                            ),
                                                          ),
                                                        ],
                                                      ),
                                                      SizedBox(width: 5.w),
                                                      SizedBox(
                                                        height: 80.h,
                                                        width: 200.w,
                                                        child: FittedBox(
                                                          child: Column(
                                                            crossAxisAlignment:
                                                                CrossAxisAlignment
                                                                    .start,
                                                            mainAxisAlignment:
                                                                MainAxisAlignment
                                                                    .spaceBetween,
                                                            children: [
                                                              Container(
                                                                decoration: BoxDecoration(
                                                                  color:
                                                                      AppColor
                                                                          .mealColor,
                                                                  borderRadius:
                                                                      BorderRadius.circular(
                                                                        10,
                                                                      ),
                                                                ),
                                                                child: Padding(
                                                                  padding:
                                                                      EdgeInsets.all(
                                                                        2.r,
                                                                      ),
                                                                  child: Text(
                                                                    orderController
                                                                        .orderDetailsData
                                                                        .value
                                                                        .orderItems![index]
                                                                        .categoryName
                                                                        .toString(),
                                                                    style: TextStyle(
                                                                      fontFamily:
                                                                          'Rubik',
                                                                      fontSize:
                                                                          10.sp,
                                                                      fontWeight:
                                                                          FontWeight
                                                                              .w500,
                                                                      color:
                                                                          AppColor
                                                                              .mealTextColor,
                                                                    ),
                                                                    maxLines: 1,
                                                                    overflow:
                                                                        TextOverflow
                                                                            .ellipsis,
                                                                  ),
                                                                ),
                                                              ),
                                                              SizedBox(
                                                                height: 5.h,
                                                              ),
                                                              Text(
                                                                orderController
                                                                    .orderDetailsData
                                                                    .value
                                                                    .orderItems![index]
                                                                    .itemName!,
                                                                style: TextStyle(
                                                                  fontSize:
                                                                      14.sp,
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w500,
                                                                ),
                                                                maxLines: 1,
                                                                overflow:
                                                                    TextOverflow
                                                                        .ellipsis,
                                                              ),
                                                              SizedBox(
                                                                height: 2.h,
                                                              ),
                                                              orderController
                                                                          .orderDetailsData
                                                                          .value
                                                                          .orderItems![index]
                                                                          .itemVariations !=
                                                                      null
                                                                  ? SizedBox(
                                                                    width:
                                                                        240.w,
                                                                    height:
                                                                        20.h,
                                                                    child: ListView.builder(
                                                                      scrollDirection:
                                                                          Axis.horizontal,
                                                                      shrinkWrap:
                                                                          true,
                                                                      itemCount:
                                                                          orderController
                                                                              .orderDetailsData
                                                                              .value
                                                                              .orderItems![index]
                                                                              .itemVariations!
                                                                              .length,
                                                                      itemBuilder: (
                                                                        BuildContext
                                                                        context,
                                                                        i,
                                                                      ) {
                                                                        return Text(
                                                                          index ==
                                                                                  orderController.orderDetailsData.value.orderItems![index].itemVariations!.length -
                                                                                      1
                                                                              ? "${orderController.orderDetailsData.value.orderItems![index].itemVariations![i].variationName} : ${orderController.orderDetailsData.value.orderItems![index].itemVariations![i].name}."
                                                                              : "${orderController.orderDetailsData.value.orderItems![index].itemVariations![i].variationName} : ${orderController.orderDetailsData.value.orderItems![index].itemVariations![i].name}, ",
                                                                          style: TextStyle(
                                                                            fontFamily:
                                                                                'Rubik',
                                                                            fontSize:
                                                                                12.sp,
                                                                            fontWeight:
                                                                                FontWeight.w400,
                                                                            color:
                                                                                AppColor.gray,
                                                                          ),
                                                                          overflow:
                                                                              TextOverflow.ellipsis,
                                                                          maxLines:
                                                                              2,
                                                                        );
                                                                      },
                                                                    ),
                                                                  )
                                                                  : const SizedBox.shrink(),
                                                              SizedBox(
                                                                height: 10.h,
                                                              ),
                                                              Text(
                                                                orderController
                                                                    .orderDetailsData
                                                                    .value
                                                                    .orderItems![index]
                                                                    .totalCurrencyPrice!
                                                                    .toString(),
                                                                style:
                                                                    fontMediumPro,
                                                              ),
                                                            ],
                                                          ),
                                                        ),
                                                      ),
                                                    ],
                                                  ),
                                                ),
                                                Padding(
                                                  padding: EdgeInsets.only(
                                                    left: 10.w,
                                                  ),
                                                  child:
                                                      orderItemInstructionSection(
                                                        index,
                                                      ),
                                                ),
                                                orderController
                                                                .orderDetailsData
                                                                .value
                                                                .orderItems!
                                                                .length -
                                                            1 !=
                                                        index
                                                    ? const Divider()
                                                    : SizedBox(),
                                              ],
                                            );
                                          },
                                        ),
                                      ],
                                    ),
                                  ),
                                  SizedBox(height: 8.h),
                                  Container(
                                    color: AppColor.dividerColor,
                                    height: 1.w,
                                  ),
                                  SizedBox(height: 8.h),
                                  Padding(
                                    padding: EdgeInsets.all(12.r),
                                    child: Container(
                                      decoration: BoxDecoration(
                                        borderRadius: BorderRadius.circular(
                                          12.r,
                                        ),
                                        border: Border.all(
                                          color: AppColor.itembg,
                                        ),
                                      ),
                                      child: Column(
                                        children: [
                                          Padding(
                                            padding: EdgeInsets.all(8.0.r),
                                            child: Row(
                                              children: [
                                                Text(
                                                  'CART_TOTAL'.tr,
                                                  style: fontRegularLite,
                                                ),
                                                const Spacer(),
                                                Text(
                                                  orderController
                                                      .orderDetailsData
                                                      .value
                                                      .cartTotalCurrencyPrice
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
                                                Text(
                                                  'NO_OF_DAYS'.tr,
                                                  style: fontRegularLite,
                                                ),
                                                const Spacer(),
                                                Text(
                                                  orderController
                                                      .orderDetailsData
                                                      .value
                                                      .numberOfDays
                                                      .toString(),
                                                  style: fontRegularLite,
                                                ),
                                              ],
                                            ),
                                          ),
                                          Container(
                                            color: AppColor.dividerColor,
                                            height: 1.h,
                                          ),
                                          Padding(
                                            padding: EdgeInsets.all(8.0.r),
                                            child: Row(
                                              children: [
                                                Text(
                                                  'SUBTOTAL'.tr,
                                                  style: fontRegularLite,
                                                ),
                                                const Spacer(),
                                                Text(
                                                  orderController
                                                      .orderDetailsData
                                                      .value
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
                                                Text(
                                                  'TAX'.tr,
                                                  style: fontRegularLite,
                                                ),
                                                const Spacer(),
                                                Text(
                                                  orderController
                                                      .orderDetailsData
                                                      .value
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
                                                Text(
                                                  'DELIVERY_CHARGE'.tr,
                                                  style: fontRegularLite,
                                                ),
                                                const Spacer(),
                                                Text(
                                                  orderController
                                                      .orderDetailsData
                                                      .value
                                                      .deliveryChargeCurrencyPrice
                                                      .toString(),
                                                  style: fontRegularBoldGreen,
                                                ),
                                              ],
                                            ),
                                          ),
                                          Container(
                                            color: AppColor.dividerColor,
                                            height: 1.h,
                                          ),
                                          Padding(
                                            padding: EdgeInsets.all(8.0.r),
                                            child: Row(
                                              children: [
                                                Text(
                                                  'GRAND_TOTAL'.tr,
                                                  style: fontRegularBold,
                                                ),
                                                const Spacer(),
                                                Text(
                                                  orderController
                                                      .orderDetailsData
                                                      .value
                                                      .totalCurrencyPrice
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
                                  SizedBox(
                                    height:
                                        orderController
                                                    .orderDetailsData
                                                    .value
                                                    .status ==
                                                1
                                            ? 24.h
                                            : 0,
                                  ),
                                  if (orderController
                                          .orderDetailsData
                                          .value
                                          .status ==
                                      1)
                                    Padding(
                                      padding: EdgeInsets.only(
                                        left: 16.w,
                                        right: 16.w,
                                      ),
                                      child: ElevatedButton(
                                        onPressed: () {
                                          Get.dialog(
                                            AlertDialog(
                                              content: SizedBox(
                                                height: 160.h,
                                                child: Padding(
                                                  padding: EdgeInsets.all(8.r),
                                                  child: Column(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment
                                                            .center,
                                                    mainAxisAlignment:
                                                        MainAxisAlignment
                                                            .center,
                                                    children: [
                                                      Text(
                                                        "ARE_YOU_SURE_TO_CANCEL_THIS_ORDER"
                                                            .tr,
                                                        textAlign:
                                                            TextAlign.center,
                                                        style: fontMedium,
                                                      ),
                                                      SizedBox(height: 20.h),
                                                      Row(
                                                        mainAxisAlignment:
                                                            MainAxisAlignment
                                                                .spaceBetween,
                                                        children: [
                                                          Expanded(
                                                            child: ElevatedButton(
                                                              onPressed: () {
                                                                Get.back();
                                                              },
                                                              style: ElevatedButton.styleFrom(
                                                                elevation: 1,
                                                                backgroundColor:
                                                                    AppColor
                                                                        .itembg,
                                                                shape: RoundedRectangleBorder(
                                                                  borderRadius:
                                                                      BorderRadius.circular(
                                                                        24.r,
                                                                      ),
                                                                ),
                                                              ),
                                                              child: Text(
                                                                "No".tr,
                                                                style: TextStyle(
                                                                  fontFamily:
                                                                      'Rubik',
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w500,
                                                                  color:
                                                                      AppColor
                                                                          .primaryColor,
                                                                  fontSize:
                                                                      15.sp,
                                                                ),
                                                              ),
                                                            ),
                                                          ),
                                                          SizedBox(width: 20.w),
                                                          Expanded(
                                                            child: ElevatedButton(
                                                              onPressed: () {
                                                                Get.back();
                                                                orderController
                                                                    .orderCancel(
                                                                      orderController
                                                                          .orderDetailsData
                                                                          .value
                                                                          .id,
                                                                    );
                                                              },
                                                              style: ElevatedButton.styleFrom(
                                                                elevation: 1,
                                                                backgroundColor:
                                                                    AppColor
                                                                        .primaryColor,
                                                                shape: RoundedRectangleBorder(
                                                                  borderRadius:
                                                                      BorderRadius.circular(
                                                                        24.r,
                                                                      ),
                                                                ),
                                                              ),
                                                              child: Text(
                                                                "Yes".tr,
                                                                style: TextStyle(
                                                                  fontFamily:
                                                                      'Rubik',
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w500,
                                                                  fontSize:
                                                                      15.sp,
                                                                ),
                                                              ),
                                                            ),
                                                          ),
                                                        ],
                                                      ),
                                                    ],
                                                  ),
                                                ),
                                              ),
                                            ),
                                            barrierDismissible: false,
                                          );
                                        },
                                        style: ElevatedButton.styleFrom(
                                          elevation: 0,
                                          backgroundColor:
                                              AppColor.deleteBtnColor,
                                          minimumSize: Size(
                                            double.infinity.w,
                                            48.h,
                                          ),
                                          shape: RoundedRectangleBorder(
                                            borderRadius: BorderRadius.circular(
                                              24.r,
                                            ),
                                          ),
                                        ),
                                        child: Text(
                                          "CANCEL_ORDER".tr,
                                          style: fontMedium,
                                        ),
                                      ),
                                    ),
                                  SizedBox(
                                    height:
                                        orderController
                                                    .orderDetailsData
                                                    .value
                                                    .status ==
                                                1
                                            ? 24.h
                                            : 0,
                                  ),
                                ],
                              ),
                            ),
                          ),
                        ],
                      ),
                    ),
                  ),
                ],
              ),
            ),
            orderController.orderDetailsLoader.value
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
    });
  }
}

Widget orderItemInstructionSection(int i) {
  final orderController = Get.find<OrderController>();
  return Column(
    children: [
      orderController.orderDetailsData.value.orderItems![i].instruction !=
                  null &&
              orderController
                  .orderDetailsData
                  .value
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
              SizedBox(
                width: Get.width - 160,
                child: Text(
                  orderController
                      .orderDetailsData
                      .value
                      .orderItems![i]
                      .instruction
                      .toString(),
                  style: TextStyle(
                    fontFamily: 'Rubik',
                    fontSize: 12.sp,
                    fontWeight: FontWeight.w400,
                    color: AppColor.gray,
                  ),
                ),
              ),
            ],
          )
          : const SizedBox.shrink(),
    ],
  );
}

Container orderStatus(status, bgColor, textColor) {
  return Container(
    padding: EdgeInsets.all(4.r),
    decoration: BoxDecoration(
      borderRadius: BorderRadius.all(Radius.circular(10.r)),
      color: bgColor,
    ),
    alignment: Alignment.center,
    child: Text(
      status.toString(),
      style: TextStyle(fontFamily: "Rubik", fontSize: 8.sp, color: textColor),
    ),
  );
}

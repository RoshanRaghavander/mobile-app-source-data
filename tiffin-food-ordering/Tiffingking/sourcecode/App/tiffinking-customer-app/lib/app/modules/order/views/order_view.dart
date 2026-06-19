import 'dart:math';
// ignore: depend_on_referenced_packages
import 'package:flutter/material.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:flutter_svg/svg.dart';
import 'package:get/get.dart';
import 'package:get_storage/get_storage.dart';
import 'package:shimmer/shimmer.dart';
import '../../../../util/constant.dart';
import '../../../../util/style.dart';
import '../../../../widget/loader.dart';
import '../controllers/order_controller.dart';

// ignore: must_be_immutable
class OrderView extends StatefulWidget {
  OrderView({super.key, this.fromHome});
  bool? fromHome;

  @override
  State<OrderView> createState() => _OrderViewState();
}

class _OrderViewState extends State<OrderView> {
  final box = GetStorage();
  @override
  void initState() {
    Get.put(OrderController());
    Get.find<OrderController>().getMyOrderList();
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    return GetBuilder<OrderController>(
      builder:
          (orderController) => Stack(
            children: [
              Scaffold(
                backgroundColor: Colors.white,
                appBar: AppBar(
                  elevation: 0,
                  backgroundColor: Colors.white,
                  leadingWidth: double.infinity,
                  leading: Padding(
                    padding: EdgeInsets.only(
                      left: widget.fromHome! != false ? 16.w : 0,
                      right: widget.fromHome! != false ? 16.w : 0,
                    ),
                    child: Row(
                      children: [
                        widget.fromHome! != true
                            ? IconButton(
                              icon: SvgPicture.asset(Images.back),
                              onPressed: () {
                                Get.back();
                              },
                            )
                            : SizedBox(),
                        SizedBox(width: widget.fromHome! != true ? 12.w : 0),
                        Text(
                          'MY_ORDERS'.tr,
                          style: TextStyle(
                            fontFamily: "Rubik",
                            fontWeight: FontWeight.w600,
                            fontSize: 16.sp,
                            color: Colors.black,
                          ),
                        ),
                      ],
                    ),
                  ),
                ),
                body: RefreshIndicator(
                  color: AppColor.primaryColor,
                  onRefresh: () async {
                    orderController.getMyOrderList();
                  },
                  child: SingleChildScrollView(
                    scrollDirection: Axis.vertical,
                    physics: const BouncingScrollPhysics(),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        SizedBox(height: 20.h),
                        orderController.loader
                            ? activeOrderSectionShimmer()
                            : activeOrderSection(),
                        SizedBox(height: 24.h),
                        orderController.loader
                            ? previousOrdersShimmer()
                            : orderController.previousOrderList.isNotEmpty
                            ? previousOrders()
                            : SizedBox(),
                      ],
                    ),
                  ),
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
  }
}

Widget activeOrderSection() {
  final box = GetStorage();
  return GetBuilder<OrderController>(
    builder:
        (orderController) => Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Padding(
              padding: EdgeInsets.only(left: 18.w, right: 18.w),
              child: Text(
                'ACTIVE_ORDERS'.tr,
                style: fontMedium.copyWith(color: AppColor.activeTxtColor),
              ),
            ),
            SizedBox(height: 14.h),
            Padding(
              padding: EdgeInsets.only(left: 18.w, right: 18.w),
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
                child: Padding(
                  padding: EdgeInsets.all(12.r),
                  child:
                      orderController.activeOrderList.isNotEmpty
                          ? ListView.builder(
                            primary: false,
                            shrinkWrap: true,
                            itemCount: orderController.activeOrderList.length,
                            itemBuilder: (BuildContext context, index) {
                              return Padding(
                                padding: EdgeInsets.only(bottom: 10.w),
                                child: Row(
                                  mainAxisAlignment: MainAxisAlignment.center,
                                  children: [
                                    GestureDetector(
                                      onTap: () async {
                                        orderController.getOrderDetails(
                                          orderController
                                              .activeOrderList[index]
                                              .id!,
                                        );
                                      },
                                      child: Container(
                                        padding: EdgeInsets.only(
                                          top: 5.h,
                                          bottom: 10.h,
                                        ),
                                        decoration: BoxDecoration(
                                          borderRadius: BorderRadius.circular(
                                            16.r,
                                          ),
                                          color: Colors.white,
                                          border: Border.all(
                                            color: AppColor.itembg,
                                          ),
                                        ),
                                        child: Padding(
                                          padding: EdgeInsets.all(12.r),
                                          child: Row(
                                            children: [
                                              SvgPicture.asset(
                                                Images.activeOrder,
                                                width: 32.w,
                                                height: 32.h,
                                                color: AppColor.activeTxtColor,
                                                fit: BoxFit.cover,
                                              ),
                                              SizedBox(width: 10.w),
                                              SizedBox(
                                                width: 225.w,
                                                child: Column(
                                                  crossAxisAlignment:
                                                      CrossAxisAlignment.start,
                                                  children: [
                                                    Padding(
                                                      padding: EdgeInsets.only(
                                                        top: 6.h,
                                                        bottom: 6.h,
                                                      ),
                                                      child: Row(
                                                        children: [
                                                          Text(
                                                            "ORDER_ID".tr,
                                                            style: TextStyle(
                                                              fontSize: 14.sp,
                                                              fontFamily:
                                                                  "Rubik",
                                                              color:
                                                                  Colors.grey,
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w500,
                                                            ),
                                                          ),
                                                          SizedBox(width: 4.w),
                                                          Text(
                                                            '#${orderController.activeOrderList[index].orderSerialNo.toString()}',
                                                            style:
                                                                fontRegularBold,
                                                            maxLines: 1,
                                                            overflow:
                                                                TextOverflow
                                                                    .ellipsis,
                                                          ),
                                                          const Spacer(),
                                                          if (orderController
                                                                  .activeOrderList[index]
                                                                  .status ==
                                                              1)
                                                            orderStatus(
                                                              orderController
                                                                  .activeOrderList[index]
                                                                  .statusName,
                                                              AppColor.pending,
                                                              AppColor
                                                                  .pendingText,
                                                            ),
                                                          if (orderController
                                                                  .activeOrderList[index]
                                                                  .status ==
                                                              4)
                                                            orderStatus(
                                                              orderController
                                                                  .activeOrderList[index]
                                                                  .statusName,
                                                              AppColor
                                                                  .preparing,
                                                              AppColor
                                                                  .preparingText,
                                                            ),
                                                          if (orderController
                                                                  .activeOrderList[index]
                                                                  .status ==
                                                              7)
                                                            orderStatus(
                                                              orderController
                                                                  .activeOrderList[index]
                                                                  .statusName,
                                                              AppColor
                                                                  .activeTxtColor
                                                                  .withValues(
                                                                    alpha: 0.1,
                                                                  ),
                                                              AppColor
                                                                  .activeTxtColor,
                                                            ),
                                                          if (orderController
                                                                  .activeOrderList[index]
                                                                  .status ==
                                                              10)
                                                            orderStatus(
                                                              orderController
                                                                  .activeOrderList[index]
                                                                  .statusName,
                                                              AppColor
                                                                  .primaryColor
                                                                  .withValues(
                                                                    alpha: 0.1,
                                                                  ),
                                                              AppColor
                                                                  .primaryColor,
                                                            ),
                                                          if (orderController
                                                                  .activeOrderList[index]
                                                                  .status ==
                                                              13)
                                                            orderStatus(
                                                              orderController
                                                                  .activeOrderList[index]
                                                                  .statusName,
                                                              AppColor.canceled,
                                                              AppColor.error,
                                                            ),
                                                          if (orderController
                                                                  .activeOrderList[index]
                                                                  .status ==
                                                              16)
                                                            orderStatus(
                                                              orderController
                                                                  .activeOrderList[index]
                                                                  .statusName,
                                                              AppColor.canceled,
                                                              AppColor.error,
                                                            ),
                                                          if (orderController
                                                                  .activeOrderList[index]
                                                                  .status ==
                                                              19)
                                                            orderStatus(
                                                              orderController
                                                                  .activeOrderList[index]
                                                                  .statusName,
                                                              AppColor.canceled,
                                                              AppColor.error,
                                                            ),
                                                        ],
                                                      ),
                                                    ),
                                                    Text(
                                                      orderController
                                                          .activeOrderList[index]
                                                          .orderDatetime
                                                          .toString(),
                                                      style: TextStyle(
                                                        fontFamily: "Rubik",
                                                        fontSize: 12.sp,
                                                        fontWeight:
                                                            FontWeight.w400,
                                                        color: Colors.grey,
                                                      ),
                                                    ),
                                                    SizedBox(height: 4.h),
                                                    orderController
                                                                .activeOrderList[index]
                                                                .orderType ==
                                                            5
                                                        ? Text(
                                                          "DELIVERY".tr,
                                                          style: TextStyle(
                                                            fontSize: 12.sp,
                                                            fontFamily: "Rubik",
                                                            fontWeight:
                                                                FontWeight.w400,
                                                            color:
                                                                AppColor
                                                                    .activeTxtColor,
                                                          ),
                                                        )
                                                        : Text(
                                                          "TAKEAWAY".tr,
                                                          style: TextStyle(
                                                            fontSize: 12.sp,
                                                            fontFamily: "Rubik",
                                                            fontWeight:
                                                                FontWeight.w400,
                                                            color: Colors.grey,
                                                          ),
                                                        ),
                                                    SizedBox(height: 6.h),
                                                    Row(
                                                      children: [
                                                        Text(
                                                          '${"GRAND_TOTAL".tr}: ',
                                                          style:
                                                              const TextStyle(
                                                                fontSize: 14,
                                                                fontFamily:
                                                                    "Rubik",
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w500,
                                                              ),
                                                        ),
                                                        Text(
                                                          orderController
                                                              .activeOrderList[index]
                                                              .totalCurrencyPrice
                                                              .toString(),
                                                          style: fontMediumPro,
                                                        ),
                                                        const Spacer(),
                                                        Text(
                                                          "SEE_ORDER_DETAILS"
                                                              .tr,
                                                          style:
                                                              fontRegularBoldwithColor,
                                                        ),
                                                        SizedBox(width: 8.w),
                                                        box.read(
                                                                  'languageCode',
                                                                ) ==
                                                                'ar'
                                                            ? Transform.rotate(
                                                              angle: pi,
                                                              child: SvgPicture.asset(
                                                                Images
                                                                    .rightArrow,
                                                                width: 10.w,
                                                                height: 10.h,
                                                                fit:
                                                                    BoxFit
                                                                        .cover,
                                                              ),
                                                            )
                                                            : SvgPicture.asset(
                                                              Images.rightArrow,
                                                              width: 10.w,
                                                              height: 10.h,
                                                              fit: BoxFit.cover,
                                                            ),
                                                        SizedBox(width: 6.w),
                                                      ],
                                                    ),
                                                  ],
                                                ),
                                              ),
                                            ],
                                          ),
                                        ),
                                      ),
                                    ),
                                  ],
                                ),
                              );
                            },
                          )
                          : Column(
                            children: [
                              SizedBox(height: 32.h),
                              Image.asset(
                                Images.emptyCart,
                                height: 180.h,
                                width: 187.w,
                              ),
                              SizedBox(height: 24.h),
                              Row(
                                mainAxisAlignment: MainAxisAlignment.center,
                                children: [
                                  Text(
                                    "NO_ACTIVE_OR_PAST_ORDERS_FOUND".tr,
                                    style: fontRegularBoldwithColor.copyWith(
                                      color: Colors.black,
                                    ),
                                  ),
                                ],
                              ),
                            ],
                          ),
                ),
              ),
            ),
          ],
        ),
  );
}

Widget previousOrders() {
  return GetBuilder<OrderController>(
    builder:
        (orderController) => Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Padding(
              padding: EdgeInsets.only(left: 18.w, right: 18.w),
              child: Text(
                'PREVIOUS_ORDERS'.tr,
                style: TextStyle(
                  fontSize: 18.sp,
                  color: AppColor.activeTxtColor,
                  fontWeight: FontWeight.w600,
                ),
              ),
            ),
            SizedBox(height: 14.h),
            Padding(
              padding: EdgeInsets.only(left: 18.w, right: 18.w),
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
                child: Padding(
                  padding: EdgeInsets.all(12.r),
                  child: ListView.builder(
                    primary: false,
                    shrinkWrap: true,
                    itemCount: orderController.previousOrderList.length,
                    itemBuilder: (BuildContext context, index) {
                      return GestureDetector(
                        onTap: () async {
                          orderController.getOrderDetails(
                            orderController.previousOrderList[index].id!,
                          );
                        },
                        child: Padding(
                          padding: EdgeInsets.only(bottom: 10.w),
                          child: Row(
                            mainAxisAlignment: MainAxisAlignment.center,
                            children: [
                              Container(
                                padding: EdgeInsets.only(
                                  top: 5.h,
                                  bottom: 10.h,
                                ),
                                decoration: BoxDecoration(
                                  borderRadius: BorderRadius.circular(16.r),
                                  color: Colors.white,
                                  border: Border.all(color: AppColor.itembg),
                                ),
                                child: Padding(
                                  padding: EdgeInsets.all(12.r),
                                  child: Row(
                                    children: [
                                      SvgPicture.asset(
                                        Images.activeOrder,
                                        color: AppColor.gray,
                                        width: 32.w,
                                        height: 32.h,
                                        fit: BoxFit.cover,
                                      ),
                                      SizedBox(width: 10.w),
                                      SizedBox(
                                        width: 225.w,
                                        child: Column(
                                          crossAxisAlignment:
                                              CrossAxisAlignment.start,
                                          children: [
                                            Padding(
                                              padding: EdgeInsets.only(
                                                top: 6.h,
                                                bottom: 6.h,
                                              ),
                                              child: Row(
                                                children: [
                                                  Text(
                                                    "ORDER_ID".tr,
                                                    style: TextStyle(
                                                      fontSize: 14.sp,
                                                      fontFamily: "Rubik",
                                                      color: Colors.grey,
                                                      fontWeight:
                                                          FontWeight.w500,
                                                    ),
                                                  ),
                                                  SizedBox(width: 4.w),
                                                  Text(
                                                    orderController
                                                        .previousOrderList[index]
                                                        .orderSerialNo
                                                        .toString(),
                                                    style: fontRegularBold,
                                                    maxLines: 1,
                                                    overflow:
                                                        TextOverflow.ellipsis,
                                                  ),
                                                  const Spacer(),
                                                  if (orderController
                                                          .previousOrderList[index]
                                                          .status ==
                                                      1)
                                                    orderStatus(
                                                      orderController
                                                          .previousOrderList[index]
                                                          .statusName,
                                                      AppColor.pending,
                                                      AppColor.pendingText,
                                                    ),
                                                  if (orderController
                                                          .previousOrderList[index]
                                                          .status ==
                                                      4)
                                                    orderStatus(
                                                      orderController
                                                          .previousOrderList[index]
                                                          .statusName,
                                                      AppColor.preparing,
                                                      AppColor.preparingText,
                                                    ),
                                                  if (orderController
                                                          .previousOrderList[index]
                                                          .status ==
                                                      7)
                                                    orderStatus(
                                                      orderController
                                                          .previousOrderList[index]
                                                          .statusName,
                                                      AppColor.activeTxtColor
                                                          .withValues(
                                                            alpha: 0.1,
                                                          ),
                                                      AppColor.activeTxtColor,
                                                    ),

                                                  if (orderController
                                                          .previousOrderList[index]
                                                          .status ==
                                                      10)
                                                    orderStatus(
                                                      orderController
                                                          .previousOrderList[index]
                                                          .statusName,
                                                      AppColor.primaryColor
                                                          .withValues(
                                                            alpha: 0.1,
                                                          ),
                                                      AppColor.primaryColor,
                                                    ),

                                                  if (orderController
                                                          .previousOrderList[index]
                                                          .status ==
                                                      13)
                                                    orderStatus(
                                                      orderController
                                                          .previousOrderList[index]
                                                          .statusName,
                                                      AppColor.canceled,
                                                      AppColor.error,
                                                    ),
                                                  if (orderController
                                                          .previousOrderList[index]
                                                          .status ==
                                                      16)
                                                    orderStatus(
                                                      orderController
                                                          .previousOrderList[index]
                                                          .statusName,
                                                      AppColor.canceled,
                                                      AppColor.error,
                                                    ),
                                                  if (orderController
                                                          .previousOrderList[index]
                                                          .status ==
                                                      19)
                                                    orderStatus(
                                                      orderController
                                                          .previousOrderList[index]
                                                          .statusName,
                                                      AppColor.canceled,
                                                      AppColor.error,
                                                    ),
                                                ],
                                              ),
                                            ),
                                            Text(
                                              orderController
                                                  .previousOrderList[index]
                                                  .orderDatetime
                                                  .toString(),
                                              style: TextStyle(
                                                fontFamily: "Rubik",
                                                fontSize: 12.sp,
                                                fontWeight: FontWeight.w400,
                                                color: Colors.grey,
                                              ),
                                            ),
                                            SizedBox(height: 4.h),
                                            orderController
                                                        .previousOrderList[index]
                                                        .orderType ==
                                                    5
                                                ? Text(
                                                  "Delivery".tr,
                                                  style: TextStyle(
                                                    fontSize: 12.sp,
                                                    fontFamily: "Rubik",
                                                    fontWeight: FontWeight.w400,
                                                    color:
                                                        AppColor.activeTxtColor,
                                                  ),
                                                )
                                                : Text(
                                                  "Takeaway".tr,
                                                  style: TextStyle(
                                                    fontSize: 12.sp,
                                                    fontFamily: "Rubik",
                                                    fontWeight: FontWeight.w400,
                                                    color: Colors.grey,
                                                  ),
                                                ),
                                            SizedBox(height: 6.h),
                                            Row(
                                              children: [
                                                Text(
                                                  '${"GRAND_TOTAL".tr}: ',
                                                  style: const TextStyle(
                                                    fontSize: 14,
                                                    fontFamily: "Rubik",
                                                    fontWeight: FontWeight.w500,
                                                  ),
                                                ),
                                                Text(
                                                  orderController
                                                      .previousOrderList[index]
                                                      .totalCurrencyPrice
                                                      .toString(),
                                                  style: fontMediumPro,
                                                ),
                                                const Spacer(),
                                                Text(
                                                  "SEE_ORDER_DETAILS".tr,
                                                  style:
                                                      fontRegularBoldwithColor,
                                                ),
                                                SizedBox(width: 8.w),
                                                SvgPicture.asset(
                                                  Images.rightArrow,
                                                  width: 10.w,
                                                  height: 10.h,
                                                  fit: BoxFit.cover,
                                                ),
                                                SizedBox(width: 6.w),
                                              ],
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
                    },
                  ),
                ),
              ),
            ),
          ],
        ),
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

//shimmer section
Widget activeOrderSectionShimmer() {
  return Column(
    crossAxisAlignment: CrossAxisAlignment.start,
    children: [
      Padding(
        padding: const EdgeInsets.only(left: 16),
        child: Shimmer.fromColors(
          baseColor: Colors.grey[200]!,
          highlightColor: Colors.grey[300]!,
          child: Container(
            height: 30.h,
            width: 150.w,
            decoration: BoxDecoration(
              borderRadius: BorderRadius.circular(16.r),
              color: Colors.white,
            ),
          ),
        ),
      ),
      SizedBox(height: 14.h),
      Shimmer.fromColors(
        baseColor: Colors.grey[200]!,
        highlightColor: Colors.grey[300]!,
        child: Padding(
          padding: EdgeInsets.only(left: 8.w, right: 8.w),
          child: Row(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Container(
                height: 96.h,
                width: 328.w,
                padding: EdgeInsets.only(top: 5.h, bottom: 10.h),
                decoration: BoxDecoration(
                  borderRadius: BorderRadius.circular(16.r),
                  color: Colors.white,
                  border: Border.all(color: AppColor.itembg),
                ),
              ),
            ],
          ),
        ),
      ),
    ],
  );
}

Widget previousOrdersShimmer() {
  return Column(
    crossAxisAlignment: CrossAxisAlignment.start,
    children: [
      Padding(
        padding: const EdgeInsets.only(left: 16),
        child: Shimmer.fromColors(
          baseColor: Colors.grey[200]!,
          highlightColor: Colors.grey[300]!,
          child: Container(
            height: 30.h,
            width: 150.w,
            decoration: BoxDecoration(
              borderRadius: BorderRadius.circular(16.r),
              color: Colors.white,
            ),
          ),
        ),
      ),
      SizedBox(height: 12.h),
      ListView.builder(
        primary: false,
        shrinkWrap: true,
        itemCount: 6,
        itemBuilder: (BuildContext context, index) {
          return Shimmer.fromColors(
            baseColor: Colors.grey[200]!,
            highlightColor: Colors.grey[300]!,
            child: Padding(
              padding: EdgeInsets.only(left: 8.w, right: 8.w, bottom: 12.h),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Container(
                    height: 96.h,
                    width: 328.w,
                    padding: EdgeInsets.only(top: 5.h, bottom: 10.h),
                    decoration: BoxDecoration(
                      borderRadius: BorderRadius.circular(16.r),
                      color: Colors.white,
                      border: Border.all(color: AppColor.itembg),
                    ),
                  ),
                ],
              ),
            ),
          );
        },
      ),
    ],
  );
}

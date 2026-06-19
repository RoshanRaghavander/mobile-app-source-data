// ignore_for_file: use_build_context_synchronously

import 'package:flutter/material.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:flutter_svg/svg.dart';
import 'package:get/get.dart';
import '../../../../util/constant.dart';
import '../../../../util/style.dart';
import '../../../../widgets/category_shimmer.dart';
import '../../../../widgets/order_shimmer.dart';
import '../controllers/home_controller.dart';
import 'empty_order_widget.dart';
import 'order_status_widget.dart';

class ActiveOrder extends StatefulWidget {
  const ActiveOrder({super.key});

  @override
  State<ActiveOrder> createState() => _ActiveOrderState();
}

class _ActiveOrderState extends State<ActiveOrder> {
  @override
  Widget build(BuildContext context) {
    return GetBuilder<HomeController>(
      builder:
          (homeController) => Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text("TODAYS_ORDERS".tr, style: fontMedium),
              SizedBox(height: 8.h),
              SizedBox(
                height: 40.h,
                child:
                    homeController.menuLoader == true
                        ? categoryShimmer()
                        : ListView.builder(
                          shrinkWrap: true,
                          scrollDirection: Axis.horizontal,
                          itemCount: homeController.categoryDataList.length,
                          itemBuilder: (context, index) {
                            return Padding(
                              padding: EdgeInsets.only(right: 12.w),
                              child: GestureDetector(
                                onTap: () {
                                  setState(() {
                                    homeController.selectedIndex = index;
                                    homeController.getOrderList(
                                      categoryID:
                                          homeController
                                              .categoryDataList[index]
                                              .id ??
                                          0,
                                    );
                                  });
                                },
                                child: Container(
                                  decoration: BoxDecoration(
                                    borderRadius: BorderRadius.circular(8.r),
                                    color:
                                        homeController.selectedIndex == index
                                            ? AppColor.primaryColor.withValues(
                                              alpha: 0.2,
                                            )
                                            : AppColor.dividerColor,
                                  ),
                                  child: Padding(
                                    padding: EdgeInsets.symmetric(
                                      horizontal: 16.w,
                                      vertical: 8.h,
                                    ),
                                    child: Center(
                                      child: Text(
                                        homeController
                                            .categoryDataList[index]
                                            .name
                                            .toString(),
                                        style: TextStyle(
                                          fontSize: 14.sp,
                                          color:
                                              homeController.selectedIndex ==
                                                      index
                                                  ? AppColor.primaryColor
                                                  : null,
                                          fontWeight: FontWeight.w500,
                                          fontFamily: "Rubik",
                                        ),
                                      ),
                                    ),
                                  ),
                                ),
                              ),
                            );
                          },
                        ),
              ),
              SizedBox(height: 16.h),
              homeController.activeloader == false
                  ? homeController.activeOrderList.isNotEmpty
                      ? ListView.builder(
                        physics: const NeverScrollableScrollPhysics(),
                        shrinkWrap: true,
                        scrollDirection: Axis.vertical,
                        itemCount: homeController.activeOrderList.length,
                        itemBuilder: (BuildContext context, index) {
                          return Padding(
                            padding: EdgeInsets.only(top: 16.h),
                            child: Container(
                              width: double.infinity,
                              decoration: BoxDecoration(
                                borderRadius: BorderRadius.circular(16.r),
                                color: Colors.white,
                                boxShadow: [
                                  BoxShadow(
                                    color: AppColor.itembg.withValues(
                                      alpha: 0.8,
                                    ),
                                    offset: const Offset(0.0, 0.0),
                                    blurRadius: 15.r,
                                    spreadRadius: 0.5,
                                  ),
                                ],
                              ),
                              child: Padding(
                                padding: EdgeInsets.all(12.r),
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Row(
                                      children: [
                                        Text(
                                          "ORDER_ID".tr,
                                          style: TextStyle(
                                            fontSize: 14.sp,
                                            fontWeight: FontWeight.w500,
                                            fontFamily: "Rubik",
                                          ),
                                        ),
                                        SizedBox(width: 5.w),
                                        Text(
                                          "#${homeController.activeOrderList[index].orderSerialNo}",
                                          style: fontRegularBold.copyWith(
                                            color: AppColor.activeTxtColor,
                                          ),
                                          maxLines: 1,
                                          overflow: TextOverflow.ellipsis,
                                        ),
                                        SizedBox(width: 16.w),

                                        if (homeController
                                                .activeOrderList[index]
                                                .status ==
                                            1)
                                          orderStatus(
                                            homeController
                                                .activeOrderList[index]
                                                .statusName,
                                            AppColor.pending,
                                            AppColor.pendingText,
                                          ),
                                        if (homeController
                                                .activeOrderList[index]
                                                .status ==
                                            4)
                                          orderStatus(
                                            homeController
                                                .activeOrderList[index]
                                                .statusName,
                                            AppColor.preparing,
                                            AppColor.preparingText,
                                          ),
                                        if (homeController
                                                .activeOrderList[index]
                                                .status ==
                                            7)
                                          orderStatus(
                                            homeController
                                                .activeOrderList[index]
                                                .statusName,
                                            AppColor.activeTxtColor.withValues(
                                              alpha: 0.1,
                                            ),
                                            AppColor.activeTxtColor,
                                          ),

                                        if (homeController
                                                .activeOrderList[index]
                                                .status ==
                                            10)
                                          orderStatus(
                                            homeController
                                                .activeOrderList[index]
                                                .statusName,
                                            AppColor.primaryColor.withValues(
                                              alpha: 0.1,
                                            ),
                                            AppColor.primaryColor,
                                          ),

                                        if (homeController
                                                .activeOrderList[index]
                                                .status ==
                                            13)
                                          orderStatus(
                                            homeController
                                                .activeOrderList[index]
                                                .statusName,
                                            AppColor.canceled,
                                            AppColor.error,
                                          ),
                                        if (homeController
                                                .activeOrderList[index]
                                                .status ==
                                            16)
                                          orderStatus(
                                            homeController
                                                .activeOrderList[index]
                                                .statusName,
                                            AppColor.canceled,
                                            AppColor.error,
                                          ),
                                        if (homeController
                                                .activeOrderList[index]
                                                .status ==
                                            19)
                                          orderStatus(
                                            homeController
                                                .activeOrderList[index]
                                                .statusName,
                                            AppColor.canceled,
                                            AppColor.error,
                                          ),
                                      ],
                                    ),
                                    SizedBox(height: 4.h),
                                    Text(
                                      homeController
                                          .activeOrderList[index]
                                          .deliveryDate!,
                                      style: TextStyle(
                                        fontSize: 12.sp,
                                        fontFamily: 'Rubik',
                                        fontWeight: FontWeight.w400,
                                        color: Colors.grey,
                                      ),
                                    ),
                                    SizedBox(height: 16.h),
                                    Row(
                                      crossAxisAlignment:
                                          CrossAxisAlignment.center,
                                      children: [
                                        SvgPicture.asset(
                                          Images.building,
                                          width: 18.w,
                                          height: 18.h,
                                          fit: BoxFit.contain,
                                        ),
                                        SizedBox(width: 4.w),
                                        SizedBox(
                                          width: 270.w,
                                          child: Text(
                                            homeController
                                                    .activeOrderList[index]
                                                    .orderAddress
                                                    ?.name ??
                                                "",
                                            style: TextStyle(
                                              fontSize: 12.sp,
                                              fontFamily: 'Rubik',
                                              fontWeight: FontWeight.w400,
                                            ),
                                            overflow: TextOverflow.ellipsis,
                                            maxLines: 2,
                                          ),
                                        ),
                                      ],
                                    ),
                                    SizedBox(height: 12.h),
                                    Row(
                                      crossAxisAlignment:
                                          CrossAxisAlignment.center,
                                      children: [
                                        SvgPicture.asset(
                                          Images.iconLocation,
                                          width: 18.w,
                                          height: 18.h,
                                          fit: BoxFit.contain,
                                        ),
                                        SizedBox(width: 4.w),
                                        SizedBox(
                                          width: 270.w,
                                          child: Text(
                                            homeController
                                                    .activeOrderList[index]
                                                    .orderAddress
                                                    ?.address ??
                                                "",
                                            style: TextStyle(
                                              fontSize: 12.sp,
                                              fontFamily: 'Rubik',
                                              fontWeight: FontWeight.w400,
                                            ),
                                            overflow: TextOverflow.ellipsis,
                                            maxLines: 2,
                                          ),
                                        ),
                                      ],
                                    ),
                                    SizedBox(height: 16.h),
                                    GestureDetector(
                                      onTap: () {
                                        homeController.getOrderDetails(
                                          id:
                                              homeController
                                                  .activeOrderList[index]
                                                  .id!,
                                        );
                                      },
                                      child: Container(
                                        height: 36.h,
                                        width: double.infinity,
                                        decoration: BoxDecoration(
                                          borderRadius: BorderRadius.circular(
                                            16.r,
                                          ),
                                          border: Border.all(
                                            color: AppColor.itembg,
                                          ),
                                        ),
                                        child: Center(
                                          child: Text(
                                            "SEE_DETAILS".tr,
                                            style: fontRegularBold,
                                          ),
                                        ),
                                      ),
                                    ),
                                  ],
                                ),
                              ),
                            ),
                          );
                        },
                      )
                      : const EmptyActiveOrder()
                  : orderShimmer(),
            ],
          ),
    );
  }
}

import 'package:flutter/material.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:flutter_svg/svg.dart';
import 'package:get/get.dart';
import '../../../../util/constant.dart';
import '../../../../util/style.dart';
import '../../../../widgets/category_shimmer.dart';
import '../../../../widgets/order_shimmer.dart';
import '../../home/controllers/home_controller.dart';
import '../../home/widget/empty_order_widget.dart';
import '../../home/widget/order_status_widget.dart';

class HistoryView extends StatefulWidget {
  const HistoryView({super.key});

  @override
  State<HistoryView> createState() => _HistoryViewState();
}

class _HistoryViewState extends State<HistoryView> {
  final homeController = Get.put(HomeController());
  @override
  void initState() {
    homeController.selectedIndex = 0;
    homeController.getCategoryList();
    if (homeController.categoryDataList.isNotEmpty) {
      homeController.getOrderHistoryList(
        categoryID: homeController.categoryDataList[0].id ?? 0,
      );
    } else {
      homeController.getOrderHistoryList(categoryID: 0);
    }
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    return GetBuilder<HomeController>(
      builder:
          (homeController) => SafeArea(
            child: Stack(
              children: [
                Scaffold(
                  backgroundColor: Colors.white,
                  appBar: AppBar(
                    title: Text(
                      "ORDER_HISTORY".tr,
                      style: TextStyle(
                        fontFamily: 'Rubik',
                        fontWeight: FontWeight.w600,
                        color: Colors.black,
                        fontSize: 16.sp,
                      ),
                    ),
                    centerTitle: false,
                    elevation: 0,
                    backgroundColor: Colors.white,
                  ),
                  body: RefreshIndicator(
                    color: AppColor.primaryColor,
                    onRefresh: () async {
                      if (homeController.categoryDataList.isNotEmpty) {
                        homeController.getOrderHistoryList(
                          categoryID:
                              homeController.categoryDataList[0].id ?? 0,
                        );
                      } else {
                        homeController.getOrderHistoryList(categoryID: 0);
                      }
                      homeController.selectedIndex = 0;
                    },
                    child: SingleChildScrollView(
                      physics: AlwaysScrollableScrollPhysics(),
                      primary: false,
                      scrollDirection: Axis.vertical,
                      child: Padding(
                        padding: EdgeInsets.symmetric(horizontal: 16.w),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            SizedBox(height: 8.h),
                            SizedBox(
                              height: 40.h,
                              child:
                                  homeController.menuLoader == true
                                      ? categoryShimmer()
                                      : ListView.builder(
                                        shrinkWrap: true,
                                        scrollDirection: Axis.horizontal,
                                        itemCount:
                                            homeController
                                                .categoryDataList
                                                .length,
                                        itemBuilder: (context, index) {
                                          return Padding(
                                            padding: EdgeInsets.only(
                                              right: 12.w,
                                            ),
                                            child: GestureDetector(
                                              onTap: () {
                                                setState(() {
                                                  homeController.selectedIndex =
                                                      index;
                                                  homeController
                                                      .getOrderHistoryList(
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
                                                  borderRadius:
                                                      BorderRadius.circular(
                                                        8.r,
                                                      ),
                                                  color:
                                                      homeController
                                                                  .selectedIndex ==
                                                              index
                                                          ? AppColor
                                                              .primaryColor
                                                              .withValues(
                                                                alpha: 0.2,
                                                              )
                                                          : AppColor
                                                              .dividerColor,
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
                                                            homeController
                                                                        .selectedIndex ==
                                                                    index
                                                                ? AppColor
                                                                    .primaryColor
                                                                : null,
                                                        fontWeight:
                                                            FontWeight.w500,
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
                            orderHistorySection(),
                          ],
                        ),
                      ),
                    ),
                  ),
                ),
              ],
            ),
          ),
    );
  }

  Widget orderHistorySection() {
    return GetBuilder<HomeController>(
      builder:
          (homeController) =>
              homeController.historyloader == false
                  ? homeController.previousOrderList.isNotEmpty
                      ? ListView.builder(
                        physics: NeverScrollableScrollPhysics(),
                        shrinkWrap: true,
                        scrollDirection: Axis.vertical,
                        itemCount: homeController.previousOrderList.length,
                        itemBuilder: (BuildContext context, index) {
                          return Padding(
                            padding: EdgeInsets.only(bottom: 16.h),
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
                                    spreadRadius: 0.r,
                                  ),
                                ],
                              ),
                              child: Padding(
                                padding: EdgeInsets.all(10.r),
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Row(
                                      children: [
                                        Text(
                                          "ORDER_ID".tr,
                                          style: TextStyle(
                                            fontFamily: 'Rubik',
                                            fontSize: 14.sp,
                                            fontWeight: FontWeight.w500,
                                          ),
                                        ),
                                        SizedBox(width: 5.w),
                                        Text(
                                          "#${homeController.previousOrderList[index].orderSerialNo!}",
                                          style: TextStyle(
                                            fontFamily: 'Rubik',
                                            fontWeight: FontWeight.w500,
                                            fontSize: 14.sp,
                                            color: AppColor.darkBlue,
                                          ),
                                          maxLines: 1,
                                          overflow: TextOverflow.ellipsis,
                                        ),
                                        SizedBox(width: 16.w),

                                        Column(
                                          children: [
                                            if (homeController
                                                    .previousOrderList[index]
                                                    .status ==
                                                4)
                                              orderStatus(
                                                homeController
                                                    .previousOrderList[index]
                                                    .statusName,
                                                AppColor.preparing,
                                                AppColor.preparingText,
                                              ),
                                            if (homeController
                                                    .previousOrderList[index]
                                                    .status ==
                                                7)
                                              orderStatus(
                                                homeController
                                                    .previousOrderList[index]
                                                    .statusName,
                                                AppColor.preparing,
                                                AppColor.preparingText,
                                              ),

                                            if (homeController
                                                    .previousOrderList[index]
                                                    .status ==
                                                10)
                                              orderStatus(
                                                homeController
                                                    .previousOrderList[index]
                                                    .statusName,
                                                AppColor.preparing,
                                                AppColor.preparingText,
                                              ),
                                            if (homeController
                                                    .previousOrderList[index]
                                                    .status ==
                                                13)
                                              orderStatus(
                                                homeController
                                                    .previousOrderList[index]
                                                    .statusName,
                                                AppColor.canceled,
                                                AppColor.error,
                                              ),
                                            if (homeController
                                                    .previousOrderList[index]
                                                    .status ==
                                                16)
                                              orderStatus(
                                                homeController
                                                    .previousOrderList[index]
                                                    .statusName,
                                                AppColor.canceled,
                                                AppColor.error,
                                              ),
                                            if (homeController
                                                    .previousOrderList[index]
                                                    .status ==
                                                19)
                                              orderStatus(
                                                homeController
                                                    .previousOrderList[index]
                                                    .statusName,
                                                AppColor.canceled,
                                                AppColor.error,
                                              ),
                                            if (homeController
                                                    .previousOrderList[index]
                                                    .status ==
                                                22)
                                              orderStatus(
                                                homeController
                                                    .previousOrderList[index]
                                                    .statusName,
                                                AppColor.canceled,
                                                AppColor.error,
                                              ),
                                          ],
                                        ),
                                      ],
                                    ),
                                    SizedBox(height: 4.h),
                                    Text(
                                      homeController
                                          .previousOrderList[index]
                                          .orderDatetime!,
                                      style: TextStyle(
                                        fontFamily: 'Rubik',
                                        fontSize: 12.sp,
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
                                                    .previousOrderList[index]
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
                                                    .previousOrderList[index]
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
                                                  .previousOrderList[index]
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
                      : const EmptyOrder()
                  : orderShimmer(),
    );
  }
}

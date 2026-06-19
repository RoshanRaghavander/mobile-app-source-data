import 'package:flutter/material.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:flutter_svg/svg.dart';
import 'package:get/get.dart';
import 'package:shimmer/shimmer.dart';
import '../../../../util/constant.dart';
import '../../../../util/style.dart';
import '../../../../widgets/loader.dart';
import '../controllers/home_controller.dart';
import '../widget/active_order_widget.dart';

class HomeView extends StatefulWidget {
  const HomeView({super.key});

  @override
  State<HomeView> createState() => _HomeViewState();
}

class _HomeViewState extends State<HomeView> {
  final homeController = Get.put(HomeController());
  @override
  void initState() {
    homeController.selectedIndex = 0;
    homeController.getCategoryList();
    homeController.getOrderCount();

    if (homeController.categoryDataList.isNotEmpty) {
      homeController.getOrderList(
        categoryID: homeController.categoryDataList[0].id ?? 0,
      );
    } else {
      homeController.getOrderList(categoryID: 0);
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
                    leadingWidth: 100.w,
                    leading: Padding(
                      padding: EdgeInsets.only(left: 16.w, right: 16.w),
                      child: Image.asset(Images.logo, width: 85.w),
                    ),
                    centerTitle: false,
                    elevation: 0,
                    backgroundColor: Colors.white,
                  ),
                  body: RefreshIndicator(
                    color: AppColor.primaryColor,
                    onRefresh: () async {
                      homeController.getCategoryList();
                      homeController.selectedIndex = 0;
                      if (homeController.categoryDataList.isNotEmpty) {
                        homeController.getOrderList(
                          categoryID:
                              homeController.categoryDataList[0].id ?? 0,
                        );
                      } else {
                        homeController.getOrderList(categoryID: 0);
                      }
                      homeController.getOrderCount();
                    },
                    child: SingleChildScrollView(
                      physics: const AlwaysScrollableScrollPhysics(),
                      scrollDirection: Axis.vertical,
                      child: Padding(
                        padding: EdgeInsets.symmetric(horizontal: 16.w),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            homeController.orderCountLoader
                                ? Row(
                                  children: [
                                    Expanded(
                                      flex: 1,
                                      child: Shimmer.fromColors(
                                        baseColor: Colors.grey[200]!,
                                        highlightColor: Colors.grey[300]!,
                                        child: Container(
                                          height: 132.h,
                                          width: 156.w,
                                          decoration: BoxDecoration(
                                            color: AppColor.cardGreen,
                                            borderRadius: BorderRadius.circular(
                                              16,
                                            ),
                                          ),
                                        ),
                                      ),
                                    ),
                                    SizedBox(width: 16.w),
                                    Expanded(
                                      flex: 1,
                                      child: Shimmer.fromColors(
                                        baseColor: Colors.grey[200]!,
                                        highlightColor: Colors.grey[300]!,
                                        child: Container(
                                          height: 132.h,
                                          width: 156.w,
                                          decoration: BoxDecoration(
                                            color: AppColor.cardGreen,
                                            borderRadius: BorderRadius.circular(
                                              16,
                                            ),
                                          ),
                                        ),
                                      ),
                                    ),
                                  ],
                                )
                                : Row(
                                  children: [
                                    Expanded(
                                      flex: 1,
                                      child: Container(
                                        height: 132.h,
                                        width: 156.w,
                                        decoration: BoxDecoration(
                                          color: AppColor.cardGreen,
                                          borderRadius: BorderRadius.circular(
                                            16,
                                          ),
                                        ),
                                        child: Padding(
                                          padding: const EdgeInsets.symmetric(
                                            vertical: 16,
                                          ),
                                          child: Column(
                                            mainAxisAlignment:
                                                MainAxisAlignment.spaceAround,
                                            crossAxisAlignment:
                                                CrossAxisAlignment.center,
                                            children: [
                                              SvgPicture.asset(
                                                Images.iconOrderComplete,
                                                width: 32.w,
                                                height: 32.h,
                                                fit: BoxFit.contain,
                                              ),
                                              homeController
                                                          .countData
                                                          .totalPending ==
                                                      null
                                                  ? Text("0", style: fontBold)
                                                  : Text(
                                                    homeController
                                                        .countData
                                                        .totalPending
                                                        .toString(),
                                                    style: fontBold,
                                                  ),
                                              Text(
                                                "PENDING_DELIVERIES".tr,
                                                style: fontRegularPro,
                                              ),
                                            ],
                                          ),
                                        ),
                                      ),
                                    ),
                                    SizedBox(width: 16.w),
                                    Expanded(
                                      flex: 1,
                                      child: Container(
                                        height: 132.h,
                                        width: 156.w,
                                        decoration: BoxDecoration(
                                          color: AppColor.cardsky,
                                          borderRadius: BorderRadius.circular(
                                            16,
                                          ),
                                        ),
                                        child: Padding(
                                          padding: const EdgeInsets.symmetric(
                                            vertical: 16,
                                          ),
                                          child: Column(
                                            mainAxisAlignment:
                                                MainAxisAlignment.spaceAround,
                                            crossAxisAlignment:
                                                CrossAxisAlignment.center,
                                            children: [
                                              SvgPicture.asset(
                                                Images.iconReturnDelivery,
                                                width: 32.w,
                                                height: 32.h,
                                                fit: BoxFit.contain,
                                              ),
                                              homeController
                                                          .countData
                                                          .totalDelivered ==
                                                      null
                                                  ? Text("0", style: fontBold)
                                                  : Text(
                                                    homeController
                                                        .countData
                                                        .totalDelivered
                                                        .toString(),
                                                    style: fontBold,
                                                  ),
                                              Text(
                                                "DELIVERED_TODAY".tr,
                                                style: fontRegularPro,
                                              ),
                                            ],
                                          ),
                                        ),
                                      ),
                                    ),
                                  ],
                                ),
                            SizedBox(height: 24.h),
                            const ActiveOrder(),
                          ],
                        ),
                      ),
                    ),
                  ),
                ),
                homeController.orderDetailsLoader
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
          ),
    );
  }
}

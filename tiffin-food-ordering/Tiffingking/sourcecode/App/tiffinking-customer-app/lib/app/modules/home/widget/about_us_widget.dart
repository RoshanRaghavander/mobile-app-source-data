import 'package:cached_network_image/cached_network_image.dart';
import 'package:flutter/material.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:get/get.dart';
import 'package:shimmer/shimmer.dart';
import 'package:flutter_staggered_grid_view/flutter_staggered_grid_view.dart';
import '../../../../util/constant.dart';
import '../controllers/home_controller.dart';

Widget aboutUsWidget() {
  return GetBuilder<HomeController>(
    builder:
        (homeController) => Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            SizedBox(height: 30.h),
            Text(
              'ABOUT_US'.tr,
              style: TextStyle(
                fontFamily: 'Rubik',
                fontWeight: FontWeight.w500,
                fontSize: 14.sp,
                color: AppColor.primaryColor,
              ),
            ),
            SizedBox(height: 4.h),
            Text(
              homeController.aboutUsData.data?.title ?? '',
              style: TextStyle(
                fontFamily: 'Rubik',
                fontWeight: FontWeight.w500,
                fontSize: 18.sp,
                color: Colors.black,
              ),
            ),
            SizedBox(height: 12.h),
            Text(
              homeController.aboutUsData.data?.description ?? '',
              style: TextStyle(
                fontFamily: 'Rubik',
                fontWeight: FontWeight.w400,
                fontSize: 14.sp,
                color: AppColor.fontColor,
              ),
            ),
            SizedBox(height: 30.h),
            Center(
              child: CachedNetworkImage(
                imageUrl: homeController.aboutUsData.data?.image ?? '',
                imageBuilder:
                    (context, imageProvider) => Container(
                      height: 350.h,
                      width: double.infinity,
                      decoration: BoxDecoration(
                        image: DecorationImage(
                          image: imageProvider,
                          fit: BoxFit.fill,
                        ),
                      ),
                    ),
                placeholder:
                    (context, url) => Shimmer.fromColors(
                      baseColor: Colors.grey[300]!,
                      highlightColor: Colors.grey[400]!,
                      child: Container(
                        height: 350.h,
                        width: double.infinity,
                        color: Colors.grey,
                      ),
                    ),
                errorWidget: (context, url, error) => const Icon(Icons.error),
              ),
            ),
            SizedBox(height: 30.h),
            Text(
              'WHY_TIFFINKING_IS_BEST'.tr,
              style: TextStyle(
                fontFamily: 'Rubik',
                fontWeight: FontWeight.w600,
                fontSize: 18.sp,
                color: AppColor.fontColor,
              ),
            ),
            SizedBox(height: 24.h),
            StaggeredGridView.countBuilder(
              physics: const NeverScrollableScrollPhysics(),
              shrinkWrap: true,
              crossAxisCount: 2,
              mainAxisSpacing: 12.h,
              crossAxisSpacing: 12.w,
              itemCount: homeController.whyBestDataList.length,
              staggeredTileBuilder: (int index) => const StaggeredTile.fit(1),
              itemBuilder: (BuildContext context, int index) {
                return Column(
                  children: [
                    CachedNetworkImage(
                      imageUrl: homeController.whyBestDataList[index].image!,
                      imageBuilder:
                          (context, imageProvider) => Container(
                            height: 48.h,
                            width: 48.w,
                            decoration: BoxDecoration(
                              image: DecorationImage(
                                image: imageProvider,
                                fit: BoxFit.fill,
                              ),
                            ),
                          ),
                      placeholder:
                          (context, url) => Shimmer.fromColors(
                            // ignore: sort_child_properties_last
                            child: Container(
                              height: 48.h,
                              width: 48.w,
                              color: Colors.grey,
                            ),
                            baseColor: Colors.grey[300]!,
                            highlightColor: Colors.grey[400]!,
                          ),
                      errorWidget:
                          (context, url, error) => const Icon(Icons.error),
                    ),
                    SizedBox(height: 12.h),
                    Text(
                      homeController.whyBestDataList[index].title.toString(),
                      textAlign: TextAlign.center,
                      style: TextStyle(
                        fontFamily: 'Rubik',
                        fontWeight: FontWeight.w600,
                        fontSize: 14.sp,
                        color: AppColor.fontColor,
                      ),
                    ),
                    SizedBox(height: 4.h),
                    Text(
                      homeController.whyBestDataList[index].description
                          .toString(),
                      textAlign: TextAlign.center,
                      style: TextStyle(
                        fontFamily: 'Rubik',
                        fontWeight: FontWeight.w400,
                        fontSize: 10.sp,
                        color: AppColor.fontColor,
                      ),
                    ),
                  ],
                );
              },
            ),
            SizedBox(height: 30.h),
          ],
        ),
  );
}

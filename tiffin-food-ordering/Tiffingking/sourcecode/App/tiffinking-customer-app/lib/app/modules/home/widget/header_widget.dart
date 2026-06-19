import 'package:cached_network_image/cached_network_image.dart';
import 'package:flutter/material.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:get/get.dart';
import 'package:shimmer/shimmer.dart';
import '../../../../util/constant.dart';
import '../controllers/home_controller.dart';

Widget headerWidget() {
  return GetBuilder<HomeController>(
    builder:
        (homeController) => Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Text(
            //   homeController.bannerData.data?.title ?? '',
            //   style: TextStyle(
            //     fontFamily: 'Rubik',
            //     fontWeight: FontWeight.w600,
            //     fontSize: 18.sp,
            //     color: AppColor.fontColor,
            //   ),
            // ),
            RichText(
              text: TextSpan(
                style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                children: [
                  TextSpan(
                    text: homeController.firstHalf,
                    style: TextStyle(
                      fontFamily: 'Rubik',
                      fontWeight: FontWeight.w600,
                      fontSize: 18.sp,
                      color: AppColor.fontColor,
                    ),
                  ),
                  TextSpan(
                    text: homeController.secondHalf,
                    style: TextStyle(
                      fontFamily: 'Rubik',
                      fontWeight: FontWeight.w600,
                      fontSize: 18.sp,
                      color: AppColor.primaryColor,
                    ),
                  ),
                ],
              ),
            ),
            SizedBox(height: 12.h),
            Text(
              homeController.bannerData.data?.description ?? '',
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
                imageUrl: homeController.bannerData.data?.image ?? '',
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
          ],
        ),
  );
}

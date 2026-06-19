import 'package:cached_network_image/cached_network_image.dart';
import 'package:flutter/material.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:tiffinking/app/modules/home/controllers/home_controller.dart';
import 'package:get/get.dart';
import 'package:shimmer/shimmer.dart';

import '../../../../util/constant.dart';

Widget imageGalleryWidget() {
  final List<double> imageHeights = [162.h, 260.h, 255.h, 160.h, 205.h, 160.h];
  return GetBuilder<HomeController>(
    builder:
        (homeController) => Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Center(
              child: Text(
                'IMAGE_GALLERY'.tr,
                style: TextStyle(
                  fontFamily: 'Rubik',
                  fontWeight: FontWeight.w600,
                  fontSize: 18.sp,
                  color: AppColor.fontColor,
                ),
              ),
            ),
            SizedBox(height: 16.h),
            ListView.builder(
              scrollDirection: Axis.vertical,
              itemCount: homeController.imageList.length,
              shrinkWrap: true,
              padding: EdgeInsets.zero,
              physics: NeverScrollableScrollPhysics(),
              itemBuilder: (context, index) {
                final double imageHeight =
                    imageHeights[index % imageHeights.length];
                return Padding(
                  padding: EdgeInsets.only(bottom: 16.h),
                  child: CachedNetworkImage(
                    imageUrl: homeController.imageList[index].image!,
                    imageBuilder:
                        (context, imageProvider) => Container(
                          height: imageHeight,
                          width: double.infinity,
                          decoration: BoxDecoration(
                            borderRadius: BorderRadius.circular(16.r),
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
                            width: double.infinity,
                            color: Colors.grey,
                          ),
                        ),
                    errorWidget:
                        (context, url, error) => const Icon(Icons.error),
                  ),
                );
              },
            ),
            SizedBox(height: 30.h),
          ],
        ),
  );
}

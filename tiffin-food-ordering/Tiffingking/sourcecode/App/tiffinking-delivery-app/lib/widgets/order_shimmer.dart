import 'package:flutter/material.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:flutter_svg/svg.dart';
import 'package:get/get.dart';
import 'package:shimmer/shimmer.dart';
import '../../../../util/constant.dart';
import '../util/style.dart';

Widget orderShimmer() {
  return ListView.builder(
    shrinkWrap: true,
    scrollDirection: Axis.vertical,
    itemCount: 5,
    itemBuilder: (context, index) {
      return Padding(
        padding: EdgeInsets.only(top: 16.h),
        child: Shimmer.fromColors(
          baseColor: Colors.grey[200]!,
          highlightColor: Colors.grey[300]!,
          child: Container(
            width: double.infinity,
            decoration: BoxDecoration(
              borderRadius: BorderRadius.circular(16.r),
              color: Colors.white,
              boxShadow: [
                BoxShadow(
                  color: AppColor.itembg.withValues(alpha: 0.8),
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
                        "#",
                        style: fontRegularBold,
                        maxLines: 1,
                        overflow: TextOverflow.ellipsis,
                      ),
                      SizedBox(width: 16.w),
                    ],
                  ),
                  SizedBox(height: 4.h),
                  Text(
                    '',
                    style: TextStyle(
                      fontSize: 12.sp,
                      fontFamily: 'Rubik',
                      fontWeight: FontWeight.w400,
                      color: Colors.grey,
                    ),
                  ),
                  SizedBox(height: 16.h),
                  Row(
                    crossAxisAlignment: CrossAxisAlignment.center,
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
                    crossAxisAlignment: CrossAxisAlignment.center,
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
                    onTap: () {},
                    child: Container(
                      height: 36.h,
                      width: double.infinity,
                      decoration: BoxDecoration(
                        borderRadius: BorderRadius.circular(16.r),
                        border: Border.all(color: AppColor.itembg),
                      ),
                      child: Center(
                        child: Text("SEE_DETAILS".tr, style: fontRegularBold),
                      ),
                    ),
                  ),
                ],
              ),
            ),
          ),
        ),
      );
    },
  );
}

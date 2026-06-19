import 'package:flutter/material.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:shimmer/shimmer.dart';
import '../../../../util/constant.dart';

Widget imageGallerySectionShimmer() {
  return Column(
    crossAxisAlignment: CrossAxisAlignment.start,
    children: [
      Center(
        child: Text(
          'Image Gallery',
          style: TextStyle(
            fontFamily: 'Rubik',
            fontWeight: FontWeight.w600,
            fontSize: 18.sp,
            color: AppColor.fontColor,
          ),
        ),
      ),
      SizedBox(
        height: 16.h,
      ),
      Center(
        child: Shimmer.fromColors(
          baseColor: Colors.grey[200]!,
          highlightColor: Colors.grey[300]!,
          child: Container(
            height: 162.h,
            width: double.infinity,
            decoration: BoxDecoration(
                borderRadius: BorderRadius.circular(16.r),
                image: DecorationImage(
                    image: AssetImage(Images.food), fit: BoxFit.fill)),
          ),
        ),
      ),
      SizedBox(
        height: 16.h,
      ),
      Center(
        child: Shimmer.fromColors(
          baseColor: Colors.grey[200]!,
          highlightColor: Colors.grey[300]!,
          child: Container(
            height: 260.h,
            width: double.infinity,
            decoration: BoxDecoration(
                borderRadius: BorderRadius.circular(16.r),
                image: DecorationImage(
                    image: AssetImage(Images.food), fit: BoxFit.fill)),
          ),
        ),
      ),
      SizedBox(
        height: 16.h,
      ),
      Center(
        child: Shimmer.fromColors(
          baseColor: Colors.grey[200]!,
          highlightColor: Colors.grey[300]!,
          child: Container(
            height: 354.h,
            width: double.infinity,
            decoration: BoxDecoration(
                borderRadius: BorderRadius.circular(16.r),
                image: DecorationImage(
                    image: AssetImage(Images.food), fit: BoxFit.fill)),
          ),
        ),
      ),
      SizedBox(
        height: 16.h,
      ),
      Center(
        child: Shimmer.fromColors(
          baseColor: Colors.grey[200]!,
          highlightColor: Colors.grey[300]!,
          child: Container(
            height: 160.h,
            width: double.infinity,
            decoration: BoxDecoration(
                borderRadius: BorderRadius.circular(16.r),
                image: DecorationImage(
                    image: AssetImage(Images.food), fit: BoxFit.fill)),
          ),
        ),
      ),
      SizedBox(
        height: 16.h,
      ),
      Center(
        child: Shimmer.fromColors(
          baseColor: Colors.grey[200]!,
          highlightColor: Colors.grey[300]!,
          child: Container(
            height: 205.h,
            width: double.infinity,
            decoration: BoxDecoration(
                borderRadius: BorderRadius.circular(16.r),
                image: DecorationImage(
                    image: AssetImage(Images.food), fit: BoxFit.fill)),
          ),
        ),
      ),
      SizedBox(
        height: 16.h,
      ),
      Center(
        child: Shimmer.fromColors(
          baseColor: Colors.grey[200]!,
          highlightColor: Colors.grey[300]!,
          child: Container(
            height: 160.h,
            width: double.infinity,
            decoration: BoxDecoration(
                borderRadius: BorderRadius.circular(16.r),
                image: DecorationImage(
                    image: AssetImage(Images.food), fit: BoxFit.fill)),
          ),
        ),
      ),
      SizedBox(
        height: 30.h,
      ),
    ],
  );
}

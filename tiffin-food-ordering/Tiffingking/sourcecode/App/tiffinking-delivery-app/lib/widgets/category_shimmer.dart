import 'package:flutter/material.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:shimmer/shimmer.dart';
import '../../../../util/constant.dart';

Widget categoryShimmer() {
  return ListView.builder(
    shrinkWrap: true,
    scrollDirection: Axis.horizontal,
    itemCount: 5,
    itemBuilder: (context, index) {
      return Padding(
        padding: EdgeInsets.only(right: 12.w),
        child: Shimmer.fromColors(
          baseColor: Colors.grey[200]!,
          highlightColor: Colors.grey[300]!,
          child: Container(
            height: 40.h,
            width: 100.w,
            decoration: BoxDecoration(
              borderRadius: BorderRadius.circular(8.r),
              color: AppColor.dividerColor,
            ),
            child: Padding(
              padding: EdgeInsets.symmetric(horizontal: 16.w, vertical: 8.h),
              child: Center(
                child: Text(
                  '',
                  style: TextStyle(
                    fontSize: 14.sp,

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
  );
}

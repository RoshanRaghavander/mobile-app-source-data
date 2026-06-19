import 'package:flutter/material.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:flutter_staggered_grid_view/flutter_staggered_grid_view.dart';
import 'package:flutter_svg/svg.dart';
import 'package:shimmer/shimmer.dart';

import '../../../../util/constant.dart';

Widget aboutUsShimmer() {
  return Column(
    crossAxisAlignment: CrossAxisAlignment.start,
    children: [
      SizedBox(
        height: 30.h,
      ),
      Shimmer.fromColors(
        baseColor: Colors.grey[200]!,
        highlightColor: Colors.grey[300]!,
        child: Text(
          'About Us',
          style: TextStyle(
            fontFamily: 'Rubik',
            fontWeight: FontWeight.w500,
            fontSize: 14.sp,
            color: AppColor.primaryColor,
          ),
        ),
      ),
      SizedBox(
        height: 4.h,
      ),
      Shimmer.fromColors(
        baseColor: Colors.grey[200]!,
        highlightColor: Colors.grey[300]!,
        child: Text(
          'Passionately Catering, Perfecting Every Bite',
          style: TextStyle(
            fontFamily: 'Rubik',
            fontWeight: FontWeight.w600,
            fontSize: 18.sp,
            color: AppColor.fontColor,
          ),
        ),
      ),
      SizedBox(
        height: 12.h,
      ),
      Shimmer.fromColors(
        baseColor: Colors.grey[200]!,
        highlightColor: Colors.grey[300]!,
        child: Text(
          'At TiffinKing, we bring people together with exceptional food and service. Using fresh ingredients and expert craftsmanship, we create memorable dining experiences for any occasion. ',
          style: TextStyle(
            fontFamily: 'Rubik',
            fontWeight: FontWeight.w400,
            fontSize: 14.sp,
            color: AppColor.fontColor,
          ),
        ),
      ),
      SizedBox(
        height: 30.h,
      ),
      Center(
        child: Shimmer.fromColors(
          baseColor: Colors.grey[200]!,
          highlightColor: Colors.grey[300]!,
          child: Image.asset(
            Images.aboutus,
            height: 350.h,
            width: double.infinity,
            fit: BoxFit.fill,
          ),
        ),
      ),
      SizedBox(
        height: 30.h,
      ),
      Text(
        'Why TiffinKing Is Best',
        style: TextStyle(
          fontFamily: 'Rubik',
          fontWeight: FontWeight.w600,
          fontSize: 18.sp,
          color: AppColor.fontColor,
        ),
      ),
      SizedBox(
        height: 24.h,
      ),
      StaggeredGridView.countBuilder(
        physics: const NeverScrollableScrollPhysics(),
        shrinkWrap: true,
        crossAxisCount: 2,
        mainAxisSpacing: 12.h,
        crossAxisSpacing: 12.w,
        itemCount: 4,
        staggeredTileBuilder: (int index) => const StaggeredTile.fit(1),
        itemBuilder: (BuildContext context, int index) {
          return Column(
            children: [
              Shimmer.fromColors(
                baseColor: Colors.grey[200]!,
                highlightColor: Colors.grey[300]!,
                child: SvgPicture.asset(
                  Images.landscape,
                  height: 48.h,
                  width: 48.w,
                ),
              ),
              SizedBox(
                height: 12.h,
              ),
              Shimmer.fromColors(
                baseColor: Colors.grey[200]!,
                highlightColor: Colors.grey[300]!,
                child: Text(
                  '',
                  style: TextStyle(
                    fontFamily: 'Rubik',
                    fontWeight: FontWeight.w600,
                    fontSize: 14.sp,
                    color: AppColor.fontColor,
                  ),
                ),
              ),
              SizedBox(
                height: 4.h,
              ),
              Shimmer.fromColors(
                baseColor: Colors.grey[200]!,
                highlightColor: Colors.grey[300]!,
                child: Text(
                  '',
                  textAlign: TextAlign.center,
                  style: TextStyle(
                    fontFamily: 'Rubik',
                    fontWeight: FontWeight.w400,
                    fontSize: 10.sp,
                    color: AppColor.fontColor,
                  ),
                ),
              ),
            ],
          );
        },
      ),
      SizedBox(
        height: 30.h,
      ),
    ],
  );
}

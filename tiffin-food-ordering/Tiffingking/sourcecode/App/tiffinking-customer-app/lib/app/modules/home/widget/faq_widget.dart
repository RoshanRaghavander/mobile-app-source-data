import 'package:flutter/material.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:get/get.dart';

import '../../../../util/constant.dart';
import '../controllers/home_controller.dart';

Widget faqWidget() {
  return GetBuilder<HomeController>(
    builder: (homeController) => Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Center(
          child: Text(
            'Frequently Asked Questions (FAQ)',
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
        SizedBox(
          child: ListView(
            shrinkWrap: true,
            physics: NeverScrollableScrollPhysics(),
            children: homeController.faqDataList.map((faq) {
              return Padding(
                padding: EdgeInsets.only(bottom: 16.h),
                child: Container(
                  decoration: BoxDecoration(
                    borderRadius: BorderRadius.circular(16.r),
                    border:
                        Border.all(color: AppColor.dividerColor, width: 1.w),
                  ),
                  child: Padding(
                    padding: EdgeInsets.all(12.r),
                    child: ExpansionTile(
                      tilePadding: EdgeInsets.zero,
                      childrenPadding: EdgeInsets.zero,
                      collapsedShape: RoundedRectangleBorder(),
                      shape: RoundedRectangleBorder(),
                      iconColor: AppColor.primaryColor,
                      collapsedIconColor: AppColor.primaryColor,
                      title: Text(
                        faq.question.toString(),
                        style: TextStyle(
                          fontFamily: 'Rubik',
                          fontWeight: FontWeight.w500,
                          fontSize: 16.sp,
                          color: AppColor.fontColor,
                        ),
                      ),
                      children: [
                        Padding(
                          padding: EdgeInsets.only(bottom: 12.h),
                          child: Text(
                            faq.answer.toString(),
                            style: TextStyle(
                              fontFamily: 'Rubik',
                              fontWeight: FontWeight.w400,
                              fontSize: 14.sp,
                              color: AppColor.fontColor,
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                ),
              );
            }).toList(),
          ),
        ),
        SizedBox(
          height: 30.h,
        ),
      ],
    ),
  );
}

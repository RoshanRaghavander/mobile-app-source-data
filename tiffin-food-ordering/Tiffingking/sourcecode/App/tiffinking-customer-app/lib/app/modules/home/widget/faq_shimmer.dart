import 'package:flutter/material.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:shimmer/shimmer.dart';

import '../../../../util/constant.dart';

Widget faqShimmer() {
  final List<Map<String, String>> faqs = [
    {
      "question": "What types of meals do you offer?",
      "answer":
          "At TiffinKing, we offer a diverse range of meals, including home-style comfort food, corporate catering options, and region-based specialties. Our menu features nutritious and delicious dishes."
    },
    {
      "question": "Are your ingredients and locally sourced?",
      "answer":
          "At TiffinKing, we offer a diverse range of meals, including home-style comfort food, corporate catering options, and region-based specialties. Our menu features nutritious and delicious dishes."
    },
    {
      "question": "Do you provide vegetarian or vegan options?",
      "answer":
          "At TiffinKing, we offer a diverse range of meals, including home-style comfort food, corporate catering options, and region-based specialties. Our menu features nutritious and delicious dishes."
    },
    {
      "question": "Can I customize my meal plan?",
      "answer":
          "At TiffinKing, we offer a diverse range of meals, including home-style comfort food, corporate catering options, and region-based specialties. Our menu features nutritious and delicious dishes."
    },
    {
      "question": "What is the delivery schedule and service area?",
      "answer":
          "At TiffinKing, we offer a diverse range of meals, including home-style comfort food, corporate catering options, and region-based specialties. Our menu features nutritious and delicious dishes."
    },
    {
      "question": "How do I place an order?",
      "answer":
          "At TiffinKing, we offer a diverse range of meals, including home-style comfort food, corporate catering options, and region-based specialties. Our menu features nutritious and delicious dishes."
    },
    {
      "question": "Are your ingredients fresh and locally sourced?",
      "answer":
          "At TiffinKing, we offer a diverse range of meals, including home-style comfort food, corporate catering options, and region-based specialties. Our menu features nutritious and delicious dishes."
    },
  ];
  return Column(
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
          children: faqs.map((faq) {
            return Padding(
              padding: EdgeInsets.only(bottom: 16.h),
              child: Shimmer.fromColors(
                baseColor: Colors.grey[200]!,
                highlightColor: Colors.grey[300]!,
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
                        faq["question"]!,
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
                            faq["answer"]!,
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
              ),
            );
          }).toList(),
        ),
      ),
      SizedBox(
        height: 30.h,
      ),
    ],
  );
}

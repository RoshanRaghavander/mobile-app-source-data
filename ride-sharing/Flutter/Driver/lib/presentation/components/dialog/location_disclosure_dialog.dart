import 'package:flutter/material.dart';
import 'package:flutter_svg/flutter_svg.dart';
import 'package:get/get.dart';
import 'package:ovoride_driver/core/utils/dimensions.dart';
import 'package:ovoride_driver/core/utils/my_color.dart';
import 'package:ovoride_driver/core/utils/my_icons.dart';
import 'package:ovoride_driver/core/utils/my_strings.dart';
import 'package:ovoride_driver/core/utils/style.dart';
import 'package:ovoride_driver/presentation/components/annotated_region/annotated_region_widget.dart';
import 'package:ovoride_driver/presentation/components/buttons/rounded_button.dart';

class LocationDisclosureDialog extends StatelessWidget {
  const LocationDisclosureDialog({super.key});

  @override
  Widget build(BuildContext context) {
    return AnnotatedRegionWidget(
      child: Container(
        padding: const EdgeInsets.symmetric(
          horizontal: Dimensions.space20,
          vertical: Dimensions.space25,
        ),
        decoration: BoxDecoration(
          color: MyColor.getCardBgColor(),
          borderRadius: const BorderRadius.only(
            topLeft: Radius.circular(Dimensions.defaultRadius),
            topRight: Radius.circular(Dimensions.defaultRadius),
          ),
        ),
        child: SingleChildScrollView(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.center,
            children: [
              const SizedBox(height: Dimensions.space10),
              Container(
                height: 60,
                width: 60,
                padding: const EdgeInsets.all(Dimensions.space10),
                decoration: BoxDecoration(
                  color: MyColor.primaryColor.withValues(alpha: 0.1),
                  shape: BoxShape.circle,
                ),
                child: SvgPicture.asset(
                  MyIcons.location,
                  colorFilter: ColorFilter.mode(MyColor.primaryColor, BlendMode.srcIn),
                ),
              ),
              const SizedBox(height: Dimensions.space20),
              Text(
                MyStrings.locationDisclosureTitle.tr,
                style: boldLarge.copyWith(color: MyColor.getTextColor(), fontSize: 18),
                textAlign: TextAlign.center,
              ),
              const SizedBox(height: Dimensions.space15),
              Text(
                MyStrings.locationDisclosureDescription.tr,
                style: regularDefault.copyWith(color: MyColor.getTextColor(), height: 1.5),
                textAlign: TextAlign.center,
              ),
              const SizedBox(height: Dimensions.space20),

              // Bullet Points
              Align(
                alignment: Alignment.centerLeft,
                child: Text(
                  MyStrings.locationDisclosureSubtitle.tr,
                  style: semiBoldDefault.copyWith(color: MyColor.getTextColor()),
                ),
              ),
              const SizedBox(height: Dimensions.space10),
              _buildPoint(MyStrings.locationDisclosurePoint1.tr),
              _buildPoint(MyStrings.locationDisclosurePoint2.tr),
              _buildPoint(MyStrings.locationDisclosurePoint3.tr),

              const SizedBox(height: Dimensions.space20),
              Divider(color: MyColor.borderColor.withValues(alpha: 0.5)),
              const SizedBox(height: Dimensions.space15),

              // Recommendation Section
              Align(
                alignment: Alignment.centerLeft,
                child: Text(
                  MyStrings.locationDisclosureRecTitle.tr,
                  style: semiBoldDefault.copyWith(color: MyColor.getTextColor()),
                ),
              ),
              const SizedBox(height: Dimensions.space5),
              Text(
                MyStrings.locationDisclosureRecDesc.tr,
                style: regularSmall.copyWith(color: MyColor.getBodyTextColor(), height: 1.4),
              ),

              const SizedBox(height: Dimensions.space15),

              // Privacy Section
              Align(
                alignment: Alignment.centerLeft,
                child: Text(
                  MyStrings.locationDisclosurePrivacyTitle.tr,
                  style: semiBoldDefault.copyWith(color: MyColor.getTextColor()),
                ),
              ),
              const SizedBox(height: Dimensions.space5),
              Text(
                MyStrings.locationDisclosurePrivacyDesc.tr,
                style: regularSmall.copyWith(color: MyColor.getBodyTextColor(), height: 1.4),
              ),

              const SizedBox(height: Dimensions.space25),
              Row(
                children: [
                  Expanded(
                    child: RoundedButton(
                      text: MyStrings.noThanks.tr,
                      bgColor: MyColor.colorRed,
                      textColor: MyColor.colorWhite,
                      press: () {
                        Get.back(result: false);
                      },
                    ),
                  ),
                  const SizedBox(width: Dimensions.space15),
                  Expanded(
                    child: RoundedButton(
                      text: MyStrings.allow.tr,
                      bgColor: MyColor.primaryColor,
                      textColor: MyColor.colorWhite,
                      press: () {
                        Get.back(result: true);
                      },
                    ),
                  ),
                ],
              ),
              const SizedBox(height: Dimensions.space20),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildPoint(String text) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 8.0),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Icon(Icons.check_circle, color: MyColor.primaryColor, size: 16),
          const SizedBox(width: 8),
          Expanded(
            child: Text(text, style: regularDefault.copyWith(color: MyColor.getBodyTextColor())),
          ),
        ],
      ),
    );
  }
}

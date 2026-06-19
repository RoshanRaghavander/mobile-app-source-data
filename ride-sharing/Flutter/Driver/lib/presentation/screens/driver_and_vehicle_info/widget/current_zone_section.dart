import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:ovoride_driver/core/utils/dimensions.dart';
import 'package:ovoride_driver/core/utils/my_color.dart';
import 'package:ovoride_driver/core/utils/my_strings.dart';
import 'package:ovoride_driver/core/utils/style.dart';
import 'package:ovoride_driver/presentation/components/card/inner_shadow_container.dart';

class CurrentZoneSection extends StatelessWidget {
  const CurrentZoneSection({super.key, required this.zoneName});

  final String zoneName;

  @override
  Widget build(BuildContext context) {
    if (zoneName.trim().isEmpty) {
      return const SizedBox.shrink();
    }

    return Container(
      margin: const EdgeInsets.all(5),
      decoration: BoxDecoration(
        borderRadius: BorderRadius.circular(10),
        color: MyColor.screenBgColor,
      ),
      child: InnerShadowContainer(
        width: double.infinity,
        backgroundColor: MyColor.textFieldBgColor,
        borderRadius: Dimensions.largeRadius,
        blur: 6,
        offset: const Offset(3, 3),
        shadowColor: MyColor.colorBlack.withValues(alpha: 0.04),
        isShadowTopLeft: true,
        isShadowBottomRight: true,
        alignment: AlignmentDirectional.centerStart,
        padding: const EdgeInsets.symmetric(
          horizontal: Dimensions.space10,
          vertical: Dimensions.space10,
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              MyStrings.zone.tr,
              style: semiBoldDefault.copyWith(
                fontSize: Dimensions.fontDefault,
                color: MyColor.getHeadingTextColor(),
              ),
            ),
            const SizedBox(height: Dimensions.space5),
            Text(
              zoneName,
              style: regularDefault.copyWith(
                color: MyColor.getBodyTextColor(),
              ),
            ),
          ],
        ),
      ),
    );
  }
}

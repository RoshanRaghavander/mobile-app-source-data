import 'package:flutter/material.dart';
import 'package:get/get_core/src/get_main.dart';
import 'package:get/get_navigation/src/extension_navigation.dart';
import 'package:get/get_utils/src/extensions/context_extensions.dart';
import 'package:get/get_utils/src/extensions/internacionalization.dart';
import 'package:ovoride_driver/core/route/route.dart';
import '../../../../../core/utils/dimensions.dart';
import '../../../../../core/utils/my_color.dart';
import '../../../../../core/utils/my_icons.dart';
import '../../../../../core/utils/my_strings.dart';
import '../../../../../core/utils/style.dart';
import '../../../../../core/utils/util.dart';
import '../../../../../data/controller/dashboard/dashboard_controller.dart';
import '../../../../components/divider/custom_spacer.dart';
import '../../../../components/image/custom_svg_picture.dart';
import '../../../../components/image/my_network_image_widget.dart';

class OnlineStatusWidget extends StatelessWidget {
  const OnlineStatusWidget({
    super.key,
    required this.controller,
  });

  final DashBoardController controller;

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(
        horizontal: Dimensions.space8,
        vertical: Dimensions.space8,
      ),
      width: context.width,
      decoration: BoxDecoration(
        color: MyColor.colorWhite,
        borderRadius: BorderRadius.circular(12),
        boxShadow: MyUtils.getCardShadow(),
      ),
      child: Column(
        children: [
          Row(
            children: [
              GestureDetector(
                onTap: () {
                  Get.toNamed(RouteHelper.profileScreen);
                },
                child: MyImageWidget(
                  isProfile: true,
                  imageUrl: controller.profileImageUrl ?? '',
                  width: 40,
                  height: 40,
                  radius: 100,
                ),
              ),
              Expanded(
                child: Align(
                  alignment: Alignment.center,
                  child: Text(
                    controller.userOnline ? MyStrings.online.tr : MyStrings.offLine,
                    style: boldLarge.copyWith(
                      color: MyColor.neutral700,
                      fontSize: 17,
                    ),
                  ),
                ),
              ),
              Switch(
                value: controller.userOnline,
                activeTrackColor: MyColor.switchActiveColor,
                onChanged: (value) async {
                  await controller.changeOnlineStatus(value);
                },
              ),
            ],
          ),
          AnimatedSwitcher(
            duration: const Duration(milliseconds: 500),
            switchInCurve: Curves.easeOutCubic,
            switchOutCurve: Curves.easeInCubic,
            transitionBuilder: (child, animation) {
              return FadeTransition(
                opacity: animation,
                child: SizeTransition(
                  sizeFactor: animation,
                  axisAlignment: -1,
                  child: SlideTransition(
                    position: Tween<Offset>(
                      begin: const Offset(0, -0.08),
                      end: Offset.zero,
                    ).animate(animation),
                    child: child,
                  ),
                ),
              );
            },
            child: controller.userOnline
                ? Padding(
                    key: const ValueKey('online_status_visible'),
                    padding: const EdgeInsets.only(top: Dimensions.space4),
                    child: Row(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        Expanded(
                          child: Container(
                            padding: const EdgeInsets.symmetric(
                              horizontal: Dimensions.space8,
                              vertical: Dimensions.space6,
                            ),
                            decoration: BoxDecoration(
                              borderRadius: BorderRadius.circular(50),
                              color: MyColor.onlineStatusBgColor,
                            ),
                            child: Row(
                              children: [
                                CustomSvgPicture(
                                  image: MyIcons.currentLocation,
                                  color: MyColor.primaryColor,
                                  width: 18,
                                  height: 18,
                                ),
                                spaceSide(Dimensions.space4),
                                Expanded(
                                  child: Text(
                                    controller.currentAddress,
                                    style: regularDefault.copyWith(
                                      color: MyColor.primaryColor,
                                      fontSize: Dimensions.fontSmall,
                                      fontWeight: FontWeight.w400,
                                    ),
                                    maxLines: 1,
                                    overflow: TextOverflow.ellipsis,
                                    textAlign: TextAlign.center,
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ),
                      ],
                    ),
                  )
                : const SizedBox.shrink(
                    key: ValueKey('online_status_hidden'),
                  ),
          ),
        ],
      ),
    );
  }
}

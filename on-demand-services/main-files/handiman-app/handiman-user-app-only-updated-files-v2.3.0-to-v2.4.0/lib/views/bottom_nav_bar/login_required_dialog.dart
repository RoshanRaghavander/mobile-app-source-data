import 'dart:ui';

import '../../routes/routes.dart';
import '../../utils/basic_widget_imports.dart';
import '../../widgets/common/custom_container.dart';

void loginRequiredDialog(BuildContext context) {
  showDialog(
    context: context,
    barrierDismissible: false,
    builder: (BuildContext context) {
      return BackdropFilter(
        filter: ImageFilter.blur(
          sigmaX: 5,
          sigmaY: 5,
        ),
        child: Dialog(
          backgroundColor: Theme.of(context).colorScheme.surface,
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(Dimensions.radius),
          ),
          child: Padding(
            padding: EdgeInsets.all(Dimensions.paddingSize),
            child: Column(
              crossAxisAlignment: crossStart,
              mainAxisSize: mainMin,
              children: [
                const TitleHeading2Widget(
                  text: Strings.loginRequired,
                  textAlign: TextAlign.start,
                ),
                verticalSpace(Dimensions.heightSize),
                const TitleHeading4Widget(
                  text: Strings.signInAlert,
                  textAlign: TextAlign.start,
                  opacity: 0.80,
                ),
                verticalSpace(Dimensions.heightSize),
                Row(
                  children: [
                    Expanded(
                      child: InkWell(
                        onTap: () {
                          Get.back();
                        },
                        child: CustomContainer(
                          height: Dimensions.buttonHeight * 0.7,
                          borderRadius: Dimensions.radius * 0.8,
                          color: Get.isDarkMode
                              ? CustomColor.primaryBGLightColor
                                  .withValues(alpha:0.15)
                              : CustomColor.primaryBGDarkColor
                                  .withValues(alpha:0.15),
                          child: const TitleHeading4Widget(
                            text: Strings.cancel,
                            fontWeight: FontWeight.w500,
                          ),
                        ),
                      ),
                    ),
                    horizontalSpace(Dimensions.widthSize),
                    Expanded(
                      child: InkWell(
                        onTap: () {
                          Get.toNamed(Routes.signInScreen);
                        },
                        child: CustomContainer(
                          height: Dimensions.buttonHeight * 0.7,
                          borderRadius: Dimensions.radius * 0.8,
                          color: Theme.of(context).primaryColor,
                          child: const TitleHeading4Widget(
                            text: Strings.okay,
                            color: CustomColor.whiteColor,
                            fontWeight: FontWeight.w500,
                          ),
                        ),
                      ),
                    ),
                  ],
                ).paddingAll(Dimensions.paddingSize * 0.5),
              ],
            ),
          ),
        ),
      );
    },
  );
}

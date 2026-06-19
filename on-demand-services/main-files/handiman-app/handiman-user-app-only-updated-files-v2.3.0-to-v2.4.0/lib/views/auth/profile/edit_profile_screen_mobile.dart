import 'dart:ui';

import '/backend/utils/custom_loading_api.dart';
import '/controller/auth/edit_profile/edit_profile_controller.dart';
import '../../../utils/basic_screen_imports.dart';
import '../../../widgets/common/custom_container.dart';
import '../../../widgets/profile/edit_profile_field_widget.dart';
import '../../../widgets/profile/edit_profile_info_widget.dart';

class EditProfileScreenMobile extends GetWidget<EditProfileController> {
  EditProfileScreenMobile({
    super.key,
  });

  @override
  final controller = Get.find<EditProfileController>();

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Theme.of(context).scaffoldBackgroundColor,
      body: Obx(() => controller.isLoading
          ? const CustomLoadingAPI()
          : _bodyWidget(context)),
      appBar: PrimaryAppBar(
        Strings.editProfile,
        action: [
          GestureDetector(
            onTap: () {
              signOutDialog(context, controller);
            },
            child: const TitleHeading3Widget(
              text: Strings.delete,
              color: CustomColor.redColor,
            ),
          ),
          horizontalSpace(Dimensions.widthSize),
        ],
        onTap: () {
          Get.close(1);
        },
      ),
    );
  }

  ListView _bodyWidget(BuildContext context) {
    return ListView(
      shrinkWrap: true,
      children: [
        EditProfileInfoWidget(controller: controller),
        EditProfileFieldsWidget(controller: controller),
      ],
    );
  }

  void signOutDialog(BuildContext context, EditProfileController controller) {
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
                    text: Strings.deleteAlert,
                    textAlign: TextAlign.start,
                  ),
                  verticalSpace(Dimensions.heightSize),
                  const TitleHeading4Widget(
                    text: Strings.areYouSureDelete,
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
                            controller.profileDeleteProcess();
                          },
                          child: Obx(
                            () => controller.isDeleteLoading
                                ? const CustomLoadingAPI()
                                : CustomContainer(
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
}

import '/backend/utils/custom_loading_api.dart';

import '../../../../routes/routes.dart';
import '../../../../utils/basic_screen_imports.dart';
import '../../../../widgets/inputs/primary_input_widget.dart';
import '/controller/auth/change_password/change_password_controller.dart';

class ChangePasswordScreenMobile extends StatelessWidget {
  ChangePasswordScreenMobile({
    super.key,
    required this.controller,
  });

  final ChangePasswordController controller;
  final formKey = GlobalKey<FormState>();
  final Color buttonColor = Get.isDarkMode
      ? CustomColor.primaryDarkColor
      : CustomColor.primaryLightColor;

  @override
  Widget build(BuildContext context) {
    Future<bool> willPop() {
      Get.offNamedUntil(Routes.signInScreen, (route) => false);
      return Future.value(true);
    }

    // ignore: deprecated_member_use
    return WillPopScope(
      onWillPop: willPop,
      child: Scaffold(
        appBar: PrimaryAppBar(
          Strings.changePassword,
          onTap: () {
            Get.close(1);
          },
        ),
        body: _bodyWidget(context),
      ),
    );
  }

  Container _bodyWidget(BuildContext context) {
    return Container(
      margin: EdgeInsets.symmetric(horizontal: Dimensions.marginSizeHorizontal),
      child: SingleChildScrollView(
        physics: const BouncingScrollPhysics(),
        child: Column(
          crossAxisAlignment: crossCenter,
          children: [
            _inputFieldWidget(context),
            _buttonWidget(context),
          ],
        ),
      ),
    );
  }

  Padding _buttonWidget(BuildContext context) {
    return Padding(
      padding: EdgeInsets.symmetric(
        vertical: Dimensions.marginSizeVertical * 1.66,
      ),
      child: Obx(() => controller.isLoading
          ? const CustomLoadingAPI()
          : PrimaryButton(
              title: Strings.changePassword,
              onPressed: () {
                if (formKey.currentState!.validate()) {
                  controller.changeLanguageProcess();
                }
              },
              borderColor: buttonColor,
              buttonColor: buttonColor,
            )),
    );
  }

  Form _inputFieldWidget(BuildContext context) {
    return Form(
      key: formKey,
      child: Column(
        children: [
          PrimaryInputWidget(
            controller: controller.oldPasswordController,
            hintText: Strings.enterOldPassword,
            label: Strings.oldPassword,
            fillColor: CustomColor.primaryInputTextFieldColor,
            isPasswordField: true,
            textInputType: TextInputType.text,
          ),
          verticalSpace(Dimensions.heightSize * 1.6),
          PrimaryInputWidget(
            controller: controller.newPasswordController,
            hintText: Strings.enterNewPassword,
            label: Strings.newPassword,
            fillColor: CustomColor.primaryInputTextFieldColor,
            isPasswordField: true,
            textInputType: TextInputType.text,
          ),
          verticalSpace(Dimensions.heightSize * 1.6),
          PrimaryInputWidget(
            controller: controller.confirmPasswordController,
            hintText: Strings.enterConfirmPassword,
            label: Strings.confirmPassword,
            fillColor: CustomColor.primaryInputTextFieldColor,
            isPasswordField: true,
            textInputType: TextInputType.text,
          ),
        ],
      ),
    );
  }
}

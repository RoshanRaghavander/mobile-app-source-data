import '/backend/utils/custom_loading_api.dart';

import '../../../../controller/auth/sign_in/reset_password/reset_password_controller.dart';
import '../../../../routes/routes.dart';
import '../../../../utils/basic_screen_imports.dart';
import '../../../../widgets/inputs/primary_input_widget.dart';

class ResetPasswordMobileScreenLayout extends StatelessWidget {
  ResetPasswordMobileScreenLayout({
    super.key,
    required this.controller,
  });

  final ResetPasswordController controller;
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
          Strings.resetPassword,
          showBackButton: false,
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
              title: Strings.resetPassword,
              onPressed: () {
                controller.resetPasswordProcess();
                // controller.onResetPassword;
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
            controller: controller.newPasswordController,
            hintText: Strings.enterNewPassword,
            label: Strings.newPassword,
            // prefixIconPath: Assets.icon.lock,
            fillColor: CustomColor.primaryInputTextFieldColor,
            isPasswordField: true,
            textInputType: TextInputType.text,
          ),
          verticalSpace(Dimensions.heightSize * 1.6),
          PrimaryInputWidget(
            controller: controller.confirmPasswordController,
            hintText: Strings.enterConfirmPassword,
            label: Strings.confirmPassword,
            // prefixIconPath: Assets.icon.lock,
            fillColor: CustomColor.primaryInputTextFieldColor,
            isPasswordField: true,
            textInputType: TextInputType.text,
          ),
        ],
      ),
    );
  }
}

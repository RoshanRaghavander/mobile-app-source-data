import 'package:flutter/gestures.dart';

import '/backend/utils/custom_loading_api.dart';
import '/backend/utils/custom_snackbar.dart';
import '/language/language_controller.dart';
import '/widgets/logo/logo_dark_widget.dart';
import '../../../controller/auth/sign_up/sign_up_controller.dart';
import '../../../custom_assets/assets.gen.dart';
import '../../../routes/routes.dart';
import '../../../utils/basic_screen_imports.dart';
import '../../../widgets/inputs/primary_input_widget.dart';

class SignUpMobileScreenLayout extends StatelessWidget {
  SignUpMobileScreenLayout({
    super.key,
    required this.controller,
  });

  final SignUpController controller;
  final Color buttonColor = Get.isDarkMode
      ? CustomColor.primaryDarkColor
      : CustomColor.primaryLightColor;

  final formKey = GlobalKey<FormState>();

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: _bodyWidget(context),
      extendBody: true,
      extendBodyBehindAppBar: true,
      appBar: AppBar(
        backgroundColor: Theme.of(context).primaryColor,
        automaticallyImplyLeading: false,
      ),
    );
  }

  ListView _bodyWidget(BuildContext context) {
    return ListView(
      children: [
        Container(
          height: MediaQuery.sizeOf(context).height * 0.55,
          width: MediaQuery.sizeOf(context).width,
          decoration: BoxDecoration(
            image: DecorationImage(
              image: AssetImage(Assets.background.login.path),
              fit: BoxFit.cover,
            ),
          ),
          child: Column(
            children: [
              verticalSpace(Dimensions.heightSize * 5),
              Row(
                mainAxisAlignment: mainStart,
                children: [
                  const LogoWidgetDark(
                    scale: 5,
                  ).paddingOnly(left: Dimensions.widthSize),
                ],
              ),
              verticalSpace(Dimensions.heightSize * 2),
              _welcomeTextWidget(context),
            ],
          ),
        ),
        _fieldsWidget(context),
      ],
    );
  }

  Padding _welcomeTextWidget(BuildContext context) {
    return Padding(
      padding: EdgeInsets.symmetric(
        horizontal: Dimensions.marginSizeHorizontal * 0.7,
      ),
      child: Column(
        crossAxisAlignment: crossStart,
        children: [
          TitleHeading2Widget(
            text: Strings.signUpMsg,
            fontWeight: FontWeight.w600,
            textAlign: TextAlign.start,
            fontSize: Dimensions.headingTextSize2 * 0.9,
            color: CustomColor.whiteColor,
          ),
          verticalSpace(Dimensions.heightSize * 0.3),
          TitleHeading4Widget(
            text: Strings.welcomeSignUpMsg,
            fontWeight: FontWeight.w500,
            fontSize: Dimensions.headingTextSize5 * 0.9,
            color: Get.isDarkMode
                ? CustomColor.secondaryDarkTextColor
                : CustomColor.whiteColor,
            textAlign: TextAlign.justify,
          )
        ],
      ),
    );
  }

  Padding _buttonWidget(BuildContext context) {
    return Padding(
      padding: EdgeInsets.symmetric(
        vertical: Dimensions.marginSizeVertical,
      ),
      child: Obx(() => controller.isLoading
          ? const CustomLoadingAPI()
          : PrimaryButton(
              title: Strings.signUp,
              onPressed: () {
                if (controller.agreed.value) {
                  if (formKey.currentState!.validate()) {
                    controller.onSignUp;
                  }
                } else {
                  CustomSnackBar.error(Strings.pleaseCheckTermsAndPolicy);
                }
              },
              borderColor: buttonColor,
              buttonColor: buttonColor,
            )),
    );
  }

  Form _fieldsWidget(BuildContext context) {
    return Form(
      key: formKey,
      child: Container(
        height: MediaQuery.sizeOf(context).height * 0.8,
        padding: EdgeInsets.all(Dimensions.paddingSize),
        decoration: BoxDecoration(
          borderRadius: BorderRadius.only(
            topRight: Radius.circular(Dimensions.radius * 3),
            topLeft: Radius.circular(Dimensions.radius * 3),
          ),
        ),
        child: ListView(
          physics: const NeverScrollableScrollPhysics(),
          children: [
            _inputFieldWidget(context),
            _agreedWidget(context),
            _buttonWidget(context),
            _alreadyHaveAccountWidget(context),
            verticalSpace(Dimensions.heightSize),
          ],
        ),
      ),
    );
  }

  Container _agreedWidget(BuildContext context) {
    return Container(
      margin: EdgeInsets.only(top: Dimensions.heightSize * 0.66),
      child: Row(
        children: [
          Obx(
            () => SizedBox(
              height: 24.0.h,
              width: 24.0.w,
              child: Checkbox(
                value: controller.agreed.value,
                onChanged: (value) {
                  controller.agreed.value = value!;
                },
                activeColor: Theme.of(context).primaryColor,
                checkColor: controller.agreed.value
                    ? Theme.of(context).colorScheme.surface
                    : null,
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(Dimensions.radius * 0.2),
                ),
                side: BorderSide(
                  color: Get.isDarkMode
                      ? CustomColor.primaryDarkTextColor.withValues(alpha:0.50)
                      : CustomColor.primaryLightTextColor.withValues(alpha:0.50),
                ),
              ),
            ),
          ),
          horizontalSpace(Dimensions.widthSize * 0.4),
          RichText(
            text: TextSpan(
              text:
                  "${Get.find<LanguageController>().getTranslation(Strings.iAgreedWith)} ",
              style: Get.isDarkMode
                  ? CustomStyle.darkHeading5TextStyle
                  : CustomStyle.lightHeading5TextStyle
                      .copyWith(color: CustomColor.secondaryLightTextColor),
              recognizer: TapGestureRecognizer()
                ..onTap = () {
                  if (controller.agreed.value) {
                    controller.agreed.value = false;
                  } else {
                    controller.agreed.value = true;
                  }
                },
              children: [
                TextSpan(
                  text:
                      "${Get.find<LanguageController>().getTranslation(Strings.terms)} ",
                  style: Get.isDarkMode
                      ? CustomStyle.darkHeading5TextStyle
                          .copyWith(color: CustomColor.primaryDarkColor)
                      : CustomStyle.lightHeading5TextStyle
                          .copyWith(color: CustomColor.primaryLightColor),
                  recognizer: TapGestureRecognizer()
                    ..onTap = () {
                      if (controller.agreed.value) {
                        controller.agreed.value = false;
                      } else {
                        controller.agreed.value = true;
                      }
                    },
                ),
                TextSpan(
                  text:
                      "${Get.find<LanguageController>().getTranslation(Strings.and)} ",
                  style: Get.isDarkMode
                      ? CustomStyle.darkHeading5TextStyle
                          .copyWith(color: CustomColor.primaryDarkColor)
                      : CustomStyle.lightHeading5TextStyle
                          .copyWith(color: CustomColor.primaryLightColor),
                ),
                TextSpan(
                  text: Get.find<LanguageController>()
                      .getTranslation(Strings.privacyPolicy),
                  style: Get.isDarkMode
                      ? CustomStyle.darkHeading5TextStyle.copyWith(
                          color: Theme.of(context).primaryColor,
                        )
                      : CustomStyle.lightHeading5TextStyle.copyWith(
                          color: Theme.of(context).primaryColor,
                        ),
                  recognizer: TapGestureRecognizer()
                    ..onTap = () {
                      // Get.to(
                      //   () => WebViewScreen(
                      //     text: Strings.privacyPolicy,
                      //     url: "${ApiEndpoint}/",
                      //   ),
                      // );
                    },
                )
              ],
            ),
          ),
        ],
      ),
    );
  }

  Center _alreadyHaveAccountWidget(BuildContext context) {
    return Center(
      child: RichText(
        text: TextSpan(
          text:
              "${Get.find<LanguageController>().getTranslation(Strings.alreadyHaveAn)} ",
          style: Get.isDarkMode
              ? CustomStyle.darkHeading5TextStyle
              : CustomStyle.lightHeading5TextStyle,
          children: [
            TextSpan(
              text:
                  Get.find<LanguageController>().getTranslation(Strings.signIn),
              style: Get.isDarkMode
                  ? CustomStyle.darkHeading5TextStyle.copyWith(
                      color: Theme.of(context).primaryColor,
                    )
                  : CustomStyle.lightHeading5TextStyle.copyWith(
                      color: Theme.of(context).primaryColor,
                    ),
              recognizer: TapGestureRecognizer()
                ..onTap = () {
                  Get.toNamed(Routes.signInScreen);
                },
            )
          ],
        ),
      ),
    );
  }

  Column _inputFieldWidget(BuildContext context) {
    return Column(
      children: [
        Row(
          children: [
            Expanded(
              child: PrimaryInputWidget(
                controller: controller.firstNameController,
                hintText: Strings.enterName,
                label: Strings.firstName,
                // prefixIconPath: Assets.icon.user,
                textInputType: TextInputType.text,
                fillColor: CustomColor.primaryInputTextFieldColor,
              ),
            ),
            horizontalSpace(Dimensions.widthSize),
            Expanded(
              child: PrimaryInputWidget(
                controller: controller.lastNameController,
                hintText: Strings.enterName,
                label: Strings.lastName,
                textInputType: TextInputType.text,
                fillColor: CustomColor.primaryInputTextFieldColor,
              ),
            ),
          ],
        ),
        verticalSpace(Dimensions.heightSize * 1.6),
        PrimaryInputWidget(
          controller: controller.emailAddressController,
          hintText: Strings.enterEmailAddress,
          label: Strings.emailAddress,
          textInputType: TextInputType.emailAddress,
          fillColor: CustomColor.primaryInputTextFieldColor,
        ),
        verticalSpace(Dimensions.heightSize * 1.6),
        PrimaryInputWidget(
          controller: controller.passwordController,
          hintText: Strings.enterPassword,
          label: Strings.password,
          fillColor: CustomColor.primaryInputTextFieldColor,
          isPasswordField: true,
          textInputType: TextInputType.text,
        ),
      ],
    );
  }
}

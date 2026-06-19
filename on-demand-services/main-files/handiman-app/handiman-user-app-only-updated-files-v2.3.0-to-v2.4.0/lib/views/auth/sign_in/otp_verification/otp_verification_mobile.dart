import '/backend/utils/custom_loading_api.dart';
import '/language/language_controller.dart';
import 'package:pin_code_fields/pin_code_fields.dart';

import '../../../../controller/auth/sign_in/otp_verification/otp_verification_controller.dart';
import '../../../../custom_assets/assets.gen.dart';

import '../../../../utils/basic_screen_imports.dart';
import '../../../../widgets/inputs/title_subtitle_widget.dart';

class OtpVerificationMobileScreenLayout extends StatelessWidget {
  OtpVerificationMobileScreenLayout({
    super.key,
    required this.controller,
  });

  final OtpVerificationController controller;
  final Color buttonColor = Get.isDarkMode
      ? CustomColor.primaryDarkColor
      : CustomColor.primaryLightColor;

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Theme
          .of(context)
          .scaffoldBackgroundColor,
      appBar: PrimaryAppBar(
        Strings.oTPVerification,
        onTap: () {
          Get.close(1);
        },
      ),
      body: _bodyWidget(context),
    );
  }

  SingleChildScrollView _bodyWidget(BuildContext context) {
    return SingleChildScrollView(
      keyboardDismissBehavior: ScrollViewKeyboardDismissBehavior.onDrag,
      child: Column(
        crossAxisAlignment: crossCenter,
        children: [
          verticalSpace(Dimensions.heightSize * 5),
          _appLogoWidget(context),
          verticalSpace(Dimensions.heightSize * 2),
          _otpWidget(context),
        ],
      ),
    );
  }

  Padding _buttonWidget(BuildContext context) {
    return Padding(
      padding: EdgeInsets.symmetric(
        vertical: Dimensions.marginSizeVertical,
      ),
      child: Obx(() =>
      controller.isLoading
          ? const CustomLoadingAPI()
          : PrimaryButton(
        title: Strings.submit,
        onPressed: () {
          controller.onSubmit;
        },
        borderColor: buttonColor,
        buttonColor: buttonColor,
      )),
    );
  }

  Image _appLogoWidget(BuildContext context) {
    return Image.asset(
      Assets.logo.basicIcon.path,
      scale: 1,
    );
  }

  Container _otpWidget(BuildContext context) {
    return Container(
      margin: EdgeInsets.symmetric(
        horizontal: Dimensions.marginSizeHorizontal * 0.8,
      ),
      decoration: BoxDecoration(
        borderRadius: BorderRadius.only(
          topLeft: Radius.circular(Dimensions.radius * 4),
          topRight: Radius.circular(Dimensions.radius * 4),
        ),
      ),
      child: Column(
        children: [
          TitleSubTitleWidget(
            title: Strings.pleaseEnterTheCode,
            subTitle: Strings.enterTheOtpVerification,
            isCenterText: true,
          ),
          _otpInputWidget(context),
          _timeWidget(context),
          _buttonWidget(context),
          _resendButton(context),
        ],
      ),
    );
  }

  Obx _timeWidget(BuildContext context) {
    return Obx(
          () =>
          Padding(
            padding: EdgeInsets.only(
              top: Dimensions.paddingSize,
              bottom: Dimensions.paddingSize,
            ),
            child: Row(
              mainAxisAlignment: mainCenter,
              children: [
                Icon(
                  Icons.watch_later_outlined,
                  color: Theme
                      .of(context)
                      .primaryColor,
                ),
                horizontalSpace(Dimensions.widthSize * 0.5),
                TitleHeading4Widget(
                  text: controller.secondsRemaining.value >= 0 &&
                      controller.secondsRemaining.value <= 9
                      ? '00:0${controller.secondsRemaining.value}'
                      : '00:${controller.secondsRemaining.value}',
                  fontWeight: FontWeight.w600,
                )
              ],
            ),
          ),
    );
  }

  Obx _resendButton(BuildContext context) {
    return Obx(
          () =>
          Visibility(
            visible: controller.enableResend.value,
            child: InkWell(
              onTap: () {
                controller.resendCode();
              },
              child: const TitleHeading4Widget(text: Strings.resendCode),
            ),
          ),
    );
  }

  Container _otpInputWidget(BuildContext context) {
    return Container(
      padding: EdgeInsets.only(top: Dimensions.paddingSize * 1.5),
      child: PinCodeTextField(
        appContext: context,
        backgroundColor: Colors.transparent,
        textStyle: Get.isDarkMode
            ? CustomStyle.darkHeading2TextStyle
            : CustomStyle.lightHeading2TextStyle,
        enableActiveFill: true,
        pastedTextStyle: TextStyle(
          color: Colors.orange.shade600,
          fontWeight: FontWeight.bold,
        ),
        length: 6,
        obscureText: false,
        blinkWhenObscuring: true,
        animationType: AnimationType.fade,
        validator: (v) {
          if (v!.length < 3) {
            return Get.find<LanguageController>()
                .getTranslation(Strings.pleaseFillOutTheField);
          } else {
            return null;
          }
        },
        pinTheme: PinTheme(
          shape: PinCodeFieldShape.box,
          fieldHeight: 48,
          fieldWidth: 48,
          inactiveColor: Colors.transparent,
          activeColor: Colors.transparent,
          selectedColor: Colors.transparent,
          inactiveFillColor: CustomColor.primaryInputTextFieldColor,
          activeFillColor: CustomColor.primaryInputTextFieldColor,
          selectedFillColor: CustomColor.primaryInputTextFieldColor,
          borderRadius: BorderRadius.circular(Dimensions.radius * 0.75),
        ),
        cursorColor: Theme
            .of(context)
            .primaryColor,
        animationDuration: const Duration(milliseconds: 300),
        errorAnimationController: controller.errorController,
        controller: controller.pinCodeController,
        keyboardType: TextInputType.number,
        onCompleted: (v) {},
        onChanged: (value) {
          controller.changeCurrentText(value);
        },
        beforeTextPaste: (text) {
          return true;
        },
      ),
    );
  }
}

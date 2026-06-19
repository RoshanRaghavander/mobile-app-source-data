import 'package:pin_code_fields/pin_code_fields.dart';

import '../../../../backend/utils/custom_loading_api.dart';

import '../../../../custom_assets/assets.gen.dart';
import '../../../../utils/basic_widget_imports.dart';
import '../../../../widgets/appbar/primary_appbar.dart';
import '../../../../widgets/buttons/primary_button.dart';
import '../../../../widgets/others/custom_image_widget.dart';
import '../../../controller/auth/two_fa_verification/two_fa_verification_controller.dart';
import '../../../widgets/inputs/title_subtitle_widget.dart';

class TwoFaOtpVerificationScreenMobile extends StatelessWidget {
  TwoFaOtpVerificationScreenMobile({super.key});

  final controller = Get.put(TwoFaOtpVerificationController());

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: PrimaryAppBar(
        Strings.twoFaVerification,
        onTap: () {
          Get.close(1);
        },
      ),
      body: _bodyWidget(context),
    );
  }

  SingleChildScrollView _bodyWidget(BuildContext context) {
    return SingleChildScrollView(
      child: Column(
        crossAxisAlignment: crossCenter,
        children: [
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
      child: Obx(
        () => controller.isLoading
            ? const CustomLoadingAPI()
            : PrimaryButton(
                title: Strings.submit,
                onPressed: () {
                  controller.onSubmit;
                },
                borderColor: Theme.of(context).primaryColor,
                buttonColor: Theme.of(context).primaryColor,
              ),
      ),
    );
  }

  Center _appLogoWidget(BuildContext context) {
    return Center(
      child: CustomImageWidget(
        path: Assets.logo.basicIcon.path,
        height: MediaQuery.sizeOf(context).width * .25,
        width: MediaQuery.sizeOf(context).width * .25,
      ).paddingOnly(
        top: Dimensions.heightSize * 2,
        bottom: Dimensions.heightSize * .8,
      ),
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
            title: Strings.twoFactorAuthorization,
            subTitle: Strings.enterTheTwoFaVerification,
            isCenterText: true,
          ),
          _otpInputWidget(context),
          _buttonWidget(context),
        ],
      ),
    );
  }

  Container _otpInputWidget(BuildContext context) {
    return Container(
      padding: EdgeInsets.only(top: Dimensions.heightSize * 1.5),
      child: Form(
        //key: twoFaOtpFormKey,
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
              return Strings.pleaseFillOutTheField;
            } else {
              return null;
            }
          },
          pinTheme: PinTheme(
            shape: PinCodeFieldShape.box,
            fieldHeight: 48,
            fieldWidth: 50,
            inactiveColor: CustomColor.primaryLightColor,
            activeColor: CustomColor.primaryLightColor,
            selectedColor: Colors.transparent,
            inactiveFillColor: CustomColor.primaryLightColor,
            activeFillColor: CustomColor.primaryLightColor,
            selectedFillColor: CustomColor.primaryLightColor,
            borderRadius: BorderRadius.circular(Dimensions.radius * 0.5),
          ),
          cursorColor: CustomColor.whiteColor,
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
      ),
    );
  }
}

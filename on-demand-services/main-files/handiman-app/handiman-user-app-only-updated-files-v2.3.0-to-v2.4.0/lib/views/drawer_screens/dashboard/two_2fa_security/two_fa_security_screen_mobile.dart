import '/backend/utils/custom_loading_api.dart';
import '../../../../controller/drawer/two_fa_verification/two_fa_verification_controller.dart';
import '../../../../utils/basic_screen_imports.dart';
import '../../../../widgets/inputs/title_subtitle_widget.dart';

class TwoFASecurityScreenMobile extends StatelessWidget {
  TwoFASecurityScreenMobile({super.key});

  final controller = Get.put(TwoFaVerificationController());

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Obx(() => controller.isLoading
          ? const CustomLoadingAPI()
          : _bodyWidget(context)),
      appBar: PrimaryAppBar(
        Strings.twoFASecurity,
        onTap: () {
          Get.close(1);
        },
      ),
    );
  }

  Padding _bodyWidget(BuildContext context) {
    return Padding(
      padding: EdgeInsets.symmetric(horizontal: Dimensions.widthSize * 2),
      child: Column(
        mainAxisAlignment: mainCenter,
        children: [
          _qrCodeWidget(context),
          _titleSubTitleWidget(context),
          _enableButtonWidget(context),
        ],
      ),
    );
  }

  Padding _enableButtonWidget(BuildContext context) {
    return Padding(
      padding: EdgeInsets.only(top: Dimensions.marginSizeVertical),
      child: Obx(() => controller.isSubmitLoading
          ? const CustomLoadingAPI()
          : PrimaryButton(
              title: controller.status.value == 0
                  ? Strings.enable
                  : Strings.disable,
              onPressed: () {
                controller.onEnableOrDisable;
              },
              borderColor: CustomColor.primaryLightColor,
              buttonColor: CustomColor.primaryLightColor,
            )),
    );
  }

  TitleSubTitleWidget _titleSubTitleWidget(BuildContext context) {
    return TitleSubTitleWidget(
      title: Strings.enableFaSecurity.tr,
      subTitle: controller.alert.value,
      isCenterText: false,
      subTitleFontSize: Dimensions.headingTextSize4 * 0.9,
    );
  }

  Widget _qrCodeWidget(BuildContext context) {
    return Image.network(
      controller.qrCode.value,
    ).paddingOnly(bottom: Dimensions.marginSizeVertical * 0.5);
  }
}

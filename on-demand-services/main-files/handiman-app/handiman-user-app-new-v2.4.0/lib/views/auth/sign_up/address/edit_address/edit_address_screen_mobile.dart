import 'dart:ui';

import '/backend/utils/custom_loading_api.dart';
import '/controller/auth/sign_up/edit_address_controller.dart';
import '../../../../../utils/basic_screen_imports.dart';
import '../../../../../widgets/common/custom_container.dart';
import '../../../../../widgets/drop_down/custom_drop_down_button.dart';
import '../../../../../widgets/inputs/primary_input_widget.dart';

class EditAddressScreenMobile extends StatelessWidget {
  EditAddressScreenMobile({super.key});

  final controller = Get.put(EditAddressController());

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: PrimaryAppBar(
        Strings.address,
        onTap: () {
          Get.close(1);
        },
      ),
      body: Obx(() => controller.isLoading
          ? const CustomLoadingAPI()
          : _bodyWidget(context)),
    );
  }

  SingleChildScrollView _bodyWidget(BuildContext context) {
    return SingleChildScrollView(
      padding: EdgeInsets.symmetric(horizontal: Dimensions.widthSize * 2),
      child: Column(
        children: [
          PrimaryInputWidget(
            controller: controller.fullAddressController,
            hintText: Strings.enterFullAddress,
            label: Strings.fullAddress,
            fillColor: CustomColor.primaryInputTextFieldColor,
            textInputType: TextInputType.emailAddress,
          ),
          verticalSpace(Dimensions.heightSize),
          PrimaryInputWidget(
            controller: controller.flatNoController,
            hintText: Strings.flatOrBuildingOrLandmark,
            label: Strings.flatOrBuildingOrLandmark,
            fillColor: CustomColor.primaryInputTextFieldColor,
            textInputType: TextInputType.emailAddress,
          ),
          verticalSpace(Dimensions.heightSize),
          PrimaryInputWidget(
            controller: controller.phoneController,
            hintText: Strings.enterPhoneNumber,
            label: Strings.phone,
            fillColor: CustomColor.primaryInputTextFieldColor,
            textInputType: const TextInputType.numberWithOptions(),
          ),
          verticalSpace(Dimensions.heightSize),
          CustomDropDownButton(
            itemsList: controller.area,
            selectMethod: controller.selectArea,
            onChanged: (p0) {
              controller.selectArea.value = p0!;
            },
            label: Strings.addressType,
            maxHeight: MediaQuery.sizeOf(context).height * 0.33,
          ),
          verticalSpace(Dimensions.heightSize),
          PrimaryInputWidget(
            controller: controller.googleMapLink,
            hintText: Strings.googleMapEmbededLink,
            label: Strings.googleMapEmbededLink,
            fillColor: CustomColor.primaryInputTextFieldColor,
            textInputType: TextInputType.emailAddress,
          ),
          verticalSpace(Dimensions.heightSize * 4),
          _buttonWidget(context),
          verticalSpace(Dimensions.heightSize),
          _deleteButtonWidget(context),
          verticalSpace(Dimensions.heightSize),
        ],
      ),
    );
  }

  Obx _buttonWidget(BuildContext context) {
    return Obx(() => controller.isUpdateLoading
        ? const CustomLoadingAPI()
        : PrimaryButton(
            title: Strings.editAddress,
            onPressed: () {
              controller.updateAddressProcess();
            },
            borderColor: Theme.of(context).primaryColor,
            buttonColor: Theme.of(context).primaryColor,
          ));
  }

  Obx _deleteButtonWidget(BuildContext context) {
    return Obx(
      () => controller.isDeleteLoading
          ? const CustomLoadingAPI()
          : PrimaryButton(
              title: Strings.deleteAddress,
              onPressed: () {
                signOutDialog(context);
              },
              borderColor: CustomColor.yellowColor,
              buttonColor: CustomColor.yellowColor,
            ),
    );
  }

  void signOutDialog(BuildContext context) {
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
                    text: Strings.delete,
                    textAlign: TextAlign.start,
                  ),
                  verticalSpace(Dimensions.heightSize),
                  const TitleHeading4Widget(
                    text: Strings.deleteAlert,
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
                            controller.addressDeleteProcess();
                          },
                          child: Obx(
                            () => controller.isLoading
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

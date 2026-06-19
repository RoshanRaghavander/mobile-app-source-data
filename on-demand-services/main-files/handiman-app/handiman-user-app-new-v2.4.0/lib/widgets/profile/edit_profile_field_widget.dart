import '/backend/utils/custom_loading_api.dart';
import '/controller/auth/edit_profile/edit_profile_controller.dart';

import '../../utils/basic_screen_imports.dart';
import '../inputs/country_picker_input_widget.dart';
import '../inputs/primary_input_widget.dart';

class EditProfileFieldsWidget extends StatelessWidget {
  EditProfileFieldsWidget({super.key, required this.controller});

  final formKey = GlobalKey<FormState>();
  final EditProfileController controller;

  @override
  Widget build(BuildContext context) {
    return Form(
      key: formKey,
      child: Container(
        padding: EdgeInsets.symmetric(
          horizontal: Dimensions.widthSize * 1.7,
          vertical: Dimensions.heightSize * 2,
        ),
        decoration: BoxDecoration(
          borderRadius: BorderRadius.only(
            topRight: Radius.circular(Dimensions.radius * 3),
            topLeft: Radius.circular(Dimensions.radius * 3),
          ),
        ),
        child: SingleChildScrollView(
          physics: const NeverScrollableScrollPhysics(),
          child: Column(
            mainAxisSize: mainMin,
            children: [
              _firstNameAndLastNameWidget(context),
              _countryWidget(context),
              _phoneNumberWidget(context),
              _addressAndCityWidget(context),
              _stateAndZipCodeWidget(context),
              verticalSpace(Dimensions.heightSize * 1.33),
              _buttonWidget(context),
              verticalSpace(Dimensions.heightSize * 1.33),
            ],
          ),
        ),
      ).marginZero,
    );
  }

  Obx _buttonWidget(BuildContext context) {
    return Obx(() => controller.isUpdateLoading
        ? const CustomLoadingAPI()
        : PrimaryButton(
            title: Strings.updateProfile,
            onPressed: () {
              if (controller.isImagePathSet.value) {
                controller.profileUpdateWithImageProcess();
              } else {
                controller.profileUpdateWithOutImageProcess();
              }
            },
            borderColor: Theme.of(context).primaryColor,
            buttonColor: Theme.of(context).primaryColor));
  }

  Widget _firstNameAndLastNameWidget(BuildContext context) {
    return Row(
      children: [
        Expanded(
          child: PrimaryInputWidget(
            controller: controller.firstNameController,
            hintText: Strings.firstName,
            label: Strings.firstName,
            fillColor: CustomColor.primaryInputTextFieldColor,
            textInputType: TextInputType.text,
          ),
        ),
        horizontalSpace(Dimensions.widthSize),
        Expanded(
          child: PrimaryInputWidget(
            controller: controller.lastNameController,
            hintText: Strings.lastName,
            label: Strings.lastName,
            fillColor: CustomColor.primaryInputTextFieldColor,
            textInputType: TextInputType.text,
          ),
        ),
      ],
    ).paddingOnly(bottom: Dimensions.marginSizeVertical * 0.75);
  }

  Widget _countryWidget(BuildContext context) {
    return ProfileCountryCodePickerWidget(
      controller: controller.countryController,
      hintText: '',
    ).paddingOnly(bottom: Dimensions.marginSizeVertical * 0.75);
  }

  Widget _phoneNumberWidget(BuildContext context) {
    return Obx(
      () => PrimaryInputWidget(
        controller: controller.phoneNumberController,
        hintText: Strings.enterPhoneNumber,
        label: Strings.mobileNumber,
        fillColor: CustomColor.primaryInputTextFieldColor,
        textInputType: TextInputType.number,
        phoneCode: controller.selectCountryCode.value,
      ),
    ).paddingOnly(bottom: Dimensions.marginSizeVertical * 0.75);
  }

  Widget _addressAndCityWidget(BuildContext context) {
    return Row(
      children: [
        Expanded(
          child: PrimaryInputWidget(
            controller: controller.addressController,
            hintText: Strings.address,
            label: Strings.address,
            fillColor: CustomColor.primaryInputTextFieldColor,
            textInputType: TextInputType.text,
          ),
        ),
        horizontalSpace(Dimensions.widthSize),
        Expanded(
          child: PrimaryInputWidget(
            controller: controller.stateController,
            hintText: Strings.enterState,
            label: Strings.state,
            fillColor: CustomColor.primaryInputTextFieldColor,
            textInputType: TextInputType.text,
          ),
        ),
      ],
    ).paddingOnly(bottom: Dimensions.marginSizeVertical * 0.75);
  }

  Widget _stateAndZipCodeWidget(BuildContext context) {
    return Row(
      children: [
        Expanded(
          child: PrimaryInputWidget(
            controller: controller.cityController,
            hintText: Strings.enterCity,
            label: Strings.city,
            fillColor: CustomColor.primaryInputTextFieldColor,
            textInputType: TextInputType.text,
          ),
        ),
        horizontalSpace(Dimensions.widthSize),
        Expanded(
          child: PrimaryInputWidget(
            controller: controller.zipCodeController,
            hintText: Strings.zipCode,
            label: Strings.zipCode,
            fillColor: CustomColor.primaryInputTextFieldColor,
            textInputType: TextInputType.text,
          ),
        ),
      ],
    ).paddingOnly(bottom: Dimensions.marginSizeVertical * 2);
  }
}

import '/backend/utils/custom_loading_api.dart';

import '../../../../utils/basic_screen_imports.dart';
import '../../../../widgets/drop_down/custom_drop_down_button.dart';
import '../../../../widgets/inputs/primary_input_widget.dart';
import '/controller/auth/sign_up/address_controller.dart';

class AddressScreenMobile extends StatelessWidget {
  AddressScreenMobile({super.key});

  final controller = Get.put(SignUpAddressController());

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: PrimaryAppBar(
        Strings.address,
        onTap: () {
          Get.close(1);
        },
      ),
      body: _bodyWidget(context),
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
            isValidator: false,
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
        ],
      ),
    );
  }

  Obx _buttonWidget(BuildContext context) {
    return Obx(() => controller.isLoading
        ? const CustomLoadingAPI()
        : PrimaryButton(
            title: Strings.addAddress,
            onPressed: () {
              controller.addAddressProcess();
            },
            borderColor: Theme.of(context).primaryColor,
            buttonColor: Theme.of(context).primaryColor,
          ));
  }
}

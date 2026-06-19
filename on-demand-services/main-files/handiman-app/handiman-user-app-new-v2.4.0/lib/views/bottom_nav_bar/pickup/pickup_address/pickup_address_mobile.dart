
import '../../../../widgets/drop_down/custom_drop_down_button.dart';
import '/controller/bottom_nav_bar/pick_up/pickup_address/pickup_address_controller.dart';

import '/backend/utils/custom_loading_api.dart';

import '../../../../controller/bottom_nav_bar/pick_up/pickup_controller.dart';

import '../../../../utils/basic_screen_imports.dart';

import '../../../../widgets/inputs/primary_input_widget.dart';

class PickupAddressMobile extends StatelessWidget {
  PickupAddressMobile({super.key});

  final controller = Get.put(PickupAddressController());
  final pickupController = Get.put(PickupController());
  final _formKey = GlobalKey<FormState>();

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: PrimaryAppBar(
        Strings.pickupAddress,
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
      child: Form(
        key: _formKey,
        child: Column(
          children: [
            CustomDropDownButton(
              itemsList: controller.addressType,
              selectMethod: controller.selectType,
              onChanged: (p0) {
                controller.selectType.value = p0!;
              },
              label: Strings.addressType,
              maxHeight: MediaQuery.sizeOf(context).height * 0.33,
            ),
            verticalSpace(Dimensions.heightSize),
            PrimaryInputWidget(
              controller: controller.addressController,
              hintText: Strings.enterAddress,
              label: Strings.address,
              fillColor: CustomColor.primaryInputTextFieldColor,
              textInputType: TextInputType.emailAddress,
            ),
            verticalSpace(Dimensions.heightSize),
            PrimaryInputWidget(
              controller: controller.landController,
              hintText: Strings.enterFlatOrBuildingOrLandmark,
              label: Strings.flatOrBuildingOrLandmark,
              fillColor: CustomColor.primaryInputTextFieldColor,
              textInputType: TextInputType.emailAddress,
            ),
            verticalSpace(Dimensions.heightSize),
            PrimaryInputWidget(
              controller: controller.mobileController,
              hintText: Strings.enterPhoneNumber,
              label: Strings.phone,
              fillColor: CustomColor.primaryInputTextFieldColor,
              textInputType: const TextInputType.numberWithOptions(),
            ),
            verticalSpace(Dimensions.heightSize),
            PrimaryInputWidget(
              controller: controller.googleMapController,
              hintText: Strings.googleMapEmbededLink,
              label: Strings.googleMapEmbededLink,
              fillColor: CustomColor.primaryInputTextFieldColor,
              textInputType: const TextInputType.numberWithOptions(),
            ),
            verticalSpace(Dimensions.heightSize * 4),
            _googleMapButtonWidget(context),
            verticalSpace(Dimensions.heightSize),
            _buttonWidget(context),
            verticalSpace(Dimensions.heightSize),
          ],
        ),
      ),
    );
  }

  Obx _buttonWidget(BuildContext context) {
    return Obx(
      () => controller.isAddressLoading && pickupController.isPreviewLoading
          ? const CustomLoadingAPI()
          : PrimaryButton(
              title: Strings.addAddress,
              onPressed: () {
                controller.pickupAddressProcess().then(
                      (value) => pickupController.pickupPreviewGetProcess(
                        pickupController.identifier.value,
                      ),
                    );
              },
              borderColor: Theme.of(context).primaryColor,
              buttonColor: Theme.of(context).primaryColor,
            ),
    );
  }

  PrimaryButton _googleMapButtonWidget(BuildContext context) {
    return PrimaryButton(
      title: Strings.googleMapEmbededLink,
      onPressed: () {
        // Get.toNamed(Routes.googleMapScreen);
      },
      borderColor: Theme.of(context).primaryColor,
      buttonColor: Theme.of(context).primaryColor,
    );
  }
}

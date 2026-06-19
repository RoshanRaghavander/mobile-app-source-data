import '/backend/utils/custom_snackbar.dart';

import '../../../../widgets/drop_down/custom_drop_down_button.dart';
import '/backend/utils/custom_loading_api.dart';
import '../../../../controller/bottom_nav_bar/pick_up/delivery_address/delivery_address_controller.dart';
import '../../../../controller/bottom_nav_bar/pick_up/pickup_controller.dart';
import '../../../../utils/basic_screen_imports.dart';
import '../../../../widgets/inputs/primary_input_widget.dart';

class DeliveryAddressScreenMobile extends StatelessWidget {
  DeliveryAddressScreenMobile({super.key});

  final controller = Get.put(PickUpDeliveryAddressController());
  final pickupController = Get.put(PickupController());
  final _formKey = GlobalKey<FormState>();

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: PrimaryAppBar(
        Strings.deliveryAddress,
        onTap: () {
          Get.close(1);
        },
      ),
      body: Obx(() => controller.isAddressLoading
          ? const CustomLoadingAPI()
          : _bodyWidget(context)),
    );
  }

  SingleChildScrollView _bodyWidget(BuildContext context) {
    return SingleChildScrollView(
      padding: EdgeInsets.symmetric(horizontal: Dimensions.widthSize * 2),
      child: Form(
        key: _formKey,
        child: Column(
          crossAxisAlignment: crossStart,
          children: [
            const TitleHeading2Widget(text: Strings.myAddress),
            verticalSpace(Dimensions.heightSize),
            CustomDropDownButton(
              itemsList: controller.addressList,
              selectMethod: controller.selectAddress,
              onChanged: (p0) {
                controller.selectAddress.value = p0!;
                for (int i = 0; i < controller.addressList.length; i++) {
                  if (controller.addressList[i]
                      .contains(controller.selectAddress.value)) {
                    controller.selectAddressId.value =
                        controller.addressIdList[i];
                  }
                }
              },
              label: Strings.address,
              maxHeight: MediaQuery.sizeOf(context).height * 0.33,
            ),
            verticalSpace(Dimensions.heightSize * 2.33),
            const TitleHeading2Widget(text: Strings.deliveryAddress),
            verticalSpace(Dimensions.heightSize),
            PrimaryInputWidget(
              controller: controller.shortAddressController,
              hintText: Strings.enterAddress,
              label: Strings.shortAddress,
              fillColor: CustomColor.primaryInputTextFieldColor,
              textInputType: TextInputType.emailAddress,
            ),
            verticalSpace(Dimensions.heightSize),
            PrimaryInputWidget(
              controller: controller.fullAddressController,
              hintText: Strings.enterFullAddress,
              label: Strings.fullAddress,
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
            verticalSpace(Dimensions.heightSize * 4),
            _buttonWidget(context),
            verticalSpace(Dimensions.heightSize),
          ],
        ),
      ),
    );
  }

  Obx _buttonWidget(BuildContext context) {
    return Obx(
      () => pickupController.isPreviewLoading
          ? const CustomLoadingAPI()
          : PrimaryButton(
              title: Strings.addAddress,
              onPressed: () {
                if (!controller.selectAddress.contains("Search") &&
                    _formKey.currentState!.validate()) {
                  pickupController.pickupPreviewGetProcess(
                    pickupController.identifier.value,
                  );
                } else {
                  CustomSnackBar.error(Strings.pleaseSelectAddress);
                }
              },
              borderColor: Theme.of(context).primaryColor,
              buttonColor: Theme.of(context).primaryColor,
            ),
    );
  }
}

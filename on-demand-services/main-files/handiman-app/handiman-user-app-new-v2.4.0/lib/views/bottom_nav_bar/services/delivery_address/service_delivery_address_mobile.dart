import '/backend/local_storage/local_storage.dart';
import '/backend/utils/custom_snackbar.dart';

import '../../../../routes/routes.dart';
import '../../../../widgets/drop_down/custom_drop_down_button.dart';
import '/controller/bottom_nav_bar/service/service_delivery_address_controller.dart';

import '/backend/utils/custom_loading_api.dart';

import '../../../../utils/basic_screen_imports.dart';

class ServiceDeliveryAddressMobile extends StatelessWidget {
  ServiceDeliveryAddressMobile({super.key});

  final controller = Get.put(ServiceDeliveryAddressController());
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
          children: [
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
            verticalSpace(Dimensions.heightSize * 4),
            _buttonWidget(context),
            verticalSpace(Dimensions.heightSize),
          ],
        ),
      ),
    );
  }

  PrimaryButton _buttonWidget(BuildContext context) {
    return PrimaryButton(
      title: Strings.addAddress,
      onPressed: () {
        if (_formKey.currentState!.validate() &&
            controller.selectAddress.value != "Search") {
          if (LocalStorage.isServiceScheduleScreenFromPreview()) {
            Get.toNamed(Routes.previewScreen);
          } else {
            LocalStorage.isServiceScheduleFromPreviewSuccess(
                    isFromPreview: false)
                .then((value) => Get.toNamed(Routes.scheduleScreen));
          }
        } else {
          CustomSnackBar.error(Strings.pleaseFillOutTheField);
        }
      },
      borderColor: Theme.of(context).primaryColor,
      buttonColor: Theme.of(context).primaryColor,
    );
  }
}

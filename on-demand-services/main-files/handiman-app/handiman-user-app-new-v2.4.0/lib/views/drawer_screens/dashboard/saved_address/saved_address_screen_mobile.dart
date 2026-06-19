import '/backend/local_storage/local_storage.dart';
import '/widgets/no_data_found/no_data_found_widget.dart';

import '../../../../routes/routes.dart';
import '/backend/utils/custom_loading_api.dart';

import '../../../../controller/drawer/dashboard/address/address_controller.dart';
import '../../../../utils/basic_screen_imports.dart';
import '../../../../widgets/schdule/schedule_widget.dart';

class SavedAddressScreenMobile extends StatelessWidget {
  SavedAddressScreenMobile({super.key});

  final controller = Get.put(AddressController());

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: PrimaryAppBar(
        Strings.savedAddress,
        onTap: () {
          Get.close(1);
        },
      ),
      body: Obx(() => controller.isAddressLoading
          ? const CustomLoadingAPI()
          : _bodyWidget(context)),
    );
  }

  Padding _bodyWidget(BuildContext context) {
    var data = controller.addressListModel.data;
    return Padding(
      padding: EdgeInsets.symmetric(horizontal: Dimensions.widthSize),
      child: Column(
        children: [
          SizedBox(
            height: MediaQuery.sizeOf(context).height * 0.7,
            child: data.isEmpty
                ? const NoDataFoundWidget()
                : ListView.builder(
                    shrinkWrap: true,
                    itemCount: data.length,
                    itemBuilder: (context, index) => ScheduleWidget(
                      isShowingButton: true,
                      text1: data[index].addressType,
                      text2: data[index].mobile,
                      text3: data[index].address,
                      text4: data[index].landmark,
                      onTap: () {
                        Get.toNamed(Routes.editAddressScreen);
                        LocalStorage.saveAddressId(
                          id: data[index].id.toString(),
                        );
                      },
                    ),
                  ),
          ),
          verticalSpace(Dimensions.heightSize),
          PrimaryButton(
            title: Strings.addNewAddress,
            onPressed: () {
              Get.toNamed(Routes.addressScreen);
            },
            borderColor: Theme.of(context).primaryColor,
            buttonColor: Theme.of(context).primaryColor,
          )
        ],
      ),
    );
  }
}

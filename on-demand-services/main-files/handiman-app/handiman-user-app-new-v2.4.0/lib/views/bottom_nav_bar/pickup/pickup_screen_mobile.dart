import '/backend/local_storage/local_storage.dart';

import '/backend/utils/custom_loading_api.dart';

import '../../../utils/basic_screen_imports.dart';
import '../../../widgets/inputs/primary_input_widget.dart';
import '../../../widgets/pick_up/product_input_widget.dart';
import '/controller/bottom_nav_bar/pick_up/pickup_controller.dart';

class PickupScreenMobile extends StatelessWidget {
  PickupScreenMobile({super.key});

  final controller = Get.put(PickupController());
  final _formKey = GlobalKey<FormState>();

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: _bodyWidget(context),
    );
  }

  SingleChildScrollView _bodyWidget(BuildContext context) {
    return SingleChildScrollView(
      physics: const AlwaysScrollableScrollPhysics(),
      child: Padding(
        padding: EdgeInsets.symmetric(horizontal: Dimensions.widthSize * 1.7),
        child: Column(
          children: [
            _inputFieldWidget(context),
            _buttonWidget(context),
            verticalSpace(Dimensions.heightSize * 10.33),
          ],
        ),
      ),
    );
  }

  Obx _inputFieldWidget(BuildContext context) {
    return Obx(
      () => Container(
        padding: EdgeInsets.symmetric(
            horizontal: Dimensions.widthSize * 1.7,
            vertical: Dimensions.heightSize * 1.1),
        margin: EdgeInsets.only(bottom: Dimensions.heightSize),
        decoration: BoxDecoration(
          color: CustomColor.primaryInputTextFieldColor,
          borderRadius: BorderRadius.all(
            Radius.circular(Dimensions.radius),
          ),
        ),
        child: Form(
          key: _formKey,
          child: Column(
            children: [
              ListView.builder(
                padding: EdgeInsets.zero,
                physics: const BouncingScrollPhysics(),
                shrinkWrap: true,
                itemCount: controller.nameController.length,
                itemBuilder: (context, index) => ProductInputWidget(
                  nameController: controller.nameController[index],
                  quantityController: controller.quantityController[index],
                  weightController: controller.weightController[index],
                  onTap: () {
                    if (controller.nameController.length == 1) {
                    } else {
                      controller.selectIndex.value = index;
                      controller.removeProduct(controller.selectIndex.value);
                    }
                  }, isLastItem: controller.nameController.length == 1
                ),
              ),
              PrimaryInputWidget(
                controller: controller.additionalNoteController,
                hintText: Strings.writeHere,
                maxLines: 4,
                isValidator: false,
                label: Strings.additionalNote,
                fillColor: CustomColor.whiteColor,
                textInputType: TextInputType.text,
              ),
            ],
          ),
        ),
      ),
    );
  }

  Column _buttonWidget(BuildContext context) {
    return Column(
      children: [
        Obx(
          () => controller.isLoading
              ? const CustomLoadingAPI()
              : PrimaryButton(
                  title: Strings.proceed,
                  onPressed: () {
                    if (_formKey.currentState!.validate()) {
                      LocalStorage.isPickupPreviewScreenSuccess(isPick: false);
                      controller.pickupInsetProcess();
                    }
                  },
                  borderColor: Theme.of(context).primaryColor,
                  buttonColor: Theme.of(context).primaryColor,
                ),
        ),
        verticalSpace(Dimensions.heightSize * 0.75),
        GestureDetector(
          onTap: () {
            controller.addProduct();
          },
          child: Container(
            width: MediaQuery.sizeOf(context).width,
            height: Dimensions.heightSize * 4.333,
            padding: EdgeInsets.symmetric(horizontal: Dimensions.widthSize * 2),
            decoration: BoxDecoration(
              border: Border.all(color: Theme.of(context).primaryColor),
              borderRadius: BorderRadius.all(
                Radius.circular(Dimensions.radius),
              ),
            ),
            child: Center(
              child: TitleHeading3Widget(
                text: Strings.addMoreProduct,
                color: Theme.of(context).primaryColor,
              ),
            ),
          ),
        ),
      ],
    );
  }
}

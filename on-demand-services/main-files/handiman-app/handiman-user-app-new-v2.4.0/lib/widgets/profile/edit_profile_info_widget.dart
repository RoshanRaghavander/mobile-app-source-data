import '/controller/auth/edit_profile/edit_profile_controller.dart';

import '../../utils/basic_screen_imports.dart';
import 'image_picker_sheet_widget.dart';
import 'image_picker_widget.dart';

class EditProfileInfoWidget extends StatelessWidget {
  const EditProfileInfoWidget({super.key, required this.controller});

  final EditProfileController controller;

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        Obx(
          () => ImagePickerWidget(
            isImagePathSet: controller.isImagePathSet.value,
            imagePath: controller.userImagePath.value,
            imageUrl: controller.userImage.value,
            onImagePick: () {
              _showImagePickerBottomSheet(context);
            },
          ),
        ),
        // _nameAndEmailWidget()
      ],
    ).paddingOnly(
      top: Dimensions.paddingSize * 0.4,
    );
  }

  void _showImagePickerBottomSheet(BuildContext context) {
    showModalBottomSheet(
      backgroundColor: Theme.of(context).scaffoldBackgroundColor,
      context: context,
      builder: (BuildContext context) {
        return SizedBox(
          width: double.infinity,
          child: ImagePickerSheet(
            fromCamera: () {
              Get.back();
              controller.chooseImageFromCamera();
            },
            fromGallery: () {
              Get.back();
              controller.chooseImageFromGallery();
            },
          ),
        );
      },
    );
  }
}

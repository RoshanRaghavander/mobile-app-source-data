import '/backend/utils/custom_loading_api.dart';

import '/controller/basic_settings/basic_settings_controller.dart';

import '/utils/basic_screen_imports.dart';
import '/utils/responsive_layout.dart';

class SplashScreen extends StatelessWidget {
  SplashScreen({super.key});

  final basicSettingsController = Get.find<BasicSettingsController>();

  @override
  Widget build(BuildContext context) {
    return ResponsiveLayout(
      mobileScaffold: Obx(() => basicSettingsController.isLoading
          ? const CustomLoadingAPI()
          : Scaffold(
              backgroundColor: CustomColor.whiteColor,
              body: Container(
                height: MediaQuery.sizeOf(context).height,
                width: MediaQuery.sizeOf(context).width,
                decoration: BoxDecoration(
                  image: DecorationImage(
                      image: NetworkImage(
                        basicSettingsController.splashImage.value,
                      ),
                      fit: BoxFit.cover),
                ),
              ),
            )),
    );
  }
}

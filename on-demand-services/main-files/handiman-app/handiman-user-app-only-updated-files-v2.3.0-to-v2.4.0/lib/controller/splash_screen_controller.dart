import 'package:get/get.dart';

import '../../routes/routes.dart';
import '../backend/local_storage/local_storage.dart';
import '../backend/navigator_plug.dart';

class SplashController extends GetxController {
  final navigatorPlug = NavigatorPlug();

  @override
  void onReady() {
    super.onReady();
    navigatorPlug.startListening(
      seconds: 3,
      onChanged: () {
        Get.offAllNamed(
          LocalStorage.isLoggedIn()
              ? Routes.bottomNavBarScreen
              : LocalStorage.isOnBoardDone()
                  ? Routes.bottomNavBarScreen
                  : Routes.onboardScreen,
        );
      },
    );
  }

  @override
  void onClose() {
    navigatorPlug.stopListening();
    super.onClose();
  }
}

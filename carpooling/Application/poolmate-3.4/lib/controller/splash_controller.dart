import 'dart:async';

import 'package:get/get.dart';
import 'package:poolmate/app/dashboard_screen.dart';
import 'package:poolmate/app/help_support_screen/help_support_screen.dart';
import 'package:poolmate/app/maintenance_mode_screen/maintenance_mode_screen.dart';
import 'package:poolmate/app/on_boarding_screen/get_started_screen.dart';
import 'package:poolmate/app/on_boarding_screen/on_boarding_screen.dart';
import 'package:poolmate/utils/fire_store_utils.dart';
import 'package:poolmate/utils/preferences.dart';

class SplashController extends GetxController {
  Timer? timer;

  @override
  void onInit() {
    timer = Timer(const Duration(seconds: 3), () => redirectScreen());
    super.onInit();
  }

  Future<void> redirectScreen() async {
    if (await FireStoreUtils.isMaintenanceMode() == true) {
      Get.offAll(() => MaintenanceModeScreen());
      return;
    } else {
      if (Preferences.getBoolean(Preferences.isClickOnNotification) != true) {
        if (Preferences.getBoolean(Preferences.isFinishOnBoardingKey) == false) {
          Get.offAll(const OnBoardingScreen());
        } else {
          bool isLogin = await FireStoreUtils.isLogin();
          if (isLogin == true) {
            Get.offAll(const DashBoardScreen());
          } else {
            Get.offAll(const GetStartedScreen());
          }
        }
      } else {
        Get.to(HelpSupportScreen());
      }
    }
  }
}

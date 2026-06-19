import 'package:get/get.dart';

import '../controller/auth/edit_profile/edit_profile_controller.dart';
import '../controller/bottom_nav_bar/home_controller.dart';
import '../controller/bottom_nav_bar/navigation_controller.dart';
import '../controller/bottom_nav_bar/services_controller.dart';

class BtmBinding extends Bindings {
  @override
  void dependencies() {
    Get.put(ServicesController());
    Get.put(HomeController());
    Get.put(NavigationController());
    Get.put(EditProfileController());
  }
}

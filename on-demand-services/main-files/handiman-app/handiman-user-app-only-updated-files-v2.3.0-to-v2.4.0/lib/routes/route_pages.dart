import 'package:get/get.dart';
import 'package:handiman/views/auth/sign_up/address.dart';
import '../bindings/btm_screen_binding.dart';
import '../views/bottom_nav_bar/pickup/pickup_address/pickup_address.dart';


import '/views/bottom_nav_bar/services/delivery_address/service_delivery_screen.dart';
import '../views/auth/two_fa_otp_verification/two_fa_otp_screen.dart';

import '/views/auth/profile/edit_profile.dart';
import '/views/auth/sign_in/otp_verification/otp_verification.dart';
import '/views/auth/sign_in/reset_password/reset_password_screen.dart';
import '/views/auth/sign_in/sign_in_screen.dart';
import '/views/auth/sign_up/address/address_screen.dart';
import '/views/auth/sign_up/address/edit_address/edit_address_screen.dart';
import '/views/auth/sign_up/otp_screen/sign_up_otp_screen.dart';
import '/views/auth/sign_up/sign_up_screen.dart';
import '/views/bottom_nav_bar/bottom_nav_bar.dart';
import '/views/bottom_nav_bar/delivery/preview_screen/preview_screen_delivery.dart';
import '/views/bottom_nav_bar/delivery/schedule_screen/delivery_schedule_screen.dart';
import '/views/bottom_nav_bar/home_screen/cart/cart_screen.dart';
import '/views/bottom_nav_bar/pickup/delivery_address/delivery_address_screen.dart';
import '/views/bottom_nav_bar/pickup/preview_screen/preview_screen_pickup.dart';
import '/views/bottom_nav_bar/pickup/schedule_screen/pickup_schedule_screen.dart';
import '/views/bottom_nav_bar/services/schedule/preview/preview_screen.dart';
import '/views/bottom_nav_bar/services/schedule/schedule_screen.dart';
import '/views/drawer_screens/dashboard/change_password/change_password_screen.dart';
import '/views/drawer_screens/dashboard/dashboard_screens.dart';
import '/views/drawer_screens/dashboard/history/history_screen.dart';
import '/views/drawer_screens/dashboard/saved_address/saved_address_screen.dart';
import '/views/drawer_screens/dashboard/two_2fa_security/two_2fa_security.dart';
import '/views/onboard/onboard_screen.dart';

import '../bindings/splash_screen_binding.dart';
import '../views/bottom_nav_bar/delivery/delivery_address/delivery_delivery_address.dart';
import '../views/bottom_nav_bar/services/categories/categories_screen.dart';
import '../views/bottom_nav_bar/services/service_item/service_item_details_screen.dart';
import '../views/splash_screen/splash_screen.dart';
import '/routes/routes.dart';

class RoutePageList {
  static var list = [
    GetPage(
      name: Routes.splashScreen,
      page: () => SplashScreen(),
      binding: SplashBinding(),
    ),
    GetPage(
      name: Routes.onboardScreen,
      page: () => const OnboardScreen(),
    ),
    GetPage(
      name: Routes.signInScreen,
      page: () => SignInScreen(),
    ),
    GetPage(
      name: Routes.otpVerificationScreen,
      page: () => OtpVerificationScreen(),
    ),
    GetPage(
      name: Routes.resetPasswordScreen,
      page: () => ResetPasswordScreen(),
    ),
    GetPage(
      name: Routes.signUpScreen,
      page: () => SignUpScreen(),
    ),
    GetPage(
      name: Routes.signUpOtpScreen,
      page: () => SignUpOtpScreen(),
    ),
    GetPage(
      name: Routes.addressScreen,
      page: () => const AddressScreen(),
    ),
    GetPage(
      name: Routes.bottomNavBarScreen,
      page: () => BottomNavBar(),
      binding: BtmBinding()
    ),
    GetPage(
      name: Routes.cartScreen,
      page: () => const CartScreen(),
    ),
    GetPage(
      name: Routes.serviceItemScreen,
      page: () => const ServiceItemDetailsScreen(),
    ),
    GetPage(
      name: Routes.categoriesScreen,
      page: () => const CategoriesScreen(),
    ),
    GetPage(
      name: Routes.scheduleScreen,
      page: () => const ScheduleScreen(),
    ),
    GetPage(
      name: Routes.previewScreen,
      page: () => const PreviewScreen(),
    ),
    GetPage(
      name: Routes.pickupDeliveryAddressScreen,
      page: () => const DeliveryScreenAddress(),
    ),
    GetPage(
      name: Routes.signUpAddress,
      page: () => SignUpAddress(),
    ),
    GetPage(
      name: Routes.pickUpScheduleScreen,
      page: () => const PickUpScheduleScreen(),
    ),
    GetPage(
      name: Routes.pickupPreviewScreen,
      page: () => const PickupPreviewScreen(),
    ),
    GetPage(
      name: Routes.deliveryDeliveryAddressScreen,
      page: () => const DeliveryDeliveryAddressScreen(),
    ),
    GetPage(
      name: Routes.deliveryScheduleScreen,
      page: () => const DeliveryScheduleScreen(),
    ),
    GetPage(
      name: Routes.deliveryPreviewScreen,
      page: () => const DeliveryPreviewScreen(),
    ),
    GetPage(
      name: Routes.dashboardScreen,
      page: () => const DashboardScreen(),
    ),
    GetPage(
      name: Routes.editProfileScreen,
      page: () => const EditProfileScreen(),
    ),
    GetPage(
      name: Routes.historyScreen,
      page: () => const HistoryScreen(),
    ),
    GetPage(
      name: Routes.savedAddressScreen,
      page: () => const SavedAddressScreen(),
    ),
    GetPage(
      name: Routes.twoFaSecurityScreen,
      page: () => const TwoFASecurityScreen(),
    ),
    GetPage(
      name: Routes.changePasswordScreen,
      page: () => ChangePasswordScreen(),
    ),
    GetPage(
      name: Routes.editAddressScreen,
      page: () => const EditAddressScreen(),
    ),
    GetPage(
      name: Routes.pickupAddressScreen,
      page: () => const PickupAddressScreen(),
    ),

    GetPage(
      name: Routes.serviceDeliveryScreen,
      page: () => const ServiceDeliveryScreen(),
    ),
    GetPage(
      name: Routes.twoFaOtpVerificationScreen,
      page: () => const TwoFaOtpVerificationScreen(),
    ),
  ];
}

import '../../../../controller/auth/sign_in/otp_verification/otp_verification_controller.dart';
import '../../../../utils/basic_screen_imports.dart';
import '/utils/responsive_layout.dart';
import 'otp_verification_mobile.dart';

class OtpVerificationScreen extends StatelessWidget {
  OtpVerificationScreen({super.key});

  final controller = Get.put(OtpVerificationController());

  @override
  Widget build(BuildContext context) {
    return ResponsiveLayout(
        mobileScaffold: OtpVerificationMobileScreenLayout(
      controller: controller,
    ));
  }
}

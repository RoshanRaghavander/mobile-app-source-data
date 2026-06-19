import '/views/auth/two_fa_otp_verification/two_fa_otp_verification_screen_mobile.dart';

import '../../../../utils/basic_screen_imports.dart';
import '../../../../utils/responsive_layout.dart';

class TwoFaOtpVerificationScreen extends StatelessWidget {
  const TwoFaOtpVerificationScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return ResponsiveLayout(
      mobileScaffold: TwoFaOtpVerificationScreenMobile(),
    );
  }
}

import '../../../utils/basic_screen_imports.dart';
import '/utils/responsive_layout.dart';
import '/views/bottom_nav_bar/pickup/pickup_screen_mobile.dart';

class PickUpScreen extends StatelessWidget {
  const PickUpScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return ResponsiveLayout(mobileScaffold: PickupScreenMobile());
  }
}

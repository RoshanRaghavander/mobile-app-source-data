import '../../../utils/basic_screen_imports.dart';
import '/utils/responsive_layout.dart';
import '/views/bottom_nav_bar/services/services_screen_mobile.dart';

class ServicesScreen extends StatelessWidget {
  const ServicesScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return ResponsiveLayout(mobileScaffold: ServicesScreenMobile());
  }
}

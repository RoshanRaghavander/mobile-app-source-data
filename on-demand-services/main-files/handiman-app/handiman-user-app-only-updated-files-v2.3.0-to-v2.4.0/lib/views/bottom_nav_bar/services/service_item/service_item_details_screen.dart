import '../../../../utils/basic_screen_imports.dart';
import '/utils/responsive_layout.dart';
import '/views/bottom_nav_bar/services/service_item/service_item_screen_mobile.dart';

class ServiceItemDetailsScreen extends StatelessWidget {
  const ServiceItemDetailsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return ResponsiveLayout(mobileScaffold: ServiceItemScreenMobile());
  }
}

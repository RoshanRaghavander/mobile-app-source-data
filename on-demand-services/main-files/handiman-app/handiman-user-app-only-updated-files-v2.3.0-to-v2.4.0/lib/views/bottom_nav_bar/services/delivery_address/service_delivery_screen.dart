import '/views/bottom_nav_bar/services/delivery_address/service_delivery_address_mobile.dart';

import '/utils/responsive_layout.dart';

import '../../../../utils/basic_screen_imports.dart';

class ServiceDeliveryScreen extends StatelessWidget {
  const ServiceDeliveryScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return ResponsiveLayout(mobileScaffold: ServiceDeliveryAddressMobile());
  }
}

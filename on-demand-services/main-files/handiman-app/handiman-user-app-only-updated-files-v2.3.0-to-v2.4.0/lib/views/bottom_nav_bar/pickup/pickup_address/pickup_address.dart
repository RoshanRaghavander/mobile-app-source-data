import '/utils/responsive_layout.dart';
import '/views/bottom_nav_bar/pickup/pickup_address/pickup_address_mobile.dart';

import '../../../../utils/basic_screen_imports.dart';

class PickupAddressScreen extends StatelessWidget {
  const PickupAddressScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return ResponsiveLayout(mobileScaffold: PickupAddressMobile());
  }
}

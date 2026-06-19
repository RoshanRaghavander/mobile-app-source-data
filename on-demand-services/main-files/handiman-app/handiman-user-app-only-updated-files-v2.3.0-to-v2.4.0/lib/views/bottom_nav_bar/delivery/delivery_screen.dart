import '/utils/responsive_layout.dart';

import '../../../utils/basic_screen_imports.dart';
import 'delivery_screen_mobile.dart';

class DeliveryScreen extends StatelessWidget {
  const DeliveryScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return ResponsiveLayout(mobileScaffold: DeliveryScreenMobile());
  }
}

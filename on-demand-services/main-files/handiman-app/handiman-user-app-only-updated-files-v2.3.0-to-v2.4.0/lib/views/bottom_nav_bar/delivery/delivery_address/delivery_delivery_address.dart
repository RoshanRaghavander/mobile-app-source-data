import '../../../../utils/basic_screen_imports.dart';
import '/utils/responsive_layout.dart';
import 'delivery_address_screen_mobile.dart';

class DeliveryDeliveryAddressScreen extends StatelessWidget {
  const DeliveryDeliveryAddressScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return ResponsiveLayout(
        mobileScaffold: DeliveryDeliveryAddressScreenMobile());
  }
}

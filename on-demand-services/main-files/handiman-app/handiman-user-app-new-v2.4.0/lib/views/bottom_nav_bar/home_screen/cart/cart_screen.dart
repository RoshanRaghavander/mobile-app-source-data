import '/utils/responsive_layout.dart';

import '../../../../utils/basic_screen_imports.dart';
import 'cart_screen_mobile.dart';

class CartScreen extends StatelessWidget {
  const CartScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return ResponsiveLayout(mobileScaffold: CartScreenMobile());
  }
}

import '../../../../utils/basic_screen_imports.dart';
import '/utils/responsive_layout.dart';
import '/views/bottom_nav_bar/delivery/preview_screen/delivery_preview_screen_mobile.dart';

class DeliveryPreviewScreen extends StatelessWidget {
  const DeliveryPreviewScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return ResponsiveLayout(mobileScaffold: DeliveryPreviewScreenMobile());
  }
}

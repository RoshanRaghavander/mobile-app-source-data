import '../../../../utils/basic_screen_imports.dart';
import '/utils/responsive_layout.dart';
import '/views/bottom_nav_bar/pickup/preview_screen/pickup_preview_screen_mobile.dart';

class PickupPreviewScreen extends StatelessWidget {
  const PickupPreviewScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return ResponsiveLayout(mobileScaffold: PickupPreviewScreenMobile());
  }
}

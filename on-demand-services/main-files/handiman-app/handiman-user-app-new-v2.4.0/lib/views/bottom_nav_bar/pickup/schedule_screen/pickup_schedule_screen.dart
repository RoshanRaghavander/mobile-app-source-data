import '/utils/responsive_layout.dart';

import '../../../../utils/basic_screen_imports.dart';
import '/views/bottom_nav_bar/pickup/schedule_screen/pickup_schedule_screen_mobile.dart';

class PickUpScheduleScreen extends StatelessWidget {
  const PickUpScheduleScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return ResponsiveLayout(mobileScaffold: PickupScheduleScreenMobile());
  }
}

import '../../../../utils/basic_screen_imports.dart';
import '/utils/responsive_layout.dart';
import '/views/bottom_nav_bar/delivery/schedule_screen/delivery_schedule_screen_mobile.dart';

class DeliveryScheduleScreen extends StatelessWidget {
  const DeliveryScheduleScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return ResponsiveLayout(mobileScaffold: DeliveryScheduleScreenMobile());
  }
}

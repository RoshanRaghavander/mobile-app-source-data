import '../../../../utils/basic_screen_imports.dart';
import '/utils/responsive_layout.dart';
import '/views/bottom_nav_bar/services/schedule/schedule_screen_mobile.dart';

class ScheduleScreen extends StatelessWidget {
  const ScheduleScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return ResponsiveLayout(mobileScaffold: ScheduleScreenMobile());
  }
}

import '/utils/responsive_layout.dart';

import '../../../utils/basic_screen_imports.dart';
import 'home_screen_mobile.dart';

class HomeScreen extends StatelessWidget {
  const HomeScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return ResponsiveLayout(mobileScaffold: HomeScreenMobile());
  }
}

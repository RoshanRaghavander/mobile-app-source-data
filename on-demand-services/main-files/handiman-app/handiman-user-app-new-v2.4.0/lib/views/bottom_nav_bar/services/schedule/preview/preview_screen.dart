import '../../../../../utils/basic_screen_imports.dart';
import '/utils/responsive_layout.dart';
import '/views/bottom_nav_bar/services/schedule/preview/preview_screen_mobile.dart';

class PreviewScreen extends StatelessWidget {
  const PreviewScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return ResponsiveLayout(mobileScaffold: PreviewScreenMobile());
  }
}

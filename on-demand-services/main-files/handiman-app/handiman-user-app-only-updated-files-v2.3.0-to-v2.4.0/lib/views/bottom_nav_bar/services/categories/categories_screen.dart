import '../../../../utils/basic_screen_imports.dart';
import '/utils/responsive_layout.dart';
import 'categories_screen_mobile.dart';

class CategoriesScreen extends StatelessWidget {
  const CategoriesScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return ResponsiveLayout(mobileScaffold: CategoriesScreenMobile());
  }
}

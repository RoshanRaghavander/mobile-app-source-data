import '../../../../utils/basic_screen_imports.dart';
import '/utils/responsive_layout.dart';
import '/views/drawer_screens/dashboard/saved_address/saved_address_screen_mobile.dart';

class SavedAddressScreen extends StatelessWidget {
  const SavedAddressScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return  ResponsiveLayout(mobileScaffold: SavedAddressScreenMobile());
  }
}

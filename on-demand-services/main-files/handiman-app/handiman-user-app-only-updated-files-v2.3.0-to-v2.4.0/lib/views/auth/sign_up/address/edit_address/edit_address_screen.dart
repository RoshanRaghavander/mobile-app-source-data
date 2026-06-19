import '../../../../../utils/basic_screen_imports.dart';
import '/utils/responsive_layout.dart';
import 'edit_address_screen_mobile.dart';

class EditAddressScreen extends StatelessWidget {
  const EditAddressScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return ResponsiveLayout(mobileScaffold: EditAddressScreenMobile());
  }
}

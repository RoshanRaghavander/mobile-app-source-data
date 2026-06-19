import '/utils/responsive_layout.dart';

import '../../../utils/basic_screen_imports.dart';
import 'edit_profile_screen_mobile.dart';

class EditProfileScreen extends StatelessWidget {
  const EditProfileScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return ResponsiveLayout(mobileScaffold: EditProfileScreenMobile());
  }
}

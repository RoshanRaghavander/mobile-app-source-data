import '/backend/local_storage/local_storage.dart';
import '../../utils/basic_screen_imports.dart';

class LogoWidgetDark extends StatelessWidget {
  const LogoWidgetDark({super.key, required this.scale});

  final double scale;

  @override
  Widget build(BuildContext context) {
    return Image.network(
      LocalStorage.getLogoImageDark(),
      scale: scale,
      color: CustomColor.whiteColor,
    );
  }
}

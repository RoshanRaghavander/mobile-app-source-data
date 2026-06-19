import '/backend/local_storage/local_storage.dart';
import '../../utils/basic_screen_imports.dart';

class LogoWidget extends StatelessWidget {
  const LogoWidget({super.key, required this.scale});

  final double scale;

  @override
  Widget build(BuildContext context) {
    return Image.network(
      LocalStorage.getLogoImage(),
      scale: scale,
    );
  }
}

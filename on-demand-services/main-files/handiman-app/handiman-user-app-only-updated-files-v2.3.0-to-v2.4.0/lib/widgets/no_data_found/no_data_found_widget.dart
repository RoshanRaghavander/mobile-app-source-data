import '../../utils/basic_screen_imports.dart';

class NoDataFoundWidget extends StatelessWidget {
  const NoDataFoundWidget({super.key});

  @override
  Widget build(BuildContext context) {
    return const Center(
      child: TitleHeading2Widget(
        text: Strings.noDataFound,
        textAlign: TextAlign.center,
      ),
    );
  }
}
